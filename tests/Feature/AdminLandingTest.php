<?php

namespace Tests\Feature;

use App\Models\LandingItem;
use App\Models\LandingText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminLandingTest extends TestCase
{
    use RefreshDatabase;

    private function asAdmin(): self
    {
        return $this->withSession(['admin_authenticated' => true]);
    }

    /**
     * Foto JPEG kecil sungguhan (tidak butuh ekstensi GD).
     */
    private function portraitPhoto(): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'foto').'.jpg';
        file_put_contents($path, base64_decode('/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAA0JCgsKCA0LCgsODg0PEyAVExISEyccHhcgLikxMC4pLSwzOko+MzZGNywtQFdBRkxOUlNSMj5aYVpQYEpRUk//2wBDAQ4ODhMREyYVFSZPNS01T09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT0//wAARCAAEAAMDASIAAhEBAxEB/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uHi4+Tl5ufo6erx8vP09fb3+Pn6/8QAHwEAAwEBAQEBAQEBAQAAAAAAAAECAwQFBgcICQoL/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6goOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4uPk5ebn6Onq8vP09fb3+Pn6/9oADAMBAAIRAxEAPwDlqKKK9Y5j/9k='));

        return new UploadedFile($path, 'foto.jpg', 'image/jpeg', null, true);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function speakerPayload(array $overrides = []): array
    {
        return array_replace_recursive([
            'content' => [
                'section' => 'sesi2',
                'badge' => ['id' => 'Pembicara', 'en' => 'Speaker'],
                'name' => 'Menteri Kelautan',
                'role' => ['id' => 'Kementerian Kelautan dan Perikanan RI', 'en' => ''],
                'topic' => ['id' => 'Blue Economy in SEZs', 'en' => ''],
                'description' => ['id' => '', 'en' => ''],
                'photo_url' => '',
            ],
        ], $overrides);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.landing.edit'))->assertRedirect(route('admin.login'));
        $this->put(route('admin.landing.texts.update', 'hero'), [])->assertRedirect(route('admin.login'));
        $this->post(route('admin.landing.items.store', 'faqs'), [])->assertRedirect(route('admin.login'));
        $this->assertSame(count(config('landing.lists.faqs.defaults')), LandingItem::query()->where('list', 'faqs')->count());
    }

    public function test_landing_shows_initial_content_from_database(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Ministerial Remarks dan Dua Discussion Panel')
            ->assertSee('Airlangga Hartarto')
            ->assertSee('Menteri Komunikasi dan Digital')
            ->assertSee('Khoirunurrofik, Ph.D.')
            ->assertSee('Menteri Sekretaris Negara')
            ->assertSee('Rizal Edwin Manansang')
            ->assertDontSee('KEK Sei Mangkei')
            ->assertSee('Acara dimulai pukul 12.00 WIB dengan registrasi dan networking lunch')
            ->assertSee('SEZ Business Pitching')
            ->assertSee('16.55 – selesai')
            ->assertSee('Bahasa pengantar acara adalah Bahasa Indonesia.')
            ->assertSee('Discussion Panel 1')
            ->assertSee('Beyond Investment: Measuring Economic Impact and Shaping the Future of SEZs')
            ->assertSee('Pendaftaran online dibuka sampai Rabu, 16 Desember 2026.')
            ->assertDontSee('Investment Forum Sesi 1 – Industrial Sector')
            ->assertSee('Flores Ballroom, Hotel Borobudur Jakarta.')
            ->assertSee('Strengthening Investment Certainty and Business Enabling Environment in SEZs')
            ->assertDontSee('Sesi 1: Industrial Sector')
            ->assertDontSee('Enam Sesi Menteri')
            ->assertSee('Apa itu Indonesia SEZ Outlook 2027?')
            ->assertSee('youtube-nocookie.com/embed/yYtU1Z_wDhs', false);
    }

    public function test_every_cms_tab_renders(): void
    {
        foreach (['teks', 'speakers', 'speaker_groups', 'agenda', 'faqs'] as $section) {
            $this->asAdmin()->get(route('admin.landing.edit', ['bagian' => $section]))->assertOk()->assertSee('Tampilan Depan');
        }
    }

    public function test_updating_texts_changes_landing_and_empty_field_returns_to_initial_text(): void
    {
        $this->asAdmin()->put(route('admin.landing.texts.update', 'speakers'), [
            'texts' => [
                'sec2_title' => ['id' => 'Keynote dan Tujuh Sesi Menteri', 'en' => 'Keynote and Seven Ministerial Sessions'],
                'sec2_desc' => ['id' => config('landing.texts.sec2_desc.id'), 'en' => ''],
            ],
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame(['sec2_title'], LandingText::query()->pluck('key')->all());
        $this->get('/')->assertSee('Keynote dan Tujuh Sesi Menteri')->assertSee('Keynote and Seven Ministerial Sessions');

        $this->asAdmin()->put(route('admin.landing.texts.update', 'speakers'), [
            'texts' => ['sec2_title' => ['id' => '', 'en' => ''], 'sec2_desc' => ['id' => '', 'en' => '']],
        ]);

        $this->assertSame(0, LandingText::query()->count());
        $this->get('/')->assertSee('Ministerial Remarks dan Dua Discussion Panel');
    }

    public function test_texts_are_escaped_on_the_landing_page(): void
    {
        $this->asAdmin()->put(route('admin.landing.texts.update', 'contact'), [
            'texts' => ['contact_title' => ['id' => '<script>alert(1)</script>', 'en' => '']],
        ]);

        $this->get('/')->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_reset_returns_a_group_to_initial_texts(): void
    {
        LandingText::store('hero_subhead', 'Sub-judul lain', null);
        LandingText::store('sec1_title', 'Judul lain', null);

        $this->asAdmin()->post(route('admin.landing.texts.reset', 'hero'))->assertRedirect();

        $this->assertSame(['sec1_title'], LandingText::query()->pluck('key')->all());
    }

    public function test_video_and_contact_fields_are_validated_and_applied(): void
    {
        $this->asAdmin()->put(route('admin.landing.texts.update', 'kek'), [
            'texts' => ['sec4_video' => ['id' => 'https://example.com/video']],
        ])->assertSessionHasErrors('texts.sec4_video.id');

        $this->asAdmin()->put(route('admin.landing.texts.update', 'contact'), [
            'texts' => ['contact_email' => ['id' => 'bukan-email']],
        ])->assertSessionHasErrors('texts.contact_email.id');

        $this->asAdmin()->put(route('admin.landing.texts.update', 'kek'), [
            'texts' => ['sec4_video' => ['id' => 'https://youtu.be/dQw4w9WgXcQ']],
        ])->assertSessionHasNoErrors();

        $this->get('/')->assertSee('youtube-nocookie.com/embed/dQw4w9WgXcQ', false);
    }

    public function test_live_redirects_to_the_landing_page_or_a_non_youtube_link(): void
    {
        $response = $this->get('/live')->assertRedirect(route('landing'));
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));

        $this->asAdmin()->put(route('admin.landing.texts.update', 'live'), [
            'texts' => ['live_url' => ['id' => 'bukan-link']],
        ])->assertSessionHasErrors('texts.live_url.id');

        $this->asAdmin()->put(route('admin.landing.texts.update', 'live'), [
            'texts' => ['live_url' => ['id' => 'https://zoom.us/j/1234567890']],
        ])->assertSessionHasNoErrors();

        $this->get('/live')->assertRedirect('https://zoom.us/j/1234567890');

        $this->asAdmin()->put(route('admin.landing.texts.update', 'live'), [
            'texts' => ['live_url' => ['id' => '']],
        ]);

        $this->get('/live')->assertRedirect(route('landing'));
    }

    public function test_live_shows_youtube_player_with_fallback_link_and_agenda(): void
    {
        LandingText::store('live_url', 'https://www.youtube.com/live/dQw4w9WgXcQ', null);

        $response = $this->get('/live')->assertOk()
            ->assertSee('youtube.com/embed/dQw4w9WgXcQ', false)
            ->assertSee('href="https://www.youtube.com/live/dQw4w9WgXcQ"', false)
            ->assertSee('Tonton di YouTube')
            ->assertSee('Susunan acara')
            ->assertSee('Discussion Panel 1');
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));

        $this->get('/live?lang=en')->assertOk()
            ->assertSee('Watch on YouTube')
            ->assertSee('Programme')
            ->assertSee('Monday, 21 December 2026');
    }

    public function test_admin_can_add_a_faq_and_required_fields_are_checked(): void
    {
        $this->asAdmin()->post(route('admin.landing.items.store', 'faqs'), [
            'content' => ['question' => ['id' => '', 'en' => ''], 'answer' => ['id' => '', 'en' => '']],
        ])->assertSessionHasErrors(['content.question.id', 'content.answer.id']);

        $this->asAdmin()->post(route('admin.landing.items.store', 'faqs'), [
            'content' => [
                'question' => ['id' => 'Apakah ada parkir?', 'en' => 'Is parking available?'],
                'answer' => ['id' => 'Ya, di basement hotel.', 'en' => ''],
            ],
        ])->assertRedirect()->assertSessionHasNoErrors();

        $faq = LandingItem::query()->ofList('faqs')->get()->last();
        $this->assertSame('Apakah ada parkir?', $faq->text('question'));
        $this->assertSame('Ya, di basement hotel.', $faq->text('answer', 'en'));

        $this->get('/')->assertSee('Apakah ada parkir?')->assertSee('Is parking available?');
    }

    public function test_placeholder_migration_keeps_cms_edits(): void
    {
        LandingItem::query()->where('list', 'speakers')->delete();
        $default = LandingItem::factory()->speaker()->create(['content' => [
            'section' => 'sesi1', 'badge' => ['id' => 'Pembicara', 'en' => 'Speaker'], 'name' => 'KEK Kendal',
            'role' => ['id' => 'Perwakilan BUPP · Jawa Tengah', 'en' => 'Developer representative · Central Java'],
        ]]);
        $moderator = LandingItem::factory()->speaker()->create(['content' => [
            'section' => 'sesi1', 'badge' => ['id' => 'Moderator', 'en' => 'Moderator'], 'name' => 'Perwakilan Setjen Dewan Nasional KEK / Kemenko Perekonomian',
            'role' => ['id' => 'Nama menyusul', 'en' => 'Name to be confirmed'],
        ]]);
        $edited = LandingItem::factory()->speaker()->create(['content' => [
            'section' => 'sesi2', 'badge' => ['id' => 'Pembicara', 'en' => 'Speaker'], 'name' => 'Budi Santoso',
            'role' => ['id' => 'Direktur Utama KEK Nongsa', 'en' => ''],
        ]]);

        (require database_path('migrations/2026_12_02_700000_update_panel_speaker_placeholders.php'))->up();

        $this->assertSame(['Nama', 'KEK Kendal'], [$default->refresh()->text('name'), $default->text('role')]);
        $this->assertSame(['Nama', ''], [$moderator->refresh()->text('name'), $moderator->text('role')]);
        $this->assertSame(['Budi Santoso', 'Direktur Utama KEK Nongsa'], [$edited->refresh()->text('name'), $edited->text('role')]);
    }

    public function test_speaker_section_must_be_a_known_option(): void
    {
        $speaker = LandingItem::factory()->speaker()->create();

        $this->asAdmin()->put(route('admin.landing.items.update', $speaker), $this->speakerPayload([
            'content' => ['section' => 'sesi9'],
        ]))->assertSessionHasErrorsIn('item'.$speaker->id, 'content.section');
    }

    public function test_admin_can_update_a_speaker_with_photo_and_remove_it(): void
    {
        Storage::fake('public');
        $speaker = LandingItem::factory()->speaker()->create();

        $this->asAdmin()->put(route('admin.landing.items.update', $speaker), $this->speakerPayload([
            'content' => ['section' => 'closing'],
            'photo' => $this->portraitPhoto(),
        ]))->assertRedirect()->assertSessionHasNoErrors();

        $speaker->refresh();
        $this->assertSame('Menteri Kelautan', $speaker->text('name'));
        $this->assertSame('closing', $speaker->text('section'));
        $this->assertNotNull($speaker->photo_path);
        Storage::disk('public')->assertExists($speaker->photo_path);
        $this->get('/')->assertSee('storage/'.$speaker->photo_path, false);

        $oldPhoto = $speaker->photo_path;
        $this->asAdmin()->put(route('admin.landing.items.update', $speaker), $this->speakerPayload(['remove_photo' => '1']));

        $this->assertNull($speaker->refresh()->photo_path);
        $this->assertSame('sesi2', $speaker->text('section'));
        Storage::disk('public')->assertMissing($oldPhoto);
    }

    public function test_non_image_upload_is_rejected(): void
    {
        Storage::fake('public');
        $speaker = LandingItem::factory()->speaker()->create();

        $this->asAdmin()->put(route('admin.landing.items.update', $speaker), $this->speakerPayload([
            'photo' => UploadedFile::fake()->create('virus.php', 10, 'application/x-php'),
        ]))->assertSessionHasErrorsIn('item'.$speaker->id, 'photo');

        $this->assertNull($speaker->refresh()->photo_path);
    }

    public function test_items_can_be_moved_deleted_and_list_restored(): void
    {
        $faqs = LandingItem::query()->ofList('faqs')->get();
        [$first, $second] = [$faqs[0], $faqs[1]];

        $this->asAdmin()->post(route('admin.landing.items.move', $second), ['direction' => 'up'])->assertRedirect();
        $this->assertSame([$second->id, $first->id], LandingItem::query()->ofList('faqs')->take(2)->pluck('id')->all());

        $this->asAdmin()->delete(route('admin.landing.items.destroy', $first))->assertRedirect();
        $total = count(config('landing.lists.faqs.defaults'));
        $this->assertSame($total - 1, LandingItem::query()->where('list', 'faqs')->count());
        $this->get('/')->assertDontSee('Apa itu Indonesia SEZ Outlook 2027?');

        $this->asAdmin()->post(route('admin.landing.items.reset', 'faqs'))->assertRedirect();
        $this->assertSame($total, LandingItem::query()->where('list', 'faqs')->count());
        $this->get('/')->assertSee('Apa itu Indonesia SEZ Outlook 2027?');
    }

    public function test_agenda_list_is_hidden_while_agenda_is_empty(): void
    {
        $this->assertSame(count(config('landing.lists.agenda.defaults')), LandingItem::query()->ofList('agenda')->count());

        LandingItem::query()->where('list', 'agenda')->delete();

        $this->get('/')->assertOk()
            ->assertSee('Agenda Senin, 21 Desember 2026.')
            ->assertDontSee('14.25 – 14.35');
    }

    public function test_rename_migration_updates_saved_content_and_archives_old_agenda(): void
    {
        LandingItem::query()->create(['list' => 'agenda', 'sort_order' => 1, 'content' => [
            'time' => ['id' => '12.00 – 13.30', 'en' => '12.00 – 13.30'],
            'title' => ['id' => 'Networking & Makan Siang', 'en' => 'Networking & Lunch'],
        ]]);
        $oldFaq = LandingItem::query()->create(['list' => 'faqs', 'sort_order' => 99, 'content' => [
            'question' => ['id' => 'Kapan dan di mana acara berlangsung?', 'en' => 'When and where will the event take place?'],
            'answer' => ['id' => 'Investment Forum berlangsung pukul 12.00–16.20 WIB.', 'en' => 'At 12.00–16.20 WIB.'],
        ]]);
        LandingText::query()->create(['key' => 'sec1_p1', 'value_id' => 'Indonesia SEZ Business Forum 2026 hadir lagi.', 'value_en' => null]);

        (require database_path('migrations/2026_12_09_100000_rename_event_to_indonesia_sez_outlook_2027.php'))->up();

        $this->assertSame(count(config('landing.lists.agenda.defaults')), LandingItem::query()->ofList('agenda')->count());
        $this->assertSame(1, LandingItem::query()->where('list', 'agenda_arsip')->count());
        $this->assertStringContainsString('12.00 WIB', $oldFaq->refresh()->text('answer'));
        $this->assertSame('Indonesia SEZ Outlook 2027 hadir lagi.', LandingText::query()->where('key', 'sec1_p1')->value('value_id'));
        $this->get('/')->assertDontSee('12.00 – 13.30');
    }

    public function test_final_agenda_migration_fills_empty_agenda_and_updates_previous_faq_answers(): void
    {
        LandingItem::query()->where('list', 'agenda')->delete();
        $faq = LandingItem::query()->ofList('faqs')->get()[1];
        $faq->update(['content' => ['question' => ['id' => 'Kapan dan di mana acara berlangsung?', 'en' => 'When and where will the event take place?'],
            'answer' => ['id' => 'Acara berlangsung pada Senin, 21 Desember 2026, mulai pukul 09.00 WIB hingga selesai di Flores Ballroom, Hotel Borobudur Jakarta.', 'en' => 'At 09.00 WIB.']]]);

        (require database_path('migrations/2026_12_09_200000_publish_final_agenda_and_registration_deadline.php'))->up();

        $this->assertSame(count(config('landing.lists.agenda.defaults')), LandingItem::query()->ofList('agenda')->count());
        $this->assertStringContainsString('12.00 WIB', $faq->refresh()->text('answer'));
        $this->get('/')->assertSee('Strategic Partnership Signing Ceremony')->assertSee('16.55 – selesai');
    }

    public function test_concept_v10_migration_replaces_previous_default_agenda_and_speakers_only(): void
    {
        LandingItem::query()->whereIn('list', ['agenda', 'speakers'])->delete();
        $previousAgenda = ['Networking & Makan Siang', 'Laporan Kegiatan, Ministerial Remarks, dan Keynote Speech', 'Strategic Partnership Signing Ceremony',
            'Media Doorstop', 'Discussion Panel 1', 'Discussion Panel 2', 'SEZ Promotion', 'Networking Session'];
        foreach ($previousAgenda as $index => $title) {
            LandingItem::query()->create(['list' => 'agenda', 'sort_order' => $index + 1, 'content' => [
                'time' => ['id' => '12.00', 'en' => '12.00'], 'title' => ['id' => $title, 'en' => $title],
            ]]);
        }
        LandingItem::query()->create(['list' => 'speakers', 'sort_order' => 1, 'content' => [
            'section' => 'sesi1', 'badge' => ['id' => 'Pembicara', 'en' => 'Speaker'], 'name' => 'Pembicara pilihan panitia',
            'role' => ['id' => 'KEK Sei Mangkei', 'en' => 'Sei Mangkei SEZ'],
        ]]);

        (require database_path('migrations/2026_12_10_100000_apply_event_concept_v10.php'))->up();

        $this->assertSame(count(config('landing.lists.agenda.defaults')), LandingItem::query()->ofList('agenda')->count());
        $this->assertSame(1, LandingItem::query()->ofList('speakers')->count());
        $this->get('/')->assertSee('SEZ Business Pitching')->assertDontSee('SEZ Promotion')->assertSee('Pembicara pilihan panitia');
    }

    public function test_concept_v12_migration_archives_cms_edits_and_installs_new_line_up(): void
    {
        LandingItem::query()->create(['list' => 'speakers', 'sort_order' => 99, 'content' => [
            'section' => 'sesi1', 'badge' => ['id' => 'KEK', 'en' => 'SEZ'], 'name' => 'Narasumber versi lama', 'role' => ['id' => 'Pembicara', 'en' => 'Speaker'],
        ]]);
        LandingItem::query()->create(['list' => 'agenda', 'sort_order' => 99, 'content' => [
            'time' => ['id' => '17.15 – selesai', 'en' => '17.15 – end'], 'title' => ['id' => 'Agenda versi lama', 'en' => 'Old agenda'],
        ]]);

        (require database_path('migrations/2026_12_14_100000_apply_event_concept_v12.php'))->up();

        $this->assertSame(count(config('landing.lists.speakers.defaults')), LandingItem::query()->ofList('speakers')->count());
        $this->assertSame(count(config('landing.lists.agenda.defaults')), LandingItem::query()->ofList('agenda')->count());
        $this->assertTrue(LandingItem::query()->where('list', 'speakers_arsip')->get()->contains(fn (LandingItem $item): bool => $item->text('name') === 'Narasumber versi lama'));
        $this->get('/')->assertOk()
            ->assertDontSee('Narasumber versi lama')
            ->assertDontSee('Agenda versi lama')
            ->assertSee('Ministerial Remarks: Menteri Sekretaris Negara')
            ->assertSee('Customs Facilities and Investment Facilitation in SEZ');
    }
}
