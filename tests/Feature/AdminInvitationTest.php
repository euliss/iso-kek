<?php

namespace Tests\Feature;

use App\Mail\InvitationResponseReceived;
use App\Mail\RepresentativeCurated;
use App\Models\Invitation;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminInvitationTest extends TestCase
{
    use RefreshDatabase;

    private function asAdmin(): self
    {
        return $this->withSession(['admin_authenticated' => true]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $invitation = Invitation::factory()->viaVipLink()->create();

        $this->get(route('admin.invitations.index'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.invitations.decide', $invitation), ['decision' => 'approve'])->assertRedirect(route('admin.login'));
        $this->assertSame('menunggu', $invitation->refresh()->approval_status);
    }

    public function test_index_shows_shared_links_and_pending_queue(): void
    {
        Invitation::factory()->viaVipLink()->create(['full_name' => 'Menteri Antre']);
        Invitation::factory()->approved()->create(['full_name' => 'Sudah Disetujui']);

        $this->asAdmin()->get(route('admin.invitations.index', ['approval' => 'menunggu']))
            ->assertOk()
            ->assertSee('/und-vip')
            ->assertSee('/und-tamu')
            ->assertSee('Menteri Antre')
            ->assertDontSee('Sudah Disetujui')
            ->assertDontSee('Import dari Excel')
            ->assertSee('Alihkan ke daring');
    }

    public function test_index_shows_email_language_of_each_guest(): void
    {
        Invitation::factory()->create(['full_name' => 'Tamu Asing', 'email_lang' => 'en']);
        Invitation::factory()->create(['full_name' => 'Tamu Lokal', 'email_lang' => 'id']);

        $this->asAdmin()->get(route('admin.invitations.index'))
            ->assertOk()
            ->assertSee('EN · English')
            ->assertSee('ID · Indonesia');
    }

    public function test_approving_sets_category_and_tier_and_sends_confirmation_once(): void
    {
        Mail::fake();
        $invitation = Invitation::factory()->viaVipLink()->create();

        $this->asAdmin()->post(route('admin.invitations.decide', $invitation), [
            'decision' => 'approve', 'category' => 'pejabat_negara', 'tier' => 'vvip', 'protocol_order' => 2,
        ])->assertRedirect()->assertSessionHas('success');

        $invitation->refresh();
        $this->assertSame('disetujui', $invitation->approval_status);
        $this->assertSame('pejabat_negara', $invitation->category);
        $this->assertSame('vvip', $invitation->tier);
        $this->assertSame(2, $invitation->protocol_order);
        Mail::assertQueued(InvitationResponseReceived::class, fn (InvitationResponseReceived $mail) => $mail->hasTo($invitation->aide_email));

        $this->asAdmin()->post(route('admin.invitations.decide', $invitation), [
            'decision' => 'approve', 'category' => 'pejabat_negara', 'tier' => 'vip',
        ]);

        $this->assertSame('vip', $invitation->refresh()->tier);
        Mail::assertQueuedCount(1);
    }

    public function test_approving_represented_answer_requires_seat_and_emails_representative(): void
    {
        Mail::fake();
        $invitation = Invitation::factory()->viaVipLink()->representedPendingCuration()->create();

        $this->asAdmin()->post(route('admin.invitations.decide', $invitation), [
            'decision' => 'approve', 'category' => 'vvip', 'tier' => 'vvip',
        ])->assertSessionHasErrorsIn('decision'.$invitation->id, 'rep_tier');

        $this->asAdmin()->post(route('admin.invitations.decide', $invitation), [
            'decision' => 'approve', 'category' => 'vvip', 'tier' => 'vvip', 'rep_tier' => 'vip',
        ])->assertSessionHasNoErrors();

        $invitation->refresh();
        $this->assertSame('terkurasi', $invitation->curation_status);
        $this->assertSame('vip', $invitation->rep_tier);
        Mail::assertQueued(RepresentativeCurated::class, fn (RepresentativeCurated $mail) => $mail->hasTo($invitation->rep_email));
        Mail::assertQueued(InvitationResponseReceived::class, fn (InvitationResponseReceived $mail) => $mail->hasTo($invitation->aide_email));
    }

    public function test_moving_online_approves_and_excludes_from_seat_recap(): void
    {
        Mail::fake();
        $invitation = Invitation::factory()->viaVipLink()->create(['tier' => 'vvip']);

        $this->asAdmin()->post(route('admin.invitations.decide', $invitation), [
            'decision' => 'online', 'category' => 'vvip', 'tier' => 'vvip',
        ])->assertSessionHas('success');

        $invitation->refresh();
        $this->assertSame('disetujui', $invitation->approval_status);
        $this->assertSame('daring', $invitation->attendance_mode);
        Mail::assertQueued(InvitationResponseReceived::class, 1);
        $mail = new InvitationResponseReceived($invitation);
        $html = $mail->render();
        $this->assertStringContainsString('akan kami fasilitasi secara daring', $html);
        $this->assertStringContainsString(route('live'), $html);
        $this->assertStringNotContainsString('Kami menantikan kehadiran', $html);
        $this->assertStringNotContainsString('keterbatasan kapasitas', $html);
        $this->assertStringContainsString('Daring', $mail->envelope()->subject);

        $this->asAdmin()->post(route('admin.invitations.decide', $invitation), [
            'decision' => 'online', 'category' => 'vvip', 'tier' => 'vvip',
        ]);
        Mail::assertQueuedCount(1);

        $seats = $this->asAdmin()->get(route('admin.invitations.index'))->viewData('seats');
        $this->assertSame(0, $seats['vvip']['people']);
    }

    public function test_declined_answer_cannot_be_moved_online_and_reject_is_gone(): void
    {
        $declined = Invitation::factory()->viaVipLink()->create(['rsvp_status' => 'tidak_hadir']);

        $this->asAdmin()->post(route('admin.invitations.decide', $declined), [
            'decision' => 'online', 'category' => 'vvip', 'tier' => 'vvip',
        ])->assertSessionHasErrorsIn('decision'.$declined->id, 'decision');

        $this->asAdmin()->post(route('admin.invitations.decide', $declined), [
            'decision' => 'reject', 'category' => 'vvip', 'tier' => 'vvip',
        ])->assertSessionHasErrorsIn('decision'.$declined->id, 'decision');

        $this->assertSame('menunggu', $declined->refresh()->approval_status);
    }

    public function test_seat_recap_counts_only_approved_guests(): void
    {
        Invitation::factory()->viaVipLink()->create(['tier' => 'vvip', 'companions_count' => 1]);
        Invitation::factory()->viaVipLink()->approved()->create(['tier' => 'vvip', 'companions_count' => 2]);
        Invitation::factory()->viaVipLink()->representedPendingCuration()->approved()->create(['curation_status' => 'terkurasi', 'rep_tier' => 'vip']);
        Registration::create([
            'reg_code' => 'SEZ-INV-2027-0001', 'type' => 'investor', 'full_name' => 'Investor Belum', 'job_title' => 'CEO',
            'organization' => 'PT Contoh', 'email' => 'belum@pt.test', 'phone' => '+6281', 'attendance_type' => 'luring',
        ]);
        Registration::create([
            'reg_code' => 'SEZ-INV-2027-0002', 'type' => 'investor', 'full_name' => 'Investor Setuju', 'job_title' => 'CEO',
            'organization' => 'PT Contoh', 'email' => 'setuju@pt.test', 'phone' => '+6281', 'attendance_type' => 'luring', 'status' => 'approved',
        ]);

        $response = $this->asAdmin()->get(route('admin.invitations.index'))->assertOk();
        $seats = $response->viewData('seats');

        $this->assertSame(['people' => 1, 'companions' => 2], $seats['vvip']);
        $this->assertSame(1, $seats['vip']['people']);
        $this->assertSame(1, $seats['investor']['people']);
    }

    public function test_export_downloads_excel(): void
    {
        Invitation::factory()->viaVipLink()->create();

        $response = $this->asAdmin()->get(route('admin.invitations.export'));

        $response->assertOk();
        $this->assertStringContainsString('Tamu_Undangan_Indonesia_SEZ_Business_Forum_2026_', $response->headers->get('content-disposition'));
    }
}
