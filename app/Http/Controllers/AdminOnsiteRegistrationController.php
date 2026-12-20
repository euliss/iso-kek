<?php

namespace App\Http\Controllers;

use App\Mail\OnsiteRegistered;
use App\Models\ActivityLog;
use App\Models\AppSetting;
use App\Models\Invitation;
use App\Models\Registration;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

/**
 * Pendaftaran di tempat (on-site) oleh petugas meja registrasi untuk tamu yang datang tanpa mendaftar.
 * Tamu menjadi pendaftar publik sesuai kategori yang dipilih petugas (Umum, Investor, Media) yang langsung disetujui, hadir luring,
 * dan tercatat check-in. Tamu menerima satu email pemberitahuan dua bahasa (tanpa kode registrasi).
 */
class AdminOnsiteRegistrationController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $onsite = Registration::query()->where('source', Registration::SOURCE_ONSITE);

        return view('admin.check-in-onsite', [
            'institutionTypes' => config('forum.institution_types'),
            'categories' => Registration::TYPE_LABELS,
            'registrationSwitchOpen' => AppSetting::registrationSwitchOpen(),
            'registrationClosesAt' => AppSetting::registrationClosesAt(),
            'registrationIsOpen' => AppSetting::registrationIsOpen(),
            'mediaRegistrationSwitchOpen' => AppSetting::mediaRegistrationSwitchOpen(),
            'mediaRegistrationIsOpen' => AppSetting::mediaRegistrationIsOpen(),
            'onsiteCount' => (clone $onsite)->count(),
            'recentOnsite' => (clone $onsite)->latest('id')->limit(15)->get(['id', 'reg_code', 'full_name', 'job_title', 'organization', 'checked_in_at']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'type' => ['required', Rule::in(Registration::PUBLIC_TYPES)],
            'full_name' => ['required', 'string', 'max:150'],
            'job_title' => ['required', 'string', 'max:150'],
            'organization' => ['required', 'string', 'max:200'],
            'institution_type' => ['required', Rule::in(array_keys(config('forum.institution_types')))],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9\s\-()]{8,30}$/'],
            'email' => ['required', 'email', 'max:150'],
            'consent' => ['accepted'],
        ], [], [
            'type' => 'Kategori peserta', 'full_name' => 'Nama lengkap', 'job_title' => 'Jabatan', 'organization' => 'Instansi',
            'institution_type' => 'Jenis instansi', 'phone' => 'No. HP', 'email' => 'Email', 'consent' => 'Persetujuan peserta',
        ]);

        $email = strtolower(trim($validated['email']));

        // Satu email = satu orang: email yang sudah terdaftar tidak boleh dipakai lagi
        if (($owner = $this->emailOwner($email)) !== null) {
            return back()->withInput()->withErrors(['email' => "Email ini sudah terdaftar atas nama {$owner}. Cari nama tersebut di tab Check-in, lalu check-in dari sana."]);
        }

        // Nama atau No. HP yang sama: kemungkinan orangnya sudah terdaftar. Petugas memastikan dulu.
        $similar = $this->similarPeople($validated['full_name'], $validated['phone']);
        if ($similar->isNotEmpty() && ! $request->boolean('confirm_new')) {
            return back()->withInput()->with('possibleDuplicates', $similar->all());
        }

        $registration = Registration::create([
            'reg_code' => Registration::generateRegCode($validated['type']),
            'type' => $validated['type'],
            'source' => Registration::SOURCE_ONSITE,
            'full_name' => $validated['full_name'],
            'job_title' => $validated['job_title'],
            'organization' => $validated['organization'],
            'media_name' => $validated['type'] === 'media' ? $validated['organization'] : null,
            'category_type' => $validated['institution_type'],
            'phone' => $validated['phone'],
            'email' => $email,
            'email_lang' => 'id',
            'attendance_type' => 'luring',
            'status' => 'approved',
            'consented_at' => now(),
            'decided_at' => now(),
            'is_checked_in' => true,
            'checked_in_at' => now(),
            'checked_in_by' => ActivityLog::actor(),
            'registered_by' => ActivityLog::actor(),
            'admin_notes' => 'Didaftarkan di meja registrasi (on-site).',
        ]);
        ActivityLog::record('onsite', "Daftar di tempat {$registration->full_name} ({$registration->reg_code}), {$registration->typeLabel()}", $registration);

        Mail::to($email)->queue(new OnsiteRegistered($registration));

        Log::info("On-site registration {$registration->reg_code} created as {$registration->type} and checked in.");

        return redirect()->route('admin.onsite.create')
            ->with('success', "{$registration->full_name} terdaftar sebagai peserta {$registration->typeLabel()} ({$registration->reg_code}) dan tercatat hadir pukul {$registration->checked_in_at->format('H.i')}.");
    }

    /**
     * Buka/tutup pendaftaran online (form publik, /und-vip, /und-tamu, link pendamping) dan jam tutup otomatisnya.
     * Daftar di tempat, check-in, dan semua halaman admin tetap berjalan.
     */
    public function updateRegistrationWindow(Request $request): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'registration_status' => ['required', Rule::in(['open', 'closed'])],
            'media_registration_status' => ['nullable', Rule::in(['open', 'closed'])],
            'closes_at' => ['nullable', 'date_format:Y-m-d\TH:i'],
        ], [], [
            'registration_status' => 'Status pendaftaran online',
            'media_registration_status' => 'Status pendaftaran media',
            'closes_at' => 'Tutup otomatis pada',
        ]);

        AppSetting::put(AppSetting::REGISTRATION_OPEN, $validated['registration_status'] === 'open' ? '1' : '0');
        if (isset($validated['media_registration_status'])) {
            AppSetting::put(AppSetting::REGISTRATION_MEDIA_OPEN, $validated['media_registration_status'] === 'open' ? '1' : '0');
        }
        AppSetting::put(AppSetting::REGISTRATION_CLOSES_AT, $validated['closes_at'] ?? null);

        $closesAt = AppSetting::registrationClosesAt();
        $message = match (true) {
            ! AppSetting::registrationSwitchOpen() => 'Pendaftaran online DITUTUP sekarang.',
            $closesAt !== null && now()->gte($closesAt) => 'Pendaftaran online DITUTUP karena jam tutup otomatis sudah lewat.',
            $closesAt !== null => 'Pendaftaran online DIBUKA dan akan tertutup otomatis '.$closesAt->translatedFormat('l, j F Y \p\u\k\u\l H.i').' WIB.',
            default => 'Pendaftaran online DIBUKA tanpa jam tutup otomatis.',
        };
        if (AppSetting::registrationIsOpen() && ! AppSetting::mediaRegistrationSwitchOpen()) {
            $message .= ' Pendaftaran khusus Media DITUTUP.';
        }
        Log::info('Registration window updated: '.$message);

        return redirect()->route('admin.onsite.create')->with('success', $message);
    }

    private function emailOwner(string $email): ?string
    {
        $registration = Registration::query()->where('email', $email)->value('full_name');
        if ($registration !== null) {
            return $registration;
        }

        $invitation = Invitation::query()
            ->where('email', $email)->orWhere('rep_email', $email)->orWhere('aide_email', $email)
            ->first(['full_name', 'rep_name', 'rep_email', 'aide_name', 'aide_email']);

        return match (true) {
            $invitation === null => null,
            $invitation->rep_email === $email => $invitation->rep_name,
            $invitation->aide_email === $email => "{$invitation->aide_name} (ajudan {$invitation->full_name})",
            default => $invitation->full_name,
        };
    }

    /**
     * Peserta dengan nama persis sama, atau No. HP dengan 9 digit terakhir sama.
     *
     * @return Collection<int, array{name: string, detail: string}>
     */
    private function similarPeople(string $name, string $phone): Collection
    {
        $wantedName = mb_strtolower(trim(preg_replace('/\s+/', ' ', $name)));
        $wantedPhone = substr(preg_replace('/\D/', '', $phone), -9);
        $matches = fn (?string $otherName, ?string $otherPhone): bool => mb_strtolower(trim(preg_replace('/\s+/', ' ', (string) $otherName))) === $wantedName
            || (strlen($wantedPhone) === 9 && substr(preg_replace('/\D/', '', (string) $otherPhone), -9) === $wantedPhone);

        $registrations = Registration::query()->get(['full_name', 'phone', 'organization', 'reg_code', 'source'])
            ->filter(fn (Registration $registration): bool => $matches($registration->full_name, $registration->phone))
            ->map(fn (Registration $registration): array => [
                'name' => $registration->full_name,
                'detail' => ($registration->isOnsite() ? 'Daftar di tempat' : 'Pendaftar publik')." · {$registration->organization} · {$registration->reg_code}",
            ]);

        $invitations = Invitation::query()->get(['full_name', 'phone', 'rep_name', 'rep_phone', 'organization'])
            ->filter(fn (Invitation $invitation): bool => $matches($invitation->full_name, $invitation->phone) || $matches($invitation->rep_name, $invitation->rep_phone))
            ->map(fn (Invitation $invitation): array => [
                'name' => $matches($invitation->full_name, $invitation->phone) ? $invitation->full_name : (string) $invitation->rep_name,
                'detail' => "Tamu undangan · {$invitation->organization}",
            ]);

        return $registrations->concat($invitations)->values()->take(10);
    }
}
