<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Jawaban FAQ bawaan sebelumnya yang diganti dengan versi terbaru (jam 12.00 dan batas 16 Desember).
     *
     * @var array<int, string>
     */
    private array $previousFaqAnswers = [
        1 => 'Acara berlangsung pada Senin, 21 Desember 2026, mulai pukul 09.00 WIB hingga selesai di Flores Ballroom, Hotel Borobudur Jakarta.',
        3 => 'Pilih kategori Investor, Media, atau Umum, lalu isi formulirnya. Tanda terima langsung dikirim ke email Anda, lalu panitia memverifikasi pendaftaran dan mengirim email konfirmasi setelah disetujui. Tamu undangan mendaftar melalui link pada surat undangan.',
    ];

    /**
     * Susunan acara final Indonesia SEZ Outlook 2027 (mulai 12.00 WIB) dan info batas pendaftaran 16 Desember 2026.
     * Agenda hanya diisi bila daftar agenda masih kosong, dan FAQ hanya diganti bila isinya masih sama dengan bawaan sebelumnya.
     * Jam tutup otomatis pendaftaran tetap diatur panitia lewat menu Daftar di Tempat.
     */
    public function up(): void
    {
        if (DB::table('landing_items')->where('list', 'agenda')->doesntExist()) {
            foreach (config('landing.lists.agenda.defaults') as $index => $content) {
                DB::table('landing_items')->insert([
                    'list' => 'agenda',
                    'sort_order' => $index + 1,
                    'content' => json_encode($content, JSON_UNESCAPED_UNICODE),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $faqDefaults = config('landing.lists.faqs.defaults');

        DB::table('landing_items')->where('list', 'faqs')->orderBy('id')->get()->each(function (object $item) use ($faqDefaults): void {
            $answer = json_decode($item->content, true)['answer']['id'] ?? null;
            $defaultIndex = array_search($answer, $this->previousFaqAnswers, true);

            if ($defaultIndex !== false) {
                DB::table('landing_items')->where('id', $item->id)
                    ->update(['content' => json_encode($faqDefaults[$defaultIndex], JSON_UNESCAPED_UNICODE)]);
            }
        });
    }

    public function down(): void
    {
        //
    }
};
