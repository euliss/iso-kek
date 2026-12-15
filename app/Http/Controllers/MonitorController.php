<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\Invitation;
use App\Models\Registration;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Halaman pantau pendaftar (hanya lihat) lewat link rahasia /pantau/{token} untuk pimpinan dan panitia lain.
 * Pendaftar publik dan tamu undangan yang sudah menjawab digabung dalam satu daftar, terbaru di atas.
 * Link mati atau salah = 404, supaya keberadaan halaman ini tidak terlihat.
 */
class MonitorController extends Controller
{
    public function __invoke(string $token): Response
    {
        $expected = AppSetting::monitorToken();
        abort_if($expected === null || ! hash_equals($expected, $token), 404);

        $registrations = Registration::query()->with('companionOf')->get();
        $invitations = Invitation::query()->get();
        $answered = $invitations->where('rsvp_status', '!=', 'belum_menjawab');

        $rows = $registrations->map(fn (Registration $registration): array => [
            'name' => $registration->full_name,
            'organization' => $registration->organization,
            'job_title' => $registration->job_title,
            'category' => $registration->companionOf
                ? 'Pendamping '.$registration->companionOf->attendeeName()
                : $registration->typeLabel().($registration->isOnsite() ? ' · daftar di tempat' : ''),
            'email' => self::maskEmail($registration->email),
            'phone' => self::maskPhone($registration->phone),
            'contact_note' => null,
            'status' => $registration->status === 'approved' ? 'Disetujui' : 'Menunggu verifikasi',
            'status_tone' => $registration->status === 'approved' ? 'ok' : 'wait',
            'mode' => $registration->status === 'approved' ? ($registration->attendance_type === 'daring' ? 'Daring' : 'Luring') : '–',
            'checked_in_at' => $registration->is_checked_in ? $registration->checked_in_at : null,
            'registered_at' => $registration->created_at,
            'filter_category' => $registration->companionOf ? 'pendamping' : (string) $registration->type,
            'filter_status' => $registration->status === 'approved' ? 'disetujui' : 'menunggu',
        ])->concat($answered->map(function (Invitation $invitation): array {
            $represented = $invitation->rsvp_status === 'diwakilkan' && $invitation->rep_name;
            $usesAide = ! $represented && blank($invitation->email) && blank($invitation->phone);
            $waiting = $invitation->rsvp_status !== 'tidak_hadir' && ! $invitation->isApproved();

            return [
                'name' => $invitation->attendeeLabel(),
                'organization' => $invitation->organization,
                'job_title' => $represented ? (string) $invitation->rep_job_title : $invitation->job_title,
                'category' => 'Undangan · '.$invitation->categoryLabel(),
                'email' => self::maskEmail($represented ? $invitation->rep_email : ($usesAide ? $invitation->aide_email : $invitation->email)),
                'phone' => self::maskPhone($represented ? $invitation->rep_phone : ($usesAide ? $invitation->aide_phone : $invitation->phone)),
                'contact_note' => $usesAide && filled($invitation->aide_name) ? 'Ajudan: '.$invitation->aide_name : null,
                'status' => $invitation->statusLabel().($waiting ? ' · menunggu verifikasi' : ''),
                'status_tone' => match (true) {
                    $invitation->rsvp_status === 'tidak_hadir' => 'off',
                    $waiting => 'wait',
                    default => 'ok',
                },
                'mode' => $invitation->rsvp_status === 'tidak_hadir' ? '–' : ($invitation->attendance_mode === 'daring' ? 'Daring' : 'Luring'),
                'checked_in_at' => $invitation->checked_in_at,
                'registered_at' => $invitation->responded_at ?? $invitation->created_at,
                'filter_category' => 'undangan',
                'filter_status' => $waiting ? 'menunggu' : (string) $invitation->rsvp_status,
            ];
        }))->sortByDesc(fn (array $row) => $row['registered_at']?->getTimestamp() ?? 0)->values();

        // Satu definisi untuk semua angka: "akan hadir" = pendaftar disetujui + tamu undangan terverifikasi yang hadir/diwakilkan
        $active = $rows->whereIn('filter_status', ['disetujui', 'hadir', 'diwakilkan']);
        $waiting = $rows->where('filter_status', 'menunggu');

        $summary = [
            'total' => $rows->count(),
            'today' => $rows->filter(fn (array $row): bool => (bool) $row['registered_at']?->isToday())->count(),
            'categories' => collect(['undangan' => 'Undangan', 'umum' => 'Umum', 'investor' => 'Investor', 'media' => 'Media', 'pendamping' => 'Pendamping'])
                ->map(fn (string $label, string $key): array => ['label' => $label, 'count' => $rows->where('filter_category', $key)->count()])
                ->reject(fn (array $category, string $key): bool => $key === 'pendamping' && $category['count'] === 0),
            'waiting' => $waiting->count(),
            'waiting_public' => $waiting->where('filter_category', '!=', 'undangan')->count(),
            'waiting_invited' => $waiting->where('filter_category', 'undangan')->count(),
            'active' => $active->count(),
            'offline' => $active->where('mode', 'Luring')->count(),
            'online' => $active->where('mode', 'Daring')->count(),
            'checked_in' => $rows->whereNotNull('checked_in_at')->count(),
            'onsite' => $registrations->filter(fn (Registration $registration): bool => $registration->isOnsite())->count(),
            'inv_present' => $invitations->where('rsvp_status', 'hadir')->count(),
            'inv_represented' => $invitations->where('rsvp_status', 'diwakilkan')->count(),
            'inv_absent' => $invitations->where('rsvp_status', 'tidak_hadir')->count(),
            'inv_unanswered' => $invitations->where('rsvp_status', 'belum_menjawab')->count(),
        ];

        return response()
            ->view('monitor', ['lang' => 'id', 'wide' => true, 'rows' => $rows, 'summary' => $summary, 'trend' => self::trend($rows)])
            ->header('Cache-Control', 'no-store, private')
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    /**
     * Data grafik kumulatif dari jam daftar dan jam check-in:
     * "Hari ini" per 30 menit sejak pukul 07.00 (atau 00.00 bila masih dini hari), "7 hari" per hari.
     *
     * @param  Collection<int, array<string, mixed>>  $rows
     * @return array{day: array{labels: list<string>, registered: list<int>, checked_in: list<int>}, week: array{labels: list<string>, registered: list<int>, checked_in: list<int>}}
     */
    private static function trend(Collection $rows): array
    {
        $registered = $rows->map(fn (array $row): int => $row['registered_at']?->getTimestamp() ?? 0)->all();
        $checkedIn = $rows->map(fn (array $row): ?int => $row['checked_in_at']?->getTimestamp())->filter()->all();
        $upTo = fn (array $times, Carbon $moment): int => count(array_filter($times, fn (int $time): bool => $time <= $moment->getTimestamp()));

        $now = now();
        $start = $now->copy()->setTime(7, 0);
        if ($now->lt($start)) {
            $start = $now->copy()->startOfDay();
        }

        $moments = [];
        for ($moment = $start->copy(); $moment->lt($now); $moment->addMinutes(30)) {
            $moments[] = $moment->copy();
        }
        $moments[] = $now->copy();

        $days = collect(range(6, 0))->map(fn (int $daysAgo): Carbon => $daysAgo === 0 ? $now->copy() : $now->copy()->subDays($daysAgo)->endOfDay())->all();

        $series = fn (array $points, string $format): array => [
            'labels' => array_map(fn (Carbon $point): string => $point->translatedFormat($format), $points),
            'registered' => array_map(fn (Carbon $point): int => $upTo($registered, $point), $points),
            'checked_in' => array_map(fn (Carbon $point): int => $upTo($checkedIn, $point), $points),
        ];

        return ['day' => $series($moments, 'H.i'), 'week' => $series($days, 'j M')];
    }

    /**
     * Email disamarkan di server (alamat asli tidak pernah dikirim ke browser): budi@example.com → bu***@example.com.
     * Domain tetap terlihat supaya instansi/penyedia email masih bisa dikenali.
     */
    public static function maskEmail(?string $email): string
    {
        if (blank($email) || ! str_contains($email, '@')) {
            return '';
        }

        [$local, $domain] = explode('@', $email, 2);

        return mb_substr($local, 0, mb_strlen($local) > 2 ? 2 : 1).'***@'.$domain;
    }

    /**
     * Nomor HP disamarkan: +6281234567890 → +6281****890, 081234567890 → 0812****890.
     */
    public static function maskPhone(?string $phone): string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);

        if ($digits === '') {
            return '';
        }

        $prefix = str_starts_with(trim((string) $phone), '+') ? '+' : '';

        return strlen($digits) <= 7 ? $prefix.'****' : $prefix.substr($digits, 0, 4).'****'.substr($digits, -3);
    }
}
