<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\LandingItem;
use App\Models\LandingText;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * CMS tampilan depan: teks per section, daftar narasumber, agenda, dan tanya jawab, serta logo, banner, dan favicon.
 * Perubahan langsung tampil di halaman publik setelah disimpan.
 */
class AdminLandingController extends Controller
{
    public function edit(Request $request): View|RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $lists = $this->lists();
        $items = LandingItem::allLists();
        $section = $request->query('bagian', 'teks');
        $section = in_array($section, ['teks', 'gambar'], true) || array_key_exists($section, $lists) ? $section : 'teks';

        return view('admin.landing', [
            'section' => $section,
            'groups' => config('landing.groups'),
            'textDefinitions' => config('landing.texts'),
            'texts' => LandingText::resolved(),
            'changedKeys' => LandingText::query()->pluck('key')->all(),
            'lists' => $lists,
            'items' => $items,
            'speakerCounts' => $items['speakers']->countBy(fn (LandingItem $speaker) => $speaker->text('section'))->all(),
            'images' => config('landing.images'),
        ]);
    }

    public function updateImage(Request $request, string $image): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $definition = config("landing.images.{$image}");

        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:'.$definition['mimes'], 'max:'.$definition['max_kb']],
        ], [], ['file' => $definition['label']]);

        AppSetting::storeImage($image, $validated['file']);

        return redirect()->to(route('admin.landing.edit', ['bagian' => 'gambar']).'#gambar-'.$image)
            ->with('success', $definition['label'].' diganti dan sudah tampil di halaman depan.');
    }

    public function destroyImage(string $image): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        AppSetting::removeImage($image);

        return redirect()->to(route('admin.landing.edit', ['bagian' => 'gambar']).'#gambar-'.$image)
            ->with('success', config("landing.images.{$image}.label").' kembali ke gambar bawaan.');
    }

    public function updateTexts(Request $request, string $group): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $definitions = $this->textsInGroup($group);
        $rules = [];

        foreach ($definitions as $key => $definition) {
            $rules["texts.{$key}.id"] = $this->textRules($definition);
            $rules["texts.{$key}.en"] = ['nullable', 'string', 'max:2000'];
        }

        $validated = $request->validate($rules, [], $this->textAttributeNames($definitions));

        foreach (array_keys($definitions) as $key) {
            LandingText::store($key, $validated['texts'][$key]['id'] ?? null, $validated['texts'][$key]['en'] ?? null);
        }

        return redirect()->to(route('admin.landing.edit').'#grup-'.$group)
            ->with('success', 'Teks "'.config("landing.groups.{$group}").'" disimpan dan sudah tampil di halaman depan.');
    }

    public function resetTexts(string $group): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        LandingText::query()->whereIn('key', array_keys($this->textsInGroup($group)))->delete();

        return redirect()->to(route('admin.landing.edit').'#grup-'.$group)
            ->with('success', 'Teks "'.config("landing.groups.{$group}").'" dikembalikan ke teks awal.');
    }

    public function storeItem(Request $request, string $list): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $request->validate($this->itemRules($list), [], $this->itemAttributeNames($list));

        $item = new LandingItem([
            'list' => $list,
            'sort_order' => (int) LandingItem::query()->where('list', $list)->max('sort_order') + 1,
            'content' => $this->itemContent($request, $list),
        ]);
        $this->applyPhoto($request, $item);
        $item->save();

        return redirect()->to(route('admin.landing.edit', ['bagian' => $list]).'#item-'.$item->id)
            ->with('success', ucfirst(config("landing.lists.{$list}.singular")).' baru ditambahkan.');
    }

    public function updateItem(Request $request, LandingItem $item): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $request->validateWithBag('item'.$item->id, $this->itemRules($item->list), [], $this->itemAttributeNames($item->list));

        $content = $this->itemContent($request, $item->list);

        // Kode bagian narasumber tidak bisa diubah lewat form, jadi narasumber di bagian ini tetap terkait.
        if (isset($item->content['code'])) {
            $content['code'] = $item->content['code'];
        }

        $item->content = $content;
        $this->applyPhoto($request, $item);
        $item->save();

        return redirect()->to(route('admin.landing.edit', ['bagian' => $item->list]).'#item-'.$item->id)
            ->with('success', 'Perubahan disimpan.');
    }

    public function moveItem(Request $request, LandingItem $item): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $item->move($request->input('direction') === 'up' ? 'up' : 'down');

        return redirect()->to(route('admin.landing.edit', ['bagian' => $item->list]).'#item-'.$item->id);
    }

    public function destroyItem(LandingItem $item): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $list = $item->list;
        $item->deletePhoto();
        $item->delete();

        return redirect()->route('admin.landing.edit', ['bagian' => $list])
            ->with('success', ucfirst(config("landing.lists.{$list}.singular")).' dihapus.');
    }

    public function resetList(string $list): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        LandingItem::restoreDefaults($list);

        return redirect()->route('admin.landing.edit', ['bagian' => $list])
            ->with('success', 'Daftar '.config("landing.lists.{$list}.label").' dikembalikan ke isi awal.');
    }

    /**
     * Daftar halaman depan dari config, dengan pilihan "Tampil di bagian" narasumber dari daftar Bagian narasumber.
     *
     * @return array<string, array<string, mixed>>
     */
    private function lists(): array
    {
        $lists = config('landing.lists');
        $lists['speakers']['fields']['section']['options'] = LandingItem::speakerSectionOptions();

        return $lists;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function textsInGroup(string $group): array
    {
        return array_filter(config('landing.texts'), fn (array $definition) => $definition['group'] === $group);
    }

    /**
     * @param  array<string, mixed>  $definition
     * @return array<int, mixed>
     */
    private function textRules(array $definition): array
    {
        return match ($definition['type'] ?? 'text') {
            'url' => ['nullable', 'url:http,https', 'max:500'],
            'email' => ['nullable', 'email', 'max:255'],
            'toggle' => ['nullable', 'in:1'],
            'youtube' => ['nullable', 'string', 'max:500', function (string $attribute, mixed $value, Closure $fail) {
                if (LandingText::youtubeId((string) $value) === null) {
                    $fail('Link video harus link YouTube, mis. https://www.youtube.com/watch?v=xxxxxxxxxxx.');
                }
            }],
            default => ['nullable', 'string', 'max:2000'],
        };
    }

    /**
     * @param  array<string, array<string, mixed>>  $definitions
     * @return array<string, string>
     */
    private function textAttributeNames(array $definitions): array
    {
        $names = [];

        foreach ($definitions as $key => $definition) {
            $names["texts.{$key}.id"] = $definition['label'].(($definition['bilingual'] ?? true) ? ' (ID)' : '');
            $names["texts.{$key}.en"] = $definition['label'].' (EN)';
        }

        return $names;
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function itemRules(string $list): array
    {
        $rules = [];

        foreach ($this->lists()[$list]['fields'] as $field => $definition) {
            $type = $definition['type'] ?? 'text';
            $max = 'max:'.($definition['max'] ?? 2000);

            if ($type === 'checkbox') {
                $rules["content.{$field}"] = ['nullable', 'boolean'];
            } elseif ($type === 'select') {
                $rules["content.{$field}"] = [($definition['required'] ?? false) ? 'required' : 'nullable', Rule::in(array_keys($definition['options']))];
            } elseif ($type === 'url') {
                $rules["content.{$field}"] = ['nullable', 'url:http,https', $max];
            } elseif ($definition['bilingual'] ?? true) {
                $rules["content.{$field}.id"] = [($definition['required'] ?? false) ? 'required' : 'nullable', 'string', $max];
                $rules["content.{$field}.en"] = ['nullable', 'string', $max];
            } else {
                $rules["content.{$field}"] = [($definition['required'] ?? false) ? 'required' : 'nullable', 'string', $max];
            }
        }

        if (config("landing.lists.{$list}.photo")) {
            $rules['photo'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
            $rules['remove_photo'] = ['nullable', 'boolean'];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    private function itemAttributeNames(string $list): array
    {
        $names = ['photo' => 'foto'];

        foreach (config("landing.lists.{$list}.fields") as $field => $definition) {
            $names["content.{$field}"] = $definition['label'];
            $names["content.{$field}.id"] = $definition['label'].' (ID)';
            $names["content.{$field}.en"] = $definition['label'].' (EN)';
        }

        return $names;
    }

    /**
     * @return array<string, mixed>
     */
    private function itemContent(Request $request, string $list): array
    {
        $content = [];

        foreach (config("landing.lists.{$list}.fields") as $field => $definition) {
            $type = $definition['type'] ?? 'text';

            if ($type === 'checkbox') {
                $content[$field] = $request->boolean("content.{$field}");
            } elseif ($type !== 'url' && ($definition['bilingual'] ?? true)) {
                $content[$field] = [
                    'id' => trim((string) $request->input("content.{$field}.id")),
                    'en' => trim((string) $request->input("content.{$field}.en")),
                ];
            } else {
                $content[$field] = trim((string) $request->input("content.{$field}"));
            }
        }

        return $content;
    }

    private function applyPhoto(Request $request, LandingItem $item): void
    {
        if (! config("landing.lists.{$item->list}.photo")) {
            return;
        }

        if ($request->boolean('remove_photo') || $request->hasFile('photo')) {
            $item->deletePhoto();
        }

        if ($request->hasFile('photo')) {
            $item->photo_path = $request->file('photo')->store('landing', 'public');
        }
    }
}
