<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kontak hasil impor Excel untuk blasting awal (orang yang belum mengisi form apa pun).
     */
    public function up(): void
    {
        Schema::create('blast_contacts', function (Blueprint $table) {
            $table->id();
            $table->string('list_name', 100)->index();
            $table->string('full_name', 150);
            $table->string('job_title', 150)->nullable();
            $table->string('organization', 200)->nullable();
            $table->string('email', 150);
            $table->string('cc_email', 150)->nullable();
            $table->string('link', 10)->nullable(); // vip | tamu
            $table->string('lang', 2)->default('id'); // id | en
            $table->timestamps();

            $table->unique(['list_name', 'email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blast_contacts');
    }
};
