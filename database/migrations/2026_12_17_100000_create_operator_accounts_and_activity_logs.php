<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Akun operator hari H (Check-in & Daftar di Tempat) dan catatan siapa melakukan apa.
     * Hanya menambah tabel/kolom baru; data lama tidak diubah.
     */
    public function up(): void
    {
        Schema::create('operators', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('password');
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_login_at')->nullable();
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('actor');
            $table->string('action', 40)->index();
            $table->string('description', 500);
            $table->string('subject_type', 40)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamp('created_at')->nullable()->index();
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->string('checked_in_by')->nullable();
            $table->string('registered_by')->nullable();
        });

        Schema::table('invitations', function (Blueprint $table) {
            $table->string('checked_in_by')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('invitations', fn (Blueprint $table) => $table->dropColumn('checked_in_by'));
        Schema::table('registrations', fn (Blueprint $table) => $table->dropColumn(['checked_in_by', 'registered_by']));
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('operators');
    }
};
