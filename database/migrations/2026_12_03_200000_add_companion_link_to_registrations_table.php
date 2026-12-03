<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pendaftar umum yang menjadi pendamping/ajudan seorang tamu VIP (maksimal satu per tamu).
     */
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->foreignId('companion_of_invitation_id')->nullable()->after('type')
                ->unique()->constrained('invitations')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropForeign(['companion_of_invitation_id']);
            $table->dropUnique(['companion_of_invitation_id']);
            $table->dropColumn('companion_of_invitation_id');
        });
    }
};
