<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Waktu tamu undangan (atau wakilnya) check-in di meja registrasi pada hari acara.
     */
    public function up(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->timestamp('checked_in_at')->nullable()->index()->after('decided_at');
        });
    }

    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->dropIndex(['checked_in_at']);
            $table->dropColumn('checked_in_at');
        });
    }
};
