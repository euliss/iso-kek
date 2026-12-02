<?php

use App\Models\LandingItem;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Teks yang isinya berubah karena konsep acara V8 (Business Forum): editan CMS lama untuk teks ini dibuang
     * supaya teks awal baru yang tampil.
     *
     * @var array<int, string>
     */
    private const CHANGED_TEXTS = [
        'sec1_title', 'sec1_desc', 'sec1_p2',
        'pill_1_title', 'pill_1_desc', 'pill_2_desc', 'pill_3_title', 'pill_3_desc',
        'sec2_title', 'sec2_desc', 'sec3_desc',
    ];

    /**
     * Konsep acara berganti (Opening Remarks + dua sesi Investment Forum bersama 8 BUPP, rundown 12.00–16.20):
     * narasumber, agenda, dan tanya jawab dikembalikan ke isi awal yang baru.
     */
    public function up(): void
    {
        DB::table('landing_texts')->whereIn('key', self::CHANGED_TEXTS)->delete();

        foreach (['speakers', 'agenda', 'faqs'] as $list) {
            LandingItem::restoreDefaults($list);
        }
    }

    public function down(): void
    {
        // Isi lama tidak dikembalikan otomatis; pulihkan dari backup database bila perlu.
    }
};
