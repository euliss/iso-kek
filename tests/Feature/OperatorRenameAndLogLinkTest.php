<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\AppSetting;
use App\Models\Operator;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperatorRenameAndLogLinkTest extends TestCase
{
    use RefreshDatabase;

    private function asAdmin(): self
    {
        return $this->withSession(['admin_authenticated' => true, 'admin_role' => 'admin']);
    }

    private function operator(string $name = 'Meja 3', string $username = 'meja3'): Operator
    {
        return Operator::query()->create(['name' => $name, 'username' => $username, 'password' => 'sandi-'.$username]);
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

    private function registration(array $attributes = []): Registration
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
            ...$attributes,
        ]);
    }

    public function test_admin_renames_operator_without_changing_username(): void
    {
        $operator = $this->operator();
        $guest = $this->registration(['is_checked_in' => true, 'checked_in_at' => now(), 'checked_in_by' => 'Meja 3']);
        ActivityLog::query()->create(['actor' => 'Meja 3', 'action' => 'check_in', 'description' => 'Check-in Tamu Contoh']);

        $this->asAdmin()->post(route('admin.operators.rename', $operator), ['display_name' => 'Meja VIP 1'])
            ->assertRedirect(route('admin.operators.index'))
            ->assertSessionHas('success');

        $operator->refresh();
        $this->assertSame('Meja VIP 1', $operator->name);
        $this->assertSame('meja3', $operator->username);
        $this->assertNotNull(Operator::attempt('meja3', 'sandi-meja3'));
        $this->assertSame('Meja VIP 1', $guest->refresh()->checked_in_by);
        $this->assertSame(0, ActivityLog::query()->where('actor', 'Meja 3')->count());
        $this->assertDatabaseHas('activity_logs', ['action' => 'rename', 'actor' => 'Admin']);

        $this->asAdmin()->get(route('admin.operators.index'))->assertOk()->assertSee('Meja VIP 1')->assertSee('Ganti nama');
    }

    public function test_rename_rejects_duplicate_or_reserved_names(): void
    {
        $operator = $this->operator();
        $this->operator('Meja 4', 'meja4');

        foreach (['Meja 4', 'Admin', 'Impor offline', ''] as $name) {
            $this->asAdmin()->post(route('admin.operators.rename', $operator), ['display_name' => $name])
                ->assertSessionHasErrors('display_name', null, "name{$operator->id}");
        }

        $this->assertSame('Meja 3', $operator->refresh()->name);
    }

    public function test_logged_in_operator_uses_new_name_right_away(): void
    {
        $operator = $this->operator();
        $guest = $this->registration();
        $operator->update(['name' => 'Meja VIP 1']);

        $this->asOperator($operator)->post(route('admin.checkin.store', ['kind' => 'pendaftar', 'id' => $guest->id]))
            ->assertSessionHas('operator_name', 'Meja VIP 1');

        $this->assertSame('Meja VIP 1', $guest->refresh()->checked_in_by);
    }

    public function test_operator_cannot_rename_accounts_or_manage_log_link(): void
    {
        $operator = $this->operator();

        $this->asOperator($operator)->post(route('admin.operators.rename', $operator), ['display_name' => 'Bebas'])
            ->assertRedirect(route('admin.checkin.index'));
        $this->asOperator($operator)->post(route('admin.operators.loglink.store'))
            ->assertRedirect(route('admin.checkin.index'));

        $this->assertSame('Meja 3', $operator->refresh()->name);
        $this->assertNull(AppSetting::operatorLogToken());
    }

    public function test_log_link_shows_summary_and_activity_without_usernames(): void
    {
        $operator = $this->operator();
        $this->registration(['is_checked_in' => true, 'checked_in_at' => now(), 'checked_in_by' => 'Meja 3', 'registered_by' => 'Meja 3']);
        ActivityLog::query()->create(['actor' => 'Meja 3', 'action' => 'check_in', 'description' => 'Check-in Tamu Contoh', 'ip' => '10.1.2.3']);

        $this->get('/pantau-operator/salah')->assertNotFound();

        $this->asAdmin()->post(route('admin.operators.loglink.store'))->assertRedirect(route('admin.operators.index'));
        $token = AppSetting::operatorLogToken();
        $this->assertNotNull($token);

        $this->get(route('monitor.operators', $token))
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('Pantau kerja operator meja')
            ->assertSee('Meja 3')
            ->assertSee('Check-in Tamu Contoh')
            ->assertDontSee('meja3')
            ->assertDontSee('10.1.2.3')
            ->assertDontSee('tamu@example.com');

        $this->get(route('monitor.operators', ['token' => $token, 'pelaku' => 'Admin']))->assertOk()->assertDontSee('Check-in Tamu Contoh');

        $this->asAdmin()->delete(route('admin.operators.loglink.destroy'))->assertRedirect(route('admin.operators.index'));
        $this->get(route('monitor.operators', $token))->assertNotFound();
    }
}
