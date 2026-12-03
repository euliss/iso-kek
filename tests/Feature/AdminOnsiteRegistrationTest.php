<?php

namespace Tests\Feature;

use App\Mail\OnsiteRegistered;
use App\Mail\RegistrationApproved;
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
            'type' => 'umum',
            'full_name' => 'Rudi Datang Langsung',
            'job_title' => 'Kepala Bidang',
            'organization' => 'Dinas Contoh',
            'institution_type' => 'pemerintah_daerah',
            'phone' => '+62 813 2222 3333',
            'email' => 'rudi.onsite@example.com',
            'consent' => '1',
        ], $overrides);
    }

    public function test_guest_cannot_register_on_site(): void
    {
        $this->get(route('admin.onsite.create'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.onsite.store'), $this->payload())->assertRedirect(route('admin.login'));
        $this->assertSame(0, Invitation::count());
    }

    public function test_on_site_guest_is_approved_checked_in_and_gets_one_bilingual_notice(): void
    {
        Mail::fake();

        $this->asAdmin()->get(route('admin.onsite.create'))->assertOk()->assertSee('Daftarkan & catat hadir');

        $this->asAdmin()->post(route('admin.onsite.store'), $this->payload())
            ->assertRedirect(route('admin.onsite.create'))
            ->assertSessionHas('success');

        $guest = Registration::sole();
        $this->assertTrue($guest->isOnsite());
        $this->assertSame('umum', $guest->type);
        $this->assertStringStartsWith('SEZ-GEN-', $guest->reg_code);
        $this->assertSame('approved', $guest->status);
        $this->assertSame('luring', $guest->attendance_type);
        $this->assertTrue($guest->is_checked_in);
        $this->assertNotNull($guest->checked_in_at);
        $this->assertSame('rudi.onsite@example.com', $guest->email);
        $this->assertSame(0, Invitation::count());
        Mail::assertQueuedCount(1);
        Mail::assertQueued(OnsiteRegistered::class, function (OnsiteRegistered $mail): bool {
            $html = $mail->render();

            return $mail->hasTo('rudi.onsite@example.com') && str_contains($html, 'peserta Umum')
                && str_contains($html, 'General participant') && ! str_contains($html, 'SEZ-GEN');
        });
        Mail::assertNotQueued(RegistrationApproved::class);

        $this->asAdmin()->get(route('admin.checkin.index'))->assertSee('Umum · daftar di tempat');
        $this->asAdmin()->get(route('admin.onsite.create'))->assertSee('Sudah didaftarkan di tempat')->assertSee('Rudi Datang Langsung');
        $this->asAdmin()->get(route('admin.dashboard'))->assertSee('On-site')->assertSee('Di antaranya daftar di tempat: 1');
    }

    public function test_email_already_registered_is_refused(): void
    {
        Invitation::factory()->viaVipLink()->create(['full_name' => 'Pak Menteri', 'aide_name' => 'Ajudan Satu', 'aide_email' => 'ajudan@contoh.go.id']);

        $this->asAdmin()->post(route('admin.onsite.store'), $this->payload(['email' => 'Ajudan@Contoh.go.id']))
            ->assertSessionHasErrors('email');

        $this->assertSame(1, Invitation::count());
        $this->assertSame(0, Registration::count());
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
        $this->assertSame(1, Registration::count());

        $this->asAdmin()->post(route('admin.onsite.store'), $this->payload(['confirm_new' => '1']))
            ->assertSessionHas('success');
        $this->assertSame(2, Registration::count());
    }

    public function test_migration_moves_old_on_site_guests_to_general_registrations(): void
    {
        $old = Invitation::factory()->create([
            'entry_link' => 'onsite', 'category' => 'mitra_pemangku', 'full_name' => 'Tamu Lama On-site',
            'email' => null, 'institution_type' => 'swasta', 'rsvp_status' => 'hadir',
            'approval_status' => 'disetujui', 'checked_in_at' => now(),
        ]);

        (require database_path('migrations/2026_12_03_300000_register_onsite_guests_as_public_registrations.php'))->up();

        $this->assertNull(Invitation::find($old->id));
        $moved = Registration::sole();
        $this->assertSame('Tamu Lama On-site', $moved->full_name);
        $this->assertTrue($moved->isOnsite());
        $this->assertSame('swasta', $moved->category_type);
        $this->assertTrue($moved->is_checked_in);
    }

    public function test_on_site_category_sets_type_code_and_dashboard_count(): void
    {
        Mail::fake();

        $this->asAdmin()->post(route('admin.onsite.store'), $this->payload([
            'type' => 'investor', 'full_name' => 'Ibu Investor Datang', 'phone' => '+62 816 1234 5678', 'email' => 'investor@contoh.com',
        ]))->assertSessionHas('success', fn (string $message): bool => str_contains($message, 'peserta Investor (SEZ-INV-'));

        $this->asAdmin()->post(route('admin.onsite.store'), $this->payload([
            'type' => 'media', 'full_name' => 'Wartawan Datang', 'organization' => 'Harian Contoh', 'institution_type' => 'media',
            'phone' => '+62 817 1234 5678', 'email' => 'wartawan@contoh.com',
        ]))->assertSessionHas('success');

        $this->assertSame(['investor', 'media'], Registration::query()->orderBy('id')->pluck('type')->all());
        $this->assertSame('Harian Contoh', Registration::query()->where('type', 'media')->value('media_name'));
        Mail::assertQueued(OnsiteRegistered::class, fn (OnsiteRegistered $mail): bool => $mail->hasTo('investor@contoh.com')
            && str_contains($mail->render(), 'peserta Investor') && str_contains($mail->envelope()->subject, 'Peserta Investor'));

        $this->asAdmin()->get(route('admin.checkin.index', ['q' => 'Ibu Investor']))
            ->assertSee('Investor · daftar di tempat')
            ->assertSee('Kursi: blok tengah');
    }

    public function test_required_fields_and_consent(): void
    {
        $this->asAdmin()->post(route('admin.onsite.store'), $this->payload(['type' => 'vip', 'full_name' => '', 'institution_type' => 'tidak_dikenal', 'email' => '', 'consent' => '']))
            ->assertSessionHasErrors(['type', 'full_name', 'institution_type', 'email', 'consent']);
    }
}
