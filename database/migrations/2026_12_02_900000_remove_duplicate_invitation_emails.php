<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

return new class extends Migration
{
    /**
     * Satu email = satu orang. Jawaban undangan ganda dari email yang sama (dulu terjadi bila nama diketik
     * berbeda saat mengubah jawaban) digabung: yang paling baru dipertahankan, sisanya dihapus.
     * Tamu (/und-tamu) dikelompokkan per email tamu; VIP (/und-vip) per email ajudan.
     */
    public function up(): void
    {
        $this->keepLatestPer('email', fn ($query) => $query->whereNotNull('email'));
        $this->keepLatestPer('aide_email', fn ($query) => $query->where('entry_link', 'vip')->whereNotNull('aide_email'));
    }

    public function down(): void
    {
        // Data yang dihapus tidak dikembalikan otomatis; pulihkan dari backup database bila perlu.
    }

    private function keepLatestPer(string $column, callable $scope): void
    {
        $rows = $scope(DB::table('invitations'))
            ->orderByDesc('updated_at')->orderByDesc('id')
            ->get(['id', $column]);

        $seen = [];
        $duplicates = [];
        foreach ($rows as $row) {
            $key = mb_strtolower(trim((string) $row->{$column}));
            if ($key === '') {
                continue;
            }
            if (isset($seen[$key])) {
                $duplicates[] = $row->id;
            } else {
                $seen[$key] = true;
            }
        }

        if ($duplicates !== []) {
            DB::table('invitations')->whereIn('id', $duplicates)->delete();
            Log::info('Removed duplicate invitations by '.$column.': '.implode(', ', $duplicates));
        }
    }
};
