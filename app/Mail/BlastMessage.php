<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Email blasting panitia. Dikirim oleh job SendBlastDelivery (yang mencatat terkirim/gagal),
 * jadi mailable ini sendiri tidak masuk antrean.
 */
class BlastMessage extends Mailable
{
    /**
     * @param  array<string, string>  $values  Pengganti placeholder, mis. ['{nama}' => 'Budi']
     * @param  array<int, array{path: string, name: string, size?: int, mime?: string}>  $files  Lampiran di disk local
     */
    public function __construct(
        public string $subjectTemplate,
        public string $bodyTemplate,
        public array $values = [],
        public array $files = [],
        public string $lang = 'id',
    ) {}

    /**
     * Ganti {nama}, {jabatan}, {instansi}, {kode}, {link} dengan data penerima.
     *
     * @param  array<string, string>  $values
     */
    public static function personalize(string $text, array $values): string
    {
        return strtr($text, $values);
    }

    /**
     * Isi pesan aman (di-escape), baris baru dipertahankan, URL dijadikan tautan.
     */
    public static function bodyHtml(string $text): string
    {
        $escaped = nl2br(e($text));

        return (string) preg_replace(
            '~(https?://[^\s<]+[^\s<.,;:!?)\]])~u',
            '<a href="$1" style="color:#1A3BC7; font-weight:600;">$1</a>',
            $escaped,
        );
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: self::personalize($this->subjectTemplate, $this->values));
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return array_map(function (array $file): Attachment {
            $attachment = Attachment::fromStorageDisk('local', $file['path'])->as($file['name']);

            return isset($file['mime']) ? $attachment->withMime($file['mime']) : $attachment;
        }, $this->files);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.blast',
            with: [
                'bodyHtml' => self::bodyHtml(self::personalize($this->bodyTemplate, $this->values)),
                'lang' => $this->lang === 'en' ? 'en' : 'id',
                'showEventDetails' => false,
                'showClosing' => false,
            ],
        );
    }
}
