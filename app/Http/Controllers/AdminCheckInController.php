<?php

namespace App\Http\Controllers;

use App\Http\Middleware\RestrictOperator;
use App\Models\ActivityLog;
use App\Models\Invitation;
use App\Models\Registration;
use App\Support\AttendanceSummary;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

/**
 * Meja registrasi hari H: cari peserta (pendaftar publik & tamu undangan) lalu catat kehadirannya.
 * Check-in tidak mengubah status verifikasi maupun jawaban RSVP; hanya mencatat jam datang.
 * Cadangan bila internet bermasalah: export Excel (cetak), versi offline (satu file HTML) dan impor hasilnya.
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
        'pendamping' => ['Pendamping VIP', 'area pendamping'],
        'investor' => ['Investor', 'blok tengah'],
        'umum' => ['Umum', 'blok belakang'],
        'media' => ['Media', 'area media'],
        'onsite' => ['Daftar di tempat', 'sesuai kategori'],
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
            ? ['is_checked_in' => true, 'checked_in_at' => now(), 'checked_in_by' => ActivityLog::actor()]
            : ['checked_in_at' => now(), 'checked_in_by' => ActivityLog::actor()])->save();
        ActivityLog::record('check_in', "Check-in {$name}", $person);

        return $this->respond($request, 'checked_in', "{$name} tercatat hadir pukul {$person->checked_in_at->format('H.i')}.");
    }

    public function undo(Request $request, string $kind, int $id): JsonResponse|RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return $this->unauthorized($request);
        }

        $person = $this->find($kind, $id);
        $person->forceFill($person instanceof Registration
            ? ['is_checked_in' => false, 'checked_in_at' => null, 'checked_in_by' => null]
            : ['checked_in_at' => null, 'checked_in_by' => null])->save();
        ActivityLog::record('undo_check_in', 'Batal check-in '.($person instanceof Registration ? $person->full_name : $person->attendeeLabel()), $person);

        return $this->respond($request, 'undone', "Check-in {$this->arrivingName($person)} dibatalkan.");
    }

    /**
     * Semua yang sudah check-in, dengan filter kelompok, pencarian, urutan, dan halaman.
     * Untuk dipantau panitia/pimpinan di layar tanpa membuka Excel.
     */
    public function attended(Request $request): View|RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $group = array_key_exists((string) $request->input('kelompok'), self::GROUPS) ? $request->input('kelompok') : null;
        $search = trim((string) $request->input('q', ''));
        $sort = $request->input('urut') === 'nama' ? 'nama' : 'jam';
        $needle = mb_strtolower($search);

        $rows = $this->allRows()
            ->filter(fn (array $row): bool => $row['checkedInAt'] !== null)
            ->filter(fn (array $row): bool => $group === null || $row['groupKey'] === $group)
            ->filter(fn (array $row): bool => $needle === '' || str_contains(mb_strtolower(implode(' ', [
                $row['name'], $row['relation'], $row['detail'], $row['code'], $row['email'],
            ])), $needle));
        $rows = $sort === 'nama'
            ? $rows->sortBy(fn (array $row): string => mb_strtolower($row['name']))
            : $rows->sortByDesc(fn (array $row): int => $row['checkedInAt']->getTimestamp());

        $perPage = 25;
        $page = max(1, (int) $request->input('page', 1));
        $attended = new LengthAwarePaginator(
            $rows->values()->forPage($page, $perPage)->values(),
            $rows->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()],
        );

        return view('admin.check-in-attended', [
            'attended' => $attended,
            'stats' => $this->stats(),
            'groups' => self::GROUPS,
            'group' => $group,
            'search' => $search,
            'sort' => $sort,
            'live' => AdminLiveUpdateController::checkInFingerprint(),
        ]);
    }

    /**
     * Daftar semua peserta untuk dicetak/diarsipkan: siapa saja yang sudah dan belum check-in.
     */
    public function export(): StreamedResponse|RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        // Akun operator meja hanya mendapat data umum: kolom Email (data kontak) dibuang. Nomor HP memang tidak pernah ikut diekspor.
        $limited = RestrictOperator::isOperator();
        $headers = ['No', 'Nama (yang datang)', 'Mewakili / Pendamping', 'Jabatan · Instansi', 'Kelompok', 'Kursi', 'Pendamping', 'Kode', 'Email', 'Keterangan', 'Jam Check-in', 'Paraf'];
        $emailColumn = array_search('Email', $headers, true);

        if ($limited) {
            array_splice($headers, $emailColumn, 1);
        }

        $lastColumn = Coordinate::stringFromColumnIndex(count($headers));
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Check-in');
        $sheet->fromArray($headers, null, 'A1');
        $sheet->getStyle("A1:{$lastColumn}1")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF16256F']],
        ]);

        foreach ($this->allRows()->values() as $index => $row) {
            $values = [
                $index + 1, $row['name'], $row['relation'], $row['detail'], $row['group'], $row['seat'],
                $row['extra'] ?? ($row['companions'] ?: ''), $row['code'], $row['email'], $row['warning'],
                $row['checkedInAt']?->format('Y-m-d H:i'), '',
            ];

            if ($limited) {
                array_splice($values, $emailColumn, 1);
            }

            $sheet->fromArray([$values], null, 'A'.($index + 2), true);
        }

        for ($column = 1; $column <= count($headers); $column++) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($column))->setAutoSize(true);
        }
        $sheet->freezePane('A2');
        $sheet->setAutoFilter("A1:{$lastColumn}1");

        ActivityLog::record('export', $limited ? 'Unduh daftar peserta tanpa data kontak' : 'Unduh daftar peserta lengkap');

        $fileName = ($limited ? 'Daftar_Peserta_ISO_2027_tanpa_kontak_' : 'Checkin_Indonesia_SEZ_Business_Forum_2026_').now()->format('Ymd_His').'.xlsx';

        return response()->streamDownload(function () use ($spreadsheet): void {
            (new Xlsx($spreadsheet))->save('php://output');
        }, $fileName, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }

    /**
     * Satu file HTML berisi daftar peserta yang bisa dibuka di browser tanpa internet.
     * Check-in dicatat di browser itu, lalu hasilnya diunduh (CSV) dan diimpor lewat {@see import()}.
     */
    public function offline(): Response|RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $generatedAt = now();
        $limited = RestrictOperator::isOperator();
        $people = $this->allRows()->map(fn (array $row): array => [
            'key' => "{$row['kind']}-{$row['id']}",
            'name' => $row['name'],
            'relation' => $row['relation'],
            'detail' => $row['detail'],
            'group' => $row['group'],
            'seat' => $row['seat'],
            'companions' => $row['companions'],
            'extra' => $row['extra'],
            'code' => $row['code'],
            // Operator meja hanya mendapat email yang disamarkan (bu***@example.com); pencarian per domain tetap jalan.
            'email' => $limited ? AttendanceSummary::maskEmail($row['email']) : $row['email'],
            'warning' => $row['warning'],
            'checkedInAt' => $row['checkedInAt']?->format('H.i'),
        ])->values();

        $html = view('admin.check-in-offline', [
            'people' => $people,
            'generatedAt' => $generatedAt,
            'storageKey' => 'isbf-checkin-'.$generatedAt->format('YmdHis').'-'.Str::lower(Str::random(6)),
        ])->render();

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="checkin-offline-'.$generatedAt->format('Ymd-Hi').'.html"',
        ]);
    }

    /**
     * Impor hasil check-in dari versi offline. Hanya menambah check-in: jam yang sudah tercatat
     * di server tidak diubah, kecuali jam dari file offline lebih awal.
     */
    public function import(Request $request): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'file' => ['required', 'file', 'max:2048', 'mimes:csv,txt'],
        ], [], ['file' => 'File hasil check-in offline']);

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        $added = $kept = $skipped = 0;
        $latestAllowed = now()->addHour();

        while (($raw = fgets($handle)) !== false) {
            // File yang sempat dibuka & disimpan ulang di Excel (setelan Indonesia) memakai titik koma
            $delimiter = str_contains($raw, ';') && ! str_contains($raw, ',') ? ';' : ',';
            [$kind, $id, , $time] = array_pad(array_map('trim', str_getcsv(trim($raw, "\xEF\xBB\xBF\r\n"), $delimiter, '"', '')), 4, '');
            if (! in_array($kind, self::KINDS, true) || ! ctype_digit($id)) {
                continue;
            }

            try {
                $checkedInAt = Carbon::parse($time)->setTimezone(config('app.timezone'));
            } catch (Throwable) {
                $skipped++;

                continue;
            }

            $person = $kind === 'pendaftar' ? Registration::find((int) $id) : Invitation::find((int) $id);
            if ($person === null || $checkedInAt->greaterThan($latestAllowed)) {
                $skipped++;

                continue;
            }

            if ($person->checked_in_at !== null && $person->checked_in_at->lessThanOrEqualTo($checkedInAt)) {
                $kept++;

                continue;
            }

            $person->forceFill($person instanceof Registration
                ? ['is_checked_in' => true, 'checked_in_at' => $checkedInAt, 'checked_in_by' => 'Impor offline']
                : ['checked_in_at' => $checkedInAt, 'checked_in_by' => 'Impor offline'])->save();
            $added++;
        }
        fclose($handle);

        $message = "Impor selesai: {$added} check-in ditambahkan, {$kept} sudah tercatat sebelumnya.";
        ActivityLog::record('import', $message);
        if ($skipped > 0) {
            $message .= " {$skipped} baris dilewati karena datanya tidak dikenali.";
        }

        return back()->with($skipped > 0 ? 'warning' : 'success', $message);
    }

    /**
     * Semua pendaftar publik & tamu undangan, urut nama, untuk export dan versi offline.
     *
     * @return Collection<int, array<string, mixed>>
     */
    private function allRows(): Collection
    {
        $registrations = Registration::query()->with('companionOf')->get()
            ->map(fn (Registration $registration): array => $this->registrationRow($registration, ''));
        $invitations = Invitation::query()->with('companion')->get()
            ->map(fn (Invitation $invitation): array => $this->invitationRow($invitation));

        return $registrations->concat($invitations)->sortBy(fn (array $row): string => mb_strtolower($row['name']))->values();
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
                    ->orWhere('phone', 'like', $like)
                    ->orWhereHas('companionOf', fn (Builder $host): Builder => $host->where('full_name', 'like', $like));
            })
            ->with('companionOf')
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
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('legacy_code', 'like', $like);
            })
            ->with('companion')
            ->limit(self::RESULT_LIMIT)
            ->get()
            ->map(fn (Invitation $invitation): array => $this->invitationRow($invitation, $search));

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
        $host = $registration->companionOf;
        $group = self::GROUPS[$host ? 'pendamping' : $registration->type] ?? self::GROUPS['umum'];
        if (! $host && $registration->isOnsite()) {
            $group[0] = $registration->typeLabel().' · daftar di tempat';
        }

        return [
            'kind' => 'pendaftar',
            'groupKey' => $host ? 'pendamping' : ($registration->isOnsite() ? 'onsite' : $registration->type),
            'id' => $registration->id,
            'name' => $registration->full_name,
            'relation' => $host ? "Pendamping {$host->attendeeLabel()}" : null,
            'detail' => trim("{$registration->job_title} · {$registration->organization}", ' ·'),
            'code' => $registration->reg_code,
            'email' => $registration->email,
            'group' => $group[0],
            'seat' => 'Kursi: '.$group[1],
            'companions' => 0,
            'extra' => null,
            'checkedInAt' => $registration->checked_in_at,
            'checkedInBy' => $registration->checked_in_by,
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
    private function invitationRow(Invitation $invitation, string $search = ''): array
    {
        $isRepresented = $invitation->rsvp_status === 'diwakilkan';
        $tier = $isRepresented && $invitation->rep_tier ? $invitation->rep_tier : $invitation->tier;
        $seat = 'Kursi: '.Invitation::tierLabel($tier);
        if ($invitation->protocol_order) {
            $seat .= " · urutan protokol {$invitation->protocol_order}";
        }

        return [
            'kind' => 'undangan',
            'groupKey' => 'undangan',
            'id' => $invitation->id,
            'name' => $isRepresented && $invitation->rep_name ? $invitation->rep_name : $invitation->full_name,
            'relation' => $isRepresented ? "Mewakili {$invitation->full_name} · {$invitation->job_title}" : null,
            'detail' => $isRepresented
                ? trim("{$invitation->rep_job_title} · {$invitation->organization}", ' ·')
                : trim("{$invitation->job_title} · {$invitation->organization}", ' ·'),
            // Tamu VIP pindahan dari peserta Umum masih memegang kode SEZ lama di emailnya.
            'code' => $invitation->legacy_code,
            'email' => $isRepresented && $invitation->rep_email ? $invitation->rep_email : ($invitation->email ?: $invitation->aide_email),
            'group' => 'Undangan · '.$invitation->categoryLabel(),
            'seat' => $seat,
            'companions' => (int) $invitation->companions_count,
            'extra' => $invitation->companion ? "Pendamping: {$invitation->companion->full_name}" : null,
            'checkedInAt' => $invitation->checked_in_at,
            'checkedInBy' => $invitation->checked_in_by,
            'warning' => match (true) {
                ! $invitation->isApproved() => 'Belum diverifikasi panitia',
                $invitation->rsvp_status === 'tidak_hadir' => 'Menjawab tidak hadir',
                $invitation->attendance_mode === 'daring' => 'Terdaftar sebagai peserta daring',
                default => null,
            },
            'exact' => $invitation->legacy_code !== null && strcasecmp($invitation->legacy_code, $search) === 0,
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

        $viaForms = fn (): Builder => Registration::query()->whereNull('companion_of_invitation_id')
            ->where(fn (Builder $query): Builder => $query->whereNull('source')->orWhere('source', '!=', Registration::SOURCE_ONSITE));
        $expectedRegistrations = $viaForms()->where('status', 'approved')->where('attendance_type', '!=', 'daring')
            ->selectRaw('type, COUNT(*) AS total')->groupBy('type')->pluck('total', 'type');
        $checkedRegistrations = $viaForms()->whereNotNull('checked_in_at')
            ->selectRaw('type, COUNT(*) AS total')->groupBy('type')->pluck('total', 'type');
        foreach (['investor', 'umum', 'media'] as $type) {
            $groups[$type]['expected'] = (int) ($expectedRegistrations[$type] ?? 0);
            $groups[$type]['checked'] = (int) ($checkedRegistrations[$type] ?? 0);
        }

        $companions = Registration::query()->whereNotNull('companion_of_invitation_id');
        $groups['pendamping']['expected'] = (clone $companions)->where('status', 'approved')->where('attendance_type', '!=', 'daring')->count();
        $groups['pendamping']['checked'] = (clone $companions)->whereNotNull('checked_in_at')->count();

        $invited = Invitation::query();
        $groups['undangan']['expected'] = (clone $invited)->where('approval_status', 'disetujui')
            ->whereIn('rsvp_status', ['hadir', 'diwakilkan'])->where('attendance_mode', 'luring')->count();
        $groups['undangan']['checked'] = (clone $invited)->whereNotNull('checked_in_at')->count();

        $onsite = Registration::query()->where('source', Registration::SOURCE_ONSITE);
        $groups['onsite']['expected'] = (clone $onsite)->count();
        $groups['onsite']['checked'] = (clone $onsite)->whereNotNull('checked_in_at')->count();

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
        $registrations = Registration::query()->with('companionOf')->whereNotNull('checked_in_at')->latest('checked_in_at')->limit(10)->get()
            ->map(fn (Registration $registration): array => $this->registrationRow($registration, ''));
        $invitations = Invitation::query()->with('companion')->whereNotNull('checked_in_at')->latest('checked_in_at')->limit(10)->get()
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
