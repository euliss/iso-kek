<?php

namespace Tests\Feature;

use App\Jobs\SendBlastDelivery;
use App\Mail\BlastMessage;
use App\Models\BlastCampaign;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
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
        Queue::fake();
        Mail::fake();
        $registration = $this->makeRegistration('Budi', 'budi@example.com');

        $this->postJson(route('admin.blast'), [
            'ids' => [$registration->id],
            'subject' => 'Halo',
            'body' => 'Isi',
        ])->assertUnauthorized();

        Queue::assertNothingPushed();
        Mail::assertNothingOutgoing();
    }

    public function test_manual_blast_logs_campaign_and_queues_one_job_per_selected_participant(): void
    {
        Queue::fake();
        $budi = $this->makeRegistration('Budi Santoso', 'budi@example.com');
        $siti = $this->makeRegistration('Siti Aminah', 'siti@example.com');
        $this->makeRegistration('Tidak Dipilih', 'lain@example.com');

        $this->asAdmin()->postJson(route('admin.blast'), [
            'ids' => [$budi->id, $siti->id],
            'subject' => 'Undangan untuk {nama}',
            'body' => 'Yth. {nama} dari {instansi}, kode Anda {kode}.',
        ])->assertOk()->assertJson(['success' => true, 'count' => 2]);

        $campaign = BlastCampaign::sole();
        $this->assertSame(2, $campaign->total);
        $this->assertEqualsCanonicalizing(['budi@example.com', 'siti@example.com'], $campaign->deliveries()->pluck('email')->all());
        Queue::assertPushed(SendBlastDelivery::class, 2);
    }

    public function test_delivery_job_sends_personalized_email_and_marks_it_sent(): void
    {
        Mail::fake();
        $budi = $this->makeRegistration('Budi Santoso', 'budi@example.com');
        $campaign = BlastCampaign::create(['subject' => 'Undangan untuk {nama}', 'body' => 'Kode {kode}', 'audience' => 'tes', 'total' => 1]);
        $delivery = $campaign->deliveries()->create([
            'recipient_type' => 'registration', 'recipient_id' => $budi->id, 'name' => $budi->full_name, 'email' => $budi->email,
        ]);

        (new SendBlastDelivery($delivery))->handle();
        (new SendBlastDelivery($delivery))->handle();

        Mail::assertSentCount(1);
        Mail::assertSent(BlastMessage::class, fn (BlastMessage $mail) => $mail->hasTo('budi@example.com')
            && $mail->envelope()->subject === 'Undangan untuk Budi Santoso');
        $this->assertSame('sent', $delivery->fresh()->status);
        $this->assertNotNull($delivery->fresh()->sent_at);
    }

    public function test_blast_body_is_personalized_escaped_and_links_clickable(): void
    {
        $html = (new BlastMessage('Subjek', "Halo {nama}\nBuka https://contoh.test/undangan/abc.", ['{nama}' => 'Budi <b>Santoso</b>']))->render();

        $this->assertStringContainsString('Halo Budi &lt;b&gt;Santoso&lt;/b&gt;<br />', $html);
        $this->assertStringContainsString('<a href="https://contoh.test/undangan/abc"', $html);
    }

    public function test_test_mode_sends_single_email_to_committee_address_only(): void
    {
        Mail::fake();
        Queue::fake();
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
        Queue::assertNothingPushed();
        $this->assertSame(0, BlastCampaign::count());
    }

    public function test_blast_requires_subject_body_and_recipients(): void
    {
        Queue::fake();

        $this->asAdmin()->postJson(route('admin.blast'), [
            'ids' => [],
            'subject' => '',
            'body' => '',
        ])->assertUnprocessable()->assertJsonValidationErrors(['ids', 'subject', 'body']);

        Queue::assertNothingPushed();
    }
}
