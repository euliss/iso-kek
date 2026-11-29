<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Konten halaman depan yang bisa diedit lewat CMS.
     * - landing_texts : hanya menyimpan teks yang DIUBAH dari teks awal di config/landing.php
     * - landing_items : daftar narasumber, agenda, dan tanya jawab (diisi teks awal saat migrate)
     */
    public function up(): void
    {
        Schema::create('landing_texts', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value_id')->nullable();
            $table->text('value_en')->nullable();
            $table->timestamps();
        });

        Schema::create('landing_items', function (Blueprint $table) {
            $table->id();
            $table->string('list')->index(); // speakers | agenda | faqs
            $table->unsignedInteger('sort_order')->default(0);
            $table->json('content');
            $table->string('photo_path')->nullable();
            $table->timestamps();
        });

        $now = now();

        foreach (config('landing.lists') as $list => $definition) {
            foreach ($definition['defaults'] as $index => $content) {
                DB::table('landing_items')->insert([
                    'list' => $list,
                    'sort_order' => $index + 1,
                    'content' => json_encode($content, JSON_UNESCAPED_UNICODE),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_items');
        Schema::dropIfExists('landing_texts');
    }
};
