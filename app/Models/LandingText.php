<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Teks halaman depan yang diubah lewat CMS. Teks awal ada di config/landing.php;
 * tabel ini hanya menyimpan yang berbeda dari teks awal.
 */
class LandingText extends Model
{
    protected $guarded = ['id'];

    /**
     * Semua teks halaman depan dalam dua bahasa: perubahan CMS, atau teks awal bila tidak diubah.
     * EN yang kosong memakai teks ID.
     *
     * @return array<string, array{id: string, en: string}>
     */
    public static function resolved(): array
    {
        $overrides = static::query()->get()->keyBy('key');
        $texts = [];

        foreach (config('landing.texts') as $key => $definition) {
            $override = $overrides->get($key);
            $indonesian = filled($override?->value_id) ? $override->value_id : $definition['id'];
            $english = ($definition['bilingual'] ?? true)
                ? (filled($override?->value_en) ? $override->value_en : ($definition['en'] ?? ''))
                : '';

            $texts[$key] = ['id' => $indonesian, 'en' => filled($english) ? $english : $indonesian];
        }

        return $texts;
    }

    /**
     * Simpan isian CMS untuk satu teks. Isian yang kosong atau sama dengan teks awal tidak disimpan.
     */
    public static function store(string $key, ?string $indonesian, ?string $english): void
    {
        $definition = config("landing.texts.{$key}");
        $indonesian = filled($indonesian) && trim($indonesian) !== $definition['id'] ? trim($indonesian) : null;
        $english = ($definition['bilingual'] ?? true) && filled($english) && trim($english) !== ($definition['en'] ?? '')
            ? trim($english)
            : null;

        if ($indonesian === null && $english === null) {
            static::query()->where('key', $key)->delete();

            return;
        }

        static::query()->updateOrCreate(['key' => $key], ['value_id' => $indonesian, 'value_en' => $english]);
    }

    /**
     * Ambil ID video YouTube dari link (youtube.com/watch?v=, youtu.be/, /embed/, /shorts/) atau ID langsung.
     */
    public static function youtubeId(string $value): ?string
    {
        if (preg_match('/^[A-Za-z0-9_-]{11}$/', $value)) {
            return $value;
        }

        if (preg_match('~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $value, $matches)) {
            return $matches[1];
        }

        return null;
    }
}
