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
 * Tanda terima untuk form publik (Investor, Media, Umum): pendaftaran masuk dan menunggu verifikasi panitia.
 * Email "terdaftar" baru dikirim setelah disetujui (RegistrationApproved).
 */
class RegistrationReceived extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 3;

    /**
     * @var array<int, int>
     */
    public array $backoff = [60, 300];

    public bool $deleteWhenMissingModels = true;

    public function __construct(public Registration $registration) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('email.received_subject', [], $this->emailLang()));
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.registration_received',
            with: ['registration' => $this->registration, 'lang' => $this->emailLang(), 'showEventDetails' => false],
        );
    }

    private function emailLang(): string
    {
        return $this->registration->email_lang === 'en' ? 'en' : 'id';
    }
}
