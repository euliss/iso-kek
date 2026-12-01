<?php

namespace Tests\Feature;

use App\Mail\InvitationReceived;
use App\Mail\InvitationResponseReceived;
use App\Models\Invitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class InvitationRsvpTest extends TestCase
{
    use RefreshDatabase;

    private function humanToken(): string
    {
        return Crypt::encryptString((string) now()->subSeconds(30)->timestamp);
    }

    /**
     * Isian /und-vip oleh ajudan.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function vipPayload(array $overrides = []): array
    {
        return array_merge([
            'form_token' => $this->humanToken(),
            'full_name' => 'Dr. Budi Santoso',
            'job_title' => 'Menteri Contoh',
            'organization' => 'Kementerian Contoh',
            'rsvp_status' => 'hadir',
            'aide_name' => 'Andi Ajudan',
            'aide_phone' => '+62 811 0000 0000',
            'aide_email' => 'Ajudan@Kementerian.go.id',
            'consent' => '1',
        ], $overrides);
    }

    /**
     * Isian /und-tamu oleh tamu sendiri.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function guestPayload(array $overrides = []): array
    {
        return array_merge([
            'form_token' => $this->humanToken(),
            'full_name' => 'Hiroshi Tanaka',
            'job_title' => 'Counsellor',
            'organization' => 'Embassy of Japan',
            'email' => 'Hiroshi@Embassy.test',
            'phone' => '+62 21 000 0000',
            'email_lang' => 'en',
            'institution_type' => 'lainnya',
            'rsvp_status' => 'hadir',
            'consent' => '1',
        ], $overrides);
    }

    public function test_unknown_link_returns_not_found(): void
    {
        $this->get('/und-palsu')->assertNotFound();
        $this->get('/undangan/token-lama')->assertNotFound();
    }

    public function test_vip_link_shows_short_form_filled_by_aide(): void
    {
        $this->get('/und-vip')
            ->assertOk()
            ->assertSee('Konfirmasi Kehadiran')
            ->assertSee('diisi oleh ajudan atau protokol')
            ->assertSee('name="aide_email"', false)
            ->assertDontSee('name="email"', false)
            ->assertDontSee('name="category"', false);
    }

    public function test_vip_link_is_available_in_english_and_emails_follow_form_language(): void
    {
        Mail::fake();

        $this->get('/und-vip?lang=en')
            ->assertOk()
            ->assertSee('completed by the aide or protocol officer')
            ->assertSee('/und-vip?lang=id', false)
            ->assertDontSee('name="email"', false);

        $this->post('/und-vip?lang=en', $this->vipPayload())
            ->assertRedirect(route('undangan.thanks', ['link' => 'vip', 'lang' => 'en']));

        $invitation = Invitation::sole();
        $this->assertSame('en', $invitation->email_lang);
        $this->assertSame('en', $invitation->emailLang());
        Mail::assertQueued(InvitationReceived::class, fn (InvitationReceived $mail) => $mail->hasTo('ajudan@kementerian.go.id'));
    }

    public function test_guest_link_asks_institution_type_but_not_category_or_online(): void
    {
        $this->get('/und-tamu?lang=en')
            ->assertOk()
            ->assertSee('name="institution_type"', false)
            ->assertDontSee('name="category"', false)
            ->assertDontSee('name="attendance_mode"', false)
            ->assertDontSee('name="signatory_name"', false);
    }

    public function test_vip_submission_waits_for_verification_and_acknowledges_aide(): void
    {
        Mail::fake();

        $this->post('/und-vip', $this->vipPayload())
            ->assertRedirect(route('undangan.thanks', ['link' => 'vip', 'lang' => 'id']));

        $invitation = Invitation::sole();
        $this->assertSame('vip', $invitation->entry_link);
        $this->assertSame('menunggu', $invitation->approval_status);
        $this->assertSame('hadir', $invitation->rsvp_status);
        $this->assertSame('ajudan@kementerian.go.id', $invitation->aide_email);
        $this->assertNull($invitation->email);
        $this->assertTrue($invitation->usesShortForm());

        Mail::assertQueued(InvitationReceived::class, fn (InvitationReceived $mail) => $mail->hasTo('ajudan@kementerian.go.id'));
        Mail::assertNotQueued(InvitationResponseReceived::class);
    }

    public function test_thanks_page_says_answer_is_being_verified(): void
    {
        Mail::fake();

        $this->followingRedirects()->post('/und-vip', $this->vipPayload())
            ->assertOk()
            ->assertSee('sedang diverifikasi panitia')
            ->assertSee('Dr. Budi Santoso');
    }

    public function test_vip_aide_requirements(): void
    {
        $this->post('/und-vip', $this->vipPayload(['aide_email' => '', 'aide_phone' => '']))
            ->assertSessionHasErrors(['aide_email', 'aide_phone']);

        $this->assertSame(0, Invitation::count());
    }

    public function test_resubmission_by_same_aide_updates_previous_answer(): void
    {
        Mail::fake();
        $this->post('/und-vip', $this->vipPayload());
        Invitation::sole()->update(['approval_status' => 'disetujui', 'category' => 'pejabat_negara']);

        $this->post('/und-vip', $this->vipPayload([
            'full_name' => 'dr. budi santoso',
            'rsvp_status' => 'tidak_hadir',
            'decline_reason' => 'Agenda kenegaraan',
        ]));

        $invitation = Invitation::sole();
        $this->assertSame('tidak_hadir', $invitation->rsvp_status);
        $this->assertSame('menunggu', $invitation->approval_status);
        $this->assertSame('pejabat_negara', $invitation->category);
    }

    public function test_guest_submission_stores_category_and_contact(): void
    {
        Mail::fake();

        $this->post('/und-tamu?lang=en', $this->guestPayload())
            ->assertRedirect(route('undangan.thanks', ['link' => 'tamu', 'lang' => 'en']));

        $invitation = Invitation::sole();
        $this->assertSame('tamu', $invitation->entry_link);
        $this->assertSame('mitra_pemangku', $invitation->category);
        $this->assertSame('lainnya', $invitation->institution_type);
        $this->assertSame('luring', $invitation->attendance_mode);
        $this->assertSame('hiroshi@embassy.test', $invitation->email);
        $this->assertSame('en', $invitation->emailLang());
        Mail::assertQueued(InvitationReceived::class, fn (InvitationReceived $mail) => $mail->hasTo('hiroshi@embassy.test'));
    }

    public function test_represented_answer_requires_representative_contact(): void
    {
        $this->post('/und-vip', $this->vipPayload(['rsvp_status' => 'diwakilkan']))
            ->assertSessionHasErrors(['rep_name', 'rep_email', 'rep_phone']);
    }

    public function test_represented_answer_waits_for_verification_without_emailing_representative(): void
    {
        Mail::fake();

        $this->post('/und-vip', $this->vipPayload([
            'rsvp_status' => 'diwakilkan',
            'rep_name' => 'Sari Wakil',
            'rep_job_title' => 'Staf Ahli',
            'rep_role' => 'Mewakili dalam sesi panel',
            'rep_email' => 'sari@kementerian.go.id',
            'rep_phone' => '+62 813 0000 0000',
        ]))->assertSessionHasNoErrors();

        $invitation = Invitation::sole();
        $this->assertSame('menunggu', $invitation->curation_status);
        Mail::assertNotQueued(InvitationReceived::class, fn (InvitationReceived $mail) => $mail->hasTo('sari@kementerian.go.id'));
    }

    public function test_guest_must_choose_institution_type(): void
    {
        $this->post('/und-tamu', $this->guestPayload(['institution_type' => '']))
            ->assertSessionHasErrors('institution_type');
    }

    public function test_declining_clears_representative_fields(): void
    {
        Mail::fake();

        $this->post('/und-tamu', $this->guestPayload([
            'rsvp_status' => 'tidak_hadir',
            'rep_name' => 'Tidak dipakai',
            'decline_reason' => 'Bertugas ke luar negeri',
            'wants_materials' => '1',
        ]))->assertSessionHasNoErrors();

        $invitation = Invitation::sole();
        $this->assertNull($invitation->rep_name);
        $this->assertTrue($invitation->wants_materials);
    }

    public function test_honeypot_submission_is_discarded(): void
    {
        Mail::fake();

        $this->post('/und-vip', $this->vipPayload(['fax_number' => 'bot']))
            ->assertRedirect(route('undangan.thanks', ['link' => 'vip', 'lang' => 'id']));

        $this->assertSame(0, Invitation::count());
        Mail::assertNothingOutgoing();
    }

    public function test_acknowledgement_email_does_not_confirm_attendance_yet(): void
    {
        Mail::fake();
        $this->post('/und-vip', $this->vipPayload());

        $html = (new InvitationReceived(Invitation::sole()))->render();

        $this->assertStringContainsString('Yth. Andi Ajudan,', $html);
        $this->assertStringContainsString('sedang diverifikasi panitia', $html);
        $this->assertStringNotContainsString('Detail acara', $html);
    }
}
