<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLiveUpdateTest extends TestCase
{
    use RefreshDatabase;

    private function registration(string $email): Registration
    {
        return Registration::create([
            'reg_code' => Registration::generateRegCode('umum'),
            'type' => 'umum',
            'full_name' => 'Peserta '.$email,
            'job_title' => 'Analis',
            'organization' => 'Instansi Contoh',
            'email' => $email,
            'phone' => '+6281234567890',
            'email_lang' => 'id',
            'status' => 'under_review',
        ]);
    }

    public function test_guest_gets_unauthorized_json(): void
    {
        $this->getJson(route('admin.live'))->assertUnauthorized();
    }

    public function test_fingerprint_changes_when_new_data_arrives(): void
    {
        $this->registration('a@example.com');
        Invitation::factory()->viaVipLink()->create();

        $before = $this->withSession(['admin_authenticated' => true])->getJson(route('admin.live'))
            ->assertOk()
            ->assertJsonPath('registrations.count', 1)
            ->assertJsonPath('invitations.count', 1)
            ->json();

        $this->registration('b@example.com');

        $after = $this->withSession(['admin_authenticated' => true])->getJson(route('admin.live'))
            ->assertJsonPath('registrations.count', 2)
            ->json();

        $this->assertNotSame($before['registrations']['version'], $after['registrations']['version']);
        $this->assertSame($before['invitations']['version'], $after['invitations']['version']);
    }

    public function test_admin_pages_load_the_live_update_script(): void
    {
        $this->withSession(['admin_authenticated' => true])->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('id="liveList"', false)
            ->assertSee('id="liveUpdateBar"', false);

        $this->withSession(['admin_authenticated' => true])->get(route('admin.invitations.index'))
            ->assertOk()
            ->assertSee('id="liveList"', false)
            ->assertSee('id="liveUpdateBar"', false);
    }
}
