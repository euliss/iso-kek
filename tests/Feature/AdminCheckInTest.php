<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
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

    public function test_export_and_offline_file_download(): void
    {
        $this->registration();

        $this->asAdmin()->get(route('admin.checkin.export'))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $this->asAdmin()->get(route('admin.checkin.offline'))
            ->assertOk()
            ->assertHeader('content-disposition')
            ->assertSee('Budi Investor')
            ->assertDontSee('cdn.tailwindcss.com');
    }

    public function test_guest_cannot_download_or_import_check_in_data(): void
    {
        $this->get(route('admin.checkin.export'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.checkin.offline'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.checkin.import'))->assertRedirect(route('admin.login'));
    }

    public function test_import_adds_offline_check_ins_and_keeps_earliest_time(): void
    {
        $fresh = $this->registration();
        $early = $this->registration(['email' => 'b@example.com', 'checked_in_at' => '2026-12-03 08:00:00', 'is_checked_in' => true]);
        $invitation = Invitation::factory()->approved()->create();
        $this->travelTo('2026-12-03 12:00:00');

        $csv = "\u{FEFF}jenis,id,nama,waktu_checkin\r\n"
            ."pendaftar,{$fresh->id},\"Budi, Investor\",2026-12-03T09:15:00+07:00\r\n"
            ."pendaftar,{$early->id},\"Budi\",2026-12-03T09:30:00+07:00\r\n"
            ."undangan;{$invitation->id};\"Tamu\";2026-12-03T09:45:00+07:00\r\n"
            ."pendaftar,99999,\"Tidak ada\",2026-12-03T09:50:00+07:00\r\n";

        $this->asAdmin()->post(route('admin.checkin.import'), [
            'file' => UploadedFile::fake()->createWithContent('hasil.csv', $csv),
        ])->assertRedirect()->assertSessionHas('warning');

        $this->assertSame('09:15', $fresh->refresh()->checked_in_at->format('H:i'));
        $this->assertTrue($fresh->is_checked_in);
        $this->assertSame('08:00', $early->refresh()->checked_in_at->format('H:i'));
        $this->assertSame('09:45', $invitation->refresh()->checked_in_at->format('H:i'));
    }

    public function test_attended_page_lists_only_checked_in_people_with_filters_and_pages(): void
    {
        $this->get(route('admin.checkin.attended'))->assertRedirect(route('admin.login'));

        for ($i = 1; $i <= 27; $i++) {
            $this->registration([
                'type' => 'umum', 'full_name' => sprintf('Peserta Umum %02d', $i), 'email' => "umum{$i}@example.com",
                'is_checked_in' => true, 'checked_in_at' => now()->subMinutes($i),
            ]);
        }
        $this->registration(['full_name' => 'Investor Belum Datang', 'email' => 'belum@example.com']);
        $this->registration(['full_name' => 'Investor Sudah Datang', 'email' => 'sudah@example.com', 'is_checked_in' => true, 'checked_in_at' => now()]);
        Invitation::factory()->approved()->create(['full_name' => 'Tamu Undangan Hadir', 'rsvp_status' => 'hadir', 'checked_in_at' => now()->subHour()]);

        $this->asAdmin()->get(route('admin.checkin.attended'))
            ->assertOk()
            ->assertSee('29')
            ->assertSee('Menampilkan 1–25 dari 29 orang')
            ->assertSee('Investor Sudah Datang')
            ->assertDontSee('Investor Belum Datang');

        $this->asAdmin()->get(route('admin.checkin.attended', ['page' => 2]))->assertSee('Menampilkan 26–29 dari 29 orang');

        $this->asAdmin()->get(route('admin.checkin.attended', ['kelompok' => 'undangan']))
            ->assertSee('Tamu Undangan Hadir')
            ->assertDontSee('Peserta Umum 01')
            ->assertSee('dari 1 orang');

        $this->asAdmin()->get(route('admin.checkin.attended', ['q' => 'umum 07', 'urut' => 'nama']))
            ->assertSee('Peserta Umum 07')
            ->assertSee('dari 1 orang');
    }

    public function test_unknown_kind_is_not_found(): void
    {
        $this->asAdmin()->post('/'.trim(config('app.admin_path'), '/').'/check-in/lainnya/1')->assertNotFound();
    }
}
