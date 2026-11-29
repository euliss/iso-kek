<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Undangan khusus (pejabat, perwakilan negara asing, mitra, dll.) dengan link RSVP unik.
     */
    public function up(): void
    {
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->string('token', 48)->unique();
            $table->string('category');
            $table->string('tier'); // vvip | vip | undangan
            $table->unsignedInteger('protocol_order')->nullable();

            // Data undangan (diisi panitia, dicek/dikoreksi oleh undangan)
            $table->string('full_name');
            $table->string('job_title');
            $table->string('organization');
            $table->string('email')->nullable()->index();
            $table->string('phone')->nullable();
            $table->string('email_lang', 2)->default('id');
            $table->string('institution_type')->nullable();

            // Ajudan / protokol
            $table->string('aide_name')->nullable();
            $table->string('aide_phone')->nullable();
            $table->string('aide_email')->nullable();

            // Jawaban RSVP
            $table->string('rsvp_status')->default('belum_menjawab')->index(); // belum_menjawab | hadir | diwakilkan | tidak_hadir
            $table->string('attendance_mode')->default('luring'); // luring | daring
            $table->unsignedTinyInteger('companions_count')->default(0);
            $table->json('special_needs')->nullable();
            $table->string('special_needs_note')->nullable();
            $table->string('signatory_name')->nullable();
            $table->string('signatory_job_title')->nullable();

            // Bila diwakilkan
            $table->string('rep_name')->nullable();
            $table->string('rep_job_title')->nullable();
            $table->string('rep_role')->nullable();
            $table->string('rep_email')->nullable();
            $table->string('rep_phone')->nullable();
            $table->string('curation_status')->nullable()->index(); // menunggu | terkurasi
            $table->string('rep_tier')->nullable();
            $table->timestamp('curated_at')->nullable();

            // Bila tidak hadir
            $table->text('decline_reason')->nullable();
            $table->boolean('wants_materials')->default(false);

            $table->timestamp('consented_at')->nullable();
            $table->boolean('agrees_future_contact')->default(false);
            $table->timestamp('responded_at')->nullable();
            $table->text('committee_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitations');
    }
};
