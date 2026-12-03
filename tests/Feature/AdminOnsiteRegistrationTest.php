<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminOnsiteRegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function asAdmin(): self
    {
        return $this->withSession(['admin_authenticated' => true]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Rudi Datang Langsung',
            'job_title' => 'Kepala Bidang',
            'organization' => 'Dinas Contoh',
            'institution_type' => 'pemerintah_daerah',
            'phone' => '+62 813 2222 3333',
            'email' => '',
            'consent' => '1',
        ], $overrides);
    }

    public function test_guest_cannot_register_on_site(): void
    {
        $this->get(route('admin.onsite.create'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.onsite.store'), $this->payload())->assertRedirect(route('admin.login'));
        $this->assertSame(0, Invitation::count());
    }

    public function test_on_site_guest_is_approved_checked_in_and_not_emailed(): void
    {
        Mail::fake();

        $this->asAdmin()->get(route('admin.onsite.create'))->assertOk()->assertSee('Daftarkan & catat hadir');

        $this->asAdmin()->post(route('admin.onsite.store'), $this->payload())
            ->assertRedirect(route('admin.onsite.create'))
            ->assertSessionHas('success');

        $guest = Invitation::sole();
        $this->assertTrue($guest->isOnsite());
        $this->assertSame('disetujui', $guest->approval_status);
        $this->assertSame('hadir', $guest->rsvp_status);
        $this->assertNotNull($guest->checked_in_at);
        $this->assertNull($guest->email);
        $this->assertSame('', $guest->rsvpLink());
        Mail::assertNothingQueued();

        $this->asAdmin()->get(route('admin.checkin.index'))->assertSee('Daftar di tempat');
        $this->asAdmin()->get(route('admin.onsite.create'))->assertSee('Sudah didaftarkan di tempat')->assertSee('Rudi Datang Langsung');
        $this->asAdmin()->get(route('admin.invitations.index'))->assertSee('On-site');
    }

    public function test_email_already_registered_is_refused(): void
    {
        Invitation::factory()->viaVipLink()->create(['full_name' => 'Pak Menteri', 'aide_name' => 'Ajudan Satu', 'aide_email' => 'ajudan@contoh.go.id']);

        $this->asAdmin()->post(route('admin.onsite.store'), $this->payload(['email' => 'Ajudan@Contoh.go.id']))
            ->assertSessionHasErrors('email');

        $this->assertSame(1, Invitation::count());
    }

    public function test_same_name_or_phone_asks_for_confirmation_first(): void
    {
        Registration::create([
            'reg_code' => 'SEZ-GEN-2026-1111', 'type' => 'umum', 'full_name' => 'Rudi  datang langsung',
            'job_title' => 'Staf', 'organization' => 'Dinas Lain', 'email' => 'rudi@example.com',
            'phone' => '0899 0000 0000', 'email_lang' => 'id', 'status' => 'approved',
        ]);

        $this->asAdmin()->post(route('admin.onsite.store'), $this->payload())
            ->assertRedirect()
            ->assertSessionHas('possibleDuplicates');
        $this->assertSame(0, Invitation::count());

        $this->asAdmin()->post(route('admin.onsite.store'), $this->payload(['confirm_new' => '1']))
            ->assertSessionHas('success');
        $this->assertSame(1, Invitation::count());
    }

    public function test_required_fields_and_consent(): void
    {
        $this->asAdmin()->post(route('admin.onsite.store'), $this->payload(['full_name' => '', 'institution_type' => 'tidak_dikenal', 'consent' => '']))
            ->assertSessionHasErrors(['full_name', 'institution_type', 'consent']);
    }
}
