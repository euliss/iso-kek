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
 * Pemberitahuan untuk tamu "Daftar di tempat": sudah terdaftar sebagai peserta Umum dan kehadirannya tercatat.
 * Sengaja tanpa kode registrasi, karena tamu sudah berada di lokasi dan sudah check-in.
 * Satu email berisi dua bahasa (Indonesia lalu Inggris), karena form on-site tidak menanyakan bahasa.
 */
class OnsiteRegistered extends Mailable implements ShouldQueue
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
        return new Envelope(subject: __('email.onsite_subject', ['category' => $this->registration->typeLabel('id')], 'id')
            .' / '.__('email.onsite_subject_short', ['category' => $this->registration->typeLabel('en')], 'en'));
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.onsite_registered',
            with: ['registration' => $this->registration, 'lang' => 'id', 'showEventDetails' => false],
        );
    }
}
