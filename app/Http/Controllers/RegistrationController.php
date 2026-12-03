<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\LandingItem;
use App\Models\LandingText;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;

class RegistrationController extends Controller
{
    /**
     * Halaman utama microsite. Isinya diatur lewat CMS "Tampilan Depan" (config/landing.php = teks awal).
     * Pendaftaran publik ada di PublicRegistrationController (/daftar/...).
     */
    public function index(): View
    {
        $texts = LandingText::resolved();
        $lists = LandingItem::allLists();

        return view('landing', [
            'texts' => $texts,
            'speakers' => $lists['speakers'],
            'agendaItems' => $lists['agenda'],
            'faqs' => $lists['faqs'],
            'translations' => $this->translations($texts, $lists),
            'youtubeId' => LandingText::youtubeId($texts['sec4_video']['id']),
            'registrationOpen' => AppSetting::registrationIsOpen(),
        ]);
    }

    /**
     * Kamus ID/EN untuk tombol ganti bahasa (elemen ber-atribut data-i18n).
     *
     * @param  array<string, array{id: string, en: string}>  $texts
     * @param  array<string, Collection<int, LandingItem>>  $lists
     * @return array{id: array<string, string>, en: array<string, string>}
     */
    private function translations(array $texts, array $lists): array
    {
        $translations = ['id' => [], 'en' => []];

        foreach ($texts as $key => $value) {
            $translations['id'][$key] = $value['id'];
            $translations['en'][$key] = $value['en'];
        }

        foreach ($lists as $list => $items) {
            $fields = config("landing.lists.{$list}.fields");

            foreach ($items as $item) {
                foreach ($fields as $field => $definition) {
                    if (($definition['bilingual'] ?? true) && ! in_array($definition['type'] ?? 'text', ['checkbox', 'url'], true)) {
                        $translations['id']["item_{$item->id}_{$field}"] = $item->text($field, 'id');
                        $translations['en']["item_{$item->id}_{$field}"] = $item->text($field, 'en');
                    }
                }
            }
        }

        return $translations;
    }
}
