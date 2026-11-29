<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Log email blasting: satu kampanye per kiriman, satu baris per penerima.
     */
    public function up(): void
    {
        Schema::create('blast_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('subject');
            $table->text('body');
            $table->string('audience');
            $table->unsignedInteger('total')->default(0);
            $table->timestamps();
        });

        Schema::create('blast_deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blast_campaign_id')->constrained()->cascadeOnDelete();
            $table->string('recipient_type'); // registration | invitation
            $table->unsignedBigInteger('recipient_id');
            $table->string('name');
            $table->string('email');
            $table->string('cc')->nullable();
            $table->string('status')->default('queued')->index(); // queued | sent | failed
            $table->text('error')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->index(['recipient_type', 'recipient_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blast_deliveries');
        Schema::dropIfExists('blast_campaigns');
    }
};
