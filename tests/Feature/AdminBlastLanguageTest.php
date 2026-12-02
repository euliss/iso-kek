<?php

namespace Tests\Feature;

use App\Jobs\SendBlastDelivery;
use App\Mail\BlastMessage;
use App\Models\BlastCampaign;
use App\Models\Invitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class AdminBlastLanguageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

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
            'source' => 'invitations',
            'subject' => 'Undangan untuk {nama}', 'body' => 'Yth. {nama}, silakan konfirmasi.',
            'subject_en' => 'Invitation for {nama}', 'body_en' => 'Dear {nama}, please confirm.',
            'confirm_count' => 2,
        ], $overrides);
    }

    private function deliverAll(): void
    {
        BlastCampaign::sole()->deliveries->each(fn ($delivery) => (new SendBlastDelivery($delivery))->handle());
    }

    public function test_each_recipient_gets_the_version_in_their_language(): void
    {
        Invitation::factory()->create(['full_name' => 'Budi', 'email' => 'budi@kl.go.id', 'email_lang' => 'id']);
        Invitation::factory()->create(['full_name' => 'Tanaka', 'email' => 'tanaka@embassy.test', 'email_lang' => 'en']);

        $this->asAdmin()->post(route('admin.blasts.send'), $this->payload())->assertSessionHasNoErrors();
        $this->deliverAll();

        Mail::assertSent(BlastMessage::class, fn (BlastMessage $mail) => $mail->hasTo('budi@kl.go.id')
            && $mail->envelope()->subject === 'Undangan untuk Budi' && $mail->lang === 'id');
        Mail::assertSent(BlastMessage::class, fn (BlastMessage $mail) => $mail->hasTo('tanaka@embassy.test')
            && $mail->envelope()->subject === 'Invitation for Tanaka' && $mail->lang === 'en'
            && str_contains($mail->render(), 'Organizing Committee'));
    }

    public function test_english_recipient_falls_back_to_indonesian_and_preview_warns(): void
    {
        Invitation::factory()->create(['email' => 'tanaka@embassy.test', 'email_lang' => 'en']);

        $this->asAdmin()->postJson(route('admin.blasts.preview'), $this->payload(['subject_en' => '', 'body_en' => '']))
            ->assertOk()
            ->assertJsonPath('languages.en', 1)
            ->assertJsonCount(1, 'previews')
            ->assertJsonPath('warnings', fn (array $warnings) => collect($warnings)->contains(fn ($text) => str_contains($text, 'versi English belum diisi')));

        $this->post(route('admin.blasts.send'), $this->payload(['subject_en' => '', 'body_en' => '', 'confirm_count' => 1]))->assertSessionHasNoErrors();
        $this->deliverAll();

        Mail::assertSent(BlastMessage::class, fn (BlastMessage $mail) => $mail->lang === 'id' && str_starts_with($mail->envelope()->subject, 'Undangan'));
    }

    public function test_preview_returns_both_versions(): void
    {
        Invitation::factory()->create();

        $this->asAdmin()->postJson(route('admin.blasts.preview'), $this->payload())
            ->assertOk()
            ->assertJsonCount(2, 'previews')
            ->assertJsonPath('previews.1.label', 'English')
            ->assertJsonPath('previews.1.html', fn (string $html) => str_contains($html, 'please confirm'));
    }

    public function test_english_version_needs_both_subject_and_message(): void
    {
        Invitation::factory()->create();

        $this->asAdmin()->post(route('admin.blasts.send'), $this->payload(['body_en' => '', 'confirm_count' => 1]))
            ->assertSessionHasErrors('body_en');
    }

    public function test_test_send_delivers_both_versions_to_committee(): void
    {
        Invitation::factory()->create();

        $this->asAdmin()->post(route('admin.blasts.send'), $this->payload(['test' => 1]))
            ->assertSessionHas('success', fn (string $message) => str_contains($message, '2 email uji'));

        Mail::assertSent(BlastMessage::class, 2);
    }

    public function test_broken_app_url_is_flagged_in_production(): void
    {
        config(['app.url' => 'https//iso.kek.go.id']);
        $this->app->detectEnvironment(fn () => 'production');

        $this->asAdmin()->get(route('admin.blasts.index'))
            ->assertSee('APP_URL di file .env server tidak valid');
    }
}
