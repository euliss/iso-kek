<?php

namespace App\Http\Controllers;

use App\Mail\AlreadyRegistered;
use App\Mail\RegistrationReceived;
use App\Models\Invitation;
use App\Models\Registration;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

    public function show(Request $request, string $type): View
    {
        $this->applyLocale($request);

        return view('daftar.form', [
            'type' => $type,
            'lang' => app()->getLocale(),
            'formToken' => Crypt::encryptString((string) now()->timestamp),
            'options' => config('forum'),
        ]);
    }

    public function store(Request $request, string $type): RedirectResponse
    {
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

        // Satu email = satu orang: tamu undangan tidak mendaftar ulang lewat formulir publik
        if (Invitation::query()->where('email', $email)->orWhere('aide_email', $email)->exists()) {
            return back()->withInput()->withErrors(['email' => __('form.email_is_invitation')]);
        }

        $existing = Registration::where('email', $email)->first();

        if ($existing) {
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
        ]);

        Mail::to($email)->queue(new RegistrationReceived($registration));
        Log::info("Registration {$registration->reg_code} ({$type}) stored (under review); receipt email queued.");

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
