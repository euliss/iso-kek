<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Versi English (opsional) email blasting: penerima yang memilih Bahasa Inggris menerima versi ini.
     */
    public function up(): void
    {
        Schema::table('blast_campaigns', function (Blueprint $table) {
            $table->string('subject_en', 200)->nullable()->after('body');
            $table->text('body_en')->nullable()->after('subject_en');
        });
    }

    public function down(): void
    {
        Schema::table('blast_campaigns', function (Blueprint $table) {
            $table->dropColumn(['subject_en', 'body_en']);
        });
    }
};
