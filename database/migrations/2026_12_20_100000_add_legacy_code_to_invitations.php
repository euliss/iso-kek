<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kode SEZ lama tamu yang dipindah dari peserta Umum ke VIP, supaya tetap bisa dipakai saat check-in.
     * Tamu yang sudah terlanjur dipindah diisi dari catatan panitia ("Dipindahkan dari peserta Umum (SEZ-…)").
     */
    public function up(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->string('legacy_code', 40)->nullable()->index()->after('token');
        });

        DB::table('invitations')
            ->where('committee_notes', 'like', '%Dipindahkan dari peserta Umum (%')
            ->orderBy('id')
            ->get(['id', 'committee_notes'])
            ->each(function (object $invitation): void {
                if (preg_match('/Dipindahkan dari peserta Umum \((SEZ-[A-Z]+-\d{4}-\d+)\)/', (string) $invitation->committee_notes, $match)) {
                    DB::table('invitations')->where('id', $invitation->id)->update(['legacy_code' => $match[1]]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->dropIndex(['legacy_code']);
            $table->dropColumn('legacy_code');
        });
    }
};
