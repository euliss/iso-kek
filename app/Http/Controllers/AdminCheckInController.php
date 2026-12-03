<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Registration;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * Meja registrasi hari H: cari peserta (pendaftar publik & tamu undangan) lalu catat kehadirannya.
 * Check-in tidak mengubah status verifikasi maupun jawaban RSVP; hanya mencatat jam datang.
 */
class AdminCheckInController extends Controller
{
    public const KINDS = ['pendaftar', 'undangan'];

    public const MIN_QUERY_LENGTH = 2;

    private const RESULT_LIMIT = 25;

    /**
     * @var array<string, array{0: string, 1: string}>
     */
    private const GROUPS = [
        'undangan' => ['Tamu undangan', 'baris depan sesuai tingkat kursi'],
        'investor' => ['Investor', 'blok tengah'],
        'umum' => ['Umum', 'blok belakang'],
        'media' => ['Media', 'area media'],
    ];

    public function index(Request $request): View|RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $search = trim((string) $request->input('q', ''));
        $results = mb_strlen($search) >= self::MIN_QUERY_LENGTH ? $this->search($search) : collect();

        return view('admin.check-in', [
            'search' => $search,
            'results' => $results,
            'stats' => $this->stats(),
            'recent' => $this->recent(),
            'live' => AdminLiveUpdateController::checkInFingerprint(),
        ]);
    }

    public function checkIn(Request $request, string $kind, int $id): JsonResponse|RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return $this->unauthorized($request);
        }

        $person = $this->find($kind, $id);
        $name = $this->arrivingName($person);

        if ($person->checked_in_at !== null) {
            return $this->respond($request, 'already', "{$name} sudah check-in pukul {$person->checked_in_at->format('H.i')}.");
        }

        $person->forceFill($person instanceof Registration
            ? ['is_checked_in' => true, 'checked_in_at' => now()]
            : ['checked_in_at' => now()])->save();

        return $this->respond($request, 'checked_in', "{$name} tercatat hadir pukul {$person->checked_in_at->format('H.i')}.");
    }

    public function undo(Request $request, string $kind, int $id): JsonResponse|RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return $this->unauthorized($request);
        }

        $person = $this->find($kind, $id);
        $person->forceFill($person instanceof Registration
            ? ['is_checked_in' => false, 'checked_in_at' => null]
            : ['checked_in_at' => null])->save();

        return $this->respond($request, 'undone', "Check-in {$this->arrivingName($person)} dibatalkan.");
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function search(string $search): Collection
    {
        $like = "%{$search}%";

        $registrations = Registration::query()
            ->where(function (Builder $query) use ($like): void {
                $query->where('full_name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('organization', 'like', $like)
                    ->orWhere('reg_code', 'like', $like)
                    ->orWhere('phone', 'like', $like);
            })
            ->limit(self::RESULT_LIMIT)
            ->get()
            ->map(fn (Registration $registration): array => $this->registrationRow($registration, $search));

        $invitations = Invitation::query()
            ->where(function (Builder $query) use ($like): void {
                $query->where('full_name', 'like', $like)
                    ->orWhere('organization', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('rep_name', 'like', $like)
                    ->orWhere('rep_email', 'like', $like)
                    ->orWhere('aide_name', 'like', $like)
                    ->orWhere('phone', 'like', $like);
            })
            ->limit(self::RESULT_LIMIT)
            ->get()
            ->map(fn (Invitation $invitation): array => $this->invitationRow($invitation));

        return $registrations->concat($invitations)
            ->sortBy(fn (array $row): array => [$row['exact'] ? 0 : 1, $row['warning'] === null ? 0 : 1, mb_strtolower($row['name'])])
            ->values();
    }

    /**
     * @return array<string, mixed>
     */
    private function registrationRow(Registration $registration, string $search): array
    {
        $isOnline = $registration->attendance_type === 'daring';
        $group = self::GROUPS[$registration->type] ?? self::GROUPS['umum'];

        return [
            'kind' => 'pendaftar',
            'id' => $registration->id,
            'name' => $registration->full_name,
            'representing' => null,
            'detail' => trim("{$registration->job_title} · {$registration->organization}", ' ·'),
            'code' => $registration->reg_code,
            'group' => $group[0],
            'seat' => 'Kursi: '.$group[1],
            'companions' => 0,
            'checkedInAt' => $registration->checked_in_at,
            'warning' => match (true) {
                $registration->status !== 'approved' => 'Belum diverifikasi panitia',
                $isOnline => 'Terdaftar sebagai peserta daring',
                default => null,
            },
            'exact' => strcasecmp($registration->reg_code, $search) === 0,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function invitationRow(Invitation $invitation): array
    {
        $isRepresented = $invitation->rsvp_status === 'diwakilkan';
        $tier = $isRepresented && $invitation->rep_tier ? $invitation->rep_tier : $invitation->tier;
        $seat = 'Kursi: '.Invitation::tierLabel($tier);
        if ($invitation->protocol_order) {
            $seat .= " · urutan protokol {$invitation->protocol_order}";
        }

        return [
            'kind' => 'undangan',
            'id' => $invitation->id,
            'name' => $isRepresented && $invitation->rep_name ? $invitation->rep_name : $invitation->full_name,
            'representing' => $isRepresented ? "{$invitation->full_name} · {$invitation->job_title}" : null,
            'detail' => $isRepresented
                ? trim("{$invitation->rep_job_title} · {$invitation->organization}", ' ·')
                : trim("{$invitation->job_title} · {$invitation->organization}", ' ·'),
            'code' => null,
            'group' => 'Undangan · '.$invitation->categoryLabel(),
            'seat' => $seat,
            'companions' => (int) $invitation->companions_count,
            'checkedInAt' => $invitation->checked_in_at,
            'warning' => match (true) {
                ! $invitation->isApproved() => 'Belum diverifikasi panitia',
                $invitation->rsvp_status === 'tidak_hadir' => 'Menjawab tidak hadir',
                $invitation->attendance_mode === 'daring' => 'Terdaftar sebagai peserta daring',
                default => null,
            },
            'exact' => false,
        ];
    }

    /**
     * Yang diharapkan hadir = sudah disetujui dan hadir luring. Yang sudah check-in dihitung semua.
     *
     * @return array{expected: int, checked: int, groups: array<string, array{label: string, expected: int, checked: int}>}
     */
    private function stats(): array
    {
        $groups = [];
        foreach (self::GROUPS as $key => [$label]) {
            $groups[$key] = ['label' => $label, 'expected' => 0, 'checked' => 0];
        }

        $expectedRegistrations = Registration::query()->where('status', 'approved')->where('attendance_type', '!=', 'daring')
            ->selectRaw('type, COUNT(*) AS total')->groupBy('type')->pluck('total', 'type');
        $checkedRegistrations = Registration::query()->whereNotNull('checked_in_at')
            ->selectRaw('type, COUNT(*) AS total')->groupBy('type')->pluck('total', 'type');
        foreach (['investor', 'umum', 'media'] as $type) {
            $groups[$type]['expected'] = (int) ($expectedRegistrations[$type] ?? 0);
            $groups[$type]['checked'] = (int) ($checkedRegistrations[$type] ?? 0);
        }

        $groups['undangan']['expected'] = Invitation::query()->where('approval_status', 'disetujui')
            ->whereIn('rsvp_status', ['hadir', 'diwakilkan'])->where('attendance_mode', 'luring')->count();
        $groups['undangan']['checked'] = Invitation::query()->whereNotNull('checked_in_at')->count();

        return [
            'expected' => array_sum(array_column($groups, 'expected')),
            'checked' => array_sum(array_column($groups, 'checked')),
            'groups' => $groups,
        ];
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function recent(): Collection
    {
        $registrations = Registration::query()->whereNotNull('checked_in_at')->latest('checked_in_at')->limit(10)->get()
            ->map(fn (Registration $registration): array => $this->registrationRow($registration, ''));
        $invitations = Invitation::query()->whereNotNull('checked_in_at')->latest('checked_in_at')->limit(10)->get()
            ->map(fn (Invitation $invitation): array => $this->invitationRow($invitation));

        return $registrations->concat($invitations)->sortByDesc('checkedInAt')->take(10)->values();
    }

    private function find(string $kind, int $id): Registration|Invitation
    {
        abort_unless(in_array($kind, self::KINDS, true), 404);

        return $kind === 'pendaftar' ? Registration::findOrFail($id) : Invitation::findOrFail($id);
    }

    private function arrivingName(Registration|Invitation $person): string
    {
        if ($person instanceof Invitation && $person->rsvp_status === 'diwakilkan' && $person->rep_name) {
            return "{$person->rep_name} (wakil {$person->full_name})";
        }

        return $person->full_name;
    }

    private function respond(Request $request, string $status, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['status' => $status, 'message' => $message]);
        }

        return back()->with($status === 'already' ? 'warning' : 'success', $message);
    }

    private function unauthorized(Request $request): JsonResponse|RedirectResponse
    {
        return $request->expectsJson()
            ? response()->json(['message' => 'Sesi admin habis. Silakan login ulang.'], 401)
            : redirect()->route('admin.login');
    }
}
