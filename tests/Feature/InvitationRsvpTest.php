<?php

namespace Tests\Feature;

use App\Mail\InvitationResponseReceived;
use App\Models\Invitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class InvitationRsvpTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function fullFormPayload(Invitation $invitation, array $overrides = []): array
    {
        return array_merge([
            'form_token' => Crypt::encryptString((string) now()->subSeconds(30)->timestamp),
            'full_name' => $invitation->full_name,
            'job_title' => $invitation->job_title,
            'organization' => $invitation->organization,
            'email' => $invitation->email,
            'phone' => '+62 812 0000 0000',
            'email_lang' => 'id',
            'institution_type' => 'pemerintah_pusat',
            'consent' => '1',
        ], $overrides);
    }

    public function test_invalid_token_returns_not_found(): void
    {
        $this->get('/undangan/token-palsu')->assertNotFound();
    }

    public function test_rsvp_page_is_prefilled_from_invitation(): void
    {
        $invitation = Invitation::factory()->create(['full_name' => 'Budi Santoso', 'organization' => 'Kementerian Contoh']);

        $this->get($invitation->rsvpLink())
            ->assertOk()
            ->assertSee('Konfirmasi Kehadiran')
            ->assertSee('value="Budi Santoso"', false)
            ->assertSee('value="Kementerian Contoh"', false);
    }

    public function test_short_form_for_state_official_hides_personal_contact_fields(): void
    {
        $invitation = Invitation::factory()->stateOfficial()->create();

        $this->get($invitation->rsvpLink())
            ->assertOk()
            ->assertSee('diisi oleh ajudan atau protokol')
            ->assertDontSee('name="email"', false)
            ->assertDontSee('name="institution_type"', false);
    }

    public function test_attending_answer_is_saved_and_confirmation_sent_to_invitee_and_aide(): void
    {
        Mail::fake();
        $invitation = Invitation::factory()->create(['email' => 'pejabat@kl.go.id']);

        $this->post($invitation->rsvpLink(), $this->fullFormPayload($invitation, [
            'rsvp_status' => 'hadir',
            'companions_count' => 2,
            'special_needs' => ['akses_kendaraan'],
            'aide_name' => 'Ajudan Satu',
            'aide_phone' => '+62811000000',
            'aide_email' => 'ajudan@kl.go.id',
        ]))->assertRedirect(route('undangan.thanks', ['invitation' => $invitation, 'lang' => 'id']));

        $invitation->refresh();
        $this->assertSame('hadir', $invitation->rsvp_status);
        $this->assertSame(2, $invitation->companions_count);
        $this->assertSame(['akses_kendaraan'], $invitation->special_needs);
        $this->assertNotNull($invitation->responded_at);
        $this->assertSame('Hadir', $invitation->statusLabel());

        Mail::assertQueued(InvitationResponseReceived::class, 2);
        Mail::assertQueued(InvitationResponseReceived::class, fn ($mail) => $mail->hasTo('pejabat@kl.go.id'));
        Mail::assertQueued(InvitationResponseReceived::class, fn ($mail) => $mail->hasTo('ajudan@kl.go.id'));
    }

    public function test_represented_answer_requires_representative_contact(): void
    {
        $invitation = Invitation::factory()->create();

        $this->post($invitation->rsvpLink(), $this->fullFormPayload($invitation, ['rsvp_status' => 'diwakilkan']))
            ->assertSessionHasErrors(['rep_name', 'rep_job_title', 'rep_role', 'rep_email', 'rep_phone']);

        $this->assertSame('belum_menjawab', $invitation->fresh()->rsvp_status);
    }

    public function test_represented_answer_waits_for_curation_and_notifies_representative(): void
    {
        Mail::fake();
        $invitation = Invitation::factory()->create(['email' => 'pejabat@kl.go.id']);

        $this->post($invitation->rsvpLink(), $this->fullFormPayload($invitation, [
            'rsvp_status' => 'diwakilkan',
            'rep_name' => 'Sari Wakil',
            'rep_job_title' => 'Staf Ahli',
            'rep_role' => 'Mewakili dalam sesi panel',
            'rep_email' => 'Sari@KL.go.id',
            'rep_phone' => '+62813000000',
        ]))->assertRedirect();

        $invitation->refresh();
        $this->assertSame('menunggu', $invitation->curation_status);
        $this->assertSame('sari@kl.go.id', $invitation->rep_email);
        $this->assertSame('Menunggu kurasi', $invitation->statusLabel());

        Mail::assertQueued(InvitationResponseReceived::class, fn ($mail) => $mail->hasTo('sari@kl.go.id'));
        Mail::assertQueued(InvitationResponseReceived::class, fn ($mail) => $mail->hasTo('pejabat@kl.go.id'));
    }

    public function test_short_form_requires_aide_and_sends_confirmation_to_aide(): void
    {
        Mail::fake();
        $invitation = Invitation::factory()->stateOfficial()->create(['aide_email' => 'protokol@kementerian.go.id']);

        $payload = [
            'form_token' => Crypt::encryptString((string) now()->subSeconds(30)->timestamp),
            'full_name' => $invitation->full_name,
            'job_title' => $invitation->job_title,
            'organization' => $invitation->organization,
            'rsvp_status' => 'hadir',
            'consent' => '1',
        ];

        $this->post($invitation->rsvpLink(), $payload)->assertSessionHasErrors(['aide_name', 'aide_phone', 'aide_email']);

        $this->post($invitation->rsvpLink(), $payload + [
            'aide_name' => 'Protokol Menteri',
            'aide_phone' => '+62811222333',
            'aide_email' => 'protokol@kementerian.go.id',
        ])->assertRedirect();

        $this->assertSame('hadir', $invitation->fresh()->rsvp_status);
        Mail::assertQueued(InvitationResponseReceived::class, 1);
        Mail::assertQueued(InvitationResponseReceived::class, fn ($mail) => $mail->hasTo('protokol@kementerian.go.id'));
    }

    public function test_declining_clears_previous_representative(): void
    {
        Mail::fake();
        $invitation = Invitation::factory()->representedPendingCuration()->create();

        $this->post($invitation->rsvpLink(), $this->fullFormPayload($invitation, [
            'rsvp_status' => 'tidak_hadir',
            'decline_reason' => 'Bertugas ke luar negeri',
            'wants_materials' => '1',
        ]))->assertRedirect();

        $invitation->refresh();
        $this->assertSame('tidak_hadir', $invitation->rsvp_status);
        $this->assertNull($invitation->rep_name);
        $this->assertNull($invitation->curation_status);
        $this->assertTrue($invitation->wants_materials);
    }

    public function test_mou_partner_must_provide_signatory(): void
    {
        $invitation = Invitation::factory()->create(['category' => 'mitra_mou', 'tier' => 'vip']);

        $this->post($invitation->rsvpLink(), $this->fullFormPayload($invitation, ['rsvp_status' => 'hadir']))
            ->assertSessionHasErrors(['signatory_name', 'signatory_job_title']);
    }

    public function test_confirmation_email_for_representative_does_not_mention_category(): void
    {
        $invitation = Invitation::factory()->representedPendingCuration()->create(['tier' => 'vip']);

        $html = (new InvitationResponseReceived($invitation))->render();

        $this->assertStringContainsString($invitation->rep_name, $html);
        $this->assertStringContainsString('dikonfirmasi panitia', $html);
        $this->assertStringNotContainsString('VIP', $html);
    }
}
