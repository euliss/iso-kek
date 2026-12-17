<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\LandingText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPhaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_phase_keeps_the_register_button_and_hides_live(): void
    {
        LandingText::store('live_url', 'https://www.youtube.com/live/dQw4w9WgXcQ', null);

        $this->get('/')->assertOk()
            ->assertSee('data-i18n="btn_register"', false)
            ->assertDontSee('data-i18n="btn_watch_live"', false)
            ->assertDontSee('data-i18n="nav_photos"', false);
    }

    public function test_live_appears_when_registration_closes_and_a_live_link_exists(): void
    {
        AppSetting::put(AppSetting::REGISTRATION_CLOSES_AT, now()->subMinute()->format('Y-m-d\\TH:i'));

        // Tanpa link live: tetap tombol daftar seperti biasa
        $this->get('/')->assertOk()->assertDontSee('data-i18n="btn_watch_live"', false);

        LandingText::store('live_url', 'https://www.youtube.com/live/dQw4w9WgXcQ', null);

        $this->get('/')->assertOk()
            ->assertSee('href="'.route('live').'"', false)
            ->assertSee('data-i18n="btn_watch_live"', false)
            ->assertSee('data-i18n="nav_live"', false)
            ->assertSee('Tonton siaran langsung');
    }

    public function test_photos_link_becomes_the_main_action_and_live_turns_into_recording(): void
    {
        AppSetting::put(AppSetting::REGISTRATION_OPEN, '0');
        LandingText::store('live_url', 'https://www.youtube.com/live/dQw4w9WgXcQ', null);
        LandingText::store('photos_url', 'https://drive.google.com/drive/folders/contoh123', null);

        $this->get('/')->assertOk()
            ->assertSee('href="https://drive.google.com/drive/folders/contoh123"', false)
            ->assertSee('data-i18n="nav_photos"', false)
            ->assertSee('data-i18n="nav_recording"', false)
            ->assertDontSee('data-i18n="btn_watch_live"', false);
    }
}
