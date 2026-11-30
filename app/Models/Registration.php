<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    /**
     * Jenis pendaftar dari form publik.
     */
    public const PUBLIC_TYPES = ['investor', 'media', 'umum'];

    /**
     * Status verifikasi: pendaftar baru menunggu, lalu disetujui atau ditolak panitia.
     *
     * @var array<string, string>
     */
    public const STATUSES = [
        'under_review' => 'Menunggu verifikasi',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
    ];

    protected $guarded = ['id'];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'under_review',
    ];

    protected $casts = [
        'is_checked_in' => 'boolean',
        'checked_in_at' => 'datetime',
        'is_operating_in_indonesia' => 'boolean',
        'interested_sezs' => 'array',
        'consented_at' => 'datetime',
        'agrees_future_contact' => 'boolean',
        'decided_at' => 'datetime',
    ];

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function emailLang(): string
    {
        return $this->email_lang === 'en' ? 'en' : 'id';
    }

    public static function generateRegCode(string $type): string
    {
        $prefix = match ($type) {
            'investor' => 'SEZ-INV',
            'media' => 'SEZ-MED',
            default => 'SEZ-GEN',
        };
        $year = date('Y');
        $randomNumber = rand(1000, 9999);
        $code = "{$prefix}-{$year}-{$randomNumber}";

        while (self::where('reg_code', $code)->exists()) {
            $randomNumber = rand(1000, 9999);
            $code = "{$prefix}-{$year}-{$randomNumber}";
        }

        return $code;
    }
}
