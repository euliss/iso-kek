<?php

namespace App\Http\Controllers;

use App\Mail\InvitationReceived;
use App\Models\Invitation;
use App\Models\Registration;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Konfirmasi kehadiran tamu undangan lewat link bersama:
 * - /und-vip  : VVIP & VIP, form ringkas diisi ajudan/protokol, atau oleh tamu sendiri bila tanpa ajudan (ID/EN)
 * - /und-tamu : tamu undangan lain, form lengkap (ID/EN)
 * Kategori tidak dipilih tamu: panitia menetapkannya saat verifikasi. Semua isian hadir luring;
 * panitia dapat mengalihkan ke daring saat verifikasi.
 * Jawaban: Hadir / Diwakilkan / Tidak hadir. Setiap isian menunggu verifikasi panitia;
 * email "terkonfirmasi" baru dikirim setelah disetujui (AdminInvitationController::decide).
 */
class InvitationRsvpController extends Controller
{
    private const MIN_SECONDS_TO_FILL = 3;

    public function show(Request $request, string $link): View|Response
    {
        if ($closed = $this->registrationClosedResponse($request)) {
            return $closed;
        }

        $lang = $this->applyLocale($request, $link);

        return view('undangan.rsvp', [
            'link' => $link,
            'short' => $link === 'vip',
            'invitation' => new Invitation(['entry_link' => $link, 'category' => $this->defaultCategory($link)]),
            'lang' => $lang,
            'formToken' => Crypt::encryptString((string) now()->timestamp),
            // Penanda dipesan sejak form dibuka, supaya pendamping bisa mendaftar sebelum form VIP dikirim
            'companionToken' => Invitation::isCompanionTokenFormat($request->old('companion_token'))
                ? $request->old('companion_token') : Str::random(40),
            'options' => config('forum'),
        ]);
    }

    public function store(Request $request, string $link): RedirectResponse|Response
    {
        if ($closed = $this->registrationClosedResponse($request)) {
            return $closed;
        }

        $lang = $this->applyLocale($request, $link);
        $short = $link === 'vip';

        if (filled($request->input('fax_number'))) {
            Log::warning("Honeypot triggered on /und-{$link} from {$request->ip()}");

            return redirect()->route('undangan.thanks', ['link' => $link, 'lang' => $lang]);
        }

        if (! $this->wasFilledByHuman($request->input('form_token'))) {
            return back()->withInput()->withErrors(['form_token' => __('form.too_fast')]);
        }

        $validated = $request->validate($this->rules($request, $link), [], $this->attributeNames());
        $answer = $validated['rsvp_status'];
        // /und-vip: email tamu yang bersangkutan, kecuali diwakilkan (kontak memakai email wakil)
        $ownContact = ! $short || $answer !== 'diwakilkan';

        // Satu email = satu orang: email yang sudah dipakai di formulir pendaftaran publik tidak didaftarkan lagi.
        // Pengecualian: pendamping/ajudan tamu VIP ini sendiri boleh memakai email yang sama dengan tamu atau wakilnya.
        $companionToken = $short && Invitation::isCompanionTokenFormat($request->input('companion_token'))
            ? $request->input('companion_token') : null;
        if ($ownContact && $this->emailUsedByOtherRegistration(strtolower($validated['email']), $companionToken)) {
            return back()->withInput()->withErrors(['email' => __('rsvp.email_is_public_registration')]);
        }
        if ($answer === 'diwakilkan' && $this->emailUsedByOtherRegistration(strtolower($validated['rep_email']), $companionToken)) {
            return back()->withInput()->withErrors(['rep_email' => __('rsvp.email_is_public_registration')]);
        }

        $data = [
            'full_name' => $validated['full_name'],
            'job_title' => $validated['job_title'],
            'organization' => $validated['organization'],
            'rsvp_status' => $answer,
            // /und-vip tidak lagi menanyakan ajudan: ajudan mendaftar sebagai pendamping lewat tombol khusus
            'aide_name' => $short ? null : ($validated['aide_name'] ?? null),
            'aide_phone' => $short ? null : ($validated['aide_phone'] ?? null),
            'aide_email' => ! $short && isset($validated['aide_email']) ? strtolower($validated['aide_email']) : null,
            'consented_at' => now(),
            'responded_at' => now(),
            'approval_status' => 'menunggu',
            'decided_at' => null,
            // Form ringkas tidak menanyakan bahasa: email mengikuti bahasa form yang dipakai
            'email_lang' => $short ? $lang : $validated['email_lang'],
        ];

        if ($short) {
            // Email konfirmasi ke tamu sendiri; bila diwakilkan ke wakil (email tamu tidak ditanya)
            $data += ['email' => $ownContact ? strtolower($validated['email']) : null];
        } else {
            $data += [
                'email' => strtolower($validated['email']),
                'phone' => $validated['phone'],
                'institution_type' => $validated['institution_type'],
                'agrees_future_contact' => $request->boolean('agrees_future_contact'),
            ];
        }

        $isComing = in_array($answer, ['hadir', 'diwakilkan'], true);
        $data += [
            'attendance_mode' => 'luring',
            // /und-vip: tamu dihitung 1 orang; pendamping mendaftar sendiri lewat Pendaftaran Umum
            'companions_count' => ! $short && $isComing ? (int) ($validated['companions_count'] ?? 0) : 0,
            // /und-vip tidak lagi menanyakan kebutuhan khusus: isian lama dibiarkan apa adanya
            ...($short ? [] : [
                'special_needs' => $isComing ? ($validated['special_needs'] ?? []) : [],
                'special_needs_note' => $isComing ? ($validated['special_needs_note'] ?? null) : null,
            ]),
            'decline_reason' => $answer === 'tidak_hadir' ? ($validated['decline_reason'] ?? null) : null,
            'wants_materials' => $answer === 'tidak_hadir' && $request->boolean('wants_materials'),
        ];

        if ($answer === 'diwakilkan') {
            $data += [
                'rep_name' => $validated['rep_name'],
                'rep_job_title' => $validated['rep_job_title'],
                'rep_role' => $validated['rep_role'],
                'rep_email' => strtolower($validated['rep_email']),
                'rep_phone' => $validated['rep_phone'],
                'curation_status' => 'menunggu',
                'rep_tier' => null,
                'curated_at' => null,
            ];
        } else {
            $data += [
                'rep_name' => null, 'rep_job_title' => null, 'rep_role' => null, 'rep_email' => null, 'rep_phone' => null,
                'curation_status' => null, 'rep_tier' => null, 'curated_at' => null,
            ];
        }

        // Isian ulang dari orang yang sama memperbarui data lama dan masuk antrean verifikasi lagi
        $invitation = $this->findPreviousSubmission($link, $data);

        if ($invitation) {
            $invitation->update($data);
        } else {
            $tokenIsFree = $companionToken !== null && ! Invitation::query()->where('token', $companionToken)->exists();
            $invitation = Invitation::create($data + [
                'entry_link' => $link,
                'category' => $this->defaultCategory($link),
            ] + ($tokenIsFree ? ['token' => $companionToken] : []));
        }

        // Pendamping yang sudah mendaftar lewat tombol di form ini (sebelum form dikirim) dihubungkan sekarang
        if ($companionToken !== null && $invitation->acceptsCompanion() && ! $invitation->companion()->exists()) {
            $pending = Registration::query()->where('companion_token', $companionToken)->whereNull('companion_of_invitation_id')->first();
            if ($pending?->linkAsCompanionOf($invitation)) {
                $pending->forceFill(['companion_token' => null])->save();
            }
        }

        foreach ($invitation->inviteeAndAideEmails() as $recipient) {
            Mail::to($recipient)->queue(new InvitationReceived($invitation));
        }

        Log::info("Invitation {$invitation->id} via /und-{$link} answered '{$answer}'; waiting for verification.");

        return redirect()->route('undangan.thanks', ['link' => $link, 'lang' => $lang])
            ->with('rsvp_answer', $answer)
            ->with('rsvp_name', $invitation->full_name)
            ->with('rsvp_wants_materials', (bool) $invitation->wants_materials)
            ->with('rsvp_companion_url', $invitation->acceptsCompanion() && ! $invitation->companion()->exists()
                ? $invitation->companionRegistrationUrl($lang) : null)
            ->with('rsvp_companion_for', $invitation->attendeeLabel($lang));
    }

    public function thanks(Request $request, string $link): View|RedirectResponse
    {
        $lang = $this->applyLocale($request, $link);

        if (! session()->has('rsvp_answer')) {
            return redirect()->route('undangan.show', ['link' => $link, 'lang' => $lang]);
        }

        return view('undangan.thanks', [
            'link' => $link,
            'answer' => session('rsvp_answer'),
            'name' => session('rsvp_name'),
            'wantsMaterials' => (bool) session('rsvp_wants_materials'),
            'companionUrl' => session('rsvp_companion_url'),
            'companionFor' => session('rsvp_companion_for'),
            'lang' => $lang,
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    /**
     * Email dipakai pendaftar publik yang BUKAN pendamping tamu ini (pendamping lewat tombol form ini,
     * atau pendamping yang sudah terhubung ke tamu dengan email yang sama).
     */
    private function emailUsedByOtherRegistration(string $email, ?string $companionToken): bool
    {
        return Registration::query()->with('companionOf')->where('email', $email)->get()
            ->reject(fn (Registration $registration): bool => ($companionToken !== null && $registration->companion_token === $companionToken)
                || ($registration->companionOf !== null && in_array($email, array_map('strtolower', array_filter([
                    $registration->companionOf->email, $registration->companionOf->rep_email,
                ])), true)))
            ->isNotEmpty();
    }

    private function findPreviousSubmission(string $link, array $data): ?Invitation
    {
        // Satu email = satu orang: isian ulang (mengubah jawaban, memperbaiki nama) selalu memperbarui data lama
        if ($link === 'tamu') {
            return Invitation::query()->where('email', $data['email'])->latest('updated_at')->first();
        }

        // /und-vip: dikenali dari email ajudan, email tamu sendiri, atau email wakil bila diisi tanpa ajudan
        [$column, $value] = match (true) {
            $data['aide_email'] !== null => ['aide_email', $data['aide_email']],
            $data['email'] !== null => ['email', $data['email']],
            default => ['rep_email', $data['rep_email'] ?? null],
        };
        if ($value === null) {
            return null;
        }

        return Invitation::query()->where('entry_link', 'vip')->where($column, $value)->latest('updated_at')->first();
    }

    /**
     * @return array<string, array<int, mixed>|string>
     */
    private function rules(Request $request, string $link): array
    {
        $short = $link === 'vip';
        $answer = $request->input('rsvp_status');
        $isComing = in_array($answer, ['hadir', 'diwakilkan'], true);
        $phone = ['string', 'max:30', 'regex:/^\+?[0-9 ()\-]{7,30}$/'];

        $rules = [
            'full_name' => ['required', 'string', 'max:150'],
            'job_title' => ['required', 'string', 'max:150'],
            'organization' => ['required', 'string', 'max:200'],
            'rsvp_status' => ['required', Rule::in(['hadir', 'diwakilkan', 'tidak_hadir'])],
            'consent' => ['accepted'],
        ];

        if ($short && $answer !== 'diwakilkan') {
            $rules += ['email' => ['required', 'email', 'max:150']];
        }

        if (! $short) {
            $rules += [
                'aide_name' => ['nullable', 'string', 'max:150'],
                'aide_phone' => ['nullable', ...$phone],
                'aide_email' => ['nullable', 'email', 'max:150'],
            ];
        }

        if (! $short) {
            $rules += [
                'email' => ['required', 'email', 'max:150'],
                'phone' => ['required', ...$phone],
                'email_lang' => ['required', Rule::in(['id', 'en'])],
                'institution_type' => ['required', Rule::in(array_keys(config('forum.institution_types')))],
                'agrees_future_contact' => ['nullable', 'boolean'],
            ];
        }

        if ($isComing && ! $short) {
            $rules += [
                'companions_count' => ['nullable', 'integer', 'min:0', 'max:10'],
                'special_needs' => ['nullable', 'array'],
                'special_needs.*' => [Rule::in(array_keys(config('forum.special_needs')))],
                'special_needs_note' => ['nullable', 'string', 'max:255'],
            ];
        }

        if ($answer === 'diwakilkan') {
            $rules += [
                'rep_name' => ['required', 'string', 'max:150'],
                'rep_job_title' => ['required', 'string', 'max:150'],
                'rep_role' => ['required', 'string', 'max:150'],
                'rep_email' => ['required', 'email', 'max:150'],
                'rep_phone' => ['required', ...$phone],
            ];
        }

        if ($answer === 'tidak_hadir') {
            $rules += [
                'decline_reason' => ['nullable', 'string', 'max:1000'],
                'wants_materials' => ['nullable', 'boolean'],
            ];
        }

        return $rules;
    }

    private function defaultCategory(string $link): ?string
    {
        return config("forum.invitation_links.{$link}.default_category");
    }

    /**
     * @return array<string, string>
     */
    private function attributeNames(): array
    {
        $names = [
            'full_name' => __('form.full_name'), 'job_title' => __('form.job_title'), 'organization' => __('form.organization'),
            'email' => __('form.email'), 'phone' => __('form.phone'), 'email_lang' => __('form.email_lang'),
            'institution_type' => __('form.institution_type'), 'rsvp_status' => __('rsvp.attendance'),
            'companions_count' => __('rsvp.companions_count'),
            'aide_name' => __('rsvp.aide_name'), 'aide_phone' => __('rsvp.aide_phone'), 'aide_email' => __('rsvp.aide_email'),
            'rep_name' => __('rsvp.rep_name'), 'rep_job_title' => __('rsvp.rep_job_title'), 'rep_role' => __('rsvp.rep_role'),
            'rep_email' => __('rsvp.rep_email'), 'rep_phone' => __('rsvp.rep_phone'), 'decline_reason' => __('rsvp.decline_reason'),
        ];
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

    /**
     * Bahasa form mengikuti ?lang= (default Indonesia), untuk /und-vip maupun /und-tamu.
     */
    private function applyLocale(Request $request, string $link): string
    {
        $lang = $request->query('lang', $request->input('lang', 'id'));
        $lang = in_array($lang, ['id', 'en'], true) ? $lang : 'id';
        app()->setLocale($lang);

        return $lang;
    }
}
