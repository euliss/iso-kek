<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kolom tambahan untuk form publik Investor, Media, dan Umum (mengikuti acuan forum-kek).
     * Hanya menambah kolom, data lama tidak berubah.
     */
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            // Investor
            $table->string('company_origin')->nullable()->after('type'); // 'indonesia' | 'luar_negeri'
            $table->string('company_website')->nullable()->after('business_sector');
            $table->string('linkedin_url')->nullable()->after('company_website');
            $table->boolean('is_operating_in_indonesia')->nullable()->after('linkedin_url');
            $table->json('interested_sezs')->nullable()->after('is_operating_in_indonesia');

            // Media
            $table->string('media_name')->nullable()->after('interested_sezs');
            $table->string('media_type')->nullable()->after('media_name'); // cetak | online | tv | radio
            $table->string('media_desk')->nullable()->after('media_type');

            // Umum
            $table->string('info_source')->nullable()->after('media_desk');

            // Persetujuan
            $table->timestamp('consented_at')->nullable()->after('info_source');
            $table->boolean('agrees_future_contact')->default(false)->after('consented_at');
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn([
                'company_origin',
                'company_website',
                'linkedin_url',
                'is_operating_in_indonesia',
                'interested_sezs',
                'media_name',
                'media_type',
                'media_desk',
                'info_source',
                'consented_at',
                'agrees_future_contact',
            ]);
        });
    }
};
