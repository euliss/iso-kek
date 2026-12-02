<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Lampiran email blasting: daftar file (path di disk local, nama asli, ukuran, jenis).
     */
    public function up(): void
    {
        Schema::table('blast_campaigns', function (Blueprint $table) {
            $table->json('attachments')->nullable()->after('body');
        });
    }

    public function down(): void
    {
        Schema::table('blast_campaigns', function (Blueprint $table) {
            $table->dropColumn('attachments');
        });
    }
};
