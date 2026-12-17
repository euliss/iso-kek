<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\AppSetting;
use App\Models\Invitation;
use App\Models\Operator;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperatorAccessTest extends TestCase
{
    use RefreshDatabase;

    private function asAdmin(): self
    {
        return $this->withSession(['admin_authenticated' => true, 'admin_role' => 'admin']);
    }

    private function operator(string $name = 'Meja 3', string $username = 'meja3', string $password = 'sandi-meja3'): Operator
    {
        return Operator::query()->create(['name' => $name, 'username' => $username, 'password' => $password]);
    }

    private function asOperator(Operator $operator): self
    {
        return $this->withSession([
            'admin_authenticated' => true,
            'admin_role' => 'operator',
            'operator_id' => $operator->id,
            'operator_name' => $operator->name,
        ]);
    }

    private function registration(): Registration
    {
        return Registration::create([
            'reg_code' => Registration::generateRegCode('umum'),
            'type' => 'umum',
            'full_name' => 'Tamu Contoh',
            'job_title' => 'Staf',
            'organization' => 'PT Contoh',
            'email' => 'tamu@example.com',
            'phone' => '+6281234567890',
            'email_lang' => 'id',
            'attendance_type' => 'luring',
            'status' => 'approved',
        ]);
    }

    public function test_admin_can_generate_ten_operator_accounts_and_see_passwords_once(): void
    {
        $response = $this->asAdmin()->post(route('admin.operators.generate'), ['count' => 10])
            ->assertRedirect(route('admin.operators.index'))
            ->assertSessionHas('credentials', fn (array $credentials): bool => count($credentials) === 10
                && $credentials[0]['username'] === 'meja1' && strlen($credentials[0]['password']) === 10);

        $this->assertSame(10, Operator::query()->count());
        $this->assertNotSame(session('credentials')[0]['password'], Operator::query()->first()->password, 'Sandi disimpan sebagai hash');

        $this->asAdmin()->get(route('admin.operators.index'))->assertOk()->assertSee('Meja 10')->assertSee('Sandi akun (hanya tampil sekali)');
        $this->asAdmin()->get(route('admin.operators.index'))->assertOk()->assertDontSee('Sandi akun (hanya tampil sekali)');
    }

    public function test_operator_logs_in_with_username_and_lands_on_check_in(): void
    {
        $this->operator();

        $this->post(route('admin.login.submit'), ['username' => 'Meja3 ', 'password' => 'sandi-meja3'])
            ->assertRedirect(route('admin.checkin.index'))
            ->assertSessionHas('operator_name', 'Meja 3');

        $this->assertDatabaseHas('activity_logs', ['actor' => 'Meja 3', 'action' => 'login']);
        $this->assertNotNull(Operator::query()->first()->last_login_at);
    }

    public function test_wrong_or_inactive_operator_cannot_log_in(): void
    {
        $operator = $this->operator();

        $this->post(route('admin.login.submit'), ['username' => 'meja3', 'password' => 'salah'])->assertSessionMissing('admin_authenticated');

        $operator->update(['is_active' => false]);
        $this->post(route('admin.login.submit'), ['username' => 'meja3', 'password' => 'sandi-meja3'])->assertSessionMissing('admin_authenticated');
    }

    public function test_admin_still_logs_in_without_a_username(): void
    {
        config(['app.admin_password' => 'sandi-admin-123']);

        $this->post(route('admin.login.submit'), ['username' => '', 'password' => 'sandi-admin-123'])
            ->assertRedirect(route('admin.overview'))
            ->assertSessionHas('admin_role', 'admin');
    }

    public function test_check_in_and_onsite_registration_are_recorded_under_the_operator(): void
    {
        $operator = $this->operator();
        $registration = $this->registration();

        $this->asOperator($operator)->post(route('admin.checkin.store', ['pendaftar', $registration->id]))->assertRedirect();
        $this->assertSame('Meja 3', $registration->fresh()->checked_in_by);
        $this->assertDatabaseHas('activity_logs', ['actor' => 'Meja 3', 'action' => 'check_in', 'subject_id' => $registration->id]);

        $this->asOperator($operator)->get(route('admin.checkin.attended'))->assertOk()->assertSee('Dicatat oleh')->assertSee('Meja 3');

        $this->asOperator($operator)->post(route('admin.checkin.undo', ['pendaftar', $registration->id]))->assertRedirect();
        $this->assertNull($registration->fresh()->checked_in_by);
        $this->assertDatabaseHas('activity_logs', ['actor' => 'Meja 3', 'action' => 'undo_check_in']);

        $invitation = Invitation::factory()->approved()->create(['rsvp_status' => 'hadir']);
        $this->asOperator($operator)->post(route('admin.checkin.store', ['undangan', $invitation->id]));
        $this->assertSame('Meja 3', $invitation->fresh()->checked_in_by);

        $this->asAdmin()->get(route('admin.operators.index'))->assertOk()->assertSee('Batal check-in');
    }

    public function test_operator_only_sees_check_in_pages(): void
    {
        $operator = $this->operator();

        $this->asOperator($operator)->get(route('admin.checkin.index'))->assertOk()
            ->assertSee('Operator: Meja 3')
            ->assertSee('Daftar di Tempat')
            ->assertDontSee('Pendaftar Publik')
            ->assertDontSee('Akun Operator')
            ->assertDontSee('Export Excel (daftar cetak)')
            ->assertDontSee('Impor hasil offline');

        $this->asOperator($operator)->get(route('admin.onsite.create'))->assertOk()
            ->assertSee('Buka/tutup pendaftaran online diatur oleh admin.');

        foreach (['admin.dashboard', 'admin.overview', 'admin.invitations.index', 'admin.blasts.index', 'admin.landing.edit', 'admin.export.excel', 'admin.checkin.export', 'admin.operators.index'] as $route) {
            $this->asOperator($operator)->get(route($route))
                ->assertRedirect(route('admin.checkin.index'))
                ->assertSessionHas('warning');
        }

        $this->asOperator($operator)->post(route('admin.onsite.window'), ['registration_status' => 'closed'])
            ->assertRedirect(route('admin.checkin.index'));
        $this->assertTrue(AppSetting::registrationSwitchOpen());
    }

    public function test_deactivated_operator_is_logged_out_on_the_next_click(): void
    {
        $operator = $this->operator();
        $operator->update(['is_active' => false]);

        $this->asOperator($operator)->get(route('admin.checkin.index'))
            ->assertRedirect(route('admin.login'))
            ->assertSessionMissing('admin_authenticated');
    }

    public function test_admin_can_reset_password_and_deactivate(): void
    {
        $operator = $this->operator();

        $this->asAdmin()->post(route('admin.operators.reset', $operator))->assertSessionHas('credentials');
        $this->assertNull(Operator::attempt('meja3', 'sandi-meja3'));

        $this->asAdmin()->post(route('admin.operators.toggle', $operator));
        $this->assertFalse($operator->fresh()->is_active);
    }

    public function test_admin_check_in_is_recorded_as_admin(): void
    {
        $registration = $this->registration();

        $this->asAdmin()->post(route('admin.checkin.store', ['pendaftar', $registration->id]));

        $this->assertSame('Admin', $registration->fresh()->checked_in_by);
        $this->assertSame(1, ActivityLog::query()->where('actor', 'Admin')->count());
    }

    public function test_admin_can_set_a_custom_password(): void
    {
        $operator = $this->operator();

        $this->asAdmin()->post(route('admin.operators.password', $operator), ['password' => 'pendek'])
            ->assertSessionHasErrorsIn("password{$operator->id}", 'password');
        $this->assertNotNull(Operator::attempt('meja3', 'sandi-meja3'));

        $this->asAdmin()->post(route('admin.operators.password', $operator), ['password' => 'borobudur2026'])
            ->assertRedirect(route('admin.operators.index'))
            ->assertSessionMissing('credentials');

        $this->assertNull(Operator::attempt('meja3', 'sandi-meja3'));
        $this->assertNotNull(Operator::attempt('meja3', 'borobudur2026'));
        $this->assertDatabaseHas('activity_logs', ['actor' => 'Admin', 'action' => 'set_password']);

        $this->asOperator($operator)->post(route('admin.operators.password', $operator), ['password' => 'operatorbebas1'])
            ->assertRedirect(route('admin.checkin.index'));
        $this->assertNull(Operator::attempt('meja3', 'operatorbebas1'));
    }

    public function test_new_account_can_use_a_password_chosen_by_admin(): void
    {
        $this->asAdmin()->post(route('admin.operators.store'), ['name' => 'Meja VIP', 'username' => 'mejavip', 'password' => 'tamuvip2026'])
            ->assertSessionHas('credentials', fn (array $credentials): bool => $credentials[0]['password'] === 'tamuvip2026');

        $this->assertNotNull(Operator::attempt('mejavip', 'tamuvip2026'));
    }
}
