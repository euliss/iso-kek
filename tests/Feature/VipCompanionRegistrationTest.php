<?php

namespace Tests\Feature;

use App\Mail\InvitationReceived;
use App\Mail\RegistrationApproved;
use App\Mail\RegistrationReceived;
use App\Models\Invitation;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Pendamping/ajudan VIP (maks. 1) mendaftar lewat Pendaftaran Umum dan terhubung ke tamunya:
 * lewat link khusus (token tamu) atau otomatis karena emailnya sama dengan email ajudan.
 */
class VipCompanionRegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function humanToken(): string
    {
        return Crypt::encryptString((string) now()->subSeconds(30)->timestamp);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function umumPayload(array $overrides = []): array
    {
        return array_merge([
            'form_token' => $this->humanToken(),
            'full_name' => 'Andi Ajudan',
            'job_title' => 'Ajudan',
            'organization' => 'Kementerian Contoh',
            'email' => 'andi@kementerian.go.id',
            'phone' => '+62 811 0000 0000',
            'email_lang' => 'id',
            'category_type' => 'pemerintah_pusat',
            'country' => 'ID',
            'info_source' => 'website',
            'consent' => '1',
        ], $overrides);
    }

    public function test_vip_form_has_companion_note_instead_of_companion_and_special_fields(): void
    {
        $this->get('/und-vip')
            ->assertOk()
            ->assertSee('mendaftar sendiri lewat Pendaftaran Umum')
            ->assertSee(route('daftar.show', ['type' => 'umum', 'lang' => 'id']), false)
            ->assertDontSee('name="companions_count"', false)
            ->assertDontSee('name="special_needs[]"', false)
            ->assertDontSee('name="special_needs_note"', false);

        $this->get('/und-tamu')->assertSee('name="companions_count"', false);
    }

    public function test_vip_answer_shows_and_emails_companion_link(): void
    {
        Mail::fake();

        $this->followRedirects($this->post('/und-vip', [
            'form_token' => $this->humanToken(),
            'full_name' => 'Dr. Budi Santoso',
            'job_title' => 'Menteri Contoh',
            'organization' => 'Kementerian Contoh',
            'rsvp_status' => 'hadir',
            'aide_name' => 'Andi Ajudan',
            'aide_phone' => '+62 811 0000 0000',
            'aide_email' => 'andi@kementerian.go.id',
            'consent' => '1',
            'companions_count' => '3',
        ]))->assertSee('Daftarkan pendamping');

        $invitation = Invitation::sole();
        $this->assertSame(0, $invitation->companions_count);
        Mail::assertQueued(InvitationReceived::class, fn (InvitationReceived $mail): bool => str_contains($mail->render(), $invitation->token));
    }

    public function test_companion_link_links_registration_and_waits_for_vip_approval(): void
    {
        Mail::fake();
        $vip = Invitation::factory()->viaVipLink()->create(['full_name' => 'Ibu Menteri Contoh']);

        $this->get(route('daftar.show', ['type' => 'umum', 'pendamping' => $vip->token]))
            ->assertOk()
            ->assertSee('pendamping/ajudan Ibu Menteri Contoh')
            ->assertSee('name="companion_token"', false);

        $this->post('/daftar/umum', $this->umumPayload(['email' => 'staf@kementerian.go.id', 'companion_token' => $vip->token]))
            ->assertSessionHasNoErrors();

        $companion = Registration::sole();
        $this->assertTrue($companion->companionOf->is($vip));
        $this->assertSame('under_review', $companion->status);
        Mail::assertQueued(RegistrationReceived::class);

        $this->withSession(['admin_authenticated' => true])->post(route('admin.invitations.decide', $vip), [
            'decision' => 'approve', 'category' => 'vvip', 'tier' => 'vvip',
        ])->assertSessionHas('success', fn (string $message): bool => str_contains($message, 'Pendamping Andi Ajudan ikut disetujui'));

        $this->assertSame('approved', $companion->refresh()->status);
        Mail::assertQueued(RegistrationApproved::class, fn (RegistrationApproved $mail): bool => $mail->hasTo('staf@kementerian.go.id'));
    }

    public function test_companion_of_approved_vip_is_approved_immediately(): void
    {
        Mail::fake();
        $vip = Invitation::factory()->viaVipLink()->approved()->create();

        $this->post('/daftar/umum', $this->umumPayload(['companion_token' => $vip->token]))->assertSessionHasNoErrors();

        $this->assertSame('approved', Registration::sole()->status);
        Mail::assertQueued(RegistrationApproved::class);
        Mail::assertNotQueued(RegistrationReceived::class);
    }

    public function test_representative_gets_the_same_companion_flow(): void
    {
        Mail::fake();
        $vip = Invitation::factory()->viaVipLink()->representedPendingCuration()->create([
            'full_name' => 'Ibu Menteri Contoh', 'rep_name' => 'Pak Wakil Datang',
        ]);

        $this->get(route('daftar.show', ['type' => 'umum', 'pendamping' => $vip->token]))
            ->assertSee('pendamping/ajudan Pak Wakil Datang (wakil Ibu Menteri Contoh)');

        $this->post('/daftar/umum', $this->umumPayload(['companion_token' => $vip->token]))->assertSessionHasNoErrors();
        $companion = Registration::sole();
        $this->assertSame('under_review', $companion->status);

        $this->withSession(['admin_authenticated' => true])->post(route('admin.invitations.decide', $vip), [
            'decision' => 'approve', 'category' => 'vvip', 'tier' => 'vvip', 'rep_tier' => 'vip',
        ])->assertSessionHas('success');

        $this->assertSame('approved', $companion->refresh()->status);
        Mail::assertQueued(RegistrationApproved::class);
        $this->withSession(['admin_authenticated' => true])->get(route('admin.checkin.index', ['q' => 'Andi']))
            ->assertSee('Pendamping Pak Wakil Datang (wakil Ibu Menteri Contoh)');
    }

    public function test_only_one_companion_per_vip(): void
    {
        Mail::fake();
        $vip = Invitation::factory()->viaVipLink()->create();
        $this->post('/daftar/umum', $this->umumPayload(['companion_token' => $vip->token]));

        $this->post('/daftar/umum', $this->umumPayload(['full_name' => 'Orang Kedua', 'email' => 'kedua@example.com', 'companion_token' => $vip->token]))
            ->assertSessionHasErrors('companion_token');

        $this->assertSame(1, Registration::count());
        $this->get(route('daftar.show', ['type' => 'umum', 'pendamping' => $vip->token]))->assertSee('sudah terdaftar atas nama Andi Ajudan');
    }

    public function test_aide_email_links_automatically_in_both_orders(): void
    {
        Mail::fake();
        $vip = Invitation::factory()->viaVipLink()->create(['aide_email' => 'andi@kementerian.go.id']);

        $this->post('/daftar/umum', $this->umumPayload())->assertSessionHasNoErrors();
        $this->assertTrue(Registration::sole()->companionOf->is($vip));

        Registration::query()->delete();
        $vip->delete();
        $this->post('/daftar/umum', $this->umumPayload(['email' => 'lebih.dulu@example.com']));
        $this->post('/und-vip', [
            'form_token' => $this->humanToken(),
            'full_name' => 'Pak Gubernur',
            'job_title' => 'Gubernur',
            'organization' => 'Pemprov Contoh',
            'rsvp_status' => 'hadir',
            'aide_name' => 'Ajudan Lebih Dulu',
            'aide_phone' => '+62 811 1111 1111',
            'aide_email' => 'lebih.dulu@example.com',
            'consent' => '1',
        ]);
        $this->assertSame('Pak Gubernur', Registration::sole()->companionOf?->full_name);
    }

    public function test_invalid_token_registers_normally_and_invitee_emails_stay_blocked(): void
    {
        Mail::fake();
        $this->post('/daftar/umum', $this->umumPayload(['companion_token' => 'bukan-token-yang-benar-sama-sekali']))->assertSessionHasNoErrors();
        $this->assertNull(Registration::sole()->companion_of_invitation_id);

        $represented = Invitation::factory()->viaVipLink()->representedPendingCuration()->create();
        $this->post('/daftar/umum', $this->umumPayload(['email' => $represented->rep_email]))->assertSessionHasErrors('email');
    }

    public function test_admin_pages_show_the_companion_link(): void
    {
        Mail::fake();
        $vip = Invitation::factory()->viaVipLink()->create(['full_name' => 'Ibu Menteri Contoh']);
        $this->post('/daftar/umum', $this->umumPayload(['companion_token' => $vip->token]));

        $this->withSession(['admin_authenticated' => true])->get(route('admin.invitations.index'))
            ->assertSee('Pendamping: Andi Ajudan');
        $this->withSession(['admin_authenticated' => true])->get(route('admin.dashboard'))
            ->assertSee('Pendamping VIP: Ibu Menteri Contoh');
        $this->withSession(['admin_authenticated' => true])->get(route('admin.checkin.index', ['q' => 'Ibu Menteri']))
            ->assertSee('Pendamping Ibu Menteri Contoh')
            ->assertSee('Pendamping: Andi Ajudan');
    }
}
