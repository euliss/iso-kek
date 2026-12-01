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
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Blasting email per kategori & status, atau ke kontak hasil impor Excel:
 * pratinjau, kirim uji, konfirmasi, log per penerima, kirim ulang yang gagal.
 */
class AdminBlastController extends Controller
{
    /**
     * Status undangan yang bisa difilter.
     *
     * @var array<string, string>
     */
    public const INVITATION_STATUSES = [
        'belum_menjawab' => 'Belum menjawab',
        'hadir' => 'Hadir',
        'menunggu' => 'Menunggu kurasi',
        'terkurasi' => 'Terkurasi',
        'tidak_hadir' => 'Tidak hadir',
    ];

    public function index(): View|RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $campaigns = BlastCampaign::latest()->paginate(15);

        return view('admin.blasts', [
            'campaigns' => $campaigns,
            'categories' => config('forum.invitation_categories'),
            'invitationStatuses' => self::INVITATION_STATUSES,
            'publicTypes' => ['investor' => 'Investor', 'media' => 'Media', 'umum' => 'Umum'],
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
            'email_html' => $first && filled($validated['body'] ?? null)
                ? (new BlastMessage((string) ($validated['subject'] ?? ''), (string) $validated['body'], BlastDelivery::placeholderValues($first)))->render()
                : null,
            'email_subject' => $first ? BlastMessage::personalize((string) ($validated['subject'] ?? ''), BlastDelivery::placeholderValues($first)) : null,
        ]);
    }

    public function send(Request $request): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate($this->audienceRules() + [
            'subject' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:10000'],
            'test' => ['nullable', 'boolean'],
            'confirm_count' => ['nullable', 'integer'],
        ], [], ['subject' => 'Subjek', 'body' => 'Isi pesan']);

        $recipients = $this->resolveRecipients($validated);

        if ($recipients->isEmpty()) {
            return back()->withInput()->withErrors(['source' => 'Tidak ada penerima yang cocok dengan filter ini.']);
        }

        if ($request->boolean('test')) {
            $committee = config('mail.from.address');

            try {
                Mail::to($committee)->send(new BlastMessage($validated['subject'], $validated['body'], BlastDelivery::placeholderValues($recipients->first())));
            } catch (\Throwable $e) {
                Log::error('Blast test email failed: '.$e->getMessage());

                return back()->withInput()->withErrors(['test' => 'Email uji gagal dikirim: '.$e->getMessage()]);
            }

            return back()->withInput()->with('success', "Email uji terkirim ke {$committee}, memakai data {$recipients->first()->full_name}.");
        }

        if ($recipients->count() > BlastCampaign::MAX_RECIPIENTS) {
            return back()->withInput()->withErrors(['source' => 'Maksimal '.BlastCampaign::MAX_RECIPIENTS.' penerima sekali kirim. Persempit filter.']);
        }

        // Penerima berubah sejak pratinjau (mis. ada pendaftar baru): minta konfirmasi ulang
        if ((int) ($validated['confirm_count'] ?? -1) !== $recipients->count()) {
            return back()->withInput()->withErrors(['source' => "Jumlah penerima berubah menjadi {$recipients->count()}. Lihat pratinjau lagi, lalu kirim."]);
        }

        $campaign = BlastCampaign::launch($validated['subject'], $validated['body'], $this->audienceLabel($validated), $recipients);
        Log::info("Blast campaign {$campaign->id} queued: {$campaign->total} recipients.");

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
     * @return array<string, array<int, mixed>>
     */
    private function audienceRules(): array
    {
        return [
            'source' => ['required', Rule::in(['registrations', 'invitations', 'contacts'])],
            'contact_lists' => ['nullable', 'array'],
            'contact_lists.*' => ['string', 'max:100'],
            'public_types' => ['nullable', 'array'],
            'public_types.*' => [Rule::in(Registration::PUBLIC_TYPES)],
            'categories' => ['nullable', 'array'],
            'categories.*' => [Rule::in(array_keys(config('forum.invitation_categories')))],
            'statuses' => ['nullable', 'array'],
            'statuses.*' => [Rule::in(array_keys(self::INVITATION_STATUSES))],
        ];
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
                ->when(! empty($filters['public_types']), fn (Builder $query) => $query->whereIn('type', $filters['public_types']))
                ->orderBy('id')
                ->get();
        }

        $statuses = $filters['statuses'] ?? [];

        return Invitation::query()
            ->when(! empty($filters['categories']), fn (Builder $query) => $query->whereIn('category', $filters['categories']))
            ->when(! empty($statuses), function (Builder $query) use ($statuses): void {
                $query->where(function (Builder $builder) use ($statuses): void {
                    foreach ($statuses as $status) {
                        match ($status) {
                            'menunggu', 'terkurasi' => $builder->orWhere(fn (Builder $q) => $q->where('rsvp_status', 'diwakilkan')->where('curation_status', $status)),
                            default => $builder->orWhere('rsvp_status', $status),
                        };
                    }
                });
            })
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
            $types = empty($filters['public_types']) ? 'semua kategori' : implode(', ', array_map('ucfirst', $filters['public_types']));

            return "Pendaftar publik: {$types}";
        }

        $categories = empty($filters['categories'])
            ? 'semua kategori'
            : implode(', ', array_map(fn (string $key): string => config("forum.invitation_categories.{$key}.label.0"), $filters['categories']));
        $statuses = empty($filters['statuses'])
            ? 'semua status'
            : implode(', ', array_map(fn (string $key): string => self::INVITATION_STATUSES[$key], $filters['statuses']));

        return "Undangan: {$categories} · {$statuses}";
    }
}
