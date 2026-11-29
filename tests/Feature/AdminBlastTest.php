<?php

namespace Tests\Feature;

use App\Mail\BlastMessage;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminBlastTest extends TestCase
{
    use RefreshDatabase;

    private function makeRegistration(string $name, string $email): Registration
    {
        return Registration::create([
            'reg_code' => 'SEZ-GEN-2026-'.random_int(1000, 9999),
            'type' => 'umum',
            'full_name' => $name,
            'job_title' => 'Analis',
            'organization' => 'Kementerian Contoh',
            'email' => $email,
            'phone' => '+628111111111',
        ]);
    }

    private function asAdmin(): self
    {
        return $this->withSession(['admin_authenticated' => true]);
    }

    public function test_guest_cannot_blast(): void
    {
        Mail::fake();
        $registration = $this->makeRegistration('Budi', 'budi@example.com');

        $this->postJson(route('admin.blast'), [
            'ids' => [$registration->id],
            'subject' => 'Halo',
            'body' => 'Isi',
        ])->assertUnauthorized();

        Mail::assertNothingOutgoing();
    }

    public function test_blast_queues_one_personalized_email_per_selected_participant(): void
    {
        Mail::fake();
        $budi = $this->makeRegistration('Budi Santoso', 'budi@example.com');
        $siti = $this->makeRegistration('Siti Aminah', 'siti@example.com');
        $notSelected = $this->makeRegistration('Tidak Dipilih', 'lain@example.com');

        $this->asAdmin()->postJson(route('admin.blast'), [
            'ids' => [$budi->id, $siti->id],
            'subject' => 'Undangan untuk {nama}',
            'body' => 'Yth. {nama} dari {instansi}, kode Anda {kode}.',
        ])->assertOk()->assertJson(['success' => true, 'count' => 2]);

        Mail::assertQueuedCount(2);
        Mail::assertQueued(BlastMessage::class, fn (BlastMessage $mail) => $mail->hasTo('budi@example.com')
            && $mail->envelope()->subject === 'Undangan untuk Budi Santoso');
        Mail::assertQueued(BlastMessage::class, fn (BlastMessage $mail) => $mail->hasTo('siti@example.com'));
        Mail::assertNotQueued(BlastMessage::class, fn (BlastMessage $mail) => $mail->hasTo($notSelected->email));
    }

    public function test_blast_body_is_personalized_and_html_escaped(): void
    {
        $registration = $this->makeRegistration('Budi <b>Santoso</b>', 'budi@example.com');

        $html = (new BlastMessage($registration, 'Subjek', "Halo {nama}\nKode: {kode}"))->render();

        $this->assertStringContainsString('Halo Budi &lt;b&gt;Santoso&lt;/b&gt;<br />', $html);
        $this->assertStringContainsString($registration->reg_code, $html);
    }

    public function test_test_mode_sends_single_email_to_committee_address_only(): void
    {
        Mail::fake();
        config(['mail.from.address' => 'panitia@example.com']);
        $budi = $this->makeRegistration('Budi', 'budi@example.com');
        $siti = $this->makeRegistration('Siti', 'siti@example.com');

        $this->asAdmin()->postJson(route('admin.blast'), [
            'ids' => [$budi->id, $siti->id],
            'subject' => 'Uji {nama}',
            'body' => 'Isi uji',
            'test' => true,
        ])->assertOk()->assertJson(['success' => true]);

        Mail::assertSentCount(1);
        Mail::assertSent(BlastMessage::class, fn (BlastMessage $mail) => $mail->hasTo('panitia@example.com'));
        Mail::assertNothingQueued();
    }

    public function test_blast_requires_subject_body_and_recipients(): void
    {
        Mail::fake();

        $this->asAdmin()->postJson(route('admin.blast'), [
            'ids' => [],
            'subject' => '',
            'body' => '',
        ])->assertUnprocessable()->assertJsonValidationErrors(['ids', 'subject', 'body']);

        Mail::assertNothingOutgoing();
    }

    public function test_registration_form_no_longer_stores_business_matching(): void
    {
        Mail::fake();

        $this->postJson(route('api.register'), [
            'type' => 'umum',
            'full_name' => 'Peserta Baru',
            'job_title' => 'Staf',
            'organization' => 'Instansi',
            'email' => 'baru@example.com',
            'phone' => '+628122222222',
            'category_type' => 'Kementerian / Lembaga Pemerintah',
            'business_matching_need' => true,
        ])->assertOk();

        $this->assertFalse((bool) Registration::where('email', 'baru@example.com')->value('business_matching_need'));
    }
}
