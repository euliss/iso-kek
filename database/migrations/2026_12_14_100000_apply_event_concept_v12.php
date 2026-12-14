<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * @var array<string, string>
     */
    private array $archives = [
        'agenda' => 'agenda_arsip',
        'speakers' => 'speakers_arsip',
    ];

    /**
     * Konsep Acara V12 (Rundown 1): agenda dan narasumber diganti seluruhnya, termasuk isian yang sudah diubah lewat CMS.
     * Isi lama tidak dihapus, tetapi dipindah ke daftar arsip (foto upload ikut tersimpan) sehingga bisa dikembalikan.
     */
    public function up(): void
    {
        foreach ($this->archives as $list => $archive) {
            DB::table('landing_items')->where('list', $list)->update(['list' => $archive]);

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
    }

    public function down(): void
    {
        //
    }
};
