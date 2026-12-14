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
 * Konfirmasi jawaban RSVP undangan (Hadir / Diwakilkan / Tidak hadir).
 * Isi sama untuk undangan, ajudan, dan perwakilan; tidak menyebut kategori atau fasilitas.
 */
class InvitationResponseReceived extends Mailable implements ShouldQueue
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
        $status = $this->invitation->rsvp_status;
        $key = $this->invitation->attendance_mode === 'daring' && $status !== 'tidak_hadir'
            ? "rsvp.email_subject_online.{$status}"
            : "rsvp.email_subject.{$status}";

        return new Envelope(subject: __($key, [], $this->invitation->emailLang()));
    }

    public function content(): Content
    {
        $lang = $this->invitation->emailLang();

        return new Content(
            view: 'emails.invitation_response',
            with: [
                'invitation' => $this->invitation,
                'lang' => $lang,
                'isOnline' => $this->invitation->attendance_mode === 'daring',
                'showEventDetails' => $this->invitation->rsvp_status !== 'tidak_hadir',
            ],
        );
    }
}
