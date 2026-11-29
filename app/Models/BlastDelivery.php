<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Satu email dalam kampanye blasting: penerima, status, dan pesan error bila gagal.
 */
class BlastDelivery extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(BlastCampaign::class, 'blast_campaign_id');
    }

    public function recipient(): Registration|Invitation|null
    {
        return $this->recipient_type === 'invitation'
            ? Invitation::find($this->recipient_id)
            : Registration::find($this->recipient_id);
    }

    /**
     * Ke mana email dikirim:
     * - undangan yang diwakilkan -> perwakilannya (tembusan ajudan)
     * - undangan lain -> email undangan, atau ajudan bila email undangan kosong (tembusan ajudan)
     * - pendaftar publik -> email pendaftar
     *
     * @return array{name: string, email: string, cc: ?string}
     */
    public static function addressFor(Registration|Invitation $recipient): array
    {
        if ($recipient instanceof Registration) {
            return ['name' => $recipient->full_name, 'email' => $recipient->email, 'cc' => null];
        }

        if ($recipient->rsvp_status === 'diwakilkan' && $recipient->rep_email) {
            $email = $recipient->rep_email;
            $name = $recipient->rep_name;
        } else {
            $email = $recipient->email ?: $recipient->aide_email;
            $name = $recipient->full_name;
        }

        $cc = $recipient->aide_email && strcasecmp($recipient->aide_email, (string) $email) !== 0 ? $recipient->aide_email : null;

        return ['name' => (string) $name, 'email' => (string) $email, 'cc' => $cc];
    }

    /**
     * Nilai pengganti {nama}, {jabatan}, {instansi}, {kode}, {link}.
     *
     * @return array<string, string>
     */
    public static function placeholderValues(Registration|Invitation $recipient): array
    {
        if ($recipient instanceof Registration) {
            return [
                '{nama}' => (string) $recipient->full_name,
                '{jabatan}' => (string) $recipient->job_title,
                '{instansi}' => (string) $recipient->organization,
                '{kode}' => (string) $recipient->reg_code,
                '{link}' => '',
            ];
        }

        $isRepresented = $recipient->rsvp_status === 'diwakilkan' && $recipient->rep_email;

        return [
            '{nama}' => (string) ($isRepresented ? $recipient->rep_name : $recipient->full_name),
            '{jabatan}' => (string) ($isRepresented ? $recipient->rep_job_title : $recipient->job_title),
            '{instansi}' => (string) $recipient->organization,
            '{kode}' => '',
            // Perwakilan tidak menerima link RSVP milik pejabat yang diwakili
            '{link}' => $isRepresented ? '' : $recipient->rsvpLink(),
        ];
    }
}
