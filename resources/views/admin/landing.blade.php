@extends('layouts.admin')

@section('title', 'Tampilan Depan')

@section('content')
    @php
        $input = 'w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#16256F] focus:outline-none';
        $tabs = ['teks' => 'Teks per section', 'gambar' => 'Logo & gambar'] + collect($lists)->map(fn ($list, $key) => $list['label'].' ('.$items[$key]->count().')')->all();
    @endphp

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900">Tampilan Depan</h1>
            <p class="text-xs text-slate-500 mt-1 max-w-2xl">Ubah isi halaman depan dalam bahasa Indonesia dan English. Perubahan langsung tampil setelah disimpan. Kolom teks yang dikosongkan kembali ke teks awal.</p>
        </div>
        <a href="{{ route('landing') }}" target="_blank" rel="noopener" class="px-4 py-2 rounded-xl border border-slate-300 bg-white text-xs font-bold text-slate-700 hover:border-slate-500">Lihat halaman depan</a>
    </div>

    <nav class="flex flex-wrap gap-2 text-xs font-bold" aria-label="Bagian tampilan depan">
        @foreach($tabs as $key => $label)
            <a href="{{ route('admin.landing.edit', ['bagian' => $key]) }}" @if($section === $key) aria-current="page" @endif
               class="px-4 py-2 rounded-full border {{ $section === $key ? 'bg-[#16256F] border-[#16256F] text-white' : 'bg-white border-slate-300 text-slate-600 hover:border-slate-500' }}">{{ $label }}</a>
        @endforeach
    </nav>

    @if($section === 'teks')
        <div class="flex flex-wrap gap-2 text-[11px]">
            @foreach($groups as $groupKey => $groupLabel)
                <a href="#grup-{{ $groupKey }}" class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-slate-600 hover:text-slate-900">{{ $groupLabel }}</a>
            @endforeach
        </div>

        @foreach($groups as $groupKey => $groupLabel)
            @php
                $formId = 'group-'.$groupKey;
                $useOld = old('_form') === $formId;
                $groupTexts = array_filter($textDefinitions, fn ($definition) => $definition['group'] === $groupKey);
            @endphp
            <section id="grup-{{ $groupKey }}" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm text-xs scroll-mt-32">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <h2 class="text-sm font-extrabold text-slate-900">{{ $groupLabel }}</h2>
                    <form method="POST" action="{{ route('admin.landing.texts.reset', $groupKey) }}" onsubmit="return confirm('Kembalikan semua teks “{{ $groupLabel }}” ke teks awal? Perubahan di bagian ini akan hilang.')">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-300 font-bold text-slate-600 hover:border-rose-400 hover:text-rose-700">Kembalikan ke teks awal</button>
                    </form>
                </div>

                @if($useOld && $errors->any())
                    <div role="alert" class="mb-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3">
                        @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.landing.texts.update', $groupKey) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_form" value="{{ $formId }}">
                    @foreach($groupTexts as $key => $definition)
                        @php
                            $type = $definition['type'] ?? 'text';
                            $bilingual = $definition['bilingual'] ?? true;
                            $languages = $bilingual ? ['id' => 'Indonesia', 'en' => 'English'] : ['id' => null];
                        @endphp
                        <div class="grid gap-3 {{ $bilingual ? 'lg:grid-cols-[12rem_1fr_1fr]' : 'lg:grid-cols-[12rem_1fr]' }} items-start border-t border-slate-100 pt-4 first:border-0 first:pt-0">
                            <div class="font-semibold text-slate-700">
                                {{ $definition['label'] }}
                                @if(in_array($key, $changedKeys, true))
                                    <span class="ml-1 px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-bold">diubah</span>
                                @endif
                                @isset($definition['help'])<p class="mt-1 font-normal text-slate-500">{{ $definition['help'] }}</p>@endisset
                            </div>
                            @foreach($languages as $lang => $langLabel)
                                @php
                                    $name = "texts[{$key}][{$lang}]";
                                    $value = $useOld ? old("texts.{$key}.{$lang}") : $texts[$key][$lang];
                                    $inputType = match ($type) { 'url', 'youtube' => 'url', 'email' => 'email', default => 'text' };
                                @endphp
                                <label class="block">
                                    @if($langLabel)<span class="block text-[11px] font-semibold text-slate-500 mb-1">{{ $langLabel }}</span>@endif
                                    @if($type === 'toggle')
                                        {{-- Saklar: kotak tidak dicentang mengirim nilai kosong (= mati) --}}
                                        <input type="hidden" name="{{ $name }}" value="">
                                        <span class="inline-flex items-center gap-2 min-h-[44px]">
                                            <input type="checkbox" name="{{ $name }}" value="1" @checked($value === '1') class="h-5 w-5 rounded border-slate-300 text-[#16256F] focus:ring-[#16256F]" aria-label="{{ $definition['label'] }}">
                                            <span class="font-semibold text-slate-700">{{ $value === '1' ? 'Menyala' : 'Mati' }}</span>
                                        </span>
                                    @elseif($type === 'textarea')
                                        <textarea name="{{ $name }}" rows="3" maxlength="2000" class="{{ $input }}" @if(! $langLabel) aria-label="{{ $definition['label'] }}" @endif>{{ $value }}</textarea>
                                    @else
                                        <input type="{{ $inputType }}" name="{{ $name }}" value="{{ $value }}" maxlength="{{ $type === 'text' ? 2000 : 500 }}" autocomplete="off"
                                            @if($inputType !== 'text') spellcheck="false" @endif @if(! $langLabel) aria-label="{{ $definition['label'] }}" @endif class="{{ $input }}">
                                    @endif
                                    @error("texts.{$key}.{$lang}")<span class="block mt-1 text-rose-700">{{ $message }}</span>@enderror
                                </label>
                            @endforeach
                        </div>
                    @endforeach
                    <div class="pt-2">
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#16256F] hover:bg-[#0E1A52] active:scale-[0.98] text-white font-bold transition">Simpan {{ strtolower($groupLabel) }}</button>
                    </div>
                </form>
            </section>
        @endforeach
    @elseif($section === 'gambar')
        <p class="text-xs text-slate-500 max-w-3xl">Gambar baru langsung dipakai di halaman depan, form pendaftaran, dan CMS. Klik <b>Kembali ke bawaan</b> untuk memakai lagi gambar resmi bawaan aplikasi. Gambar untuk share link (WhatsApp, dll.) tidak ikut berubah.</p>

        @if($errors->any())
            <div role="alert" class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-xs">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <div class="grid gap-4 md:grid-cols-2">
            @foreach($images as $imageKey => $image)
                @php
                    $uploaded = \App\Models\AppSetting::imageIsUploaded($imageKey);
                    $previewBox = match ($image['preview']) {
                        'dark' => 'bg-[#16256F] p-4',
                        'cover' => 'bg-slate-100',
                        'icon' => 'bg-slate-100 p-4',
                        default => 'bg-white border border-slate-200 p-4',
                    };
                    $accept = collect(explode(',', $image['mimes']))->map(fn ($ext) => '.'.$ext)->implode(',');
                @endphp
                <section id="gambar-{{ $imageKey }}" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm text-xs scroll-mt-32 flex flex-col gap-4">
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">
                            {{ $image['label'] }}
                            <span class="ml-1 px-1.5 py-0.5 rounded text-[10px] font-bold {{ $uploaded ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600' }}">{{ $uploaded ? 'upload panitia' : 'bawaan' }}</span>
                        </h2>
                        <p class="mt-1 text-slate-500">{{ $image['help'] }}</p>
                    </div>

                    <div class="rounded-xl overflow-hidden flex items-center justify-center h-40 {{ $previewBox }}">
                        @if($image['preview'] === 'cover')
                            <img src="{{ \App\Models\AppSetting::imageUrl($imageKey) }}" alt="Pratinjau {{ strtolower($image['label']) }}" width="640" height="160" class="w-full h-full object-cover">
                        @elseif($image['preview'] === 'icon')
                            <img src="{{ \App\Models\AppSetting::imageUrl($imageKey) }}" alt="Pratinjau favicon" width="64" height="64" class="w-16 h-16 object-contain">
                        @else
                            <img src="{{ \App\Models\AppSetting::imageUrl($imageKey) }}" alt="Pratinjau {{ strtolower($image['label']) }}" width="120" height="140" class="h-full w-auto object-contain">
                        @endif
                    </div>

                    <form method="POST" action="{{ route('admin.landing.images.update', $imageKey) }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-3">
                        @csrf
                        <label class="block min-w-0 flex-1">
                            <span class="block font-semibold text-slate-600 mb-1">Ganti gambar ({{ strtoupper(str_replace(',', '/', $image['mimes'])) }}, maks. {{ $image['max_kb'] >= 1024 ? ($image['max_kb'] / 1024).' MB' : $image['max_kb'].' KB' }})</span>
                            <input type="file" name="file" required accept="{{ $accept }}" class="block w-full text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-slate-900 file:px-3 file:py-2 file:text-white">
                        </label>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#16256F] hover:bg-[#0E1A52] active:scale-[0.98] text-white font-bold transition">Simpan</button>
                    </form>

                    @if($uploaded)
                        <form method="POST" action="{{ route('admin.landing.images.destroy', $imageKey) }}" onsubmit="return confirm('Hapus gambar upload dan kembali ke {{ strtolower($image['label']) }} bawaan?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-300 font-bold text-slate-600 hover:border-rose-400 hover:text-rose-700">Kembali ke bawaan</button>
                        </form>
                    @endif
                </section>
            @endforeach
        </div>
    @else
        @php
            $listKey = $section;
            $list = $lists[$listKey];
            $titleField = $list['title_field'];
            $multipart = $list['photo'] ? 'multipart/form-data' : 'application/x-www-form-urlencoded';
        @endphp

        <div class="flex flex-wrap items-center justify-between gap-3 text-xs">
            <p class="text-slate-500">Urutan di sini = urutan di halaman depan. Pakai tombol ↑ ↓ untuk memindahkan.@if($listKey === 'speaker_groups') Isi tiap bagian (foto/logo, nama, topik) diatur di tab Narasumber lewat pilihan "Tampil di bagian". Bagian yang belum ada isinya tidak tampil di halaman depan.@endif</p>
            <form method="POST" action="{{ route('admin.landing.items.reset', $listKey) }}" onsubmit="return confirm('Kembalikan daftar {{ $list['label'] }} ke isi awal? Semua perubahan, tambahan, dan foto upload di daftar ini akan hilang.')">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-bold text-slate-600 hover:border-rose-400 hover:text-rose-700">Kembalikan daftar ke isi awal</button>
            </form>
        </div>

        @forelse($items[$listKey] as $item)
            @php $bag = $errors->getBag('item'.$item->id); @endphp
            <article id="item-{{ $item->id }}" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm text-xs scroll-mt-32">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <h2 class="text-sm font-extrabold text-slate-900 min-w-0 break-words">
                        <span class="text-slate-400 tabular-nums">{{ $loop->iteration }}.</span> {{ filled($item->text($titleField)) ? $item->text($titleField) : '(tanpa judul)' }}@if($listKey === 'speaker_groups')<span class="font-normal text-slate-500"> · {{ trim((string) strtok($list['fields']['style']['options'][$item->text('style')] ?? '', '(')) }} · {{ $speakerCounts[$item->groupCode()] ?? 0 }} orang/logo</span>@endif
                        @if($listKey === 'speakers' && filled($item->text('role')))<span class="font-normal text-slate-500"> · {{ $item->text('role') }}</span>@endif
                    </h2>
                    <div class="flex items-center gap-2">
                        @foreach(['up' => ['↑', 'Naikkan', $loop->first], 'down' => ['↓', 'Turunkan', $loop->last]] as $direction => [$arrow, $moveLabel, $disabled])
                            <form method="POST" action="{{ route('admin.landing.items.move', $item) }}">
                                @csrf
                                <input type="hidden" name="direction" value="{{ $direction }}">
                                <button type="submit" @disabled($disabled) aria-label="{{ $moveLabel }}" title="{{ $moveLabel }}" class="w-8 h-8 rounded-lg border border-slate-300 font-bold text-slate-700 hover:border-slate-500 disabled:opacity-30 disabled:cursor-not-allowed">{{ $arrow }}</button>
                            </form>
                        @endforeach
                        <form method="POST" action="{{ route('admin.landing.items.destroy', $item) }}" onsubmit="return confirm('Hapus {{ $list['singular'] }} ini dari halaman depan?{{ $listKey === 'speaker_groups' ? ' Narasumber di bagian ini tidak ikut terhapus, tapi pindah ke baris tanpa judul di bawah sampai dipindah ke bagian lain.' : '' }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 h-8 rounded-lg border border-rose-200 text-rose-700 font-bold hover:bg-rose-50">Hapus</button>
                        </form>
                    </div>
                </div>

                @if($bag->any())
                    <div role="alert" class="mb-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3">
                        @foreach($bag->all() as $error)<div>{{ $error }}</div>@endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.landing.items.update', $item) }}" enctype="{{ $multipart }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    @include('admin.partials.landing-item-fields', ['fields' => $list['fields'], 'item' => $item, 'formId' => 'item-'.$item->id])
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#16256F] hover:bg-[#0E1A52] active:scale-[0.98] text-white font-bold transition">Simpan perubahan</button>
                </form>
            </article>
        @empty
            <div class="bg-white p-8 rounded-2xl border border-dashed border-slate-300 text-center text-xs text-slate-500">
                Daftar {{ $list['label'] }} kosong, jadi section ini tampil tanpa isi. Tambahkan {{ $list['singular'] }} di bawah, atau kembalikan ke isi awal.
            </div>
        @endforelse

        @php $newFormId = 'new-'.$listKey; @endphp
        <details id="tambah" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm text-xs" @if(old('_form') === $newFormId) open @endif>
            <summary class="text-sm font-extrabold text-slate-900 cursor-pointer">+ Tambah {{ $list['singular'] }}</summary>
            @if(old('_form') === $newFormId && $errors->any())
                <div role="alert" class="mt-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3">
                    @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif
            <form method="POST" action="{{ route('admin.landing.items.store', $listKey) }}" enctype="{{ $multipart }}" class="mt-4 space-y-4">
                @csrf
                @include('admin.partials.landing-item-fields', ['fields' => $list['fields'], 'item' => null, 'formId' => $newFormId])
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-700 text-white font-bold transition">Tambahkan ke halaman depan</button>
            </form>
        </details>
    @endif
@endsection
