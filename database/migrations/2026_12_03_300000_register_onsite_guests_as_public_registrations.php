<?php

use App\Models\Registration;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tamu "Daftar di tempat" kini menjadi peserta Umum (pendaftar publik) bertanda source = onsite.
     * Email boleh kosong untuk mereka. Tamu on-site yang sudah tercatat sebagai tamu undangan dipindahkan.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('registrations', 'source')) {
            Schema::table('registrations', function (Blueprint $table) {
                $table->string('source')->nullable()->after('type');
                $table->string('email')->nullable()->change();
            });
        }

        DB::table('invitations')->where('entry_link', 'onsite')->orderBy('id')->get()
            ->each(function (object $guest): void {
                DB::table('registrations')->insert([
                    'reg_code' => Registration::generateRegCode('umum'),
                    'type' => 'umum',
                    'source' => 'onsite',
                    'full_name' => $guest->full_name,
                    'job_title' => $guest->job_title ?? '-',
                    'organization' => $guest->organization ?? '-',
                    'email' => $guest->email,
                    'phone' => $guest->phone ?? '-',
                    'email_lang' => 'id',
                    'category_type' => $guest->institution_type,
                    'attendance_type' => 'luring',
                    'status' => 'approved',
                    'consented_at' => $guest->consented_at,
                    'decided_at' => $guest->decided_at,
                    'is_checked_in' => $guest->checked_in_at !== null,
                    'checked_in_at' => $guest->checked_in_at,
                    'created_at' => $guest->created_at,
                    'updated_at' => now(),
                ]);
                DB::table('invitations')->where('id', $guest->id)->delete();
            });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn('source');
        });
    }
};
