<?php

namespace Tests\Feature;

use App\Jobs\SendBlastDelivery;
use App\Mail\BlastMessage;
use App\Models\BlastCampaign;
use App\Models\Invitation;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use RuntimeException;
use Tests\TestCase;

class AdminBlastCampaignTest extends TestCase
{
    use RefreshDatabase;

    private function asAdmin(): self
    {
        return $this->withSession(['admin_authenticated' => true]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.blasts.index'))->assertRedirect(route('admin.login'));
    }

    public function test_preview_filters_invitations_by_category_and_verification(): void
    {
        Invitation::factory()->approved()->create(['category' => 'pejabat_pemerintahan', 'rsvp_status' => 'hadir', 'email' => 'disetujui@kl.go.id']);
        Invitation::factory()->create(['category' => 'pejabat_pemerintahan', 'rsvp_status' => 'hadir']);
        Invitation::factory()->approved()->create(['category' => 'mitra_mou', 'rsvp_status' => 'hadir']);

        $this->asAdmin()->postJson(route('admin.blasts.preview'), [
            'source' => 'invitations',
            'categories' => ['pejabat_pemerintahan'],
            'approvals' => ['disetujui'],
            'subject' => 'Undangan {nama}',
            'body' => 'Silakan konfirmasi: {link}',
        ])
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('recipients.0.email', 'disetujui@kl.go.id')
            ->assertJsonPath('audience', fn (string $label) => str_contains($label, 'Disetujui'))
            ->assertJsonPath('previews.0.html', fn (string $html) => str_contains($html, '/und-tamu'));
    }

    public function test_preview_filters_online_guests_and_link(): void
    {
        Invitation::factory()->approved()->create(['entry_link' => 'tamu', 'rsvp_status' => 'hadir', 'attendance_mode' => 'daring', 'email' => 'daring@kl.go.id']);
        Invitation::factory()->approved()->create(['rsvp_status' => 'hadir', 'attendance_mode' => 'luring']);
        Invitation::factory()->viaVipLink()->approved()->create(['attendance_mode' => 'daring']);

        $this->asAdmin()->postJson(route('admin.blasts.preview'), [
            'source' => 'invitations', 'modes' => ['daring'], 'links' => ['tamu'],
        ])
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('recipients.0.email', 'daring@kl.go.id');
    }

    public function test_old_status_filters_are_rejected(): void
    {
        $this->asAdmin()->postJson(route('admin.blasts.preview'), ['source' => 'invitations', 'answers' => ['belum_menjawab']])
            ->assertUnprocessable();
    }

    public function test_represented_invitation_is_emailed_through_representative_with_aide_in_cc(): void
    {
        Invitation::factory()->representedPendingCuration()->create([
            'rep_email' => 'wakil@kl.go.id',
            'aide_email' => 'ajudan@kl.go.id',
            'curation_status' => 'terkurasi',
        ]);

        $this->asAdmin()->postJson(route('admin.blasts.preview'), ['source' => 'invitations', 'answers' => ['diwakilkan']])
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('recipients.0.email', 'wakil@kl.go.id')
            ->assertJsonPath('recipients.0.cc', 'ajudan@kl.go.id');
    }

    public function test_preview_filters_public_registrants_by_verification_and_mode(): void
    {
        foreach ([['a@x.test', 'approved', 'daring'], ['b@x.test', 'approved', 'luring'], ['c@x.test', 'under_review', 'daring']] as $i => [$email, $status, $mode]) {
            Registration::create([
                'reg_code' => 'SEZ-GEN-2026-000'.$i, 'type' => 'umum', 'full_name' => 'Peserta '.$i, 'job_title' => 'Staf',
                'organization' => 'Instansi', 'email' => $email, 'phone' => '+62811111111', 'status' => $status, 'attendance_type' => $mode,
            ]);
        }

        $this->asAdmin()->postJson(route('admin.blasts.preview'), [
            'source' => 'registrations', 'public_statuses' => ['approved'], 'public_modes' => ['daring'],
        ])
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('recipients.0.email', 'a@x.test');
    }

    public function test_index_shows_counts_next_to_filters(): void
    {
        Invitation::factory()->approved()->count(2)->create(['rsvp_status' => 'hadir']);

        $this->asAdmin()->get(route('admin.blasts.index'))
            ->assertOk()
            ->assertSee('Menunggu verifikasi')
            ->assertSee('Disetujui <span class="text-slate-400 tabular-nums">(2)</span>', false)
            ->assertDontSee('Menunggu kurasi')
            ->assertDontSee('Belum menjawab');
    }

    public function test_preview_warns_that_link_is_empty_for_public_registrations(): void
    {
        $this->asAdmin()->postJson(route('admin.blasts.preview'), ['source' => 'registrations', 'body' => 'Link: {link}'])
            ->assertOk()
            ->assertJsonPath('warnings.0', fn (string $warning) => str_contains($warning, '{link}'));
    }

    public function test_send_refuses_when_recipient_count_changed_since_preview(): void
    {
        Queue::fake();
        Invitation::factory()->count(2)->create();

        $this->asAdmin()->post(route('admin.blasts.send'), [
            'source' => 'invitations', 'subject' => 'Halo', 'body' => 'Isi', 'confirm_count' => 1,
        ])->assertSessionHasErrors('source');

        $this->assertSame(0, BlastCampaign::count());
        Queue::assertNothingPushed();
    }

    public function test_send_creates_campaign_and_queues_deliveries(): void
    {
        Queue::fake();
        Invitation::factory()->count(2)->create();

        $response = $this->asAdmin()->post(route('admin.blasts.send'), [
            'source' => 'invitations', 'subject' => 'Undangan {nama}', 'body' => '{link}', 'confirm_count' => 2,
        ]);

        $campaign = BlastCampaign::sole();
        $response->assertRedirect(route('admin.blasts.show', $campaign));
        $this->assertSame(2, $campaign->deliveries()->where('status', 'queued')->count());
        Queue::assertPushed(SendBlastDelivery::class, 2);

        $this->asAdmin()->get(route('admin.blasts.show', $campaign))->assertOk()->assertSee('Undangan {nama}');
    }

    public function test_delivery_email_contains_the_shared_confirmation_link(): void
    {
        Mail::fake();
        Queue::fake();
        $invitation = Invitation::factory()->create(['email' => 'pejabat@kl.go.id']);

        $this->asAdmin()->post(route('admin.blasts.send'), [
            'source' => 'invitations', 'subject' => 'Undangan', 'body' => 'Konfirmasi: {link}', 'confirm_count' => 1,
        ]);

        $delivery = BlastCampaign::sole()->deliveries()->sole();
        (new SendBlastDelivery($delivery))->handle();

        Mail::assertSent(BlastMessage::class, fn (BlastMessage $mail) => $mail->hasTo('pejabat@kl.go.id')
            && str_contains($mail->render(), $invitation->rsvpLink()));
    }

    public function test_failed_delivery_is_logged_and_can_be_retried(): void
    {
        Queue::fake();
        $invitation = Invitation::factory()->create();
        $campaign = BlastCampaign::create(['subject' => 'S', 'body' => 'B', 'audience' => 'tes', 'total' => 1]);
        $delivery = $campaign->deliveries()->create([
            'recipient_type' => 'invitation', 'recipient_id' => $invitation->id, 'name' => 'X', 'email' => $invitation->email,
        ]);

        (new SendBlastDelivery($delivery))->failed(new RuntimeException('535 Username and Password not accepted'));
        $this->assertSame('failed', $delivery->fresh()->status);
        $this->assertStringContainsString('535', $delivery->fresh()->error);

        $this->asAdmin()->post(route('admin.blasts.retry', $campaign))->assertRedirect();

        $this->assertSame('queued', $delivery->fresh()->status);
        Queue::assertPushed(SendBlastDelivery::class, 1);
    }

    public function test_delivery_to_deleted_recipient_is_marked_failed_without_sending(): void
    {
        Mail::fake();
        $invitation = Invitation::factory()->create();
        $campaign = BlastCampaign::create(['subject' => 'S', 'body' => 'B', 'audience' => 'tes', 'total' => 1]);
        $delivery = $campaign->deliveries()->create([
            'recipient_type' => 'invitation', 'recipient_id' => $invitation->id, 'name' => 'X', 'email' => $invitation->email,
        ]);
        $invitation->delete();

        (new SendBlastDelivery($delivery))->handle();

        Mail::assertNothingSent();
        $this->assertSame('failed', $delivery->fresh()->status);
    }
}
