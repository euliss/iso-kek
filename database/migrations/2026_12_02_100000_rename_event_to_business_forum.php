<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const OLD_SUBHEAD = 'Ministerial Perspectives on Investment, Economic Growth & Strategic Partnership Signing';

    /**
     * Nama acara berganti menjadi Indonesia SEZ Business Forum 2026.
     * Teks CMS yang sudah tersimpan ikut diganti; sub-judul hero lama dikembalikan ke teks awal baru (tagline KV).
     * Chip tanggal/lokasi/format di hero dihapus, jadi isiannya ikut dibuang.
     */
    public function up(): void
    {
        DB::table('landing_texts')->whereIn('key', ['hero_date', 'hero_venue', 'hero_format'])->delete();

        foreach (DB::table('landing_items')->get() as $item) {
            DB::table('landing_items')->where('id', $item->id)->update(['content' => $this->rename($item->content)]);
        }

        foreach (DB::table('landing_texts')->get() as $text) {
            DB::table('landing_texts')->where('id', $text->id)->update([
                'value_id' => $this->renameOrReset($text->key, $text->value_id),
                'value_en' => $this->renameOrReset($text->key, $text->value_en),
            ]);
        }
    }

    public function down(): void
    {
        // Penggantian nama tidak dibalik otomatis; kembalikan dari backup database bila perlu.
    }

    private function rename(?string $value): ?string
    {
        return $value === null ? null : str_replace(
            ['Indonesia Special Economic Zone Outlook 2027', 'Indonesia SEZ Outlook 2027', 'INDONESIA SEZ OUTLOOK 2027'],
            ['Indonesia SEZ Business Forum 2026', 'Indonesia SEZ Business Forum 2026', 'INDONESIA SEZ BUSINESS FORUM 2026'],
            $value,
        );
    }

    private function renameOrReset(string $key, ?string $value): ?string
    {
        if ($key === 'hero_subhead' && $value === self::OLD_SUBHEAD) {
            return null;
        }

        return $this->rename($value);
    }
};
