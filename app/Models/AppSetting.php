<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Throwable;

/**
 * Pengaturan kunci-nilai yang diubah panitia dari admin.
 * Dipakai untuk buka/tutup pendaftaran online (form publik, /und-vip, /und-tamu, link pendamping).
 */
class AppSetting extends Model
{
    public const REGISTRATION_OPEN = 'registration_open';

    public const REGISTRATION_CLOSES_AT = 'registration_closes_at';

    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    public static function value(string $key, ?string $default = null): ?string
    {
        return self::query()->whereKey($key)->value('value') ?? $default;
    }

    public static function put(string $key, ?string $value): void
    {
        self::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /**
     * Saklar manual dari admin; bawaannya terbuka.
     */
    public static function registrationSwitchOpen(): bool
    {
        return self::value(self::REGISTRATION_OPEN, '1') === '1';
    }

    /**
     * Jam tutup otomatis (zona waktu aplikasi), atau null bila tidak diatur.
     */
    public static function registrationClosesAt(): ?Carbon
    {
        $value = self::value(self::REGISTRATION_CLOSES_AT);

        try {
            return $value ? Carbon::parse($value, config('app.timezone')) : null;
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Pendaftaran online terbuka bila saklar terbuka dan jam tutup otomatis belum lewat.
     */
    public static function registrationIsOpen(): bool
    {
        $closesAt = self::registrationClosesAt();

        return self::registrationSwitchOpen() && ($closesAt === null || now()->lt($closesAt));
    }
}
