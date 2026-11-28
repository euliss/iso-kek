<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('reg_code')->unique();
            $table->string('type'); // 'umum' or 'investor'
            $table->string('full_name');
            $table->string('job_title');
            $table->string('organization');
            $table->string('email')->index();
            $table->string('phone');
            $table->string('email_lang')->default('id'); // 'id' or 'en'
            $table->string('category_type')->nullable(); // Untuk Umum
            $table->string('country')->default('Indonesia');
            $table->string('business_sector')->nullable(); // Untuk Investor
            $table->string('attendance_type')->default('luring'); // 'luring' or 'daring'
            $table->boolean('business_matching_need')->default(false);
            $table->string('investment_range')->nullable();
            $table->string('status')->default('confirmed'); // 'confirmed', 'under_review', 'approved', 'rejected'
            $table->text('admin_notes')->nullable();
            $table->boolean('is_checked_in')->default(false);
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
