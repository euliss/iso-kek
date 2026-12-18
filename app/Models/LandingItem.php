<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Satu baris daftar di halaman depan: narasumber, agenda, atau tanya jawab.
 * Isinya disimpan di kolom JSON `content`, susunan kolomnya mengikuti config/landing.php (lists.*.fields).
 */
class LandingItem extends Model
{
    /** @use HasFactory<\Database\Factories\LandingItemFactory> */
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'content' => 'array',
    ];

    /**
     * @param  Builder<LandingItem>  $query
     */
    public function scopeOfList(Builder $query, string $list): void
    {
        $query->where('list', $list)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Semua daftar halaman depan, sudah urut.
     *
     * @return array<string, Collection<int, LandingItem>>
     */
    public static function allLists(): array
    {
        $items = static::query()->orderBy('sort_order')->orderBy('id')->get()->groupBy('list');

        return collect(array_keys(config('landing.lists')))
            ->mapWithKeys(fn (string $list) => [$list => $items->get($list, new Collection)])
            ->all();
    }

    /**
     * Nilai satu kolom. Kolom dua bahasa: EN kosong memakai ID.
     */
    public function text(string $field, string $lang = 'id'): string
    {
        $value = $this->content[$field] ?? null;

        if (is_array($value)) {
            $indonesian = (string) ($value['id'] ?? '');

            return $lang === 'en' && filled($value['en'] ?? null) ? (string) $value['en'] : $indonesian;
        }

        return (string) $value;
    }

    /**
     * Isian mentah untuk form CMS (EN tidak diisi otomatis dari ID).
     */
    public function rawText(string $field, string $lang = 'id'): string
    {
        $value = $this->content[$field] ?? null;

        return is_array($value) ? (string) ($value[$lang] ?? '') : (string) $value;
    }

    public function flag(string $field): bool
    {
        return (bool) ($this->content[$field] ?? false);
    }

    /**
     * Kode bagian narasumber (speaker_groups) yang dipakai isian "Tampil di bagian": kode bawaan, atau g{id} untuk bagian baru.
     */
    public function groupCode(): string
    {
        return (string) ($this->content['code'] ?? 'g'.$this->id);
    }

    /**
     * Pilihan "Tampil di bagian" untuk narasumber, mengikuti daftar Bagian narasumber di CMS.
     * Bila daftar itu kosong, memakai pilihan cadangan di config.
     *
     * @return array<string, string>
     */
    public static function speakerSectionOptions(): array
    {
        $styles = config('landing.lists.speaker_groups.fields.style.options');
        $untitled = ['opening' => 'Pembuka (tanpa judul)', 'closing' => 'Penutup (tanpa judul)'];
        $options = static::query()->ofList('speaker_groups')->get()->values()->mapWithKeys(function (LandingItem $group, int $index) use ($styles, $untitled) {
            $style = $styles[$group->text('style')] ?? $group->text('style');
            $title = filled($group->text('title')) ? $group->text('title') : ($untitled[$group->groupCode()] ?? 'Tanpa judul');

            return [$group->groupCode() => ($index + 1).'. '.$title.' · '.trim((string) strtok($style, '('))];
        })->all();

        return $options !== [] ? $options : config('landing.lists.speakers.fields.section.options');
    }

    /**
     * Foto yang di-upload lewat CMS, atau link foto, atau null bila belum ada foto.
     */
    public function photoUrl(): ?string
    {
        if ($this->photo_path) {
            return asset('storage/'.$this->photo_path);
        }

        return filled($this->content['photo_url'] ?? null) ? $this->content['photo_url'] : null;
    }

    public function deletePhoto(): void
    {
        if ($this->photo_path) {
            Storage::disk('public')->delete($this->photo_path);
            $this->photo_path = null;
        }
    }

    /**
     * Tukar urutan dengan baris sebelum/sesudahnya dalam daftar yang sama.
     */
    public function move(string $direction): void
    {
        $siblings = static::query()->ofList($this->list)->get()->values();
        $position = $siblings->search(fn (LandingItem $item) => $item->is($this));
        $target = $siblings->get($direction === 'up' ? $position - 1 : $position + 1);

        if ($position === false || $target === null) {
            return;
        }

        DB::transaction(function () use ($siblings, $position, $target, $direction) {
            $reordered = $siblings->all();
            $targetPosition = $direction === 'up' ? $position - 1 : $position + 1;
            [$reordered[$position], $reordered[$targetPosition]] = [$target, $this];

            foreach ($reordered as $index => $item) {
                $item->update(['sort_order' => $index + 1]);
            }
        });
    }

    /**
     * Kembalikan satu daftar ke isi awal di config/landing.php (foto upload ikut dihapus).
     */
    public static function restoreDefaults(string $list): void
    {
        DB::transaction(function () use ($list) {
            static::query()->where('list', $list)->get()->each(function (LandingItem $item) {
                $item->deletePhoto();
                $item->delete();
            });

            foreach (config("landing.lists.{$list}.defaults") as $index => $content) {
                static::query()->create(['list' => $list, 'sort_order' => $index + 1, 'content' => $content]);
            }
        });
    }
}
