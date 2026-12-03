<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCheckInTest extends TestCase
{
    use RefreshDatabase;

    private function asAdmin(): self
    {
        return $this->withSession(['admin_authenticated' => true]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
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
            'status' => 'approved',
        ], $attributes));
    }

    public function test_guest_cannot_open_or_check_in(): void
    {
        $registration = $this->registration();

        $this->get(route('admin.checkin.index'))->assertRedirect(route('admin.login'));
        $this->postJson(route('admin.checkin.store', ['pendaftar', $registration->id]))->assertUnauthorized();
        $this->assertNull($registration->refresh()->checked_in_at);
    }

    public function test_search_finds_registrant_by_code_and_representative_by_name(): void
    {
        $registration = $this->registration();
        Invitation::factory()->approved()->create([
            'full_name' => 'Ibu Menteri Asli',
            'rsvp_status' => 'diwakilkan',
            'rep_name' => 'Pak Wakil Datang',
            'rep_tier' => 'vip',
        ]);

        $this->asAdmin()->get(route('admin.checkin.index', ['q' => $registration->reg_code]))
            ->assertOk()
            ->assertSee('Budi Investor')
            ->assertSee('Kursi: blok tengah');

        $this->asAdmin()->get(route('admin.checkin.index', ['q' => 'Wakil Datang']))
            ->assertOk()
            ->assertSee('Pak Wakil Datang')
            ->assertSee('Mewakili Ibu Menteri Asli');
    }

    public function test_check_in_records_time_once_and_can_be_undone(): void
    {
        $registration = $this->registration();

        $this->asAdmin()->postJson(route('admin.checkin.store', ['pendaftar', $registration->id]))
            ->assertOk()
            ->assertJsonPath('status', 'checked_in');
        $firstTime = $registration->refresh()->checked_in_at;
        $this->assertNotNull($firstTime);
        $this->assertTrue($registration->is_checked_in);

        $this->travel(5)->minutes();
        $this->asAdmin()->postJson(route('admin.checkin.store', ['pendaftar', $registration->id]))
            ->assertJsonPath('status', 'already');
        $this->assertTrue($firstTime->equalTo($registration->refresh()->checked_in_at));

        $this->asAdmin()->postJson(route('admin.checkin.undo', ['pendaftar', $registration->id]))
            ->assertJsonPath('status', 'undone');
        $this->assertNull($registration->refresh()->checked_in_at);
        $this->assertFalse($registration->is_checked_in);
    }

    public function test_invitation_check_in_does_not_change_verification(): void
    {
        $invitation = Invitation::factory()->viaVipLink()->create(['full_name' => 'Tamu Belum Diverifikasi']);

        $this->asAdmin()->get(route('admin.checkin.index', ['q' => 'Belum Diverifikasi']))
            ->assertSee('Perhatian: Belum diverifikasi panitia')
            ->assertSee('Check-in tetap');

        $this->asAdmin()->post(route('admin.checkin.store', ['undangan', $invitation->id]))->assertRedirect();

        $invitation->refresh();
        $this->assertNotNull($invitation->checked_in_at);
        $this->assertSame('menunggu', $invitation->approval_status);
    }

    public function test_stats_count_expected_and_checked_in_attendees(): void
    {
        $this->registration(['checked_in_at' => now(), 'is_checked_in' => true]);
        $this->registration(['email' => 'b@example.com']);
        $this->registration(['email' => 'c@example.com', 'attendance_type' => 'daring']);
        Invitation::factory()->approved()->create(['rsvp_status' => 'hadir', 'attendance_mode' => 'luring']);

        $this->asAdmin()->get(route('admin.checkin.index'))
            ->assertOk()
            ->assertSeeInOrder(['1', 'dari 3 hadir'])
            ->assertSee('Budi Investor');
    }

    public function test_unknown_kind_is_not_found(): void
    {
        $this->asAdmin()->post('/'.trim(config('app.admin_path'), '/').'/check-in/lainnya/1')->assertNotFound();
    }
}
