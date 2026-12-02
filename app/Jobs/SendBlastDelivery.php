<?php

namespace App\Jobs;

use App\Mail\BlastMessage;
use App\Models\BlastDelivery;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Kirim satu email blasting dan catat hasilnya. Aman diulang: email yang sudah terkirim tidak dikirim lagi.
 */
class SendBlastDelivery implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * @var array<int, int>
     */
    public array $backoff = [60, 300];

    /**
     * Lebih pendek dari retry_after antrean database (90 detik).
     */
    public int $timeout = 60;

    /**
     * Kampanye/penerima yang sudah dihapus tidak perlu dikirim.
     */
    public bool $deleteWhenMissingModels = true;

    public function __construct(public BlastDelivery $delivery) {}

    public function handle(): void
    {
        $delivery = $this->delivery->fresh();

        if ($delivery === null || $delivery->status === 'sent') {
            return;
        }

        $recipient = $delivery->recipient();
        if ($recipient === null) {
            $delivery->update(['status' => 'failed', 'error' => 'Data penerima sudah dihapus.']);

            return;
        }

        $campaign = $delivery->campaign;
        $mail = Mail::to($delivery->email, $delivery->name);
        if ($delivery->cc) {
            $mail->cc($delivery->cc);
        }

        $message = $campaign->messageFor(BlastDelivery::languageFor($recipient));
        $mail->send(new BlastMessage($message['subject'], $message['body'], BlastDelivery::placeholderValues($recipient), $campaign->attachments ?? [], $message['lang']));

        $delivery->update(['status' => 'sent', 'error' => null, 'sent_at' => now()]);
    }

    public function failed(?Throwable $exception): void
    {
        $this->delivery->update([
            'status' => 'failed',
            'error' => mb_substr((string) $exception?->getMessage(), 0, 500),
        ]);
    }
}
