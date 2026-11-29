<?php

namespace App\Http\Controllers;

use App\Mail\InvitationResponseReceived;
use App\Models\Invitation;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

/**
 * Form RSVP undangan khusus lewat link unik /undangan/{token}.
 * Jawaban: Hadir / Diwakilkan / Tidak hadir. Boleh diperbarui selama link masih berlaku.
 */
class InvitationRsvpController extends Controller
{
    private const MIN_SECONDS_TO_FILL = 3;

    public function show(Request $request, Invitation $invitation): View
    {
        $lang = $this->applyLocale($request, $invitation);

        return view('undangan.rsvp', [
            'invitation' => $invitation,
            'lang' => $lang,
            'formToken' => Crypt::encryptString((string) now()->timestamp),
            'options' => config('forum'),
        ]);
    }

    public function store(Request $request, Invitation $invitation): RedirectResponse
    {
        $lang = $this->applyLocale($request, $invitation);

        if (filled($request->input('fax_number'))) {
            Log::warning("Honeypot triggered on RSVP {$invitation->id} from {$request->ip()}");

            return redirect()->route('undangan.thanks', ['invitation' => $invitation, 'lang' => $lang]);
        }

        if (! $this->wasFilledByHuman($request->input('form_token'))) {
            return back()->withInput()->withErrors(['form_token' => __('form.too_fast')]);
        }

        $validated = $request->validate($this->rules($request, $invitation), [], $this->attributeNames());
        $answer = $validated['rsvp_status'];

        $data = [
            'full_name' => $validated['full_name'],
            'job_title' => $validated['job_title'],
            'organization' => $validated['organization'],
            'rsvp_status' => $answer,
            'aide_name' => $validated['aide_name'] ?? null,
            'aide_phone' => $validated['aide_phone'] ?? null,
            'aide_email' => isset($validated['aide_email']) ? strtolower($validated['aide_email']) : null,
            'consented_at' => now(),
            'responded_at' => now(),
        ];

        if (! $invitation->usesShortForm()) {
            $data += [
                'email' => strtolower($validated['email']),
                'phone' => $validated['phone'],
                'email_lang' => $validated['email_lang'],
                'institution_type' => $validated['institution_type'],
                'agrees_future_contact' => $request->boolean('agrees_future_contact'),
            ];
        }

        $isComing = in_array($answer, ['hadir', 'diwakilkan'], true);
        $data += [
            'attendance_mode' => $isComing ? ($validated['attendance_mode'] ?? 'luring') : 'luring',
            'companions_count' => $isComing ? (int) ($validated['companions_count'] ?? 0) : 0,
            'special_needs' => $isComing ? ($validated['special_needs'] ?? []) : [],
            'special_needs_note' => $isComing ? ($validated['special_needs_note'] ?? null) : null,
            'signatory_name' => $invitation->isMouPartner() && $isComing ? $validated['signatory_name'] : null,
            'signatory_job_title' => $invitation->isMouPartner() && $isComing ? $validated['signatory_job_title'] : null,
            'decline_reason' => $answer === 'tidak_hadir' ? ($validated['decline_reason'] ?? null) : null,
            'wants_materials' => $answer === 'tidak_hadir' && $request->boolean('wants_materials'),
        ];

        if ($answer === 'diwakilkan') {
            $repChanged = $invitation->rsvp_status !== 'diwakilkan'
                || strcasecmp((string) $invitation->rep_email, $validated['rep_email']) !== 0
                || $invitation->rep_name !== $validated['rep_name'];

            $data += [
                'rep_name' => $validated['rep_name'],
                'rep_job_title' => $validated['rep_job_title'],
                'rep_role' => $validated['rep_role'],
                'rep_email' => strtolower($validated['rep_email']),
                'rep_phone' => $validated['rep_phone'],
            ];

            // Wakil baru/berganti harus dikurasi ulang
            if ($repChanged || $invitation->curation_status === null) {
                $data += ['curation_status' => 'menunggu', 'rep_tier' => null, 'curated_at' => null];
            }
        } else {
            $data += [
                'rep_name' => null, 'rep_job_title' => null, 'rep_role' => null, 'rep_email' => null, 'rep_phone' => null,
                'curation_status' => null, 'rep_tier' => null, 'curated_at' => null,
            ];
        }

        $invitation->update($data);

        $recipients = $invitation->inviteeAndAideEmails();
        if ($answer === 'diwakilkan') {
            $recipients[] = $invitation->rep_email;
        }
        $recipients = array_values(array_unique(array_filter($recipients)));

        foreach ($recipients as $recipient) {
            Mail::to($recipient)->queue(new InvitationResponseReceived($invitation));
        }

        Log::info("RSVP {$invitation->id} ({$invitation->category}) answered '{$answer}'; ".count($recipients).' email(s) queued.');

        return redirect()->route('undangan.thanks', ['invitation' => $invitation, 'lang' => $lang]);
    }

    public function thanks(Request $request, Invitation $invitation): View|RedirectResponse
    {
        $lang = $this->applyLocale($request, $invitation);

        if ($invitation->rsvp_status === 'belum_menjawab') {
            return redirect()->route('undangan.show', ['invitation' => $invitation, 'lang' => $lang]);
        }

        return view('undangan.thanks', ['invitation' => $invitation, 'lang' => $lang]);
    }

    /**
     * @return array<string, array<int, mixed>|string>
     */
    private function rules(Request $request, Invitation $invitation): array
    {
        $answer = $request->input('rsvp_status');
        $isComing = in_array($answer, ['hadir', 'diwakilkan'], true);

        $rules = [
            'full_name' => ['required', 'string', 'max:150'],
            'job_title' => ['required', 'string', 'max:150'],
            'organization' => ['required', 'string', 'max:200'],
            'rsvp_status' => ['required', Rule::in(['hadir', 'diwakilkan', 'tidak_hadir'])],
            'consent' => ['accepted'],
            'aide_name' => [$invitation->usesShortForm() ? 'required' : 'nullable', 'string', 'max:150'],
            'aide_phone' => [$invitation->usesShortForm() ? 'required' : 'nullable', 'string', 'max:30', 'regex:/^\+?[0-9 ()\-]{7,30}$/'],
            'aide_email' => [$invitation->usesShortForm() ? 'required' : 'nullable', 'email', 'max:150'],
        ];

        if (! $invitation->usesShortForm()) {
            $rules += [
                'email' => ['required', 'email', 'max:150'],
                'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9 ()\-]{7,30}$/'],
                'email_lang' => ['required', Rule::in(['id', 'en'])],
                'institution_type' => ['required', Rule::in(array_keys(config('forum.institution_types')))],
                'agrees_future_contact' => ['nullable', 'boolean'],
            ];
        }

        if ($isComing) {
            $rules += [
                'companions_count' => ['nullable', 'integer', 'min:0', 'max:10'],
                'special_needs' => ['nullable', 'array'],
                'special_needs.*' => [Rule::in(array_keys(config('forum.special_needs')))],
                'special_needs_note' => ['nullable', 'string', 'max:255'],
            ];

            if ($invitation->allowsOnlineAttendance()) {
                $rules['attendance_mode'] = ['required', Rule::in(['luring', 'daring'])];
            }

            if ($invitation->isMouPartner()) {
                $rules['signatory_name'] = ['required', 'string', 'max:150'];
                $rules['signatory_job_title'] = ['required', 'string', 'max:150'];
            }
        }

        if ($answer === 'diwakilkan') {
            $rules += [
                'rep_name' => ['required', 'string', 'max:150'],
                'rep_job_title' => ['required', 'string', 'max:150'],
                'rep_role' => ['required', 'string', 'max:150'],
                'rep_email' => ['required', 'email', 'max:150'],
                'rep_phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9 ()\-]{7,30}$/'],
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

    /**
     * @return array<string, string>
     */
    private function attributeNames(): array
    {
        $names = [
            'full_name' => __('form.full_name'), 'job_title' => __('form.job_title'), 'organization' => __('form.organization'),
            'email' => __('form.email'), 'phone' => __('form.phone'), 'email_lang' => __('form.email_lang'),
            'institution_type' => __('form.institution_type'), 'rsvp_status' => __('rsvp.attendance'),
            'attendance_mode' => __('rsvp.attendance_mode'), 'companions_count' => __('rsvp.companions_count'),
            'signatory_name' => __('rsvp.signatory_name'), 'signatory_job_title' => __('rsvp.signatory_job_title'),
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
     * Form ringkas selalu Bahasa Indonesia; form lengkap ikut ?lang= atau bahasa email undangan.
     */
    private function applyLocale(Request $request, Invitation $invitation): string
    {
        $lang = $invitation->usesShortForm()
            ? 'id'
            : $request->query('lang', $invitation->email_lang ?: 'id');

        $lang = in_array($lang, ['id', 'en'], true) ? $lang : 'id';
        app()->setLocale($lang);

        return $lang;
    }
}
