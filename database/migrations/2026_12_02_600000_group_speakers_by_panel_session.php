<?php

use App\Models\LandingItem;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Narasumber kini dikelompokkan per bagian (Opening, panel Sesi 1, panel Sesi 2, Closing) dan moderator
     * masuk ke baris setiap sesi: daftar narasumber dikembalikan ke isi awal yang baru.
     */
    public function up(): void
    {
        LandingItem::restoreDefaults('speakers');
    }

    public function down(): void
    {
        // Tidak dikembalikan; pulihkan dari backup database bila perlu.
    }
};
