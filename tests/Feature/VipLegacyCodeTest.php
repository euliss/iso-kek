<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class VipLegacyCodeTest extends TestCase
{
    use RefreshDatabase;

    private function asAdmin(): self
    {
        return $this->withSession(['admin_authenticated' => true, 'admin_role' => 'admin']);
    }

    private function movedGuest(): array
    {
        $registration = Registration::create([
            'reg_code' => Registration::generateRegCode('umum'),
            'type' => 'umum',
            'full_name' => 'Rina Pindahan',
            'job_title' => 'Kepala Bidang',
            'organization' => 'Dinas Contoh',
            'email' => 'rina@example.com',
            'phone' => '+6281200000000',
            'email_lang' => 'id',
            'attendance_type' => 'luring',
            'status' => 'approved',
        ]);
        $code = $registration->reg_code;

        $this->asAdmin()->post(route('admin.registrations.move_vip', $registration), ['category' => 'pejabat_pemerintahan'])
            ->assertSessionHasNoErrors();

        return [$code, Invitation::query()->where('full_name', 'Rina Pindahan')->firstOrFail()];
    }

    public function test_moved_guest_keeps_old_code_as_legacy_code(): void
    {
        [$code, $invitation] = $this->movedGuest();

        $this->assertSame($code, $invitation->legacy_code);
        $this->assertDatabaseMissing('registrations', ['reg_code' => $code]);
    }

    public function test_check_in_finds_moved_guest_by_old_code(): void
    {
        [$code] = $this->movedGuest();

        $this->asAdmin()->get(route('admin.checkin.index', ['q' => $code]))
            ->assertOk()
            ->assertSee('Rina Pindahan')
            ->assertSee($code)
            ->assertSee('Kursi: VIP');

        $this->asAdmin()->get(route('admin.checkin.index', ['q' => strtolower($code)]))->assertOk()->assertSee('Rina Pindahan');
    }

    public function test_offline_file_and_invitation_list_contain_old_code(): void
    {
        [$code] = $this->movedGuest();

        $this->asAdmin()->get(route('admin.checkin.offline'))->assertOk()->assertSee($code);
        $this->asAdmin()->get(route('admin.invitations.index', ['search' => $code]))
            ->assertOk()
            ->assertSee('Rina Pindahan')
            ->assertSee('kode lama');
    }

    public function test_move_modal_text_matches_behaviour(): void
    {
        Registration::create([
            'reg_code' => Registration::generateRegCode('umum'), 'type' => 'umum', 'full_name' => 'Calon VIP',
            'job_title' => 'Staf', 'organization' => 'PT Calon', 'email' => 'calon@example.com', 'phone' => '+6281211111111',
            'email_lang' => 'id', 'attendance_type' => 'luring', 'status' => 'approved',
        ]);

        $this->asAdmin()->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Kode SEZ lama tetap bisa dipakai untuk mencari tamu di layar check-in')
            ->assertDontSee('Kode registrasi lama, catatan, dan riwayat check-in tetap tersimpan.');
    }

    public function test_migration_backfills_guests_moved_before_this_column_existed(): void
    {
        $invitation = Invitation::create([
            'category' => 'tokoh_masyarakat', 'tier' => 'vip', 'entry_link' => 'vip', 'full_name' => 'Tamu Lama',
            'job_title' => 'Ketua', 'organization' => 'Yayasan', 'email' => 'lama@example.com',
            'committee_notes' => "Dipindahkan dari peserta Umum (SEZ-GEN-2026-4821) oleh Admin pada 20/12/2026 17:58.\nSumber awal: daftar di tempat.",
        ]);

        $migration = require database_path('migrations/2026_12_20_100000_add_legacy_code_to_invitations.php');
        $migration->down();
        $migration->up();

        $this->assertSame('SEZ-GEN-2026-4821', DB::table('invitations')->where('id', $invitation->id)->value('legacy_code'));
    }
}
