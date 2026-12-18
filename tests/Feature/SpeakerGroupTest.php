<?php

namespace Tests\Feature;

use App\Models\LandingItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SpeakerGroupTest extends TestCase
{
    use RefreshDatabase;

    private function asAdmin(): self
    {
        return $this->withSession(['admin_authenticated' => true]);
    }

    private function group(string $code): LandingItem
    {
        return LandingItem::query()->ofList('speaker_groups')->get()->first(fn (LandingItem $group) => $group->groupCode() === $code);
    }

    public function test_default_groups_include_business_pitching_as_logo_row(): void
    {
        $groups = LandingItem::query()->ofList('speaker_groups')->get();

        $this->assertSame(['opening', 'sesi1', 'sesi2', 'pitching', 'closing'], $groups->map->groupCode()->all());
        $this->assertSame('logo', $this->group('pitching')->text('style'));
        $this->assertSame('Business Pitching', $this->group('pitching')->text('title'));
    }

    public function test_empty_group_is_hidden_until_it_has_a_logo(): void
    {
        $heading = 'data-i18n="item_'.$this->group('pitching')->id.'_title">Business Pitching</h3>';
        $this->get('/')->assertOk()->assertSee('Discussion Panel 2')->assertDontSee($heading, false);

        LandingItem::factory()->speaker()->create(['content' => [
            'section' => 'pitching', 'badge' => ['id' => 'BUPP', 'en' => 'Developer'], 'name' => 'PT Contoh Kawasan',
            'role' => ['id' => 'KEK Contoh', 'en' => ''],
        ]]);

        $this->get('/')->assertSee($heading, false)->assertSee('PT Contoh Kawasan')->assertSee('Logo menyusul');
    }

    public function test_logo_is_shown_whole_not_cropped(): void
    {
        Storage::fake('public');
        $logo = LandingItem::factory()->speaker()->create(['photo_path' => 'landing/logo-bupp.png', 'content' => [
            'section' => 'pitching', 'badge' => ['id' => 'BUPP', 'en' => 'Developer'], 'name' => 'PT Logo Kawasan',
        ]]);

        $this->get('/')->assertSee('alt="Logo PT Logo Kawasan"', false)->assertSee('object-contain', false);
        $this->assertSame('pitching', $logo->text('section'));
    }

    public function test_admin_can_add_own_group_and_assign_a_speaker_to_it(): void
    {
        $this->asAdmin()->post(route('admin.landing.items.store', 'speaker_groups'), [
            'content' => [
                'title' => ['id' => 'Sesi Khusus Investor', 'en' => 'Investor Special Session'],
                'subtitle' => ['id' => 'Temu bisnis', 'en' => ''],
                'style' => 'panel',
            ],
        ])->assertRedirect()->assertSessionHasNoErrors();

        $group = LandingItem::query()->ofList('speaker_groups')->get()->last();
        $this->assertSame('g'.$group->id, $group->groupCode());

        $this->asAdmin()->get(route('admin.landing.edit', ['bagian' => 'speakers']))
            ->assertOk()->assertSee('value="g'.$group->id.'"', false)->assertSee('Sesi Khusus Investor · Foto bulat berjajar');

        $speaker = LandingItem::factory()->speaker()->create();
        $this->asAdmin()->put(route('admin.landing.items.update', $speaker), [
            'content' => [
                'section' => 'g'.$group->id, 'badge' => ['id' => 'Pembicara', 'en' => ''], 'name' => 'Investor Tamu',
                'role' => ['id' => '', 'en' => ''], 'topic' => ['id' => '', 'en' => ''], 'description' => ['id' => '', 'en' => ''], 'photo_url' => '',
            ],
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->get('/')->assertSee('Sesi Khusus Investor')->assertSee('Investor Special Session')->assertSee('Investor Tamu');
    }

    public function test_editing_a_default_group_keeps_its_code(): void
    {
        $group = $this->group('sesi1');

        $this->asAdmin()->put(route('admin.landing.items.update', $group), [
            'content' => ['title' => ['id' => 'Panel Pertama', 'en' => ''], 'subtitle' => ['id' => '', 'en' => ''], 'style' => 'panel'],
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame('sesi1', $group->refresh()->groupCode());
        $this->get('/')->assertSee('Panel Pertama')->assertSee('Khoirunurrofik, Ph.D.');
    }

    public function test_speakers_of_a_deleted_group_still_show(): void
    {
        $this->asAdmin()->delete(route('admin.landing.items.destroy', $this->group('sesi1')))->assertRedirect();

        $this->get('/')->assertSee('Khoirunurrofik, Ph.D.');
    }

    public function test_migration_keeps_panel_titles_edited_in_cms(): void
    {
        LandingItem::query()->where('list', 'speaker_groups')->delete();
        DB::table('landing_texts')->insert([
            ['key' => 'session2_title', 'value_id' => 'Panel Kepastian Investasi', 'value_en' => null, 'created_at' => now(), 'updated_at' => now()],
        ]);

        (require database_path('migrations/2026_12_18_100000_create_speaker_groups.php'))->up();

        $this->assertSame('Panel Kepastian Investasi', $this->group('sesi2')->text('title'));
        $this->assertSame('Discussion Panel 2', $this->group('sesi2')->text('title', 'en'));
        $this->assertSame('Discussion Panel 1', $this->group('sesi1')->text('title'));
        $this->assertSame(0, DB::table('landing_texts')->where('key', 'session2_title')->count());
    }
}
