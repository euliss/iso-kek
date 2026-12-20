<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Pengaturan kunci-nilai yang diubah panitia dari admin.
 * Dipakai untuk buka/tutup pendaftaran online (form publik, /und-vip, /und-tamu, link pendamping)
 * dan gambar yang diganti lewat CMS (logo, logo putih, banner, favicon).
 */
class AppSetting extends Model
{
    public const REGISTRATION_OPEN = 'registration_open';

    public const REGISTRATION_MEDIA_OPEN = 'registration_media_open';

    public const REGISTRATION_CLOSES_AT = 'registration_closes_at';

    /**
     * Token link pantau pendaftar (hanya lihat) untuk pimpinan/panitia lain. Kosong = link mati.
     */
    public const MONITOR_TOKEN = 'monitor_token';

    /**
     * Token link pantau log kerja operator (hanya lihat). Kosong = link mati.
     */
    public const OPERATOR_LOG_TOKEN = 'operator_log_token';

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

    public static function monitorToken(): ?string
    {
        $token = self::value(self::MONITOR_TOKEN);

        return filled($token) ? $token : null;
    }

    public static function operatorLogToken(): ?string
    {
        $token = self::value(self::OPERATOR_LOG_TOKEN);

        return filled($token) ? $token : null;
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

    /**
     * Saklar manual khusus pendaftaran media dari admin; bawaannya terbuka.
     */
    public static function mediaRegistrationSwitchOpen(): bool
    {
        return self::value(self::REGISTRATION_MEDIA_OPEN, '1') === '1';
    }

    /**
     * Pendaftaran media terbuka bila pendaftaran online umum terbuka dan saklar media juga terbuka.
     */
    public static function mediaRegistrationIsOpen(): bool
    {
        return self::registrationIsOpen() && self::mediaRegistrationSwitchOpen();
    }

    /**
     * Alamat gambar: hasil upload CMS bila ada, selain itu file bawaan dari config/landing.php.
     */
    public static function imageUrl(string $image): string
    {
        $path = self::uploadedImagePaths()['image_'.$image] ?? null;

        if ($path) {
            return asset('storage/'.$path);
        }

        $default = config("landing.images.{$image}.default");

        return asset($default).($image === 'favicon' ? '?v=iso2027' : '');
    }

    public static function imageIsUploaded(string $image): bool
    {
        return (self::uploadedImagePaths()['image_'.$image] ?? null) !== null;
    }

    public static function storeImage(string $image, UploadedFile $file): void
    {
        self::removeImage($image);
        self::put('image_'.$image, $file->store('branding', 'public'));
    }

    public static function removeImage(string $image): void
    {
        $path = self::value('image_'.$image);

        if ($path) {
            Storage::disk('public')->delete($path);
        }

        self::query()->whereKey('image_'.$image)->delete();
        app()->forgetInstance('landing.image_paths');
    }

    /**
     * Semua path upload dibaca sekali per request, karena gambar dipakai di banyak tempat dalam satu halaman.
     *
     * @return array<string, string|null>
     */
    private static function uploadedImagePaths(): array
    {
        if (! app()->bound('landing.image_paths')) {
            app()->instance('landing.image_paths', self::query()->where('key', 'like', 'image_%')->pluck('value', 'key')->all());
        }

        return app('landing.image_paths');
    }
}
