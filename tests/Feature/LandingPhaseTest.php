<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\LandingText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPhaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_live_stays_hidden_until_the_cms_toggle_is_on(): void
    {
        LandingText::store('live_url', 'https://www.youtube.com/live/dQw4w9WgXcQ', null);

        $this->get('/')->assertOk()
            ->assertSee('data-i18n="btn_register"', false)
            ->assertDontSee('data-i18n="btn_watch_live"', false)
            ->assertDontSee('data-i18n="nav_live"', false);
    }

    public function test_toggle_without_a_live_link_shows_nothing(): void
    {
        LandingText::store('live_nav', '1', null);

        $this->get('/')->assertOk()->assertDontSee('data-i18n="btn_watch_live"', false);
    }

    public function test_toggle_on_with_a_live_link_shows_the_live_menu_and_button(): void
    {
        LandingText::store('live_url', 'https://www.youtube.com/live/dQw4w9WgXcQ', null);
        LandingText::store('live_nav', '1', null);

        $this->get('/')->assertOk()
            ->assertSee('href="'.route('live').'"', false)
            ->assertSee('data-i18n="btn_watch_live"', false)
            ->assertSee('data-i18n="nav_live"', false);
    }

    public function test_photos_link_never_replaces_the_register_button_while_registration_is_open(): void
    {
        LandingText::store('photos_url', 'https://drive.google.com/drive/folders/contoh123', null);

        $response = $this->get('/')->assertOk()
            ->assertSee('href="https://drive.google.com/drive/folders/contoh123"', false)
            ->assertSee('data-i18n="nav_photos"', false);

        // Tombol Daftar tetap ada di header dan hero
        $this->assertGreaterThanOrEqual(2, substr_count($response->getContent(), 'data-i18n="btn_register"'));
    }

    public function test_photos_link_becomes_the_main_action_once_registration_closes(): void
    {
        AppSetting::put(AppSetting::REGISTRATION_OPEN, '0');
        LandingText::store('photos_url', 'https://drive.google.com/drive/folders/contoh123', null);

        $html = $this->get('/')->assertOk()->getContent();
        $header = substr($html, 0, strpos($html, '</header>'));

        $this->assertStringContainsString('data-i18n="nav_photos"', $header);
        $this->assertStringNotContainsString('data-i18n="btn_register"', $header);
    }

    public function test_live_toggle_keeps_register_and_photos_reachable_and_live_keeps_its_name(): void
    {
        LandingText::store('photos_url', 'https://drive.google.com/drive/folders/contoh123', null);
        LandingText::store('live_url', 'https://www.youtube.com/live/dQw4w9WgXcQ', null);
        LandingText::store('live_nav', '1', null);

        $this->get('/')->assertOk()
            ->assertSee('data-i18n="btn_watch_live"', false)
            ->assertSee('data-i18n="nav_live"', false)
            ->assertSee('data-i18n="nav_photos"', false)
            ->assertSee('data-i18n="btn_register"', false)
            ->assertDontSee('nav_recording', false);
    }

    public function test_admin_can_switch_the_live_toggle_on_and_off(): void
    {
        $this->withSession(['admin_authenticated' => true])->put(route('admin.landing.texts.update', 'live'), [
            'texts' => ['live_nav' => ['id' => '1']],
        ])->assertSessionHasNoErrors();
        $this->assertSame('1', LandingText::resolved()['live_nav']['id']);

        $this->withSession(['admin_authenticated' => true])->put(route('admin.landing.texts.update', 'live'), [
            'texts' => ['live_nav' => ['id' => '']],
        ])->assertSessionHasNoErrors();
        $this->assertSame('', LandingText::resolved()['live_nav']['id']);
    }
}
