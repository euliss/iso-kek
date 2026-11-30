<?php

namespace Tests\Feature;

use App\Mail\AlreadyRegistered;
use App\Mail\RegistrationApproved;
use App\Mail\RegistrationRejected;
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

    public function test_bulk_reject_only_emails_changed_registrations(): void
    {
        Mail::fake();
        $pending = $this->registration('a@example.com');
        $alreadyRejected = $this->registration('b@example.com', 'rejected');
        $approved = $this->registration('c@example.com', 'approved');

        $this->withSession(['admin_authenticated' => true])
            ->post(route('admin.registrations.decide'), [
                'ids' => [$pending->id, $alreadyRejected->id, $approved->id],
                'decision' => 'reject',
            ])->assertSessionHas('success');

        $this->assertSame(['rejected', 'rejected', 'rejected'], Registration::orderBy('id')->pluck('status')->all());
        Mail::assertQueued(RegistrationRejected::class, 2);
        Mail::assertNotQueued(RegistrationRejected::class, fn (RegistrationRejected $mail) => $mail->hasTo('b@example.com'));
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
        $this->assertStringContainsString('Selasa, 8 Desember 2026', $html);
        $this->assertStringContainsString('resmi terdaftar', $html);
    }

    public function test_rejected_email_is_polite_and_has_no_event_details(): void
    {
        $html = (new RegistrationRejected($this->registration('a@example.com', 'rejected')))->render();

        $this->assertStringContainsString('belum dapat kami setujui', $html);
        $this->assertStringNotContainsString('Detail acara', $html);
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
            ->assertSee('Setujui terpilih');
    }
}
