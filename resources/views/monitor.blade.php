@extends('layouts.public')

@php
    $tones = [
        'ok' => 'bg-emerald-50 text-emerald-800',
        'wait' => 'bg-amber-50 text-amber-800',
        'off' => 'bg-slate-100 text-slate-600',
    ];
    $filters = [
        'kategori' => ['Kategori', ['umum' => 'Umum', 'investor' => 'Investor', 'media' => 'Media', 'undangan' => 'Undangan', 'pendamping' => 'Pendamping']],
        'status' => ['Status', ['menunggu' => 'Menunggu verifikasi', 'aktif' => 'Disetujui / akan hadir (semua)', 'disetujui' => 'Disetujui', 'hadir' => 'Hadir', 'diwakilkan' => 'Diwakilkan', 'tidak_hadir' => 'Tidak hadir']],
        'hadir' => ['Cara hadir', ['luring' => 'Luring', 'daring' => 'Daring']],
        'checkin' => ['Check-in', ['sudah' => 'Sudah check-in', 'belum' => 'Belum check-in']],
    ];
    $sorts = [
        'terbaru' => 'Daftar terbaru',
        'terlama' => 'Daftar terlama',
        'nama' => 'Nama A–Z',
        'instansi' => 'Instansi A–Z',
        'checkin' => 'Check-in terbaru',
    ];
    $filterAttributes = fn (array $row): string => sprintf(
        'data-kategori="%s" data-status="%s" data-aktif="%s" data-hadir="%s" data-checkin="%s" data-waktu="%d" data-masuk="%d" data-nama="%s" data-instansi="%s"',
        e($row['filter_category']),
        e($row['filter_status']),
        in_array($row['filter_status'], ['disetujui', 'hadir', 'diwakilkan'], true) ? 'ya' : 'tidak',
        $row['mode'] === 'Daring' ? 'daring' : ($row['mode'] === 'Luring' ? 'luring' : ''),
        $row['checked_in_at'] ? 'sudah' : 'belum',
        $row['registered_at']?->getTimestamp() ?? 0,
        $row['checked_in_at']?->getTimestamp() ?? 0,
        e($row['name']),
        e($row['organization']),
    );
@endphp

@section('title', 'Pantau pendaftar')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
  <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2">
    <div>
      <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-brand-navy">Pantau pendaftar</h1>
      <p class="mt-1 text-sm text-slate-600">Hanya untuk dilihat. Diperbarui {{ now()->translatedFormat('j F Y, H.i') }} WIB, otomatis setiap 1 menit.</p>
    </div>
  </div>

  <p role="note" class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
    Email dan nomor HP disamarkan, tetapi halaman ini tetap memuat data peserta. Mohon tidak diteruskan ke pihak lain.
  </p>

  @include('partials.attendance-dashboard', ['cardLinks' => null])

  <div id="monitorList" class="mt-8 scroll-mt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <h2 class="font-display text-lg font-extrabold text-brand-navy">Daftar peserta <span id="monitorCount" class="text-slate-400 font-semibold tabular-nums">({{ $rows->count() }})</span></h2>
    <div class="w-full sm:w-80">
      <label for="monitorSearch" class="sr-only">Cari nama, instansi, atau jabatan</label>
      <input id="monitorSearch" type="search" placeholder="Cari nama, instansi, atau jabatan…" autocomplete="off" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base sm:text-sm focus:border-brand-blue focus:outline-none focus:ring-2 focus:ring-brand-blue/30">
    </div>
  </div>

  {{-- Filter: disimpan di alamat halaman supaya tetap berlaku setelah halaman memperbarui diri --}}
  <div class="mt-3 grid grid-cols-2 md:grid-cols-5 gap-2" role="group" aria-label="Filter dan urutan daftar peserta">
    @foreach($filters as $name => [$label, $options])
      <div>
        <label for="filter-{{ $name }}" class="sr-only">{{ $label }}</label>
        <select id="filter-{{ $name }}" data-filter="{{ $name }}" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-base sm:text-sm text-slate-700 focus:border-brand-blue focus:outline-none focus:ring-2 focus:ring-brand-blue/30">
          <option value="">{{ $label }}: semua</option>
          @foreach($options as $value => $text)
            <option value="{{ $value }}">{{ $text }}</option>
          @endforeach
        </select>
      </div>
    @endforeach
    <div class="col-span-2 md:col-span-1">
      <label for="monitorSort" class="sr-only">Urutkan</label>
      <select id="monitorSort" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-base sm:text-sm text-slate-700 focus:border-brand-blue focus:outline-none focus:ring-2 focus:ring-brand-blue/30">
        @foreach($sorts as $value => $text)
          <option value="{{ $value }}">Urutkan: {{ $text }}</option>
        @endforeach
      </select>
    </div>
    <button type="button" id="monitorReset" hidden class="col-span-2 md:col-span-1 rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Hapus filter &amp; urutan</button>
  </div>

  {{-- HP: satu kartu per orang --}}
  <ul class="mt-3 space-y-2 md:hidden">
    @forelse($rows as $row)
      <li {!! $filterAttributes($row) !!} data-search="{{ \Illuminate\Support\Str::lower($row['name'].' '.$row['organization'].' '.$row['job_title'].' '.$row['category']) }}" class="rounded-2xl border border-slate-200 bg-white px-4 py-3">
        <div class="flex items-start justify-between gap-2">
          <p class="font-bold text-slate-900 leading-snug">{{ $row['name'] }}</p>
          <span class="shrink-0 rounded-md px-2 py-0.5 text-[11px] font-semibold {{ $tones[$row['status_tone']] }}">{{ $row['status'] }}</span>
        </div>
        <p class="mt-1 text-sm text-slate-700">{{ collect([$row['organization'], $row['job_title']])->filter()->implode(' · ') }}</p>
        <p class="mt-1 text-xs text-slate-500">{{ collect([$row['category'], $row['mode'] !== '–' ? $row['mode'] : null, $row['checked_in_at'] ? 'Check-in '.$row['checked_in_at']->format('H.i') : null, $row['registered_at'] ? 'Daftar '.$row['registered_at']->translatedFormat('j M, H.i') : null])->filter()->implode(' · ') }}</p>
        @if($row['email'] || $row['phone'])
          <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 border-t border-slate-100 pt-2 text-sm">
            @if($row['contact_note'])<span class="w-full text-xs text-slate-500">{{ $row['contact_note'] }}</span>@endif
            @if($row['email'])<span class="break-all text-slate-700">{{ $row['email'] }}</span>@endif
            @if($row['phone'])<span class="tabular-nums text-slate-700">{{ $row['phone'] }}</span>@endif
          </div>
        @endif
      </li>
    @empty
      <li class="rounded-2xl border border-slate-200 bg-white px-4 py-8 text-center text-sm text-slate-500">Belum ada pendaftar.</li>
    @endforelse
    <li data-no-match hidden class="rounded-2xl border border-slate-200 bg-white px-4 py-8 text-center text-sm text-slate-500">Tidak ada yang cocok dengan pencarian.</li>
  </ul>

  {{-- Layar lebar: tabel --}}
  <div class="mt-3 hidden md:block overflow-x-auto rounded-2xl border border-slate-200 bg-white">
    <table class="w-full min-w-[56rem] text-left text-sm">
      <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
        <tr>
          <th scope="col" class="px-4 py-3">Nama</th>
          <th scope="col" class="px-4 py-3">Instansi &amp; jabatan</th>
          <th scope="col" class="px-4 py-3">Kategori</th>
          <th scope="col" class="px-4 py-3">Kontak</th>
          <th scope="col" class="px-4 py-3">Status</th>
          <th scope="col" class="px-4 py-3">Cara hadir</th>
          <th scope="col" class="px-4 py-3">Check-in</th>
          <th scope="col" class="px-4 py-3">Terdaftar</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        @forelse($rows as $row)
          <tr {!! $filterAttributes($row) !!} data-search="{{ \Illuminate\Support\Str::lower($row['name'].' '.$row['organization'].' '.$row['job_title'].' '.$row['category']) }}" class="align-top">
            <td class="px-4 py-3 font-semibold text-slate-900">{{ $row['name'] }}</td>
            <td class="px-4 py-3 text-slate-700">{{ $row['organization'] }}<span class="block text-xs text-slate-500">{{ $row['job_title'] }}</span></td>
            <td class="px-4 py-3 text-slate-700">{{ $row['category'] }}</td>
            <td class="px-4 py-3 text-slate-700 break-all">
              @if($row['contact_note'])<span class="block text-xs text-slate-500">{{ $row['contact_note'] }}</span>@endif
              {{ $row['email'] ?: '–' }}<span class="block text-xs text-slate-500 tabular-nums">{{ $row['phone'] }}</span>
            </td>
            <td class="px-4 py-3"><span class="inline-block whitespace-nowrap rounded-md px-2 py-0.5 text-xs font-semibold {{ $tones[$row['status_tone']] }}">{{ $row['status'] }}</span></td>
            <td class="px-4 py-3 text-slate-700">{{ $row['mode'] }}</td>
            <td class="px-4 py-3 text-slate-700 tabular-nums whitespace-nowrap">{{ $row['checked_in_at'] ? '✓ '.$row['checked_in_at']->format('H.i') : '–' }}</td>
            <td class="px-4 py-3 text-slate-500 tabular-nums whitespace-nowrap">{{ $row['registered_at']?->translatedFormat('j M, H.i') }}</td>
          </tr>
        @empty
          <tr><td colspan="8" class="px-4 py-8 text-center text-slate-500">Belum ada pendaftar.</td></tr>
        @endforelse
        <tr data-no-match hidden><td colspan="8" class="px-4 py-8 text-center text-slate-500">Tidak ada yang cocok dengan pencarian.</td></tr>
      </tbody>
    </table>
  </div>
</div>

@include('partials.attendance-dashboard-script')
<script>
  (() => {
    const input = document.getElementById('monitorSearch');
    const selects = [...document.querySelectorAll('select[data-filter]')];
    const reset = document.getElementById('monitorReset');
    const count = document.getElementById('monitorCount');
    const items = [...document.querySelectorAll('[data-search]')];
    const tableRows = items.filter((item) => item.tagName === 'TR');
    const noMatch = [...document.querySelectorAll('[data-no-match]')];
    const sort = document.getElementById('monitorSort');
    const cards = [...document.querySelectorAll('[data-card]')];
    const params = new URLSearchParams(location.search);
    selects.forEach((select) => { select.value = params.get(select.dataset.filter) || ''; });
    sort.value = [...sort.options].some((option) => option.value === params.get('urut')) ? params.get('urut') : 'terbaru';

    const collator = new Intl.Collator('id', { sensitivity: 'base', numeric: true });
    const compare = {
      terbaru: (a, b) => b.dataset.waktu - a.dataset.waktu,
      terlama: (a, b) => a.dataset.waktu - b.dataset.waktu,
      nama: (a, b) => collator.compare(a.dataset.nama, b.dataset.nama),
      instansi: (a, b) => collator.compare(a.dataset.instansi, b.dataset.instansi) || collator.compare(a.dataset.nama, b.dataset.nama),
      // Yang belum check-in (0) di bawah
      checkin: (a, b) => b.dataset.masuk - a.dataset.masuk || b.dataset.waktu - a.dataset.waktu,
    };
    const applySort = () => {
      [...new Set(items.map((item) => item.parentElement))].forEach((list) => {
        const end = list.querySelector('[data-no-match]');
        items.filter((item) => item.parentElement === list).sort(compare[sort.value]).forEach((item) => list.insertBefore(item, end));
      });
    };

    const filter = () => {
      const term = input.value.trim().toLowerCase();
      const active = selects.filter((select) => select.value);
      items.forEach((item) => {
        item.hidden = !((!term || item.dataset.search.includes(term))
          && active.every((select) => (select.dataset.filter === 'status' && select.value === 'aktif'
            ? item.dataset.aktif === 'ya'
            : item.dataset[select.dataset.filter] === select.value)));
      });
      const shown = tableRows.filter((row) => !row.hidden).length;
      count.textContent = shown === tableRows.length ? `(${tableRows.length})` : `(${shown} dari ${tableRows.length})`;
      noMatch.forEach((row) => { row.hidden = shown > 0 || tableRows.length === 0; });
      reset.hidden = active.length === 0 && !term && sort.value === 'terbaru';
      cards.forEach((card) => {
        const select = selects.find((item) => item.dataset.filter === card.dataset.card);
        card.setAttribute('aria-pressed', String(select.value === card.dataset.cardValue));
      });

      const query = new URLSearchParams();
      active.forEach((select) => query.set(select.dataset.filter, select.value));
      if (sort.value !== 'terbaru') query.set('urut', sort.value);
      history.replaceState(null, '', location.pathname + (query.toString() ? `?${query}` : ''));
    };

    input.addEventListener('input', filter);
    selects.forEach((select) => select.addEventListener('change', filter));
    sort.addEventListener('change', () => { applySort(); filter(); });
    reset.addEventListener('click', () => { input.value = ''; selects.forEach((select) => { select.value = ''; }); sort.value = 'terbaru'; applySort(); filter(); });
    // Kartu: klik untuk memfilter, klik lagi untuk melepas filter itu
    cards.forEach((card) => card.addEventListener('click', () => {
      const select = selects.find((item) => item.dataset.filter === card.dataset.card);
      select.value = select.value === card.dataset.cardValue ? '' : card.dataset.cardValue;
      filter();
      if (select.value) document.getElementById('monitorList').scrollIntoView({ behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
    }));

    applySort();
    filter();

    // Muat ulang tiap menit, kecuali saat sedang mencari supaya ketikan tidak hilang
    setInterval(() => { if (!input.value && !document.hidden) location.reload(); }, 60000);
  })();
</script>
@endsection
