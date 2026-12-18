<?php

use App\Models\LandingItem;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Teks judul/tema panel lama (CMS > Teks per section) yang sekarang pindah ke daftar "Bagian narasumber".
     *
     * @var array<string, array{0: string, 1: string}>
     */
    private array $previousTextKeys = [
        'sesi1' => ['session1_title', 'session1_subtitle'],
        'sesi2' => ['session2_title', 'session2_subtitle'],
    ];

    /**
     * Bagian narasumber kini diatur di CMS: Pembuka, Discussion Panel 1 & 2, Business Pitching (logo), Penutup.
     * Judul dan tema panel yang sudah diubah panitia lewat CMS ikut dibawa, lalu teks lamanya dihapus.
     */
    public function up(): void
    {
        if (LandingItem::query()->where('list', 'speaker_groups')->exists()) {
            return;
        }

        $overrides = DB::table('landing_texts')->whereIn('key', array_merge(...array_values($this->previousTextKeys)))->get()->keyBy('key');

        DB::transaction(function () use ($overrides) {
            foreach (config('landing.lists.speaker_groups.defaults') as $index => $content) {
                [$titleKey, $subtitleKey] = $this->previousTextKeys[$content['code']] ?? [null, null];

                foreach (['title' => $titleKey, 'subtitle' => $subtitleKey] as $field => $key) {
                    $override = $key ? $overrides->get($key) : null;

                    if ($override) {
                        $content[$field] = [
                            'id' => filled($override->value_id) ? $override->value_id : $content[$field]['id'],
                            'en' => filled($override->value_en) ? $override->value_en : $content[$field]['en'],
                        ];
                    }
                }

                LandingItem::query()->create(['list' => 'speaker_groups', 'sort_order' => $index + 1, 'content' => $content]);
            }

            DB::table('landing_texts')->whereIn('key', $overrides->keys()->all())->delete();
        });
    }

    public function down(): void
    {
        LandingItem::query()->where('list', 'speaker_groups')->delete();
    }
};
