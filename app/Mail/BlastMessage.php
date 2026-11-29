<?php

namespace App\Mail;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email blasting panitia ke peserta terpilih.
 * Dikirim lewat antrean (queue) supaya halaman admin tidak menunggu ratusan email terkirim.
 */
class BlastMessage extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Jumlah percobaan ulang bila SMTP gagal sementara.
     */
    public int $tries = 3;

    /**
     * Jeda (detik) antar percobaan ulang.
     *
     * @var array<int, int>
     */
    public array $backoff = [60, 300];

    /**
     * Lewati (bukan gagal) bila peserta sudah dihapus sebelum email terkirim.
     */
    public bool $deleteWhenMissingModels = true;

    public function __construct(
        public Registration $registration,
        public string $subjectTemplate,
        public string $bodyTemplate,
    ) {}

    /**
     * Ganti placeholder {nama}, {kode}, {instansi}, {jabatan} dengan data peserta.
     */
    public static function personalize(string $text, Registration $registration): string
    {
        return strtr($text, [
            '{nama}' => (string) $registration->full_name,
            '{kode}' => (string) $registration->reg_code,
            '{instansi}' => (string) $registration->organization,
            '{jabatan}' => (string) $registration->job_title,
        ]);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: self::personalize($this->subjectTemplate, $this->registration),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.blast',
            with: [
                'registration' => $this->registration,
                'bodyText' => self::personalize($this->bodyTemplate, $this->registration),
            ],
        );
    }
}
