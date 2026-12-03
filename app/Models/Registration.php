<?php

namespace App\Models;

use App\Mail\RegistrationApproved;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Mail;

class Registration extends Model
{
    use HasFactory;

    /**
     * Jenis pendaftar dari form publik.
     */
    public const PUBLIC_TYPES = ['investor', 'media', 'umum'];

    /**
     * Peserta Umum yang didaftarkan petugas di meja registrasi (tanpa email apa pun).
     */
    public const SOURCE_ONSITE = 'onsite';

    /**
     * Nama kategori pendaftar publik [Indonesia, Inggris].
     *
     * @var array<string, array{0: string, 1: string}>
     */
    public const TYPE_LABELS = [
        'umum' => ['Umum', 'General'],
        'investor' => ['Investor', 'Investor'],
        'media' => ['Media', 'Media'],
    ];

    public function typeLabel(string $lang = 'id'): string
    {
        return self::TYPE_LABELS[$this->type][$lang === 'en' ? 1 : 0] ?? ucfirst((string) $this->type);
    }

    /**
     * Status verifikasi: pendaftar baru menunggu, lalu disetujui panitia
     * (hadir luring sesuai pilihannya, atau dialihkan ke daring).
     *
     * @var array<string, string>
     */
    public const STATUSES = [
        'under_review' => 'Menunggu verifikasi',
        'approved' => 'Disetujui',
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

    public function isOnsite(): bool
    {
        return $this->source === self::SOURCE_ONSITE;
    }

    /**
     * Tamu VIP yang didampingi (bila pendaftar ini pendamping/ajudan).
     */
    public function companionOf(): BelongsTo
    {
        return $this->belongsTo(Invitation::class, 'companion_of_invitation_id');
    }

    /**
     * Jadikan pendamping tamu VIP. Gagal bila tamu itu sudah punya pendamping lain (maksimal satu).
     */
    public function linkAsCompanionOf(Invitation $invitation): bool
    {
        $current = $invitation->companion()->first();
        if ($current !== null && ! $current->is($this)) {
            return false;
        }

        $this->forceFill(['companion_of_invitation_id' => $invitation->id])->save();
        $this->setRelation('companionOf', $invitation);

        return true;
    }

    /**
     * Pendamping ikut disetujui begitu tamu VIP-nya disetujui hadir luring. Email persetujuan (dengan kode) dikirim sekali.
     */
    public function followCompanionHostApproval(): bool
    {
        $host = $this->companionOf;
        if ($host === null || $this->status === 'approved' || ! $host->isApproved()
            || $host->attendance_mode !== 'luring' || ! $host->acceptsCompanion()) {
            return false;
        }

        $this->update(['status' => 'approved', 'attendance_type' => 'luring', 'decided_at' => now()]);
        Mail::to($this->email)->queue(new RegistrationApproved($this));

        return true;
    }

    public function statusLabel(): string
    {
        $label = self::STATUSES[$this->status] ?? ucfirst((string) $this->status);

        return $this->status === 'approved' && $this->attendance_type === 'daring' ? $label.' · Daring' : $label;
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
