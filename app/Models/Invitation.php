<?php

namespace App\Models;

use Database\Factories\InvitationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

/**
 * Tamu undangan yang mengisi lewat link bersama /und-vip (VVIP & VIP, diisi ajudan) atau /und-tamu.
 * Setiap isian menunggu verifikasi panitia (approval_status) sebelum dianggap terdaftar.
 * Tamu yang didaftarkan petugas di meja registrasi (entry_link 'onsite') langsung disetujui dan hadir.
 */
class Invitation extends Model
{
    /** @use HasFactory<InvitationFactory> */
    use HasFactory;

    public const RSVP_STATUSES = ['belum_menjawab', 'hadir', 'diwakilkan', 'tidak_hadir'];

    public const ONSITE_LINK = 'onsite';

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
        'decided_at' => 'datetime',
        'checked_in_at' => 'datetime',
    ];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'approval_status' => 'menunggu',
    ];

    protected static function booted(): void
    {
        static::creating(function (Invitation $invitation): void {
            $invitation->token ??= Str::random(40);
            $invitation->tier ??= config("forum.invitation_categories.{$invitation->category}.tier") ?? 'undangan';
        });
    }

    /**
     * Form ringkas (diisi ajudan/protokol): semua isian dari link VVIP & VIP.
     */
    public function usesShortForm(): bool
    {
        if ($this->entry_link !== null) {
            return $this->entry_link === 'vip';
        }

        return config("forum.invitation_categories.{$this->category}.form") === 'ringkas';
    }

    /**
     * Kunci link bersama tempat tamu ini mengisi: vip | tamu.
     */
    public function linkKey(): string
    {
        return $this->entry_link ?? ($this->usesShortForm() ? 'vip' : 'tamu');
    }

    public function isOnsite(): bool
    {
        return $this->entry_link === self::ONSITE_LINK;
    }

    /**
     * Orang yang benar-benar datang: wakil bila diwakilkan, selain itu tamu sendiri.
     */
    public function attendeeName(): string
    {
        return $this->rsvp_status === 'diwakilkan' && $this->rep_name ? $this->rep_name : $this->full_name;
    }

    /**
     * Nama yang datang untuk ditampilkan, dengan keterangan "wakil ..." bila diwakilkan.
     */
    public function attendeeLabel(string $lang = 'id'): string
    {
        if ($this->attendeeName() === $this->full_name) {
            return $this->full_name;
        }

        return $this->attendeeName().' ('.($lang === 'en' ? 'representing ' : 'wakil ').$this->full_name.')';
    }

    /**
     * Pendamping/ajudan VIP yang mendaftar lewat Pendaftaran Umum (maksimal satu).
     * Berlaku sama untuk tamu yang hadir sendiri maupun wakilnya: pendamping mengikuti orang yang datang.
     */
    public function companion(): HasOne
    {
        return $this->hasOne(Registration::class, 'companion_of_invitation_id');
    }

    /**
     * Hanya tamu /und-vip yang hadir atau diwakilkan yang boleh membawa pendamping.
     */
    public function acceptsCompanion(): bool
    {
        return $this->linkKey() === 'vip' && in_array($this->rsvp_status, ['hadir', 'diwakilkan'], true);
    }

    /**
     * Link Pendaftaran Umum khusus pendamping tamu ini (memakai token acak tamu, tidak bisa ditebak).
     */
    public function companionRegistrationUrl(string $lang = 'id'): string
    {
        return route('daftar.show', array_filter(['type' => 'umum', 'lang' => $lang === 'en' ? 'en' : null, 'pendamping' => $this->token]));
    }

    public static function findForCompanionToken(mixed $token): ?self
    {
        if (! is_string($token) || strlen($token) < 20) {
            return null;
        }

        return self::query()->where('token', $token)->first();
    }

    public function approvalLabel(): string
    {
        $label = config("forum.invitation_approval_statuses.{$this->approval_status}", (string) $this->approval_status);

        return $this->isApproved() && $this->rsvp_status !== 'tidak_hadir' && $this->attendance_mode === 'daring' ? $label.' · Daring' : $label;
    }

    public function isApproved(): bool
    {
        return $this->approval_status === 'disetujui';
    }

    public function allowsOnlineAttendance(): bool
    {
        return (bool) config("forum.invitation_categories.{$this->category}.online");
    }

    public function isMouPartner(): bool
    {
        return $this->category === 'mitra_mou';
    }

    /**
     * Link bersama sesuai kelompok tamu (bukan link personal).
     */
    public function rsvpLink(): string
    {
        if (! array_key_exists($this->linkKey(), config('forum.invitation_links'))) {
            return '';
        }

        return route('undangan.show', ['link' => $this->linkKey()]);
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
            'diwakilkan' => 'Diwakilkan',
            default => 'Belum menjawab',
        };
    }

    /**
     * Bahasa email: bahasa pilihan tamu, atau bahasa form yang dipakai ajudan di /und-vip.
     */
    public function emailLang(): string
    {
        return $this->email_lang === 'en' ? 'en' : 'id';
    }

    /**
     * Alamat email undangan & ajudan (tanpa duplikat, tanpa yang kosong).
     *
     * @return array<int, string>
     */
    public function inviteeAndAideEmails(): array
    {
        $emails = array_values(array_unique(array_filter([$this->email, $this->aide_email])));

        // /und-vip diwakilkan dan diisi tanpa ajudan: satu-satunya kontak adalah wakil
        return $emails === [] && $this->rsvp_status === 'diwakilkan' && $this->rep_email ? [$this->rep_email] : $emails;
    }

    /**
     * Nama sapaan di email konfirmasi: ajudan, tamu sendiri, atau wakil bila hanya wakil yang punya kontak.
     */
    public function contactName(): string
    {
        return match (true) {
            $this->usesShortForm() && $this->aide_email && $this->aide_name => $this->aide_name,
            ! $this->email && ! $this->aide_email && $this->rsvp_status === 'diwakilkan' && $this->rep_name => $this->rep_name,
            default => $this->full_name,
        };
    }
}
