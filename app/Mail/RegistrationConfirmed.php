<?php

namespace App\Mail;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RegistrationConfirmed extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Registration $registration)
    {
        //
    }

    public function envelope(): Envelope
    {
        $subject = $this->registration->type === 'investor'
            ? '[Indonesia SEZ Outlook 2026] Pendaftaran Investor Diterima – Menunggu Verifikasi'
            : '[Indonesia SEZ Outlook 2026] Konfirmasi Pendaftaran – ' . $this->registration->reg_code;

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.registration_confirmed',
            with: ['registration' => $this->registration],
        );
    }
}
