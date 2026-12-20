<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Invitation;
use App\Models\Operator;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminMoveRegistrationToVipTest extends TestCase
{
    use RefreshDatabase;

    private function registration(array $overrides = []): Registration
    {
        $type = $overrides['type'] ?? 'umum';

        return Registration::create(array_merge([
            'reg_code' => Registration::generateRegCode($type),
            'type' => $type,
            'full_name' => 'Budi Santoso',
            'job_title' => 'Direktur Utama',
            'organization' => 'PT Contoh Nusantara',
            'email' => 'budi@example.com',
            'phone' => '+6281234567890',
            'email_lang' => 'en',
            'category_type' => 'swasta',
            'attendance_type' => 'luring',
            'status' => 'approved',
            'decided_at' => now()->subHour(),
            'consented_at' => now()->subDay(),
            'agrees_future_contact' => true,
            'admin_notes' => 'Catatan awal peserta',
        ], $overrides));
    }

    public function test_guest_cannot_move_registration_to_vip(): void
    {
        Mail::fake();
        $registration = $this->registration();

        $this->post(route('admin.registrations.move_vip', $registration), [
            'category' => 'pejabat_pemerintahan',
        ])->assertRedirect(route('admin.login'));

        $this->assertDatabaseHas('registrations', ['id' => $registration->id]);
        $this->assertDatabaseCount('invitations', 0);
        Mail::assertNothingOutgoing();
    }

    public function test_operator_cannot_move_registration_to_vip(): void
    {
        $operator = Operator::create([
            'name' => 'Petugas 1',
            'username' => 'petugas1',
            'password' => 'secret123',
            'is_active' => true,
        ]);
        $registration = $this->registration();

        $this->withSession([
            'admin_authenticated' => true,
            'admin_role' => 'operator',
            'operator_id' => $operator->id,
            'operator_name' => $operator->name,
        ])->post(route('admin.registrations.move_vip', $registration), [
            'category' => 'pejabat_pemerintahan',
        ])->assertRedirect(route('admin.checkin.index'));

        $this->assertDatabaseHas('registrations', ['id' => $registration->id]);
        $this->assertDatabaseCount('invitations', 0);
    }

    public function test_admin_can_move_umum_registration_to_vip_preserving_history_without_email(): void
    {
        Mail::fake();
        $checkedInAt = now()->subMinutes(15)->startOfSecond();
        $decidedAt = now()->subHours(2)->startOfSecond();
        $consentedAt = now()->subDay()->startOfSecond();

        $registration = $this->registration([
            'is_checked_in' => true,
            'checked_in_at' => $checkedInAt,
            'checked_in_by' => 'Petugas Meja A',
            'decided_at' => $decidedAt,
            'consented_at' => $consentedAt,
            'source' => Registration::SOURCE_ONSITE,
        ]);
        $oldCode = $registration->reg_code;

        $this->withSession(['admin_authenticated' => true, 'admin_role' => 'admin'])
            ->from(route('admin.dashboard'))
            ->post(route('admin.registrations.move_vip', $registration), [
                'category' => 'tokoh_masyarakat',
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('success')
            ->assertSessionHas('move_vip_success');

        $this->assertDatabaseMissing('registrations', ['id' => $registration->id]);
        $this->assertDatabaseCount('invitations', 1);

        $invitation = Invitation::firstOrFail();

        $this->withSession([
            'admin_authenticated' => true,
            'admin_role' => 'admin',
            'move_vip_success' => [
                'name' => $invitation->full_name,
                'old_code' => $oldCode,
                'category' => $invitation->categoryLabel(),
                'url' => route('admin.invitations.index', ['search' => $invitation->full_name])."#tamu-{$invitation->id}",
            ],
        ])
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('id="moveVipSuccessModal"', false)
            ->assertSee('Berhasil Dipindahkan ke VIP')
            ->assertSee($oldCode)
            ->assertSee('Lihat di Tamu Undangan');
        $this->assertSame('tokoh_masyarakat', $invitation->category);
        $this->assertSame('vip', $invitation->tier);
        $this->assertSame('vip', $invitation->entry_link);
        $this->assertSame('Budi Santoso', $invitation->full_name);
        $this->assertSame('Direktur Utama', $invitation->job_title);
        $this->assertSame('PT Contoh Nusantara', $invitation->organization);
        $this->assertSame('budi@example.com', $invitation->email);
        $this->assertSame('+6281234567890', $invitation->phone);
        $this->assertSame('en', $invitation->email_lang);
        $this->assertSame('swasta', $invitation->institution_type);
        $this->assertSame('hadir', $invitation->rsvp_status);
        $this->assertSame('luring', $invitation->attendance_mode);
        $this->assertSame('disetujui', $invitation->approval_status);
        $this->assertTrue($invitation->agrees_future_contact);
        $this->assertEquals($decidedAt, $invitation->decided_at);
        $this->assertEquals($consentedAt, $invitation->consented_at);
        $this->assertEquals($checkedInAt, $invitation->checked_in_at);
        $this->assertSame('Petugas Meja A', $invitation->checked_in_by);
        $this->assertStringContainsString($oldCode, (string) $invitation->committee_notes);
        $this->assertStringContainsString('daftar di tempat', (string) $invitation->committee_notes);
        $this->assertStringContainsString('Catatan awal peserta', (string) $invitation->committee_notes);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'move_vip',
            'subject_type' => 'Invitation',
            'subject_id' => $invitation->id,
        ]);
        $this->assertSame('Pindah ke VIP', ActivityLog::where('action', 'move_vip')->firstOrFail()->actionLabel());

        Mail::assertNothingOutgoing();
    }

    public function test_pending_and_online_umum_registration_maps_status_and_mode(): void
    {
        Mail::fake();
        $registration = $this->registration([
            'status' => 'under_review',
            'attendance_type' => 'daring',
            'decided_at' => null,
        ]);

        $this->withSession(['admin_authenticated' => true, 'admin_role' => 'admin'])
            ->post(route('admin.registrations.move_vip', $registration), [
                'category' => 'pejabat_pemerintahan',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $invitation = Invitation::firstOrFail();
        $this->assertSame('vip', $invitation->tier);
        $this->assertSame('menunggu', $invitation->approval_status);
        $this->assertSame('daring', $invitation->attendance_mode);
        Mail::assertNothingOutgoing();
    }

    public function test_non_umum_registration_cannot_be_moved_to_vip(): void
    {
        $investor = $this->registration(['type' => 'investor', 'email' => 'inv@example.com']);
        $media = $this->registration(['type' => 'media', 'email' => 'med@example.com']);

        foreach ([$investor, $media] as $registration) {
            $this->withSession(['admin_authenticated' => true, 'admin_role' => 'admin'])
                ->post(route('admin.registrations.move_vip', $registration), [
                    'category' => 'pejabat_pemerintahan',
                ])
                ->assertSessionHasErrors('move_vip');

            $this->assertDatabaseHas('registrations', ['id' => $registration->id]);
        }

        $this->assertDatabaseCount('invitations', 0);
    }

    public function test_vip_companion_cannot_be_moved_to_vip(): void
    {
        $host = Invitation::factory()->create(['entry_link' => 'vip', 'tier' => 'vvip']);
        $companion = $this->registration([
            'email' => 'ajudan@example.com',
            'companion_of_invitation_id' => $host->id,
        ]);

        $this->withSession(['admin_authenticated' => true, 'admin_role' => 'admin'])
            ->post(route('admin.registrations.move_vip', $companion), [
                'category' => 'pejabat_pemerintahan',
            ])
            ->assertSessionHasErrors('move_vip');

        $this->assertDatabaseHas('registrations', ['id' => $companion->id, 'companion_of_invitation_id' => $host->id]);
        $this->assertDatabaseCount('invitations', 1);
    }

    public function test_invalid_category_and_duplicate_invitation_email_are_rejected(): void
    {
        $registration = $this->registration(['email' => 'dup@example.com']);

        $this->withSession(['admin_authenticated' => true, 'admin_role' => 'admin'])
            ->post(route('admin.registrations.move_vip', $registration), [
                'category' => 'bukan_kategori',
            ])
            ->assertSessionHasErrors('category');

        $this->assertDatabaseHas('registrations', ['id' => $registration->id]);

        Invitation::factory()->create(['email' => 'DUP@example.com']);

        $this->withSession(['admin_authenticated' => true, 'admin_role' => 'admin'])
            ->post(route('admin.registrations.move_vip', $registration), [
                'category' => 'pejabat_pemerintahan',
            ])
            ->assertSessionHasErrors('move_vip');

        $this->assertDatabaseHas('registrations', ['id' => $registration->id]);
    }

    public function test_dashboard_shows_move_to_vip_button_only_for_eligible_umum_rows(): void
    {
        $umum = $this->registration(['full_name' => 'Peserta Umum Biasa', 'email' => 'umum@example.com']);
        $investor = $this->registration(['type' => 'investor', 'full_name' => 'Peserta Investor', 'email' => 'inv@example.com']);
        $host = Invitation::factory()->create(['entry_link' => 'vip', 'tier' => 'vvip']);
        $companion = $this->registration([
            'full_name' => 'Peserta Pendamping',
            'email' => 'pendamping@example.com',
            'companion_of_invitation_id' => $host->id,
        ]);

        $response = $this->withSession(['admin_authenticated' => true, 'admin_role' => 'admin'])
            ->get(route('admin.dashboard'))
            ->assertOk();

        $response->assertSee(route('admin.registrations.move_vip', $umum), false);
        $response->assertDontSee(route('admin.registrations.move_vip', $investor), false);
        $response->assertDontSee(route('admin.registrations.move_vip', $companion), false);
        $response->assertSee('id="moveVipModal"', false);
        $response->assertSee('VIP (terkunci)');
    }
}
