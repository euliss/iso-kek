<?php

namespace App\Mail;

use App\Models\Invitation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email kedua untuk perwakilan setelah dikurasi panitia: kategori dan detail kehadiran.
 */
class RepresentativeCurated extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 3;

    /**
     * @var array<int, int>
     */
    public array $backoff = [60, 300];

    public bool $deleteWhenMissingModels = true;

    public function __construct(public Invitation $invitation) {}

    public function envelope(): Envelope
    {
        $key = $this->invitation->attendance_mode === 'daring' ? 'rsvp.curated_subject_online' : 'rsvp.curated_subject';

        return new Envelope(subject: __($key, [], $this->invitation->emailLang()));
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.representative_curated',
            with: ['invitation' => $this->invitation, 'lang' => $this->invitation->emailLang(), 'isOnline' => $this->invitation->attendance_mode === 'daring'],
        );
    }
}
