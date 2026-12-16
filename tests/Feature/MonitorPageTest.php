<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\Invitation;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MonitorPageTest extends TestCase
{
    use RefreshDatabase;

    private function asAdmin(): self
    {
        return $this->withSession(['admin_authenticated' => true]);
    }

    private function registration(array $attributes = []): Registration
    {
        return Registration::create(array_merge([
            'reg_code' => Registration::generateRegCode('investor'),
            'type' => 'investor',
            'full_name' => 'Budi Investor',
            'job_title' => 'Direktur',
            'organization' => 'PT Contoh Modal',
            'email' => 'budi@example.com',
            'phone' => '+6281234567890',
            'email_lang' => 'id',
            'attendance_type' => 'luring',
            'status' => 'under_review',
        ], $attributes));
    }

    public function test_monitor_link_is_off_by_default_and_wrong_tokens_are_not_found(): void
    {
        $this->get('/pantau/apa-saja')->assertNotFound();

        AppSetting::put(AppSetting::MONITOR_TOKEN, 'token-benar-1234567890');

        $this->get('/pantau/token-salah')->assertNotFound();
        $this->get('/pantau/token-benar-1234567890')->assertOk();
    }

    public function test_guest_cannot_manage_the_monitor_link(): void
    {
        $this->post(route('admin.monitor.link.store'))->assertRedirect(route('admin.login'));
        $this->assertNull(AppSetting::monitorToken());
    }

    public function test_admin_can_enable_replace_and_disable_the_link(): void
    {
        $this->asAdmin()->post(route('admin.monitor.link.store'))->assertRedirect(route('admin.dashboard'));
        $first = AppSetting::monitorToken();
        $this->assertNotNull($first);
        $this->asAdmin()->get(route('admin.dashboard'))->assertSee(route('monitor', $first));

        $this->asAdmin()->post(route('admin.monitor.link.store'));
        $second = AppSetting::monitorToken();
        $this->assertNotSame($first, $second);
        $this->get(route('monitor', $first))->assertNotFound();
        $this->get(route('monitor', $second))->assertOk();

        $this->asAdmin()->delete(route('admin.monitor.link.destroy'))->assertRedirect(route('admin.dashboard'));
        $this->assertNull(AppSetting::monitorToken());
        $this->get(route('monitor', $second))->assertNotFound();
    }

    public function test_page_lists_registrants_and_answered_invitations_read_only(): void
    {
        AppSetting::put(AppSetting::MONITOR_TOKEN, 'token-pantau-1234567890');
        $this->registration();
        $this->registration(['full_name' => 'Sari Daring', 'email' => 'sari@example.com', 'status' => 'approved', 'attendance_type' => 'daring']);
        Invitation::factory()->approved()->create(['full_name' => 'Ibu Menteri Contoh', 'rsvp_status' => 'hadir', 'attendance_mode' => 'luring']);
        Invitation::factory()->approved()->create(['full_name' => 'Bapak Diwakili', 'rsvp_status' => 'diwakilkan', 'rep_name' => 'Wakil Contoh', 'rep_email' => 'wakil@example.com']);
        Invitation::factory()->create(['full_name' => 'Tamu Belum Jawab', 'rsvp_status' => 'belum_menjawab']);

        $response = $this->get('/pantau/token-pantau-1234567890')->assertOk()
            ->assertSee('Budi Investor')->assertSee('bu***@example.com')->assertSee('+6281****890')->assertSee('Menunggu verifikasi')
            ->assertSee('Sari Daring')->assertSee('Daring')
            ->assertSee('Ibu Menteri Contoh')
            ->assertSee('Wakil Contoh')->assertSee('wa***@example.com')
            ->assertDontSee('Tamu Belum Jawab')
            ->assertDontSee('budi@example.com')
            ->assertDontSee('wakil@example.com')
            ->assertDontSee('+6281234567890')
            ->assertDontSee('mailto:', false)
            ->assertSee('data-kategori="investor" data-status="menunggu"', false)
            ->assertSee('data-kategori="undangan" data-status="diwakilkan"', false)
            ->assertSee('data-hadir="daring"', false)
            ->assertSee('Hapus filter')
            ->assertSee('Urutkan: Nama A–Z')
            ->assertSee('data-nama="Budi Investor"', false)
            ->assertSee('Disetujui / akan hadir')
            ->assertSee('data-card="kategori" data-card-value="undangan"', false)
            ->assertSee('data-card="status" data-card-value="aktif"', false)
            ->assertSee('data-attendance-chart', false)
            ->assertDontSee('<form', false);

        $response->assertViewHas('summary', fn (array $summary): bool => $summary['total'] === 4
            && $summary['waiting'] === 1
            && $summary['active'] === 3
            && $summary['offline'] === 2
            && $summary['online'] === 1
            && $summary['categories']['undangan']['count'] === 2
            && ! $summary['categories']->has('pendamping'));
        $response->assertViewHas('trend', fn (array $trend): bool => end($trend['day']['registered']) === 4 && count($trend['week']['labels']) === 7);

        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('noindex', (string) $response->headers->get('X-Robots-Tag'));
    }

    public function test_contact_masking_rules(): void
    {
        $this->assertSame('bu***@example.com', \App\Support\AttendanceSummary::maskEmail('budi@example.com'));
        $this->assertSame('a***@kek.go.id', \App\Support\AttendanceSummary::maskEmail('ab@kek.go.id'));
        $this->assertSame('', \App\Support\AttendanceSummary::maskEmail(null));
        $this->assertSame('+6281****890', \App\Support\AttendanceSummary::maskPhone('+62 812-3456-7890'));
        $this->assertSame('0812****890', \App\Support\AttendanceSummary::maskPhone('081234567890'));
        $this->assertSame('', \App\Support\AttendanceSummary::maskPhone(''));
    }

    public function test_cms_has_its_own_dashboard_page_and_peserta_page_is_unchanged(): void
    {
        $this->registration();
        $this->registration(['full_name' => 'Sari Daring', 'email' => 'sari@example.com', 'status' => 'approved', 'attendance_type' => 'daring']);
        Invitation::factory()->approved()->create(['full_name' => 'Ibu Menteri Contoh', 'rsvp_status' => 'hadir', 'attendance_mode' => 'luring']);

        $this->get(route('admin.overview'))->assertRedirect(route('admin.login'));

        $this->asAdmin()->get(route('admin.overview'))->assertOk()
            ->assertSee('Dashboard kehadiran')
            ->assertSee('Disetujui / akan hadir')
            ->assertSee('href="'.route('admin.invitations.index').'"', false)
            ->assertSee('href="'.e(route('admin.dashboard', ['status' => 'approved'])).'"', false)
            ->assertSee('data-attendance-chart', false)
            ->assertDontSee('data-card="kategori"', false)
            ->assertViewHas('summary', fn (array $summary): bool => $summary['total'] === 3 && $summary['active'] === 2);

        $this->asAdmin()->get(route('admin.dashboard'))->assertOk()
            ->assertSee('href="'.route('admin.overview').'"', false)
            ->assertDontSee('data-attendance-chart', false);

        $this->asAdmin()->getJson(route('admin.live'))->assertOk()->assertJsonPath('overview.count', 3);
    }

    public function test_login_opens_the_dashboard_first(): void
    {
        config(['app.admin_password' => 'rahasia-tes-123']);

        $this->post(route('admin.login.submit'), ['password' => 'rahasia-tes-123'])->assertRedirect(route('admin.overview'));
        $this->get(route('admin.login'))->assertRedirect(route('admin.overview'));
    }
}
