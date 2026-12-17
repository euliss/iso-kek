<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\LandingItem;
use App\Models\LandingText;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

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
        $registrationOpen = AppSetting::registrationIsOpen();

        // Tahap acara untuk menu & tombol utama: Daftar → (pendaftaran tutup + link live ada) Live → (link foto ada) Unduh foto
        $photosUrl = filled($texts['photos_url']['id']) ? $texts['photos_url']['id'] : null;
        $liveVisible = ! $registrationOpen && filled($texts['live_url']['id']);
        $primaryAction = match (true) {
            $registrationOpen => 'register',
            $photosUrl !== null => 'photos',
            $liveVisible => 'live',
            default => 'register',
        };

        return view('landing', [
            'texts' => $texts,
            'speakers' => $lists['speakers'],
            'agendaItems' => $lists['agenda'],
            'faqs' => $lists['faqs'],
            'translations' => $this->translations($texts, $lists),
            'youtubeId' => LandingText::youtubeId($texts['sec4_video']['id']),
            'registrationOpen' => $registrationOpen,
            'liveVisible' => $liveVisible,
            'photosUrl' => $photosUrl,
            'primaryAction' => $primaryAction,
        ]);
    }

    /**
     * iso.kek.go.id/live: link YouTube dari CMS tampil di halaman sendiri (pemutar + susunan acara),
     * link lain (mis. Zoom) langsung dibuka, dan selama kosong kembali ke halaman depan.
     * Tidak di-cache browser/Cloudflare supaya link baru langsung berlaku.
     */
    public function live(Request $request): Response|RedirectResponse
    {
        $url = LandingText::resolved()['live_url']['id'];
        $youtubeId = filled($url) ? LandingText::youtubeId($url) : null;

        if ($youtubeId === null) {
            $response = filled($url) ? redirect()->away($url) : redirect()->route('landing');

            return $response->header('Cache-Control', 'no-store, max-age=0');
        }

        $lang = $request->query('lang') === 'en' ? 'en' : 'id';
        app()->setLocale($lang);

        return response()->view('live', [
            'lang' => $lang,
            'wide' => true,
            'youtubeId' => $youtubeId,
            'watchUrl' => $url,
            'agendaItems' => LandingItem::query()->ofList('agenda')->get(),
        ])->header('Cache-Control', 'no-store, max-age=0');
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
