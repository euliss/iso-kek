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
 * Dikirim saat panitia menolak isian link undangan (mis. bukan tamu yang diundang).
 */
class InvitationRejected extends Mailable implements ShouldQueue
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
        return new Envelope(subject: __('rsvp.rejected_subject', [], $this->invitation->emailLang()));
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.invitation_rejected',
            with: [
                'invitation' => $this->invitation,
                'lang' => $this->invitation->emailLang(),
                'showEventDetails' => false,
            ],
        );
    }
}
