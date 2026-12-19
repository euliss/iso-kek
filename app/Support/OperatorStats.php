<?php

namespace App\Support;

use App\Models\ActivityLog;
use App\Models\Invitation;
use App\Models\Operator;
use App\Models\Registration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Rekap kerja akun operator (jumlah check-in, daftar di tempat, aktivitas terakhir) dan catatan aktivitasnya.
 * Dipakai di CMS > Akun Operator dan di link pantau log operator.
 */
class OperatorStats
{
    /**
     * Jumlah check-in per nama pelaku (pendaftar publik + undangan).
     *
     * @return Collection<string, int>
     */
    public static function checkIns(): Collection
    {
        return Registration::query()->whereNotNull('checked_in_by')->selectRaw('checked_in_by, count(*) as total')->groupBy('checked_in_by')->pluck('total', 'checked_in_by')
            ->mergeRecursive(Invitation::query()->whereNotNull('checked_in_by')->selectRaw('checked_in_by, count(*) as total')->groupBy('checked_in_by')->pluck('total', 'checked_in_by'))
            ->map(fn ($total): int => is_array($total) ? array_sum($total) : (int) $total);
    }

    /**
     * @return Collection<string, int>
     */
    public static function onsite(): Collection
    {
        return Registration::query()->whereNotNull('registered_by')->selectRaw('registered_by, count(*) as total')->groupBy('registered_by')->pluck('total', 'registered_by')
            ->map(fn ($total): int => (int) $total);
    }

    /**
     * @return Collection<int, ActivityLog>
     */
    public static function logs(string $actor = '', int $limit = 300): Collection
    {
        return ActivityLog::query()
            ->when($actor !== '', fn ($query) => $query->where('actor', $actor))
            ->latest('id')
            ->limit($limit)
            ->get();
    }

    /**
     * @return Collection<int, string>
     */
    public static function actors(): Collection
    {
        return ActivityLog::query()->distinct()->orderBy('actor')->pluck('actor');
    }

    /**
     * Ringkasan per akun untuk halaman pantau: tanpa nama pengguna, supaya tidak memudahkan tebak-tebakan login.
     *
     * @return Collection<int, array{name: string, active: bool, last_login_at: mixed, check_ins: int, onsite: int, last_activity_at: mixed}>
     */
    public static function summary(): Collection
    {
        $checkIns = self::checkIns();
        $onsite = self::onsite();
        $lastActivity = ActivityLog::query()->selectRaw('actor, max(created_at) as last_at')->groupBy('actor')->pluck('last_at', 'actor');

        return Operator::query()->orderBy('id')->get()->map(fn (Operator $operator): array => [
            'name' => $operator->name,
            'active' => (bool) $operator->is_active,
            'last_login_at' => $operator->last_login_at,
            'check_ins' => $checkIns[$operator->name] ?? 0,
            'onsite' => $onsite[$operator->name] ?? 0,
            'last_activity_at' => isset($lastActivity[$operator->name]) ? Carbon::parse($lastActivity[$operator->name]) : null,
        ]);
    }
}
