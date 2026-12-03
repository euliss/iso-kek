<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Penanda dari tombol "Daftarkan pendamping/ajudan" di form VIP yang belum dikirim.
     * Begitu form VIP dengan penanda yang sama dikirim, pendaftar ini dihubungkan ke tamunya.
     */
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->string('companion_token', 48)->nullable()->index()->after('companion_of_invitation_id');
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropIndex(['companion_token']);
            $table->dropColumn('companion_token');
        });
    }
};
