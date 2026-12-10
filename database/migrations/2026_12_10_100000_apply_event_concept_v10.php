<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Judul agenda bawaan sebelumnya (susunan 9 Desember). Agenda hanya diganti bila isinya masih persis ini atau kosong.
     *
     * @var array<int, string>
     */
    private array $previousAgendaTitles = [
        'Networking & Makan Siang',
        'Laporan Kegiatan, Ministerial Remarks, dan Keynote Speech',
        'Strategic Partnership Signing Ceremony',
        'Media Doorstop',
        'Discussion Panel 1',
        'Discussion Panel 2',
        'SEZ Promotion',
        'Networking Session',
    ];

    /**
     * Jabatan/instansi narasumber bawaan konsep Business Forum. Narasumber hanya diganti bila isinya masih persis ini.
     *
     * @var array<int, string>
     */
    private array $previousSpeakerRoles = [
        'Menteri Koordinator Bidang Perekonomian',
        'KEK Sei Mangkei', 'KEK Kendal', 'KEK Gresik', 'KEK Industropolis Batang', '',
        'KEK Nongsa', 'KEK ETKI Banten', 'KEK Singhasari', 'KEK Kura Kura Bali', '',
        'Sekretariat Jenderal Dewan Nasional Kawasan Ekonomi Khusus',
    ];

    private const PREVIOUS_LANGUAGE_ANSWER = 'Bahasa pengantar acara adalah Bahasa Inggris.';

    /**
     * Konsep Acara V10: rundown lengkap, narasumber menteri dan dua Discussion Panel, serta bahasa pengantar Bahasa Indonesia.
     * Isian yang sudah diubah panitia lewat CMS tidak ditimpa.
     */
    public function up(): void
    {
        $agendaTitles = $this->itemsOf('agenda')->map(fn (array $content): string => $content['title']['id'] ?? '')->all();

        if ($agendaTitles === [] || $agendaTitles === $this->previousAgendaTitles) {
            $this->replaceList('agenda');
        }

        $speakers = DB::table('landing_items')->where('list', 'speakers')->get();
        $speakerRoles = $this->itemsOf('speakers')->map(fn (array $content): string => $content['role']['id'] ?? '')->all();

        if ($speakerRoles === $this->previousSpeakerRoles && $speakers->whereNotNull('photo_path')->isEmpty()) {
            $this->replaceList('speakers');
        }

        $languageAnswer = config('landing.lists.faqs.defaults')[2];

        DB::table('landing_items')->where('list', 'faqs')->orderBy('id')->get()->each(function (object $item) use ($languageAnswer): void {
            if ((json_decode($item->content, true)['answer']['id'] ?? null) === self::PREVIOUS_LANGUAGE_ANSWER) {
                DB::table('landing_items')->where('id', $item->id)->update(['content' => json_encode($languageAnswer, JSON_UNESCAPED_UNICODE)]);
            }
        });
    }

    public function down(): void
    {
        //
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function itemsOf(string $list): Collection
    {
        return DB::table('landing_items')->where('list', $list)->orderBy('sort_order')->orderBy('id')->get()
            ->map(fn (object $item): array => json_decode($item->content, true) ?? []);
    }

    private function replaceList(string $list): void
    {
        DB::table('landing_items')->where('list', $list)->delete();

        foreach (config("landing.lists.{$list}.defaults") as $index => $content) {
            DB::table('landing_items')->insert([
                'list' => $list,
                'sort_order' => $index + 1,
                'content' => json_encode($content, JSON_UNESCAPED_UNICODE),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
};
