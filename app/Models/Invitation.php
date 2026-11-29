<?php

namespace App\Models;

use Database\Factories\InvitationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Undangan khusus dengan link RSVP unik.
 */
class Invitation extends Model
{
    /** @use HasFactory<InvitationFactory> */
    use HasFactory;

    public const RSVP_STATUSES = ['belum_menjawab', 'hadir', 'diwakilkan', 'tidak_hadir'];

    protected $guarded = ['id'];

    protected $casts = [
        'protocol_order' => 'integer',
        'companions_count' => 'integer',
        'special_needs' => 'array',
        'wants_materials' => 'boolean',
        'agrees_future_contact' => 'boolean',
        'consented_at' => 'datetime',
        'responded_at' => 'datetime',
        'curated_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Invitation $invitation): void {
            $invitation->token ??= Str::random(40);
            $invitation->tier ??= config("forum.invitation_categories.{$invitation->category}.tier") ?? 'undangan';
        });
    }

    public function getRouteKeyName(): string
    {
        return 'token';
    }

    /**
     * Form ringkas: diisi ajudan/protokol (VVIP, Pejabat Negara).
     */
    public function usesShortForm(): bool
    {
        return config("forum.invitation_categories.{$this->category}.form") === 'ringkas';
    }

    public function allowsOnlineAttendance(): bool
    {
        return (bool) config("forum.invitation_categories.{$this->category}.online");
    }

    public function isMouPartner(): bool
    {
        return $this->category === 'mitra_mou';
    }

    public function rsvpLink(): string
    {
        return route('undangan.show', $this);
    }

    public function categoryLabel(string $lang = 'id'): string
    {
        return config("forum.invitation_categories.{$this->category}.label")[$lang === 'en' ? 1 : 0] ?? $this->category;
    }

    public static function tierLabel(?string $tier, string $lang = 'id'): string
    {
        return config("forum.invitation_tiers.{$tier}")[$lang === 'en' ? 1 : 0] ?? '-';
    }

    /**
     * Status gabungan yang tampil di dashboard.
     */
    public function statusLabel(): string
    {
        return match ($this->rsvp_status) {
            'hadir' => 'Hadir',
            'tidak_hadir' => 'Tidak hadir',
            'diwakilkan' => $this->curation_status === 'terkurasi' ? 'Terkurasi' : 'Menunggu kurasi',
            default => 'Belum menjawab',
        };
    }

    /**
     * Bahasa email: form ringkas selalu Bahasa Indonesia.
     */
    public function emailLang(): string
    {
        return ! $this->usesShortForm() && $this->email_lang === 'en' ? 'en' : 'id';
    }

    /**
     * Alamat email undangan & ajudan (tanpa duplikat, tanpa yang kosong).
     *
     * @return array<int, string>
     */
    public function inviteeAndAideEmails(): array
    {
        return array_values(array_unique(array_filter([$this->email, $this->aide_email])));
    }
}
