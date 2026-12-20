<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\Invitation;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RegistrationWindowTest extends TestCase
{
    use RefreshDatabase;

    private function asAdmin(): self
    {
        return $this->withSession(['admin_authenticated' => true]);
    }

    public function test_forms_are_open_by_default(): void
    {
        $this->get('/daftar/umum')->assertOk()->assertSee('name="full_name"', false);
        $this->get('/und-vip')->assertOk()->assertSee('name="full_name"', false);
        $this->get('/')->assertSee(route('daftar.show', ['type' => 'umum']), false);
    }

    public function test_admin_can_close_and_reopen_online_registration(): void
    {
        Mail::fake();

        $this->asAdmin()->post(route('admin.onsite.window'), ['registration_status' => 'closed'])
            ->assertRedirect(route('admin.onsite.create'))
            ->assertSessionHas('success', fn (string $message): bool => str_contains($message, 'DITUTUP'));

        $this->get('/daftar/umum')->assertForbidden()->assertSee('Pendaftaran online sudah ditutup');
        $this->get('/daftar/investor?lang=en')->assertForbidden()->assertSee('Online registration is closed');
        $this->get('/und-vip')->assertForbidden();
        $this->get('/und-tamu')->assertForbidden();
        $this->get('/daftar/umum?pendamping='.str_repeat('a', 40))->assertForbidden();
        $this->get('/')->assertSee('Pendaftaran online ditutup');

        $this->post('/daftar/umum', [
            'form_token' => Crypt::encryptString((string) now()->subSeconds(30)->timestamp),
            'full_name' => 'Telat Daftar', 'job_title' => 'Staf', 'organization' => 'Contoh', 'email' => 'telat@example.com',
            'phone' => '+62 812 0000 0000', 'email_lang' => 'id', 'category_type' => 'swasta', 'country' => 'ID',
            'info_source' => 'website', 'consent' => '1',
        ])->assertForbidden();
        $this->assertSame(0, Registration::count());

        // Admin dan daftar di tempat tetap berjalan
        $this->asAdmin()->get(route('admin.onsite.create'))->assertOk()->assertSee('Sedang DITUTUP');

        $this->asAdmin()->post(route('admin.onsite.window'), ['registration_status' => 'open']);
        $this->get('/daftar/umum')->assertOk();
    }

    public function test_registration_closes_automatically_at_the_set_time(): void
    {
        $this->travelTo('2026-12-07 22:00:00');
        $this->asAdmin()->post(route('admin.onsite.window'), ['registration_status' => 'open', 'closes_at' => '2026-12-08T00:00'])
            ->assertSessionHas('success', fn (string $message): bool => str_contains($message, 'tertutup otomatis'));

        $this->get('/und-vip')->assertOk();

        $this->travelTo('2026-12-08 00:00:01');
        $this->assertFalse(AppSetting::registrationIsOpen());
        $this->get('/und-vip')->assertForbidden();
        $this->asAdmin()->get(route('admin.onsite.create'))->assertSee('Sedang DITUTUP');
    }

    public function test_only_admin_can_change_the_setting(): void
    {
        $this->post(route('admin.onsite.window'), ['registration_status' => 'closed'])->assertRedirect(route('admin.login'));
        $this->assertTrue(AppSetting::registrationIsOpen());

        $this->asAdmin()->post(route('admin.onsite.window'), ['registration_status' => 'maybe', 'closes_at' => 'besok'])
            ->assertSessionHasErrors(['registration_status', 'closes_at']);
        $this->assertSame(0, Invitation::count());
    }

    public function test_admin_can_close_and_reopen_media_registration_only(): void
    {
        $this->asAdmin()->post(route('admin.onsite.window'), [
            'registration_status' => 'open',
            'media_registration_status' => 'closed',
        ])
            ->assertRedirect(route('admin.onsite.create'))
            ->assertSessionHas('success', fn (string $message): bool => str_contains($message, 'Khusus Media DITUTUP') || str_contains($message, 'khusus Media DITUTUP'));

        $this->assertTrue(AppSetting::registrationIsOpen());
        $this->assertFalse(AppSetting::mediaRegistrationIsOpen());

        $this->get('/daftar/media')->assertForbidden()->assertSee('Pendaftaran media sudah ditutup');
        $this->get('/daftar/media?lang=en')->assertForbidden()->assertSee('Media registration is closed');

        $this->post('/daftar/media', [
            'form_token' => Crypt::encryptString((string) now()->subSeconds(30)->timestamp),
            'full_name' => 'Jurnalis Telat', 'job_title' => 'Reporter', 'media_name' => 'Media Contoh',
            'media_type' => 'online', 'media_desk' => 'Ekonomi', 'country' => 'ID',
            'email' => 'jurnalis@example.com', 'phone' => '+62 812 0000 0000', 'email_lang' => 'id', 'consent' => '1',
        ])->assertForbidden();
        $this->assertSame(0, Registration::count());

        // Investor, Umum, dan Undangan tetap buka
        $this->get('/daftar/investor')->assertOk();
        $this->get('/daftar/umum')->assertOk();
        $this->get('/und-vip')->assertOk();

        // Di landing page hanya kartu Media yang tertutup
        $this->get('/')
            ->assertSee('Pendaftaran media ditutup')
            ->assertSee(route('daftar.show', ['type' => 'investor']), false)
            ->assertSee(route('daftar.show', ['type' => 'umum']), false)
            ->assertDontSee(route('daftar.show', ['type' => 'media']), false);

        // Buka kembali
        $this->asAdmin()->post(route('admin.onsite.window'), [
            'registration_status' => 'open',
            'media_registration_status' => 'open',
        ]);
        $this->assertTrue(AppSetting::mediaRegistrationIsOpen());
        $this->get('/daftar/media')->assertOk();
    }
}
