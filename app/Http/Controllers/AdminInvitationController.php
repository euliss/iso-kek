<?php

namespace App\Http\Controllers;

use App\Mail\RepresentativeCurated;
use App\Models\Invitation;
use App\Models\Registration;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * CMS undangan khusus: import Excel, tambah manual, salin link, kurasi perwakilan, rekap kursi, export.
 */
class AdminInvitationController extends Controller
{
    /**
     * Header kolom template Excel -> kolom database.
     *
     * @var array<string, string>
     */
    private const IMPORT_COLUMNS = [
        'no' => 'no',
        'kategori' => 'category',
        'tingkat' => 'tier',
        'nama lengkap' => 'full_name',
        'jabatan' => 'job_title',
        'instansi' => 'organization',
        'email' => 'email',
        'no hp' => 'phone',
        'bahasa email' => 'email_lang',
        'nama ajudan/protokol' => 'aide_name',
        'hp ajudan/protokol' => 'aide_phone',
        'email ajudan/protokol' => 'aide_email',
        'urutan protokol' => 'protocol_order',
        'catatan panitia' => 'committee_notes',
    ];

    public function index(Request $request): View|RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $invitations = $this->filteredQuery($request)
            ->orderByRaw("CASE tier WHEN 'vvip' THEN 0 WHEN 'vip' THEN 1 ELSE 2 END")
            ->orderByRaw('protocol_order IS NULL, protocol_order')
            ->orderBy('full_name')
            ->paginate(30)
            ->withQueryString();

        return view('admin.invitations', [
            'invitations' => $invitations,
            'metrics' => $this->metrics(),
            'seats' => $this->seatRecap(),
            'categories' => config('forum.invitation_categories'),
            'tiers' => config('forum.invitation_tiers'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $row = $this->normalizeRow($request->only(array_values(self::IMPORT_COLUMNS)));
        $validator = Validator::make($row, $this->rowRules($row));

        if ($validator->fails()) {
            return back()->withErrors($validator, 'manual')->withInput();
        }

        if ($this->isDuplicate($row)) {
            return back()->withErrors(['email' => 'Undangan dengan email/kontak ini sudah ada.'], 'manual')->withInput();
        }

        $invitation = Invitation::create($validator->validated());

        return redirect()->route('admin.invitations.index')
            ->with('success', "Undangan {$invitation->full_name} ditambahkan. Link undangan siap disalin.");
    }

    public function import(Request $request): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $request->validate(['file' => ['required', 'file', 'extensions:xlsx', 'max:5120']], [], ['file' => 'File Excel']);

        try {
            $sheet = IOFactory::load($request->file('file')->getRealPath());
            $worksheet = $sheet->getSheetByName('Undangan') ?? $sheet->getActiveSheet();
            $rows = $worksheet->toArray(null, true, false, false);
        } catch (\Throwable $e) {
            return back()->withErrors(['file' => 'File tidak bisa dibaca: '.$e->getMessage()]);
        }

        $header = array_map(fn ($cell): string => strtolower(trim(str_replace('*', '', (string) $cell))), array_shift($rows) ?? []);
        $columnMap = [];
        foreach ($header as $index => $name) {
            if (isset(self::IMPORT_COLUMNS[$name])) {
                $columnMap[$index] = self::IMPORT_COLUMNS[$name];
            }
        }

        if (! in_array('full_name', $columnMap, true) || ! in_array('category', $columnMap, true)) {
            return back()->withErrors(['file' => 'Kolom "Kategori" dan "Nama Lengkap" tidak ditemukan. Pakai template resmi dan jangan ubah baris judul.']);
        }

        $report = ['created' => 0, 'duplicates' => [], 'errors' => []];
        $seenKeys = [];

        foreach ($rows as $offset => $cells) {
            $excelRow = $offset + 2;
            $raw = [];
            foreach ($columnMap as $index => $field) {
                $raw[$field] = $cells[$index] ?? null;
            }

            if (strtoupper(trim((string) ($raw['no'] ?? ''))) === 'CONTOH' || blank($raw['full_name'] ?? null)) {
                continue;
            }

            $row = $this->normalizeRow($raw);
            $validator = Validator::make($row, $this->rowRules($row));

            if ($validator->fails()) {
                $report['errors'][] = ['row' => $excelRow, 'name' => $row['full_name'], 'messages' => $validator->errors()->all()];

                continue;
            }

            $key = $this->duplicateKey($row);
            if (isset($seenKeys[$key]) || $this->isDuplicate($row)) {
                $report['duplicates'][] = ['row' => $excelRow, 'name' => $row['full_name']];

                continue;
            }

            $seenKeys[$key] = true;
            Invitation::create($validator->validated());
            $report['created']++;
        }

        Log::info("Invitation import: {$report['created']} created, ".count($report['duplicates']).' duplicates, '.count($report['errors']).' errors.');

        return redirect()->route('admin.invitations.index')->with('import_report', $report);
    }

    public function curate(Request $request, Invitation $invitation): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        if ($invitation->rsvp_status !== 'diwakilkan') {
            return back()->withErrors(['curation' => 'Hanya undangan yang diwakilkan yang bisa dikurasi.']);
        }

        $validated = $request->validate([
            'rep_tier' => ['required', Rule::in(array_keys(config('forum.invitation_tiers')))],
        ], [], ['rep_tier' => 'Kategori perwakilan']);

        $invitation->update([
            'curation_status' => 'terkurasi',
            'rep_tier' => $validated['rep_tier'],
            'curated_at' => now(),
        ]);

        $recipients = array_values(array_unique(array_filter([$invitation->rep_email, $invitation->aide_email])));
        foreach ($recipients as $recipient) {
            Mail::to($recipient)->queue(new RepresentativeCurated($invitation));
        }

        return back()->with('success', "Perwakilan {$invitation->rep_name} dikurasi sebagai ".Invitation::tierLabel($validated['rep_tier']).'. Email kedua masuk antrean.');
    }

    public function destroy(Invitation $invitation): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $name = $invitation->full_name;
        $invitation->delete();

        return back()->with('success', "Undangan {$name} dihapus.");
    }

    public function export(Request $request): StreamedResponse|RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $items = $this->filteredQuery($request)->orderBy('tier')->orderByRaw('protocol_order IS NULL, protocol_order')->get();

        $headers = ['No', 'Kategori', 'Tingkat', 'Urutan Protokol', 'Nama', 'Jabatan', 'Instansi', 'Email', 'No HP', 'Status',
            'Hadir Daring/Luring', 'Pendamping', 'Kebutuhan Khusus', 'Penandatangan MoU', 'Nama Wakil', 'Jabatan Wakil', 'Peran Wakil',
            'Email Wakil', 'HP Wakil', 'Kategori Wakil', 'Ajudan/Protokol', 'HP Ajudan', 'Email Ajudan', 'Alasan Tidak Hadir',
            'Minta Materi', 'Dijawab', 'Link Undangan', 'Catatan Panitia'];

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Undangan');
        $sheet->fromArray($headers, null, 'A1');
        $lastColumn = $sheet->getHighestColumn();
        $sheet->getStyle("A1:{$lastColumn}1")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF0B1E4F']],
        ]);

        foreach ($items->values() as $index => $item) {
            $needs = collect($item->special_needs ?? [])->map(fn (string $key): string => config("forum.special_needs.{$key}.0", $key));
            if ($item->special_needs_note) {
                $needs->push($item->special_needs_note);
            }

            $sheet->fromArray([[
                $index + 1, $item->categoryLabel(), Invitation::tierLabel($item->tier), $item->protocol_order, $item->full_name,
                $item->job_title, $item->organization, $item->email, $item->phone, $item->statusLabel(),
                in_array($item->rsvp_status, ['hadir', 'diwakilkan'], true) ? ucfirst($item->attendance_mode) : '',
                $item->companions_count, $needs->implode(', '),
                trim(($item->signatory_name ?? '').($item->signatory_job_title ? " ({$item->signatory_job_title})" : '')),
                $item->rep_name, $item->rep_job_title, $item->rep_role, $item->rep_email, $item->rep_phone,
                $item->rep_tier ? Invitation::tierLabel($item->rep_tier) : '',
                $item->aide_name, $item->aide_phone, $item->aide_email, $item->decline_reason,
                $item->wants_materials ? 'YA' : '', $item->responded_at?->format('Y-m-d H:i'), $item->rsvpLink(), $item->committee_notes,
            ]], null, 'A'.($index + 2), true);
        }

        for ($column = 1; $column <= count($headers); $column++) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($column))->setAutoSize(true);
        }

        $fileName = 'Undangan_Indonesia_SEZ_Outlook_2026_'.now()->format('Ymd_His').'.xlsx';

        return response()->streamDownload(function () use ($spreadsheet): void {
            (new Xlsx($spreadsheet))->save('php://output');
        }, $fileName, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }

    private function filteredQuery(Request $request): Builder
    {
        $query = Invitation::query();

        if ($search = $request->input('search')) {
            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('full_name', 'like', "%{$search}%")
                    ->orWhere('organization', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('rep_name', 'like', "%{$search}%");
            });
        }

        if (($category = $request->input('category')) && $category !== 'all') {
            $query->where('category', $category);
        }

        match ($request->input('status')) {
            'belum_menjawab', 'hadir', 'tidak_hadir' => $query->where('rsvp_status', $request->input('status')),
            'menunggu' => $query->where('rsvp_status', 'diwakilkan')->where('curation_status', 'menunggu'),
            'terkurasi' => $query->where('rsvp_status', 'diwakilkan')->where('curation_status', 'terkurasi'),
            default => null,
        };

        return $query;
    }

    /**
     * @return array<string, int>
     */
    private function metrics(): array
    {
        return [
            'total' => Invitation::count(),
            'belum_menjawab' => Invitation::where('rsvp_status', 'belum_menjawab')->count(),
            'hadir' => Invitation::where('rsvp_status', 'hadir')->count(),
            'menunggu' => Invitation::where('rsvp_status', 'diwakilkan')->where('curation_status', 'menunggu')->count(),
            'terkurasi' => Invitation::where('rsvp_status', 'diwakilkan')->where('curation_status', 'terkurasi')->count(),
            'tidak_hadir' => Invitation::where('rsvp_status', 'tidak_hadir')->count(),
        ];
    }

    /**
     * Rekap kursi luring per blok: undangan hadir & wakil terkurasi (menurut tingkatnya), pendamping terpisah,
     * ditambah pendaftar publik yang hadir luring.
     *
     * @return array<string, array{people: int, companions: int}>
     */
    private function seatRecap(): array
    {
        $recap = [];
        foreach (array_keys(config('forum.invitation_tiers')) as $tier) {
            $attending = Invitation::where('attendance_mode', 'luring')
                ->where(function (Builder $builder) use ($tier): void {
                    $builder->where(fn (Builder $q) => $q->where('rsvp_status', 'hadir')->where('tier', $tier))
                        ->orWhere(fn (Builder $q) => $q->where('rsvp_status', 'diwakilkan')->where('curation_status', 'terkurasi')->where('rep_tier', $tier));
                });

            $recap[$tier] = [
                'people' => (clone $attending)->count(),
                'companions' => (int) (clone $attending)->sum('companions_count'),
            ];
        }

        foreach (Registration::PUBLIC_TYPES as $type) {
            $recap[$type] = [
                'people' => Registration::where('type', $type)->where('attendance_type', 'luring')->count(),
                'companions' => 0,
            ];
        }

        return $recap;
    }

    /**
     * @param  array<string, mixed>  $raw
     * @return array<string, mixed>
     */
    private function normalizeRow(array $raw): array
    {
        $text = fn (string $field): ?string => filled($raw[$field] ?? null) ? trim((string) $raw[$field]) : null;

        $categoryInput = strtolower((string) $text('category'));
        $category = null;
        foreach (config('forum.invitation_categories') as $key => $definition) {
            if ($categoryInput === $key || $categoryInput === strtolower($definition['label'][0])) {
                $category = $key;
            }
        }

        $tierInput = strtolower((string) $text('tier'));
        $tier = null;
        foreach (config('forum.invitation_tiers') as $key => $labels) {
            if ($tierInput === $key || $tierInput === strtolower($labels[0])) {
                $tier = $key;
            }
        }

        return [
            'category' => $category ?? ($categoryInput ?: null),
            'tier' => $tier ?? ($tierInput ?: config("forum.invitation_categories.{$category}.tier")),
            'full_name' => $text('full_name'),
            'job_title' => $text('job_title'),
            'organization' => $text('organization'),
            'email' => $text('email') ? strtolower($text('email')) : null,
            'phone' => $text('phone'),
            'email_lang' => in_array(strtolower((string) $text('email_lang')), ['id', 'en'], true) ? strtolower($text('email_lang')) : 'id',
            'aide_name' => $text('aide_name'),
            'aide_phone' => $text('aide_phone'),
            'aide_email' => $text('aide_email') ? strtolower($text('aide_email')) : null,
            'protocol_order' => is_numeric($raw['protocol_order'] ?? null) ? (int) $raw['protocol_order'] : null,
            'committee_notes' => $text('committee_notes'),
        ];
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, array<int, mixed>>
     */
    private function rowRules(array $row): array
    {
        $isShortForm = config("forum.invitation_categories.{$row['category']}.form") === 'ringkas';

        return [
            'category' => ['required', Rule::in(array_keys(config('forum.invitation_categories')))],
            'tier' => ['required', Rule::in(array_keys(config('forum.invitation_tiers')))],
            'full_name' => ['required', 'string', 'max:150'],
            'job_title' => ['required', 'string', 'max:150'],
            'organization' => ['required', 'string', 'max:200'],
            'email' => [$isShortForm ? 'nullable' : 'required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email_lang' => ['required', Rule::in(['id', 'en'])],
            'aide_name' => [$isShortForm ? 'required' : 'nullable', 'string', 'max:150'],
            'aide_phone' => [$isShortForm ? 'required' : 'nullable', 'string', 'max:30'],
            'aide_email' => [$isShortForm ? 'required' : 'nullable', 'email', 'max:150'],
            'protocol_order' => ['nullable', 'integer', 'min:1'],
            'committee_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Kunci duplikat: email undangan; untuk form ringkas tanpa email, email ajudan + nama.
     *
     * @param  array<string, mixed>  $row
     */
    private function duplicateKey(array $row): string
    {
        return $row['email'] ?: ($row['aide_email'].'|'.strtolower((string) $row['full_name']));
    }

    /**
     * @param  array<string, mixed>  $row
     */
    private function isDuplicate(array $row): bool
    {
        if ($row['email']) {
            return Invitation::where('email', $row['email'])->exists();
        }

        return Invitation::where('aide_email', $row['aide_email'])
            ->whereRaw('LOWER(full_name) = ?', [strtolower((string) $row['full_name'])])
            ->exists();
    }
}
