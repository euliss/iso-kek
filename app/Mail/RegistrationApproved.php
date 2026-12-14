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
 * Dikirim saat panitia menyetujui pendaftar publik: pendaftar resmi terdaftar.
 */
class RegistrationApproved extends Mailable implements ShouldQueue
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
        $key = $this->registration->attendance_type === 'daring' ? 'email.approved_subject_online' : 'email.approved_subject';

        return new Envelope(subject: __($key, [], $this->registration->emailLang()));
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.registration_approved',
            with: [
                'registration' => $this->registration,
                'lang' => $this->registration->emailLang(),
                'isOnline' => $this->registration->attendance_type === 'daring',
                'showEventDetails' => true,
            ],
        );
    }
}
