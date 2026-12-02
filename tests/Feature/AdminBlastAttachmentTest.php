<?php

namespace Tests\Feature;

use App\Jobs\SendBlastDelivery;
use App\Mail\BlastMessage;
use App\Models\BlastCampaign;
use App\Models\Invitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBlastAttachmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Queue::fake();
        Mail::fake();
    }

    private function asAdmin(): self
    {
        return $this->withSession(['admin_authenticated' => true]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'source' => 'invitations', 'subject' => 'Undangan', 'body' => 'Terlampir rundown acara.', 'confirm_count' => 1,
        ], $overrides);
    }

    public function test_attachment_is_stored_with_campaign_and_sent_to_each_recipient(): void
    {
        Invitation::factory()->create(['email' => 'pejabat@kl.go.id']);

        $this->asAdmin()->post(route('admin.blasts.send'), $this->payload([
            'attachments' => [UploadedFile::fake()->create('Rundown ISBF 2026.pdf', 200, 'application/pdf')],
        ]))->assertRedirect()->assertSessionHasNoErrors();

        $campaign = BlastCampaign::sole();
        $this->assertCount(1, $campaign->attachments);
        $file = $campaign->attachments[0];
        $this->assertSame('Rundown ISBF 2026.pdf', $file['name']);
        Storage::disk('local')->assertExists($file['path']);
        $this->assertNull(session('blast_attachments'));

        (new SendBlastDelivery($campaign->deliveries()->sole()))->handle();

        Mail::assertSent(BlastMessage::class, fn (BlastMessage $mail) => $mail->hasTo('pejabat@kl.go.id')
            && $mail->hasAttachment(Attachment::fromStorageDisk('local', $file['path'])->as('Rundown ISBF 2026.pdf')->withMime('application/pdf')));

        $this->asAdmin()->get(route('admin.blasts.show', $campaign))->assertSee('Rundown ISBF 2026.pdf');
    }

    public function test_attachment_from_test_send_is_kept_for_the_real_send(): void
    {
        Invitation::factory()->create();

        $this->asAdmin()->post(route('admin.blasts.send'), $this->payload([
            'test' => 1,
            'attachments' => [UploadedFile::fake()->create('brosur.pdf', 100, 'application/pdf')],
        ]))->assertSessionHasNoErrors();

        Mail::assertSent(BlastMessage::class, fn (BlastMessage $mail) => count($mail->files) === 1);
        $this->assertCount(1, session('blast_attachments'));
        $this->get(route('admin.blasts.index'))->assertSee('brosur.pdf');

        $this->post(route('admin.blasts.send'), $this->payload())->assertSessionHasNoErrors();

        $this->assertSame('brosur.pdf', BlastCampaign::sole()->attachments[0]['name']);
    }

    public function test_staged_attachment_can_be_removed(): void
    {
        Invitation::factory()->create();

        $this->asAdmin()->post(route('admin.blasts.send'), $this->payload([
            'test' => 1,
            'attachments' => [UploadedFile::fake()->create('salah.pdf', 100, 'application/pdf')],
        ]));
        $path = session('blast_attachments')[0]['path'];

        $this->post(route('admin.blasts.send'), $this->payload(['remove_attachments' => [$path]]))->assertSessionHasNoErrors();

        Storage::disk('local')->assertMissing($path);
        $this->assertNull(BlastCampaign::sole()->attachments);
    }

    public function test_attachment_type_and_count_are_limited(): void
    {
        Invitation::factory()->create();

        $this->asAdmin()->post(route('admin.blasts.send'), $this->payload([
            'attachments' => [UploadedFile::fake()->create('program.exe', 10)],
        ]))->assertSessionHasErrors('attachments.0');

        $this->post(route('admin.blasts.send'), $this->payload([
            'attachments' => array_map(fn (int $i) => UploadedFile::fake()->create("file{$i}.pdf", 10, 'application/pdf'), range(1, 4)),
        ]))->assertSessionHasErrors('attachments');

        $this->assertSame(0, BlastCampaign::count());
    }
}
