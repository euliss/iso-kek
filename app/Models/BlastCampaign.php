<?php

namespace App\Models;

use App\Jobs\SendBlastDelivery;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Satu kiriman email blasting beserta log per penerima.
 */
class BlastCampaign extends Model
{
    /**
     * Jeda antar email (detik) supaya tidak dianggap spam oleh Gmail.
     */
    public const SECONDS_BETWEEN_EMAILS = 3;

    public const MAX_RECIPIENTS = 500;

    /**
     * Batas lampiran: jumlah file, ukuran per file (KB), dan total (KB). Gmail menolak email di atas 25 MB.
     */
    public const MAX_ATTACHMENTS = 3;

    public const MAX_ATTACHMENT_KB = 5120;

    public const MAX_ATTACHMENTS_TOTAL_KB = 10240;

    /**
     * @var array<int, string>
     */
    public const ATTACHMENT_EXTENSIONS = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'jpg', 'jpeg', 'png'];

    protected $guarded = ['id'];

    public function hasEnglishVersion(): bool
    {
        return filled($this->body_en) && filled($this->subject_en);
    }

    /**
     * Versi pesan untuk bahasa penerima: English bila penerima memilih EN dan versi English diisi, selain itu Indonesia.
     *
     * @return array{subject: string, body: string, lang: string}
     */
    public function messageFor(string $lang): array
    {
        return $lang === 'en' && $this->hasEnglishVersion()
            ? ['subject' => (string) $this->subject_en, 'body' => (string) $this->body_en, 'lang' => 'en']
            : ['subject' => (string) $this->subject, 'body' => (string) $this->body, 'lang' => 'id'];
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['attachments' => 'array'];
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(BlastDelivery::class);
    }

    /**
     * Buat kampanye, catat penerima, lalu antrekan pengiriman (setelah transaksi tersimpan).
     *
     * @param  Collection<int, Registration|Invitation|BlastContact>  $recipients
     * @param  array<int, array{path: string, name: string, size: int, mime: string}>  $attachments
     */
    public static function launch(string $subject, string $body, string $audience, Collection $recipients, array $attachments = [], ?string $subjectEn = null, ?string $bodyEn = null): self
    {
        return DB::transaction(function () use ($subject, $body, $audience, $recipients, $attachments, $subjectEn, $bodyEn): self {
            $campaign = self::create([
                'subject' => $subject,
                'body' => $body,
                'subject_en' => filled($bodyEn) ? $subjectEn : null,
                'body_en' => filled($bodyEn) ? $bodyEn : null,
                'attachments' => $attachments === [] ? null : array_values($attachments),
                'audience' => $audience,
                'total' => $recipients->count(),
            ]);

            foreach ($recipients->values() as $index => $recipient) {
                $address = BlastDelivery::addressFor($recipient);

                $delivery = $campaign->deliveries()->create([
                    'recipient_type' => BlastDelivery::typeFor($recipient),
                    'recipient_id' => $recipient->id,
                    'name' => $address['name'],
                    'email' => $address['email'],
                    'cc' => $address['cc'],
                ]);

                SendBlastDelivery::dispatch($delivery)
                    ->delay(now()->addSeconds($index * self::SECONDS_BETWEEN_EMAILS))
                    ->afterCommit();
            }

            return $campaign;
        });
    }

    /**
     * @return array{queued: int, sent: int, failed: int}
     */
    public function statusCounts(): array
    {
        $counts = $this->deliveries()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return [
            'queued' => (int) ($counts['queued'] ?? 0),
            'sent' => (int) ($counts['sent'] ?? 0),
            'failed' => (int) ($counts['failed'] ?? 0),
        ];
    }
}
