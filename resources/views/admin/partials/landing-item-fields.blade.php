{{-- Isian satu baris daftar halaman depan. Param: $listKey, $fields, $item (null = baris baru), $formId --}}
@php
    $input = 'w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#16256F] focus:outline-none';
    $useOld = old('_form') === $formId;
    $valueFor = function (string $field, ?string $lang = null) use ($item, $useOld): string {
        $key = $lang ? "content.{$field}.{$lang}" : "content.{$field}";
        if ($useOld) {
            return (string) old($key);
        }

        return $item ? $item->rawText($field, $lang ?? 'id') : '';
    };
@endphp
<input type="hidden" name="_form" value="{{ $formId }}">
<div class="grid gap-3 sm:grid-cols-2">
    @foreach($fields as $field => $definition)
        @php
            $type = $definition['type'] ?? 'text';
            $bilingual = ($definition['bilingual'] ?? true) && ! in_array($type, ['checkbox', 'url', 'select'], true);
            $required = $definition['required'] ?? false;
            $maxLength = $definition['max'] ?? 2000;
        @endphp
        @if($type === 'checkbox')
            <label class="sm:col-span-2 inline-flex items-center gap-2 font-semibold text-slate-700">
                <input type="checkbox" name="content[{{ $field }}]" value="1" class="rounded border-slate-300"
                    @checked($useOld ? old("content.{$field}") : ($item?->flag($field) ?? false))>
                {{ $definition['label'] }}
            </label>
        @elseif($type === 'select')
            <label class="block sm:col-span-2">
                <span class="block font-semibold text-slate-600 mb-1">{{ $definition['label'] }}@if($required) <span class="text-rose-600">*</span>@endif</span>
                <select name="content[{{ $field }}]" @if($required) required @endif class="{{ $input }} bg-white">
                    @foreach($definition['options'] as $optionValue => $optionLabel)
                        <option value="{{ $optionValue }}" @selected($valueFor($field) === (string) $optionValue)>{{ $optionLabel }}</option>
                    @endforeach
                </select>
            </label>
        @elseif($bilingual)
            @foreach(['id' => 'Indonesia', 'en' => 'English'] as $lang => $langLabel)
                <label class="block">
                    <span class="block font-semibold text-slate-600 mb-1">{{ $definition['label'] }} · {{ $langLabel }}@if($lang === 'id' && $required) <span class="text-rose-600">*</span>@endif</span>
                    @if($type === 'textarea')
                        <textarea name="content[{{ $field }}][{{ $lang }}]" rows="3" maxlength="{{ $maxLength }}" @if($lang === 'id' && $required) required @endif
                            @if($lang === 'en') placeholder="Kosong = pakai teks Indonesia" @endif class="{{ $input }}">{{ $valueFor($field, $lang) }}</textarea>
                    @else
                        <input type="text" name="content[{{ $field }}][{{ $lang }}]" value="{{ $valueFor($field, $lang) }}" maxlength="{{ $maxLength }}" autocomplete="off"
                            @if($lang === 'id' && $required) required @endif @if($lang === 'en') placeholder="Kosong = pakai teks Indonesia" @endif class="{{ $input }}">
                    @endif
                </label>
            @endforeach
        @else
            <label class="block sm:col-span-2">
                <span class="block font-semibold text-slate-600 mb-1">{{ $definition['label'] }}@if($required) <span class="text-rose-600">*</span>@endif</span>
                <input type="{{ $type === 'url' ? 'url' : 'text' }}" name="content[{{ $field }}]" value="{{ $valueFor($field) }}" maxlength="{{ $maxLength }}" autocomplete="off"
                    @if($required) required @endif @if($type === 'url') placeholder="https://…" spellcheck="false" @endif class="{{ $input }}">
            </label>
        @endif
    @endforeach

    @if(config("landing.lists.{$listKey}.photo"))
        <div class="sm:col-span-2 flex flex-wrap items-center gap-4 rounded-xl border border-dashed border-slate-300 p-3">
            @if($item && ($photo = $item->photoUrl()))
                <img src="{{ $photo }}" alt="Foto {{ $item->text('name') }}" width="48" height="64" class="w-12 h-16 rounded-lg object-cover border border-slate-200 bg-slate-100">
            @endif
            <label class="block">
                <span class="block font-semibold text-slate-600 mb-1">{{ $item?->photo_path ? 'Ganti foto' : 'Upload foto' }} (JPG/PNG/WebP, maks. 2 MB; foto orang potret 3:4, logo sebaiknya PNG latar transparan)</span>
                <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="block text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-slate-900 file:px-3 file:py-2 file:text-white">
            </label>
            @if($item?->photo_path)
                <label class="inline-flex items-center gap-2 font-semibold text-rose-700">
                    <input type="checkbox" name="remove_photo" value="1" class="rounded border-slate-300"> Hapus foto upload
                </label>
            @endif
        </div>
    @endif
</div>
