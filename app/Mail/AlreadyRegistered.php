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
 * Dikirim ke pemilik email bila ada pendaftaran ulang dengan email yang sama.
 * Sengaja tidak menampilkan data apa pun di layar, supaya orang lain tidak bisa mengecek siapa yang terdaftar.
 */
class AlreadyRegistered extends Mailable implements ShouldQueue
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
        return new Envelope(subject: __('email.duplicate_subject', [], $this->emailLang()));
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.already_registered',
            with: [
                'registration' => $this->registration,
                'lang' => $this->emailLang(),
                'showEventDetails' => in_array($this->registration->status, ['approved', 'confirmed'], true),
            ],
        );
    }

    private function emailLang(): string
    {
        return $this->registration->email_lang === 'en' ? 'en' : 'id';
    }
}
