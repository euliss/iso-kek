<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const OLD_NAME = 'Indonesia SEZ Business Forum 2026';

    private const NEW_NAME = 'Indonesia SEZ Outlook 2027';

    private const ARCHIVED_AGENDA_LIST = 'agenda_arsip';

    /**
     * Acara berganti konsep menjadi Indonesia SEZ Outlook 2027 (09.00 WIB, Flores Ballroom).
     * Teks yang sudah tersimpan di database ikut diganti, dua FAQ lama diganti isinya,
     * dan agenda konsep lama disimpan sebagai arsip (agenda yang sudah sesuai isi awal terbaru dibiarkan).
     */
    public function up(): void
    {
        $this->renameEverywhere([self::OLD_NAME => self::NEW_NAME]);

        $faqs = config('landing.lists.faqs.defaults');

        DB::table('landing_items')->where('list', 'faqs')->orderBy('id')->get()->each(function (object $item) use ($faqs): void {
            $content = json_decode($item->content, true);
            $question = $content['question']['id'] ?? '';
            $answer = $content['answer']['id'] ?? '';

            if ($question === 'Apa itu '.self::NEW_NAME.'?') {
                $content = $faqs[0];
            } elseif (str_contains($answer, '12.00–16.20')) {
                $content = $faqs[1];
            } else {
                return;
            }

            DB::table('landing_items')->where('id', $item->id)->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE)]);
        });

        $currentAgenda = array_map(
            fn (array $content): string => json_encode($content, JSON_UNESCAPED_UNICODE),
            config('landing.lists.agenda.defaults'),
        );

        DB::table('landing_items')->where('list', 'agenda')->orderBy('id')->get()
            ->reject(fn (object $item): bool => in_array(json_encode(json_decode($item->content, true), JSON_UNESCAPED_UNICODE), $currentAgenda, true))
            ->each(fn (object $item) => DB::table('landing_items')->where('id', $item->id)->update(['list' => self::ARCHIVED_AGENDA_LIST]));
    }

    public function down(): void
    {
        DB::table('landing_items')->where('list', self::ARCHIVED_AGENDA_LIST)->update(['list' => 'agenda']);

        $this->renameEverywhere([self::NEW_NAME => self::OLD_NAME]);
    }

    /**
     * @param  array<string, string>  $map
     */
    private function renameEverywhere(array $map): void
    {
        DB::table('landing_texts')->orderBy('id')->get()->each(function (object $text) use ($map): void {
            DB::table('landing_texts')->where('id', $text->id)->update([
                'value_id' => $text->value_id === null ? null : strtr($text->value_id, $map),
                'value_en' => $text->value_en === null ? null : strtr($text->value_en, $map),
            ]);
        });

        DB::table('landing_items')->orderBy('id')->get()->each(function (object $item) use ($map): void {
            $content = json_decode($item->content, true);

            array_walk_recursive($content, function (mixed &$value) use ($map): void {
                if (is_string($value)) {
                    $value = strtr($value, $map);
                }
            });

            DB::table('landing_items')->where('id', $item->id)->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE)]);
        });
    }
};
