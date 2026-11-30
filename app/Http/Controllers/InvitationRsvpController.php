<?php

namespace App\Http\Controllers;

use App\Mail\InvitationReceived;
use App\Models\Invitation;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

/**
 * Konfirmasi kehadiran tamu undangan lewat link bersama:
 * - /und-vip  : VVIP & VIP, form ringkas diisi ajudan/protokol (Bahasa Indonesia)
 * - /und-tamu : tamu undangan lain, form lengkap (ID/EN), tamu memilih kategorinya
 * Jawaban: Hadir / Diwakilkan / Tidak hadir. Setiap isian menunggu verifikasi panitia;
 * email "terkonfirmasi" baru dikirim setelah disetujui (AdminInvitationController::decide).
 */
class InvitationRsvpController extends Controller
{
    private const MIN_SECONDS_TO_FILL = 3;

    public function show(Request $request, string $link): View
    {
        $lang = $this->applyLocale($request, $link);

        return view('undangan.rsvp', [
            'link' => $link,
            'short' => $link === 'vip',
            'invitation' => new Invitation(['entry_link' => $link, 'category' => $this->defaultCategory($link)]),
            'categories' => $this->categoriesFor($link),
            'lang' => $lang,
            'formToken' => Crypt::encryptString((string) now()->timestamp),
            'options' => config('forum'),
        ]);
    }

    public function store(Request $request, string $link): RedirectResponse
    {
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
        $category = $short ? null : $validated['category'];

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
            'approval_status' => 'menunggu',
            'decided_at' => null,
        ];

        if (! $short) {
            $data += [
                'category' => $category,
                'email' => strtolower($validated['email']),
                'phone' => $validated['phone'],
                'email_lang' => $validated['email_lang'],
                'institution_type' => $validated['institution_type'],
                'agrees_future_contact' => $request->boolean('agrees_future_contact'),
            ];
        }

        $isComing = in_array($answer, ['hadir', 'diwakilkan'], true);
        $isMouPartner = $category === 'mitra_mou';
        $data += [
            'attendance_mode' => $isComing && $this->allowsOnline($category) ? ($validated['attendance_mode'] ?? 'luring') : 'luring',
            'companions_count' => $isComing ? (int) ($validated['companions_count'] ?? 0) : 0,
            'special_needs' => $isComing ? ($validated['special_needs'] ?? []) : [],
            'special_needs_note' => $isComing ? ($validated['special_needs_note'] ?? null) : null,
            'signatory_name' => $isMouPartner && $isComing ? $validated['signatory_name'] : null,
            'signatory_job_title' => $isMouPartner && $isComing ? $validated['signatory_job_title'] : null,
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
            $invitation = Invitation::create($data + [
                'entry_link' => $link,
                'category' => $category ?? $this->defaultCategory($link),
            ]);
        }

        foreach ($invitation->inviteeAndAideEmails() as $recipient) {
            Mail::to($recipient)->queue(new InvitationReceived($invitation));
        }

        Log::info("Invitation {$invitation->id} via /und-{$link} answered '{$answer}'; waiting for verification.");

        return redirect()->route('undangan.thanks', ['link' => $link, 'lang' => $lang])
            ->with('rsvp_answer', $answer)
            ->with('rsvp_name', $invitation->full_name)
            ->with('rsvp_wants_materials', (bool) $invitation->wants_materials);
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
            'lang' => $lang,
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function findPreviousSubmission(string $link, array $data): ?Invitation
    {
        $query = Invitation::query()->where('entry_link', $link);

        if ($link === 'tamu') {
            return $query->where('email', $data['email'])->first();
        }

        return $query->where('aide_email', $data['aide_email'])
            ->whereRaw('LOWER(full_name) = ?', [mb_strtolower(trim($data['full_name']))])
            ->first();
    }

    /**
     * @return array<string, array<int, mixed>|string>
     */
    private function rules(Request $request, string $link): array
    {
        $short = $link === 'vip';
        $answer = $request->input('rsvp_status');
        $category = $short ? null : $request->input('category');
        $isComing = in_array($answer, ['hadir', 'diwakilkan'], true);
        $phone = ['string', 'max:30', 'regex:/^\+?[0-9 ()\-]{7,30}$/'];

        $rules = [
            'full_name' => ['required', 'string', 'max:150'],
            'job_title' => ['required', 'string', 'max:150'],
            'organization' => ['required', 'string', 'max:200'],
            'rsvp_status' => ['required', Rule::in(['hadir', 'diwakilkan', 'tidak_hadir'])],
            'consent' => ['accepted'],
            'aide_name' => [$short ? 'required' : 'nullable', 'string', 'max:150'],
            'aide_phone' => [$short ? 'required' : 'nullable', ...$phone],
            'aide_email' => [$short ? 'required' : 'nullable', 'email', 'max:150'],
        ];

        if (! $short) {
            $rules += [
                'category' => ['required', Rule::in(array_keys($this->categoriesFor($link)))],
                'email' => ['required', 'email', 'max:150'],
                'phone' => ['required', ...$phone],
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

            if ($this->allowsOnline($category)) {
                $rules['attendance_mode'] = ['required', Rule::in(['luring', 'daring'])];
            }

            if ($category === 'mitra_mou') {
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

    /**
     * Kategori yang bisa dipilih di link ini, label sesuai bahasa form.
     *
     * @return array<string, string>
     */
    private function categoriesFor(string $link): array
    {
        $index = app()->getLocale() === 'en' ? 1 : 0;

        return collect(config("forum.invitation_links.{$link}.categories"))
            ->mapWithKeys(fn (string $key): array => [$key => config("forum.invitation_categories.{$key}.label.{$index}", $key)])
            ->all();
    }

    private function defaultCategory(string $link): ?string
    {
        return config("forum.invitation_links.{$link}.default_category");
    }

    private function allowsOnline(?string $category): bool
    {
        return $category !== null && (bool) config("forum.invitation_categories.{$category}.online");
    }

    /**
     * @return array<string, string>
     */
    private function attributeNames(): array
    {
        $names = [
            'full_name' => __('form.full_name'), 'job_title' => __('form.job_title'), 'organization' => __('form.organization'),
            'category' => __('rsvp.category'), 'email' => __('form.email'), 'phone' => __('form.phone'), 'email_lang' => __('form.email_lang'),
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
     * Link VVIP & VIP selalu Bahasa Indonesia; link tamu ikut ?lang= (default Indonesia).
     */
    private function applyLocale(Request $request, string $link): string
    {
        $lang = $link === 'vip' ? 'id' : $request->query('lang', $request->input('lang', 'id'));
        $lang = in_array($lang, ['id', 'en'], true) ? $lang : 'id';
        app()->setLocale($lang);

        return $lang;
    }
}
