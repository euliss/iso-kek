<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * - Pendaftar publik & tamu undangan harus disetujui panitia sebelum dianggap terdaftar.
     * - Undangan tidak lagi memakai link personal: tamu mengisi lewat link bersama /und-vip atau /und-tamu.
     * - Nama acara berganti menjadi Indonesia SEZ Outlook 2027 (konten CMS yang sudah tersimpan ikut diganti).
     */
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->timestamp('decided_at')->nullable()->after('status');
        });

        // Dulu langsung "confirmed"; sekarang setara dengan "approved"
        DB::table('registrations')->where('status', 'confirmed')->update(['status' => 'approved']);

        Schema::table('invitations', function (Blueprint $table) {
            $table->string('entry_link', 10)->nullable()->after('tier'); // vip | tamu
            $table->string('approval_status', 20)->default('menunggu')->index()->after('rsvp_status'); // menunggu | disetujui | ditolak
            $table->timestamp('decided_at')->nullable()->after('approval_status');
        });

        // Undangan lama (data uji coba dari link personal) dianggap sudah diputuskan bila sudah menjawab
        DB::table('invitations')->where('rsvp_status', '!=', 'belum_menjawab')->update(['approval_status' => 'disetujui']);

        foreach (DB::table('landing_items')->get() as $item) {
            DB::table('landing_items')->where('id', $item->id)->update([
                'content' => str_replace('Outlook 2026', 'Outlook 2027', $item->content),
            ]);
        }

        foreach (DB::table('landing_texts')->get() as $text) {
            DB::table('landing_texts')->where('id', $text->id)->update([
                'value_id' => $text->value_id === null ? null : str_replace('Outlook 2026', 'Outlook 2027', $text->value_id),
                'value_en' => $text->value_en === null ? null : str_replace('Outlook 2026', 'Outlook 2027', $text->value_en),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->dropIndex(['approval_status']);
            $table->dropColumn(['entry_link', 'approval_status', 'decided_at']);
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn('decided_at');
        });
    }
};
