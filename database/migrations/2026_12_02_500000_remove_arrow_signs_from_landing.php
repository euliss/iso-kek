<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Tanda panah (↗ ↓ → dan sejenisnya) dihapus dari teks halaman depan, dan "Business Matching"
     * diganti "Networking Sessions", termasuk pada teks yang sudah diedit lewat CMS.
     */
    public function up(): void
    {
        foreach (DB::table('landing_texts')->get() as $text) {
            DB::table('landing_texts')->where('id', $text->id)->update([
                'value_id' => $this->clean($text->value_id),
                'value_en' => $this->clean($text->value_en),
            ]);
        }

        foreach (DB::table('landing_items')->get() as $item) {
            DB::table('landing_items')->where('id', $item->id)->update(['content' => $this->clean($item->content)]);
        }
    }

    public function down(): void
    {
        // Tidak dikembalikan.
    }

    private function clean(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = str_replace(['Business Matching', 'Business matching', 'business matching'], 'Networking Sessions', $value);

        return trim((string) preg_replace('/\s*[↗↘↙↖↑↓←→⇢⇒»]\s*/u', ' ', $value));
    }
};
