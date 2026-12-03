@extends('layouts.admin')

@section('title', 'Daftar di tempat')

@section('content')
    @php
        $input = 'mt-1.5 w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-base focus:ring-2 focus:ring-[#16256F] focus:outline-none';
        $duplicates = session('possibleDuplicates', []);
    @endphp

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_22rem] items-start">
        <form method="POST" action="{{ route('admin.onsite.store') }}" class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4" novalidate>
            @csrf
            <div>
                <h1 class="text-lg font-extrabold text-slate-900">Daftar di tempat</h1>
                <p class="mt-1 text-xs text-slate-600">Untuk tamu yang datang tanpa mendaftar. Setelah disimpan, tamu menjadi <strong>pendaftar publik sesuai kategori yang dipilih</strong> (Umum, Investor, atau Media) yang langsung <strong>disetujui dan hadir</strong>. Tamu menerima satu email pemberitahuan (Indonesia & Inggris) bahwa ia terdaftar sebagai peserta on-site, tanpa kode.</p>
            </div>

            @if($errors->any())
                <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-800">
                    <p class="font-bold">Periksa isian berikut:</p>
                    <ul class="mt-1 list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            @if($duplicates)
                <div role="alert" class="rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-xs text-amber-900">
                    <p class="font-bold">Mungkin orang ini sudah terdaftar:</p>
                    <ul class="mt-2 space-y-1.5">
                        @foreach($duplicates as $person)
                            <li class="flex flex-wrap items-center justify-between gap-2">
                                <span><strong>{{ $person['name'] }}</strong> · {{ $person['detail'] }}</span>
                                <a href="{{ route('admin.checkin.index', ['q' => $person['name']]) }}" class="font-bold underline">Check-in data ini</a>
                            </li>
                        @endforeach
                    </ul>
                    <p class="mt-3">Kalau ternyata orang yang berbeda, klik <strong>Tetap daftarkan</strong> di bawah.</p>
                    <input type="hidden" name="confirm_new" value="1">
                </div>
            @endif

            <fieldset>
                <legend class="block text-sm font-bold text-slate-800">Kategori peserta <span class="text-rose-600">*</span></legend>
                <div class="mt-1.5 grid grid-cols-3 gap-2">
                    @foreach($categories as $key => $labels)
                        <label class="flex items-center justify-center gap-2 rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-bold text-slate-700 cursor-pointer has-[:checked]:border-[#16256F] has-[:checked]:bg-blue-50 has-[:checked]:text-[#16256F]">
                            <input type="radio" name="type" value="{{ $key }}" required @checked(old('type', 'umum') === $key)>
                            {{ $labels[0] }}
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <div>
                <label for="full_name" class="block text-sm font-bold text-slate-800">Nama lengkap <span class="text-rose-600">*</span></label>
                <input id="full_name" name="full_name" type="text" value="{{ old('full_name') }}" required maxlength="150" autocomplete="off" autofocus class="{{ $input }}">
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="job_title" class="block text-sm font-bold text-slate-800">Jabatan <span class="text-rose-600">*</span></label>
                    <input id="job_title" name="job_title" type="text" value="{{ old('job_title') }}" required maxlength="150" autocomplete="off" class="{{ $input }}">
                </div>
                <div>
                    <label for="organization" class="block text-sm font-bold text-slate-800">Instansi <span class="text-rose-600">*</span></label>
                    <input id="organization" name="organization" type="text" value="{{ old('organization') }}" required maxlength="200" autocomplete="off" class="{{ $input }}">
                </div>
            </div>
            <div>
                <label for="institution_type" class="block text-sm font-bold text-slate-800">Jenis instansi <span class="text-rose-600">*</span></label>
                <select id="institution_type" name="institution_type" required class="{{ $input }} bg-white">
                    <option value="">Pilih…</option>
                    @foreach($institutionTypes as $key => $labels)
                        <option value="{{ $key }}" @selected(old('institution_type') === $key)>{{ $labels[0] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="phone" class="block text-sm font-bold text-slate-800">No. HP <span class="text-rose-600">*</span></label>
                    <input id="phone" name="phone" type="tel" inputmode="tel" value="{{ old('phone') }}" required maxlength="30" autocomplete="off" placeholder="+62 812 3456 7890" class="{{ $input }}">
                </div>
                <div>
                    <label for="email" class="block text-sm font-bold text-slate-800">Email <span class="text-rose-600">*</span></label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="150" autocomplete="off" spellcheck="false" placeholder="nama@instansi.go.id" class="{{ $input }}">
                </div>
            </div>
            <label class="flex items-start gap-3 text-sm text-slate-800">
                <input type="checkbox" name="consent" value="1" required class="mt-1 rounded" @checked(old('consent'))>
                <span>Tamu setuju datanya dipakai panitia untuk penyelenggaraan Indonesia SEZ Business Forum 2026. <span class="text-rose-600">*</span></span>
            </label>

            <button type="submit" class="w-full px-5 py-3 rounded-xl text-sm font-extrabold text-white {{ $duplicates ? 'bg-amber-600 hover:bg-amber-700' : 'bg-emerald-600 hover:bg-emerald-700' }}">
                {{ $duplicates ? 'Tetap daftarkan & catat hadir' : 'Daftarkan & catat hadir' }}
            </button>
        </form>

        <aside aria-labelledby="onsiteRecentHeading" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm text-xs lg:sticky lg:top-24">
            <h2 id="onsiteRecentHeading" class="text-sm font-extrabold text-slate-900">Sudah didaftarkan di tempat <span class="tabular-nums text-slate-500">({{ $onsiteCount }})</span></h2>
            @if($recentOnsite->isEmpty())
                <p class="mt-2 text-slate-500">Belum ada tamu yang didaftarkan di tempat.</p>
            @else
                <ol class="mt-2 divide-y divide-slate-100">
                    @foreach($recentOnsite as $guest)
                        <li class="py-2 flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="font-bold text-slate-900 break-words">{{ $guest->full_name }}</div>
                                <div class="text-slate-500 break-words">{{ $guest->job_title }} · {{ $guest->organization }}</div>
                                <div class="font-mono text-[11px] text-slate-400" translate="no">{{ $guest->reg_code }}</div>
                            </div>
                            <div class="shrink-0 text-right">
                                <div class="font-bold text-slate-700 tabular-nums">{{ $guest->checked_in_at?->format('H.i') ?? 'belum hadir' }}</div>
                                <a href="{{ route('admin.checkin.index', ['q' => $guest->full_name]) }}" class="text-[11px] font-bold text-[#16256F] underline">Lihat di Check-in</a>
                            </div>
                        </li>
                    @endforeach
                </ol>
                @if($onsiteCount > $recentOnsite->count())
                    <p class="mt-2 text-slate-500">Menampilkan {{ $recentOnsite->count() }} terbaru. Semua tamu on-site ada di tab Pendaftar Publik (label "On-site").</p>
                @endif
            @endif
        </aside>
    </div>
@endsection
