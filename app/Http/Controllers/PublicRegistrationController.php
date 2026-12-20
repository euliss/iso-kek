<?php

namespace App\Http\Controllers;

use App\Mail\AlreadyRegistered;
use App\Mail\RegistrationReceived;
use App\Models\Invitation;
use App\Models\Registration;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

/**
 * Form publik: Investor, Media, Umum.
 * Undangan khusus (pejabat, dubes, mitra MoU, dll.) tidak lewat sini, tetapi lewat link undangan.
 */
class PublicRegistrationController extends Controller
{
    /**
     * Isian minimal (detik) sebelum form boleh dikirim; bot biasanya mengirim seketika.
     */
    private const MIN_SECONDS_TO_FILL = 3;

    public function show(Request $request, string $type): View|Response
    {
        if ($closed = $this->registrationClosedResponse($request, $type)) {
            return $closed;
        }

        $this->applyLocale($request);

        // Link khusus pendamping VIP: /daftar/umum?pendamping=<token tamu>. Bila form VIP-nya belum dikirim,
        // penanda disimpan dulu (pending) dan dihubungkan begitu form VIP dikirim.
        $token = $request->query('pendamping', $request->old('companion_token'));
        $companionHost = $type === 'umum' ? $this->companionHost($token) : null;
        $pendingToken = $type === 'umum' && $companionHost === null ? $this->pendingCompanionToken($token) : null;

        return view('daftar.form', [
            'type' => $type,
            'companionHost' => $companionHost,
            'companionTakenBy' => $companionHost?->companion()->value('full_name'),
            'pendingCompanionToken' => $pendingToken,
            'pendingTakenBy' => $pendingToken ? Registration::query()->where('companion_token', $pendingToken)->value('full_name') : null,
            'lang' => app()->getLocale(),
            'formToken' => Crypt::encryptString((string) now()->timestamp),
            'options' => config('forum'),
        ]);
    }

    public function store(Request $request, string $type): RedirectResponse|Response
    {
        if ($closed = $this->registrationClosedResponse($request, $type)) {
            return $closed;
        }

        $this->applyLocale($request);
        $lang = app()->getLocale();

        // Honeypot: kolom tersembunyi yang hanya diisi bot. Pura-pura berhasil, tidak disimpan.
        if (filled($request->input('fax_number'))) {
            Log::warning("Honeypot triggered on /daftar/{$type} from {$request->ip()}");

            return redirect()->route('daftar.thanks', ['lang' => $lang]);
        }

        if (! $this->wasFilledByHuman($request->input('form_token'))) {
            return back()->withInput()->withErrors(['form_token' => __('form.too_fast')]);
        }

        $validated = $request->validate($this->rules($type), [], $this->attributeNames());

        $email = strtolower(trim($validated['email']));

        // Satu email = satu orang: tamu undangan (atau wakilnya) tidak mendaftar ulang lewat formulir publik.
        // Pengecualian: pendamping/ajudan yang mendaftar lewat link khusus tamu VIP boleh memakai email tamu atau wakilnya.
        $linkHost = $type === 'umum' ? $this->companionHost($request->input('companion_token')) : null;
        $sharesHostEmail = $linkHost !== null && in_array($email, array_map('strtolower', array_filter([$linkHost->email, $linkHost->rep_email])), true);
        if (! $sharesHostEmail && Invitation::query()->where('email', $email)->orWhere('rep_email', $email)->exists()) {
            return back()->withInput()->withErrors(['email' => __('form.email_is_invitation')]);
        }

        $host = $type === 'umum' ? $this->companionHost($request->input('companion_token')) : null;
        $pendingToken = $type === 'umum' && $host === null ? $this->pendingCompanionToken($request->input('companion_token')) : null;
        $existing = Registration::where('email', $email)->first();

        // Tombol pendamping di form VIP hanya untuk 1 orang, juga sebelum form VIP dikirim
        $pendingOwner = $pendingToken ? Registration::query()->where('companion_token', $pendingToken)->first() : null;
        if ($pendingOwner !== null && ($existing === null || ! $pendingOwner->is($existing))) {
            return back()->withInput()->withErrors(['companion_token' => __('form.companion_pending_taken', ['name' => $pendingOwner->full_name])]);
        }

        if ($host !== null && ! $this->hostAcceptsCompanion($host, $existing)) {
            return back()->withInput()->withErrors(['companion_token' => __('form.companion_taken', [
                'guest' => $host->attendeeLabel(app()->getLocale()), 'name' => $host->companion()->value('full_name'),
            ])]);
        }

        if ($existing) {
            if ($host !== null && $existing->linkAsCompanionOf($host)) {
                $existing->followCompanionHostApproval();
            } elseif ($pendingToken !== null && $existing->companion_of_invitation_id === null) {
                $existing->forceFill(['companion_token' => $pendingToken])->save();
            }

            // Tidak membocorkan data pendaftar: cukup kirim ulang konfirmasi ke pemilik email.
            Mail::to($email)->queue(new AlreadyRegistered($existing));

            return redirect()->route('daftar.thanks', ['lang' => $lang])
                ->with('registration_type', $existing->type)
                ->with('registration_name', $existing->full_name)
                ->with('is_duplicate', true);
        }

        $registration = Registration::create([
            'reg_code' => Registration::generateRegCode($type),
            'type' => $type,
            'company_origin' => $validated['company_origin'] ?? null,
            'full_name' => $validated['full_name'],
            'job_title' => $validated['job_title'],
            'organization' => $type === 'media' ? $validated['media_name'] : $validated['organization'],
            'email' => $email,
            'phone' => $validated['phone'],
            'email_lang' => $validated['email_lang'],
            'category_type' => $validated['category_type'] ?? ($type === 'media' ? 'media' : null),
            'country' => $type === 'investor'
                ? ($validated['company_origin'] === 'indonesia' ? 'Indonesia' : 'Luar negeri')
                : $this->countryName($validated['country']),
            'business_sector' => $validated['business_sector'] ?? null,
            'company_website' => $validated['company_website'] ?? null,
            'linkedin_url' => $validated['linkedin_url'] ?? null,
            'is_operating_in_indonesia' => isset($validated['is_operating_in_indonesia']) ? $validated['is_operating_in_indonesia'] === 'ya' : null,
            'interested_sezs' => $validated['interested_sezs'] ?? null,
            'attendance_type' => $validated['attendance_type'] ?? 'luring',
            'media_name' => $validated['media_name'] ?? null,
            'media_type' => $validated['media_type'] ?? null,
            'media_desk' => $validated['media_desk'] ?? null,
            'info_source' => $validated['info_source'] ?? null,
            'consented_at' => now(),
            'agrees_future_contact' => $request->boolean('agrees_future_contact'),
            'status' => 'under_review',
            'companion_token' => $pendingToken,
        ]);

        // Pendamping VIP: lewat link khusus, atau otomatis bila emailnya sama dengan email ajudan tamu VIP
        $host ??= $type === 'umum' ? $this->companionHostByAideEmail($email) : null;
        $approvedWithHost = $host !== null && $registration->linkAsCompanionOf($host) && $registration->followCompanionHostApproval();

        if (! $approvedWithHost) {
            Mail::to($email)->queue(new RegistrationReceived($registration));
        }
        Log::info("Registration {$registration->reg_code} ({$type}) stored".($host ? " as companion of invitation {$host->id}" : '').($approvedWithHost ? ' and approved with host' : ' (under review)').'.');

        return redirect()->route('daftar.thanks', ['lang' => $lang])
            ->with('registration_type', $type)
            ->with('registration_name', $registration->full_name);
    }

    public function thanks(Request $request): View|RedirectResponse
    {
        $this->applyLocale($request);

        if (! session()->has('registration_type')) {
            return redirect()->route('landing');
        }

        return view('daftar.thanks', [
            'type' => session('registration_type'),
            'name' => session('registration_name'),
            'isDuplicate' => (bool) session('is_duplicate'),
            'lang' => app()->getLocale(),
        ]);
    }

    /**
     * Tamu VIP pemilik link pendamping, hanya bila tamu itu hadir/diwakilkan.
     */
    private function companionHost(mixed $token): ?Invitation
    {
        $host = Invitation::findForCompanionToken($token);

        return $host !== null && $host->acceptsCompanion() ? $host : null;
    }

    /**
     * Ajudan yang mendaftar umum dengan email yang sama seperti di form VIP otomatis menjadi pendampingnya.
     */
    private function companionHostByAideEmail(string $email): ?Invitation
    {
        return Invitation::query()->where('entry_link', 'vip')->where('aide_email', $email)
            ->whereIn('rsvp_status', ['hadir', 'diwakilkan'])->whereDoesntHave('companion')->latest('updated_at')->first();
    }

    /**
     * Penanda dari tombol di form VIP yang belum dikirim: formatnya sah, tapi belum dipakai tamu mana pun.
     */
    private function pendingCompanionToken(mixed $token): ?string
    {
        return Invitation::isCompanionTokenFormat($token) && ! Invitation::query()->where('token', $token)->exists() ? $token : null;
    }

    private function hostAcceptsCompanion(Invitation $host, ?Registration $existing): bool
    {
        $current = $host->companion()->first();

        return $current === null || ($existing !== null && $current->is($existing));
    }

    /**
     * @return array<string, array<int, mixed>|string>
     */
    private function rules(string $type): array
    {
        $common = [
            'full_name' => ['required', 'string', 'max:150'],
            'job_title' => ['required', 'string', 'max:150'],
            'organization' => ['required', 'string', 'max:200'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9 ()\-]{7,30}$/'],
            'email_lang' => ['required', Rule::in(['id', 'en'])],
            'consent' => ['accepted'],
            'agrees_future_contact' => ['nullable', 'boolean'],
        ];

        $countries = array_keys(config('forum.countries'));

        return match ($type) {
            'investor' => $common + [
                'company_origin' => ['required', Rule::in(['indonesia', 'luar_negeri'])],
                'company_website' => ['required', 'url', 'max:255'],
                'linkedin_url' => ['nullable', 'url', 'max:255'],
                'business_sector' => ['required', Rule::in(array_keys(config('forum.business_sectors')))],
                'attendance_type' => ['required', Rule::in(['luring', 'daring'])],
                'is_operating_in_indonesia' => ['required', Rule::in(['ya', 'belum'])],
                'interested_sezs' => ['nullable', 'array', 'max:25'],
                'interested_sezs.*' => [Rule::in(config('forum.special_economic_zones'))],
            ],
            'media' => array_diff_key($common, ['organization' => true]) + [
                'country' => ['required', Rule::in($countries)],
                'media_name' => ['required', 'string', 'max:150'],
                'media_type' => ['required', Rule::in(array_keys(config('forum.media_types')))],
                'media_desk' => ['required', 'string', 'max:100'],
            ],
            default => $common + [
                'category_type' => ['required', Rule::in(array_keys(config('forum.institution_types')))],
                'country' => ['required', Rule::in($countries)],
                'info_source' => ['nullable', Rule::in(array_keys(config('forum.info_sources')))],
            ],
        };
    }

    /**
     * Nama kolom yang tampil di pesan error, mengikuti bahasa form.
     *
     * @return array<string, string>
     */
    private function attributeNames(): array
    {
        $keys = [
            'full_name' => 'full_name', 'job_title' => 'job_title', 'email' => 'email', 'phone' => 'phone',
            'email_lang' => 'email_lang', 'company_origin' => 'company_origin', 'company_website' => 'company_website',
            'linkedin_url' => 'linkedin', 'business_sector' => 'business_sector', 'attendance_type' => 'attendance_type',
            'is_operating_in_indonesia' => 'operating_in_indonesia', 'interested_sezs' => 'interested_sezs',
            'country' => 'country', 'media_name' => 'media_name', 'media_type' => 'media_type',
            'media_desk' => 'media_desk', 'category_type' => 'institution_type', 'info_source' => 'info_source',
            'organization' => 'organization', 'consent' => 'consent',
        ];

        $names = array_map(fn (string $key): string => __("form.{$key}"), $keys);
        $names['consent'] = app()->getLocale() === 'en' ? 'Data consent' : 'Persetujuan data';

        return $names;
    }

    private function wasFilledByHuman(?string $token): bool
    {
        if (blank($token)) {
            return false;
        }

        try {
            $startedAt = (int) Crypt::decryptString($token);
        } catch (\Throwable) {
            return false;
        }

        return now()->timestamp - $startedAt >= self::MIN_SECONDS_TO_FILL;
    }

    private function countryName(string $code): string
    {
        return config("forum.countries.{$code}.0", 'Indonesia');
    }

    /**
     * Bahasa form: ?lang=en, atau Inggris otomatis bila investor memilih "luar negeri".
     */
    private function applyLocale(Request $request): void
    {
        $lang = $request->query('lang', $request->input('lang'));

        if (in_array($lang, ['id', 'en'], true)) {
            app()->setLocale($lang);
        } else {
            app()->setLocale('id');
        }
    }
}
