<?php

namespace Tests\Feature;

use App\Mail\AlreadyRegistered;
use App\Mail\RegistrationReceived;
use App\Models\Invitation;
use App\Models\Registration;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicRegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function humanToken(): string
    {
        return Crypt::encryptString((string) now()->subSeconds(30)->timestamp);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function umumPayload(array $overrides = []): array
    {
        return array_merge([
            'form_token' => $this->humanToken(),
            'full_name' => 'Rina Wulandari',
            'job_title' => 'Analis',
            'organization' => 'Universitas Contoh',
            'email' => 'Rina@Example.com',
            'phone' => '+62 812 3456 7890',
            'email_lang' => 'id',
            'category_type' => 'akademisi',
            'country' => 'ID',
            'info_source' => 'website',
            'consent' => '1',
        ], $overrides);
    }

    public function test_landing_shows_three_public_cards_and_no_admin_link(): void
    {
        $response = $this->get('/')->assertOk();

        $response->assertSee(route('daftar.show', ['type' => 'investor']), false)
            ->assertSee(route('daftar.show', ['type' => 'media']), false)
            ->assertSee(route('daftar.show', ['type' => 'umum']), false)
            ->assertDontSee('Portal CMS Panitia')
            ->assertDontSee(route('admin.login'), false)
            ->assertDontSee('1-on-1');
    }

    public function test_landing_uses_business_forum_name_logo_and_favicon(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('<title>Indonesia SEZ Outlook 2027</title>', false)
            ->assertSee('INDONESIA SEZ BUSINESS FORUM')
            ->assertSee('Unlocking Economic Value, Accelerating Investment')
            ->assertSee('img/logo-isbf-2026-white.png', false)
            ->assertSee('/favicon.ico?v=isbf2026', false)
            ->assertSee('<meta property="og:title" content="Indonesia SEZ Outlook 2027">', false)
            ->assertSee('img/og-isbf-2026.jpg', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
            ->assertDontSee('Business Forum')
            ->assertDontSee('BUSINESS FORUM')
            ->assertSee('Networking Sessions')
            ->assertDontSee('↗')
            ->assertDontSee('↓')
            ->assertDontSee('M7 17L17 7', false)
            ->assertDontSee('Business Matching')
            ->assertDontSee('Ministerial Perspectives on Investment, Economic Growth');

        $this->get('/daftar/investor')->assertOk()
            ->assertSee('<meta property="og:title" content="Pendaftaran Investor · Indonesia SEZ Outlook 2027">', false);
    }

    public function test_each_public_form_page_renders(): void
    {
        $this->get('/daftar/investor')->assertOk()->assertSee('Pendaftaran Investor')->assertSee('KEK Industropolis Batang');
        $this->get('/daftar/media')->assertOk()->assertSee('Pendaftaran Media')->assertSee('Desk liputan');
        $this->get('/daftar/umum')->assertOk()->assertSee('Pendaftaran Peserta Umum')->assertSee('Jenis institusi');
        $this->get('/daftar/investor?lang=en')->assertOk()->assertSee('Investor Registration');
        $this->get('/daftar/vip')->assertNotFound();
    }

    public function test_form_links_hints_to_fields_and_avoids_mobile_zoom(): void
    {
        $this->get('/daftar/umum')->assertOk()
            ->assertSee('id="phone-hint"', false)
            ->assertSee('aria-describedby="phone-hint"', false)
            ->assertSee('text-base sm:text-sm', false)
            ->assertSee('<option value="ID" selected>', false);

        $this->get('/daftar/umum?lang=en')->assertOk()
            ->assertDontSee('<option value="ID" selected>', false);
    }

    public function test_expired_form_session_returns_to_form_with_input_instead_of_page_expired(): void
    {
        $formUrl = 'http://localhost/daftar/umum?lang=en';
        $request = Request::create($formUrl, 'POST', ['full_name' => 'Rina Wulandari', '_token' => 'lama', 'form_token' => 'lama']);
        $request->setLaravelSession($this->app['session.store']);
        $request->headers->set('referer', $formUrl);
        $this->app->instance('request', $request);
        $this->app['url']->setRequest($request);

        $response = $this->app[ExceptionHandler::class]->render($request, new TokenMismatchException);

        $this->assertSame(302, $response->getStatusCode());
        $this->assertSame($formUrl, $response->headers->get('Location'));
        $this->assertSame('Rina Wulandari', session('_old_input.full_name'));
        $this->assertArrayNotHasKey('_token', session('_old_input'));
        $this->assertStringContainsString('session expired', session('errors')->first('form_token'));
    }

    public function test_invited_guest_email_cannot_register_publicly(): void
    {
        Mail::fake();
        Invitation::factory()->create(['email' => 'rina@example.com']);

        $this->post('/daftar/umum', $this->umumPayload(['email' => 'Rina@Example.com']))
            ->assertSessionHasErrors('email');

        $this->assertSame(0, Registration::count());
    }

    public function test_umum_registration_is_stored_and_confirmation_is_queued(): void
    {
        Mail::fake();

        $this->post('/daftar/umum', $this->umumPayload())
            ->assertRedirect(route('daftar.thanks', ['lang' => 'id']));

        $registration = Registration::sole();
        $this->assertSame('umum', $registration->type);
        $this->assertSame('rina@example.com', $registration->email);
        $this->assertSame('Indonesia', $registration->country);
        $this->assertSame('under_review', $registration->status);
        $this->assertNotNull($registration->consented_at);

        Mail::assertQueued(RegistrationReceived::class, fn (RegistrationReceived $mail) => $mail->hasTo('rina@example.com'));
    }

    public function test_thanks_page_shows_confirmation_without_ticket(): void
    {
        Mail::fake();

        $this->followingRedirects()->post('/daftar/umum', $this->umumPayload())
            ->assertOk()
            ->assertSee('Pendaftaran diterima')
            ->assertSee('sedang diverifikasi panitia')
            ->assertSee('Rina Wulandari')
            ->assertSee('Hotel Borobudur Jakarta')
            ->assertDontSee('E-Pass');
    }

    public function test_media_registration_uses_media_name_as_organization(): void
    {
        Mail::fake();

        $this->post('/daftar/media', [
            'form_token' => $this->humanToken(),
            'full_name' => 'Dodi Pratama',
            'job_title' => 'Wartawan',
            'media_name' => 'Harian Ekonomi',
            'media_type' => 'online',
            'media_desk' => 'Ekonomi',
            'email' => 'dodi@media.test',
            'phone' => '+6281200000000',
            'email_lang' => 'id',
            'country' => 'ID',
            'consent' => '1',
        ])->assertRedirect();

        $registration = Registration::sole();
        $this->assertSame('media', $registration->type);
        $this->assertSame('Harian Ekonomi', $registration->organization);
        $this->assertStringStartsWith('SEZ-MED-', $registration->reg_code);
    }

    public function test_overseas_investor_registration_stores_investor_fields(): void
    {
        Mail::fake();

        $this->post('/daftar/investor?lang=en', [
            'form_token' => $this->humanToken(),
            'company_origin' => 'luar_negeri',
            'full_name' => 'Kenji Sato',
            'job_title' => 'Director',
            'organization' => 'Sato Holdings',
            'email' => 'kenji@sato.test',
            'phone' => '+81 3 1234 5678',
            'email_lang' => 'en',
            'company_website' => 'https://sato.test',
            'business_sector' => 'manufaktur',
            'attendance_type' => 'luring',
            'is_operating_in_indonesia' => 'belum',
            'interested_sezs' => ['KEK Kendal', 'KEK Industropolis Batang'],
            'consent' => '1',
        ])->assertRedirect(route('daftar.thanks', ['lang' => 'en']));

        $registration = Registration::sole();
        $this->assertSame('Luar negeri', $registration->country);
        $this->assertFalse($registration->is_operating_in_indonesia);
        $this->assertSame(['KEK Kendal', 'KEK Industropolis Batang'], $registration->interested_sezs);
        $this->assertSame('under_review', $registration->status);
    }

    public function test_duplicate_email_resends_notice_without_revealing_existing_data(): void
    {
        Mail::fake();
        $this->post('/daftar/umum', $this->umumPayload());

        $this->followingRedirects()->post('/daftar/umum', $this->umumPayload([
            'full_name' => 'Orang Lain',
            'organization' => 'Instansi Lain',
        ]))
            ->assertOk()
            ->assertSee('sudah terdaftar')
            ->assertDontSee('Universitas Contoh')
            ->assertDontSee('Orang Lain');

        $this->assertSame(1, Registration::count());
        Mail::assertQueued(AlreadyRegistered::class, fn (AlreadyRegistered $mail) => $mail->hasTo('rina@example.com'));
    }

    public function test_honeypot_submission_is_silently_discarded(): void
    {
        Mail::fake();

        $this->post('/daftar/umum', $this->umumPayload(['fax_number' => 'bot']))->assertRedirect();

        $this->assertSame(0, Registration::count());
        Mail::assertNothingOutgoing();
    }

    public function test_form_submitted_too_fast_is_rejected(): void
    {
        $this->post('/daftar/umum', $this->umumPayload(['form_token' => Crypt::encryptString((string) now()->timestamp)]))
            ->assertSessionHasErrors('form_token');

        $this->assertSame(0, Registration::count());
    }

    public function test_consent_and_valid_options_are_required(): void
    {
        $this->post('/daftar/umum', $this->umumPayload(['consent' => null, 'category_type' => 'bukan-pilihan']))
            ->assertSessionHasErrors(['consent', 'category_type']);

        $this->assertSame(0, Registration::count());
    }

    public function test_confirmation_email_follows_chosen_language(): void
    {
        $registration = Registration::create([
            'reg_code' => 'SEZ-INV-2026-1234',
            'type' => 'investor',
            'full_name' => 'Kenji Sato',
            'job_title' => 'Director',
            'organization' => 'Sato Holdings',
            'email' => 'kenji@sato.test',
            'phone' => '+81312345678',
            'email_lang' => 'en',
        ]);

        $mail = new RegistrationReceived($registration);

        $this->assertSame('[Indonesia SEZ Outlook 2027] Registration Received, Pending Verification', $mail->envelope()->subject);
        $html = $mail->render();
        $this->assertStringContainsString('Dear Kenji Sato,', $html);
        $this->assertStringContainsString('being verified by the committee', $html);
        $this->assertStringNotContainsString('SEZ-INV-2026-1234', $html);
    }
}
