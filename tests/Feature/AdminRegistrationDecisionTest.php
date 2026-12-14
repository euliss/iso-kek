<?php

namespace Tests\Feature;

use App\Mail\AlreadyRegistered;
use App\Mail\RegistrationApproved;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminRegistrationDecisionTest extends TestCase
{
    use RefreshDatabase;

    private function registration(string $email, string $status = 'under_review'): Registration
    {
        return Registration::create([
            'reg_code' => Registration::generateRegCode('umum'),
            'type' => 'umum',
            'full_name' => 'Peserta '.$email,
            'job_title' => 'Analis',
            'organization' => 'Instansi Contoh',
            'email' => $email,
            'phone' => '+6281234567890',
            'email_lang' => 'id',
            'status' => $status,
        ]);
    }

    public function test_new_registration_defaults_to_under_review(): void
    {
        $this->assertSame('under_review', $this->registration('baru@example.com')->refresh()->status);
    }

    public function test_guest_cannot_decide(): void
    {
        Mail::fake();
        $registration = $this->registration('a@example.com');

        $this->post(route('admin.registrations.decide'), ['ids' => [$registration->id], 'decision' => 'approve'])
            ->assertRedirect(route('admin.login'));

        $this->assertSame('under_review', $registration->refresh()->status);
        Mail::assertNothingOutgoing();
    }

    public function test_approving_sends_registered_email_once(): void
    {
        Mail::fake();
        $registration = $this->registration('a@example.com');

        $this->withSession(['admin_authenticated' => true])
            ->post(route('admin.registrations.decide'), ['ids' => [$registration->id], 'decision' => 'approve'])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame('approved', $registration->refresh()->status);
        $this->assertNotNull($registration->decided_at);
        Mail::assertQueued(RegistrationApproved::class, fn (RegistrationApproved $mail) => $mail->hasTo('a@example.com'));

        $this->withSession(['admin_authenticated' => true])
            ->post(route('admin.registrations.decide'), ['ids' => [$registration->id], 'decision' => 'approve']);

        Mail::assertQueuedCount(1);
    }

    public function test_moving_online_approves_and_emails_online_notice(): void
    {
        Mail::fake();
        $pending = $this->registration('a@example.com');
        $approvedOffline = $this->registration('b@example.com', 'approved');
        $alreadyOnline = $this->registration('c@example.com', 'approved');
        $alreadyOnline->update(['attendance_type' => 'daring']);

        $this->withSession(['admin_authenticated' => true])
            ->post(route('admin.registrations.decide'), [
                'ids' => [$pending->id, $approvedOffline->id, $alreadyOnline->id],
                'decision' => 'online',
            ])->assertSessionHas('success');

        $this->assertSame(['approved', 'approved', 'approved'], Registration::orderBy('id')->pluck('status')->all());
        $this->assertSame(['daring', 'daring', 'daring'], Registration::orderBy('id')->pluck('attendance_type')->all());
        Mail::assertQueued(RegistrationApproved::class, 2);
        Mail::assertNotQueued(RegistrationApproved::class, fn (RegistrationApproved $mail) => $mail->hasTo('c@example.com'));

        $html = (new RegistrationApproved($pending->refresh()))->render();
        $this->assertStringContainsString('peserta daring', $html);
    }

    public function test_reject_is_no_longer_a_valid_decision(): void
    {
        $registration = $this->registration('a@example.com');

        $this->withSession(['admin_authenticated' => true])
            ->post(route('admin.registrations.decide'), ['ids' => [$registration->id], 'decision' => 'reject'])
            ->assertSessionHasErrors('decision');

        $this->assertSame('under_review', $registration->refresh()->status);
    }

    public function test_decision_requires_valid_input(): void
    {
        $this->withSession(['admin_authenticated' => true])
            ->post(route('admin.registrations.decide'), ['ids' => [], 'decision' => 'hapus'])
            ->assertSessionHasErrors(['ids', 'decision']);
    }

    public function test_approved_email_has_code_and_event_details(): void
    {
        $registration = $this->registration('a@example.com', 'approved');

        $html = (new RegistrationApproved($registration))->render();

        $this->assertStringContainsString($registration->reg_code, $html);
        $this->assertStringContainsString('Senin, 21 Desember 2026', $html);
        $this->assertStringContainsString('resmi terdaftar', $html);
        $this->assertStringNotContainsString('peserta daring', $html);
        $this->assertStringContainsString('Tunjukkan kode ini di meja registrasi', $html);
        $this->assertStringNotContainsString(route('live'), $html);
        $this->assertSame('[Indonesia SEZ Outlook 2027] Pendaftaran Disetujui', (new RegistrationApproved($registration))->envelope()->subject);
        $this->assertStringContainsString('Hotel Borobudur Jakarta', $html);
        $this->assertStringContainsString('Bahasa Indonesia', $html);
    }

    public function test_online_approved_email_shows_online_venue_in_english(): void
    {
        $registration = $this->registration('b@example.com', 'approved');
        $registration->update(['attendance_type' => 'daring', 'email_lang' => 'en']);

        $html = (new RegistrationApproved($registration))->render();

        $this->assertStringContainsString('Online via live stream', $html);
        $this->assertStringContainsString('unable to accommodate your in-person attendance', $html);
        $this->assertStringContainsString(route('live'), $html);
        $this->assertStringContainsString('Online Participant', (new RegistrationApproved($registration))->envelope()->subject);
        $this->assertStringNotContainsString('Hotel Borobudur Jakarta', $html);
        $this->assertStringNotContainsString('registration desk', $html);
        $this->assertStringContainsString('National Council for Special Economic Zones', $html);
    }

    public function test_duplicate_email_notice_follows_current_status(): void
    {
        $html = (new AlreadyRegistered($this->registration('a@example.com')))->render();

        $this->assertStringContainsString('masih diverifikasi panitia', $html);
    }

    public function test_dashboard_shows_decision_buttons(): void
    {
        $this->registration('a@example.com');

        $this->withSession(['admin_authenticated' => true])
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Menunggu verifikasi')
            ->assertSee('Setujui terpilih')
            ->assertSee('Alihkan ke daring')
            ->assertDontSee('Tolak terpilih');
    }

    public function test_dashboard_shows_email_language_of_each_registrant(): void
    {
        $this->registration('indo@example.com');
        $this->registration('asing@example.com')->update(['email_lang' => 'en']);

        $this->withSession(['admin_authenticated' => true])
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Bahasa')
            ->assertSee('ID · Indonesia')
            ->assertSee('EN · English');
    }
}
