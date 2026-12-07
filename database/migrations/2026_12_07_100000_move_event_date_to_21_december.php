<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Acara dipindah dari Selasa, 8 Desember 2026 ke Senin, 21 Desember 2026.
     * Teks halaman depan yang sudah tersimpan di database (isian CMS dan daftar FAQ/agenda) ikut diganti.
     *
     * @var array<string, string>
     */
    private array $replacements = [
        'Selasa, 8 Desember 2026' => 'Senin, 21 Desember 2026',
        'Tuesday, 8 December 2026' => 'Monday, 21 December 2026',
        '8 Desember 2026' => '21 Desember 2026',
        '8 December 2026' => '21 December 2026',
    ];

    public function up(): void
    {
        $this->replaceAll($this->replacements);
    }

    public function down(): void
    {
        $this->replaceAll([
            'Senin, 21 Desember 2026' => 'Selasa, 8 Desember 2026',
            'Monday, 21 December 2026' => 'Tuesday, 8 December 2026',
            '21 Desember 2026' => '8 Desember 2026',
            '21 December 2026' => '8 December 2026',
        ]);
    }

    /**
     * @param  array<string, string>  $map
     */
    private function replaceAll(array $map): void
    {
        DB::table('landing_texts')->orderBy('id')->get()->each(function (object $text) use ($map): void {
            DB::table('landing_texts')->where('id', $text->id)->update([
                'value_id' => $text->value_id === null ? null : strtr($text->value_id, $map),
                'value_en' => $text->value_en === null ? null : strtr($text->value_en, $map),
            ]);
        });

        DB::table('landing_items')->orderBy('id')->get()->each(function (object $item) use ($map): void {
            $content = json_decode($item->content, true);

            array_walk_recursive($content, function (mixed &$value) use ($map): void {
                if (is_string($value)) {
                    $value = strtr($value, $map);
                }
            });

            DB::table('landing_items')->where('id', $item->id)->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE)]);
        });
    }
};
