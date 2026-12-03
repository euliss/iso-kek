<?php

namespace App\Http\Controllers;

use App\Jobs\SendBlastDelivery;
use App\Mail\BlastMessage;
use App\Models\BlastCampaign;
use App\Models\BlastContact;
use App\Models\BlastDelivery;
use App\Models\Invitation;
use App\Models\Registration;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Blasting email per kategori & status, atau ke kontak hasil impor Excel:
 * pratinjau, kirim uji, konfirmasi, log per penerima, kirim ulang yang gagal, lampiran file.
 */
class AdminBlastController extends Controller
{
    /**
     * Lampiran yang sudah di-upload tapi belum dikirim disimpan di sesi, supaya tidak perlu dipilih ulang
     * setelah "Kirim uji" atau saat ada isian yang salah.
     */
    private const ATTACHMENT_SESSION_KEY = 'blast_attachments';

    /**
     * Status undangan yang bisa difilter.
     *
     * @var array<string, string>
     */
    /**
     * Filter undangan mengikuti alur sekarang: link bersama → jawaban → verifikasi panitia → luring/daring.
     *
     * @var array<string, array<string, string>>
     */
    public const INVITATION_FILTERS = [
        'links' => ['vip' => '/und-vip (VVIP & VIP)', 'tamu' => '/und-tamu'],
        'approvals' => ['menunggu' => 'Menunggu verifikasi', 'disetujui' => 'Disetujui'],
        'answers' => ['hadir' => 'Hadir', 'diwakilkan' => 'Diwakilkan', 'tidak_hadir' => 'Tidak hadir'],
        'modes' => ['luring' => 'Luring', 'daring' => 'Daring'],
    ];

    /**
     * @var array<string, array<string, string>>
     */
    public const REGISTRATION_FILTERS = [
        'public_types' => ['investor' => 'Investor', 'media' => 'Media', 'umum' => 'Umum'],
        'public_statuses' => ['under_review' => 'Menunggu verifikasi', 'approved' => 'Disetujui'],
        'public_modes' => ['luring' => 'Luring', 'daring' => 'Daring'],
    ];

    public function index(Request $request): View|RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        // Peserta yang dicentang di tab Pendaftar Publik (?ids=1,2,3), atau dari isian sebelumnya
        $selectedIds = collect(old('registration_ids', explode(',', (string) $request->query('ids', ''))))
            ->map(fn ($id): int => (int) $id)->filter()->unique()->take(BlastCampaign::MAX_RECIPIENTS)->values();

        $campaigns = BlastCampaign::latest()->paginate(15);

        return view('admin.blasts', [
            'campaigns' => $campaigns,
            'categories' => config('forum.invitation_categories'),
            'invitationFilters' => self::INVITATION_FILTERS,
            'registrationFilters' => self::REGISTRATION_FILTERS,
            'filterCounts' => $this->filterCounts(),
            'selectedRegistrations' => $selectedIds->isEmpty()
                ? collect()
                : Registration::query()->whereIn('id', $selectedIds)->orderBy('full_name')->get(['id', 'full_name', 'email']),
            'stagedAttachments' => session(self::ATTACHMENT_SESSION_KEY, []),
            'appUrlProblem' => self::appUrlProblem(),
            'contactLists' => BlastContact::query()
                ->selectRaw("list_name, COUNT(*) as total, SUM(CASE WHEN link = 'vip' THEN 1 ELSE 0 END) as vip, SUM(CASE WHEN link = 'tamu' THEN 1 ELSE 0 END) as tamu, SUM(CASE WHEN lang = 'en' THEN 1 ELSE 0 END) as english, MAX(updated_at) as last_import")
                ->groupBy('list_name')
                ->orderByDesc('last_import')
                ->get(),
        ]);
    }

    /**
     * Jumlah & daftar penerima + contoh email untuk penerima pertama, sebelum mengirim.
     */
    public function preview(Request $request): JsonResponse
    {
        if (! session('admin_authenticated')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $request->validate($this->audienceRules() + [
            'subject' => ['nullable', 'string', 'max:200'],
            'body' => ['nullable', 'string', 'max:10000'],
            'subject_en' => ['nullable', 'string', 'max:200'],
            'body_en' => ['nullable', 'string', 'max:10000'],
        ]);

        $recipients = $this->resolveRecipients($validated);
        $first = $recipients->first();

        $warnings = [];
        $usesLink = str_contains((string) ($validated['body'] ?? ''), '{link}');
        if ($validated['source'] === 'registrations' && $usesLink) {
            $warnings[] = '{link} hanya berisi link undangan untuk sumber "Undangan khusus" dan "Kontak impor Excel". Untuk pendaftar publik, {link} akan kosong.';
        }
        if ($validated['source'] === 'contacts' && $usesLink) {
            $withoutLink = $recipients->filter(fn (BlastContact $contact): bool => $contact->rsvpLink() === '')->count();
            if ($withoutLink > 0) {
                $warnings[] = "{$withoutLink} kontak tidak punya kolom Link (vip/tamu), jadi {link} untuk mereka kosong.";
            }
        }
        if ($problem = self::appUrlProblem()) {
            $warnings[] = $problem;
        }

        $englishCount = $recipients->filter(fn ($recipient): bool => BlastDelivery::languageFor($recipient) === 'en')->count();
        $hasEnglish = filled($validated['subject_en'] ?? null) && filled($validated['body_en'] ?? null);
        if ($englishCount > 0 && ! $hasEnglish) {
            $warnings[] = "{$englishCount} penerima memilih Bahasa Inggris, tapi versi English belum diisi lengkap (subjek & isi). Mereka akan menerima versi Indonesia.";
        }

        if ($recipients->count() > BlastCampaign::MAX_RECIPIENTS) {
            $warnings[] = 'Lebih dari '.BlastCampaign::MAX_RECIPIENTS.' penerima. Persempit filter (batas harian Gmail ±2.000 email).';
        }

        return response()->json([
            'count' => $recipients->count(),
            'audience' => $this->audienceLabel($validated),
            'recipients' => $recipients->take(100)->map(function (Registration|Invitation|BlastContact $recipient): array {
                $address = BlastDelivery::addressFor($recipient);

                return ['name' => $address['name'], 'email' => $address['email'], 'cc' => $address['cc']];
            })->values(),
            'warnings' => $warnings,
            'languages' => ['id' => $recipients->count() - $englishCount, 'en' => $englishCount],
            'previews' => $first ? $this->previewVersions($first, $validated) : [],
        ]);
    }

    public function send(Request $request): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $attachments = $this->stageAttachments($request);

        $validated = $request->validate($this->audienceRules() + [
            'subject' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:10000'],
            'subject_en' => ['nullable', 'required_with:body_en', 'string', 'max:200'],
            'body_en' => ['nullable', 'required_with:subject_en', 'string', 'max:10000'],
            'test' => ['nullable', 'boolean'],
            'confirm_count' => ['nullable', 'integer'],
        ], [], ['subject' => 'Subjek', 'body' => 'Isi pesan', 'subject_en' => 'Subjek (English)', 'body_en' => 'Isi pesan (English)']);

        $recipients = $this->resolveRecipients($validated);

        if ($recipients->isEmpty()) {
            return back()->withInput()->withErrors(['source' => 'Tidak ada penerima yang cocok dengan filter ini.']);
        }

        if ($request->boolean('test')) {
            $committee = config('mail.from.address');

            $values = BlastDelivery::placeholderValues($recipients->first());
            $hasEnglish = filled($validated['body_en'] ?? null);

            try {
                Mail::to($committee)->send(new BlastMessage($validated['subject'], $validated['body'], $values, $attachments));
                if ($hasEnglish) {
                    Mail::to($committee)->send(new BlastMessage((string) $validated['subject_en'], (string) $validated['body_en'], $values, $attachments, 'en'));
                }
            } catch (\Throwable $e) {
                Log::error('Blast test email failed: '.$e->getMessage());

                return back()->withInput()->withErrors(['test' => 'Email uji gagal dikirim: '.$e->getMessage()]);
            }

            $versions = $hasEnglish ? '2 email uji (Indonesia & English)' : 'Email uji';

            return back()->withInput()->with('success', "{$versions} terkirim ke {$committee}, memakai data {$recipients->first()->full_name}.");
        }

        if ($recipients->count() > BlastCampaign::MAX_RECIPIENTS) {
            return back()->withInput()->withErrors(['source' => 'Maksimal '.BlastCampaign::MAX_RECIPIENTS.' penerima sekali kirim. Persempit filter.']);
        }

        // Penerima berubah sejak pratinjau (mis. ada pendaftar baru): minta konfirmasi ulang
        if ((int) ($validated['confirm_count'] ?? -1) !== $recipients->count()) {
            return back()->withInput()->withErrors(['source' => "Jumlah penerima berubah menjadi {$recipients->count()}. Lihat pratinjau lagi, lalu kirim."]);
        }

        $campaign = BlastCampaign::launch($validated['subject'], $validated['body'], $this->audienceLabel($validated), $recipients, $attachments, $validated['subject_en'] ?? null, $validated['body_en'] ?? null);
        $request->session()->forget(self::ATTACHMENT_SESSION_KEY);
        Log::info("Blast campaign {$campaign->id} queued: {$campaign->total} recipients, ".count($attachments).' attachment(s).');

        return redirect()->route('admin.blasts.show', $campaign)
            ->with('success', "{$campaign->total} email masuk antrean. Halaman ini menampilkan status setiap penerima.");
    }

    public function show(BlastCampaign $campaign): View|RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        return view('admin.blast-show', [
            'campaign' => $campaign,
            'counts' => $campaign->statusCounts(),
            'deliveries' => $campaign->deliveries()->orderByRaw("CASE status WHEN 'failed' THEN 0 WHEN 'queued' THEN 1 ELSE 2 END")->orderBy('id')->paginate(50),
        ]);
    }

    public function retryFailed(BlastCampaign $campaign): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $failed = $campaign->deliveries()->where('status', 'failed')->get();

        foreach ($failed->values() as $index => $delivery) {
            $delivery->update(['status' => 'queued', 'error' => null]);
            SendBlastDelivery::dispatch($delivery)->delay(now()->addSeconds($index * BlastCampaign::SECONDS_BETWEEN_EMAILS));
        }

        return back()->with('success', "{$failed->count()} email yang gagal dikirim ulang.");
    }

    /**
     * Contoh email untuk penerima pertama: versi Indonesia, dan versi English bila diisi.
     *
     * @param  array<string, mixed>  $validated
     * @return array<int, array{label: string, subject: string, html: string}>
     */
    private function previewVersions(Registration|Invitation|BlastContact $recipient, array $validated): array
    {
        $values = BlastDelivery::placeholderValues($recipient);
        $versions = [];

        foreach (['id' => ['subject', 'body', 'Bahasa Indonesia'], 'en' => ['subject_en', 'body_en', 'English']] as $lang => [$subjectField, $bodyField, $label]) {
            if (blank($validated[$bodyField] ?? null)) {
                continue;
            }

            $subject = (string) ($validated[$subjectField] ?? '');
            $versions[] = [
                'label' => $label,
                'subject' => BlastMessage::personalize($subject, $values),
                'html' => (new BlastMessage($subject, (string) $validated[$bodyField], $values, [], $lang))->render(),
            ];
        }

        return $versions;
    }

    /**
     * Link di email yang dikirim worker (antrean) dibentuk dari APP_URL. Kalau APP_URL salah tulis,
     * {link} berubah menjadi alamat rusak seperti http://localhost/https//iso.kek.go.id/und-vip.
     */
    public static function appUrlProblem(): ?string
    {
        $url = (string) config('app.url');
        $host = (string) parse_url($url, PHP_URL_HOST);

        if (! filter_var($url, FILTER_VALIDATE_URL) || ! preg_match('~^https?://~', $url) || in_array($host, ['localhost', '127.0.0.1'], true)) {
            return app()->isProduction()
                ? "APP_URL di file .env server tidak valid (\"{$url}\"). Link di email blasting akan rusak. Minta teknisi mengisinya dengan https://iso.kek.go.id lalu restart worker."
                : null;
        }

        return null;
    }

    /**
     * Simpan lampiran baru ke disk local, buang yang dicentang "hapus", lalu catat daftarnya di sesi.
     *
     * @return array<int, array{path: string, name: string, size: int, mime: string}>
     */
    private function stageAttachments(Request $request): array
    {
        $request->validate([
            'attachments' => ['nullable', 'array', 'max:'.BlastCampaign::MAX_ATTACHMENTS],
            'attachments.*' => ['file', 'max:'.BlastCampaign::MAX_ATTACHMENT_KB, 'extensions:'.implode(',', BlastCampaign::ATTACHMENT_EXTENSIONS)],
            'remove_attachments' => ['nullable', 'array'],
            'remove_attachments.*' => ['string'],
        ], [], ['attachments' => 'Lampiran', 'attachments.*' => 'Lampiran']);

        $removed = $request->input('remove_attachments', []);
        [$dropped, $staged] = collect($request->session()->get(self::ATTACHMENT_SESSION_KEY, []))
            ->partition(fn (array $file): bool => in_array($file['path'], $removed, true));
        $staged = $staged->values();

        $uploads = $request->file('attachments', []);
        $totalKb = ($staged->sum('size') + collect($uploads)->sum(fn ($file) => $file->getSize())) / 1024;

        if ($staged->count() + count($uploads) > BlastCampaign::MAX_ATTACHMENTS || $totalKb > BlastCampaign::MAX_ATTACHMENTS_TOTAL_KB) {
            $request->session()->put(self::ATTACHMENT_SESSION_KEY, $staged->all());

            throw ValidationException::withMessages([
                'attachments' => 'Maksimal '.BlastCampaign::MAX_ATTACHMENTS.' lampiran dengan total '.(BlastCampaign::MAX_ATTACHMENTS_TOTAL_KB / 1024).' MB. Untuk file besar, kirim link Google Drive di isi pesan.',
            ]);
        }

        foreach ($uploads as $file) {
            $name = Str::limit(preg_replace('/[^\pL\pN ._()-]+/u', '_', $file->getClientOriginalName()) ?: 'lampiran', 150, '');
            $path = $file->storeAs('blast-attachments/'.Str::uuid(), $name, 'local');

            $staged->push([
                'path' => $path,
                'name' => $name,
                'size' => (int) $file->getSize(),
                'mime' => (string) ($file->getMimeType() ?: 'application/octet-stream'),
            ]);
        }

        // Hanya file milik sesi ini yang boleh dihapus, bukan path sembarang dari form
        foreach ($dropped as $file) {
            Storage::disk('local')->delete($file['path']);
        }

        $request->session()->put(self::ATTACHMENT_SESSION_KEY, $staged->all());

        return $staged->all();
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function audienceRules(): array
    {
        return [
            'source' => ['required', Rule::in(['registrations', 'invitations', 'contacts'])],
            'contact_lists' => ['nullable', 'array'],
            'contact_lists.*' => ['string', 'max:100'],
            'registration_ids' => ['nullable', 'array', 'max:'.BlastCampaign::MAX_RECIPIENTS],
            'registration_ids.*' => ['integer'],
            'categories' => ['nullable', 'array'],
            'categories.*' => [Rule::in(array_keys(config('forum.invitation_categories')))],
        ] + collect(self::INVITATION_FILTERS + self::REGISTRATION_FILTERS)
            ->flatMap(fn (array $options, string $field): array => [
                $field => ['nullable', 'array'],
                "{$field}.*" => [Rule::in(array_keys($options))],
            ])->all();
    }

    /**
     * Filter kosong = semua.
     *
     * @param  array<string, mixed>  $filters
     * @return Collection<int, Registration|Invitation|BlastContact>
     */
    private function resolveRecipients(array $filters): Collection
    {
        if ($filters['source'] === 'contacts') {
            return BlastContact::query()
                ->when(! empty($filters['contact_lists']), fn (Builder $query) => $query->whereIn('list_name', $filters['contact_lists']))
                ->orderBy('id')
                ->get()
                // Satu email cukup sekali walau tercatat di beberapa daftar
                ->unique(fn (BlastContact $contact): string => strtolower($contact->email))
                ->values();
        }

        if ($filters['source'] === 'registrations') {
            return Registration::query()
                ->whereNotNull('email')->where('email', '!=', '')
                ->when(! empty($filters['registration_ids']), fn (Builder $query) => $query->whereIn('id', $filters['registration_ids']))
                ->when(empty($filters['registration_ids']) && ! empty($filters['public_types']), fn (Builder $query) => $query->whereIn('type', $filters['public_types']))
                ->when(empty($filters['registration_ids']) && ! empty($filters['public_statuses']), fn (Builder $query) => $query->whereIn('status', $filters['public_statuses']))
                ->when(empty($filters['registration_ids']) && ! empty($filters['public_modes']), fn (Builder $query) => $query->whereIn('attendance_type', $filters['public_modes']))
                ->orderBy('id')
                ->get();
        }

        return Invitation::query()
            ->when(! empty($filters['categories']), fn (Builder $query) => $query->whereIn('category', $filters['categories']))
            ->when(! empty($filters['links']), fn (Builder $query) => $query->whereIn('entry_link', $filters['links']))
            ->when(! empty($filters['approvals']), fn (Builder $query) => $query->whereIn('approval_status', $filters['approvals']))
            ->when(! empty($filters['answers']), fn (Builder $query) => $query->whereIn('rsvp_status', $filters['answers']))
            ->when(! empty($filters['modes']), fn (Builder $query) => $query->whereIn('attendance_mode', $filters['modes'])->where('rsvp_status', '!=', 'tidak_hadir'))
            ->orderBy('id')
            ->get()
            ->filter(fn (Invitation $invitation): bool => filled(BlastDelivery::addressFor($invitation)['email']))
            ->values();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function audienceLabel(array $filters): string
    {
        if ($filters['source'] === 'contacts') {
            $lists = empty($filters['contact_lists']) ? 'semua daftar' : implode(', ', $filters['contact_lists']);

            return Str::limit("Kontak impor Excel: {$lists}", 250);
        }

        if ($filters['source'] === 'registrations') {
            if (! empty($filters['registration_ids'])) {
                return 'Pilihan manual: '.count($filters['registration_ids']).' pendaftar publik';
            }

            return Str::limit('Pendaftar publik: '.$this->describeFilters($filters, self::REGISTRATION_FILTERS), 250);
        }

        $parts = $this->describeFilters($filters, self::INVITATION_FILTERS);
        if (! empty($filters['categories'])) {
            $parts .= ' · '.implode(', ', array_map(fn (string $key): string => config("forum.invitation_categories.{$key}.label.0"), $filters['categories']));
        }

        return Str::limit('Undangan: '.$parts, 250);
    }

    /**
     * Ringkasan filter yang dicentang, mis. "Disetujui · Daring"; kosong semua = "semua".
     *
     * @param  array<string, mixed>  $filters
     * @param  array<string, array<string, string>>  $definitions
     */
    private function describeFilters(array $filters, array $definitions): string
    {
        $parts = collect($definitions)
            ->filter(fn (array $options, string $field): bool => ! empty($filters[$field]))
            ->map(fn (array $options, string $field): string => implode(', ', array_map(fn (string $key): string => $options[$key], $filters[$field])))
            ->values();

        return $parts->isEmpty() ? 'semua' : $parts->implode(' · ');
    }

    /**
     * Jumlah data per pilihan filter, ditampilkan di samping kotak centang.
     *
     * @return array<string, array<string, int>>
     */
    private function filterCounts(): array
    {
        $countBy = fn ($query, string $column): array => $query->selectRaw("{$column} as filter_value, COUNT(*) as total")
            ->groupBy($column)->pluck('total', 'filter_value')->map(fn ($total): int => (int) $total)->all();

        return [
            'links' => $countBy(Invitation::query(), 'entry_link'),
            'approvals' => $countBy(Invitation::query(), 'approval_status'),
            'answers' => $countBy(Invitation::query(), 'rsvp_status'),
            'modes' => $countBy(Invitation::query()->where('rsvp_status', '!=', 'tidak_hadir'), 'attendance_mode'),
            'categories' => $countBy(Invitation::query(), 'category'),
            'public_types' => $countBy(Registration::query(), 'type'),
            'public_statuses' => $countBy(Registration::query(), 'status'),
            'public_modes' => $countBy(Registration::query(), 'attendance_type'),
        ];
    }
}
