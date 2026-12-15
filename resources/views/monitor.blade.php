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
    $percent = fn (int $count): int => $summary['total'] > 0 ? (int) round($count / $summary['total'] * 100) : 0;
    $expectedOffline = max($summary['offline'], 1);
    $sparkMax = max(max($trend['week']['registered']), 1);
    $sparkPoints = collect($trend['week']['registered'])->values()
        ->map(fn (int $value, int $index): string => round($index * 220 / 6, 1).','.round(44 - $value / $sparkMax * 40, 1))
        ->implode(' ');
    $cardBase = 'w-full text-left rounded-2xl border p-4 transition-colors hover:border-brand-blue aria-pressed:border-2 aria-pressed:border-brand-blue aria-pressed:bg-indigo-50';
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

  {{-- Baris 1: total + kategori (kartu bisa diklik untuk memfilter daftar) --}}
  <div class="mt-6 grid gap-4 lg:grid-cols-[20rem_minmax(0,1fr)]">
    <div class="rounded-3xl bg-brand-navy bg-cover bg-center p-5 sm:p-6 text-white flex lg:flex-col justify-between gap-4" style="background-image: url('{{ \App\Models\AppSetting::imageUrl('banner') }}')">
      <div>
        <p class="text-sm font-semibold text-slate-300">Total terdaftar</p>
        <p class="mt-1 font-display text-5xl lg:text-6xl font-extrabold leading-none tabular-nums">{{ number_format($summary['total'], 0, ',', '.') }}</p>
        <p class="mt-2 text-sm font-semibold text-emerald-200">+{{ number_format($summary['today'], 0, ',', '.') }} hari ini</p>
      </div>
      <div class="self-end lg:self-stretch">
        <svg class="w-28 lg:w-full h-11" viewBox="0 0 220 48" preserveAspectRatio="none" aria-hidden="true"><polyline points="{{ $sparkPoints }}" fill="none" stroke="#93c5fd" stroke-width="2.5" vector-effect="non-scaling-stroke"/></svg>
        <p class="hidden lg:block mt-1 text-xs text-slate-400">7 hari terakhir</p>
      </div>
    </div>
    <section class="rounded-3xl border border-slate-200 bg-white p-4 sm:p-5" aria-labelledby="monitorCategories">
      <div class="flex items-baseline justify-between gap-2">
        <h2 id="monitorCategories" class="font-display text-base sm:text-lg font-extrabold text-brand-navy">Kategori</h2>
        <p class="text-xs text-slate-500">Klik kartu untuk memfilter daftar</p>
      </div>
      <div class="mt-3 grid grid-cols-2 gap-2 sm:gap-3 {{ $summary['categories']->count() > 4 ? 'md:grid-cols-5' : 'md:grid-cols-4' }}">
        @foreach($summary['categories'] as $key => $category)
          <button type="button" data-card="kategori" data-card-value="{{ $key }}" aria-pressed="false" class="{{ $cardBase }} border-slate-200 bg-white min-h-[5.5rem]">
            <span class="block text-sm font-bold text-slate-700">{{ $category['label'] }}</span>
            <span class="block mt-1 font-display text-3xl font-extrabold text-brand-navy tabular-nums">{{ number_format($category['count'], 0, ',', '.') }}</span>
            <span class="block text-xs text-slate-500">{{ $percent($category['count']) }}%</span>
          </button>
        @endforeach
      </div>
    </section>
  </div>

  {{-- Baris 2: status & kehadiran --}}
  <section class="mt-4 grid gap-3 sm:gap-4 md:grid-cols-3" aria-label="Status dan kehadiran">
    <button type="button" data-card="status" data-card-value="menunggu" aria-pressed="false" class="{{ $cardBase }} border-amber-200 bg-white flex md:block items-center justify-between gap-3">
      <span>
        <span class="block text-sm font-bold text-amber-800">Menunggu verifikasi</span>
        <span class="block text-xs text-slate-500 md:order-last">{{ $summary['waiting_public'] }} pendaftar publik · {{ $summary['waiting_invited'] }} tamu undangan</span>
      </span>
      <span class="block md:mt-1 font-display text-3xl md:text-4xl font-extrabold text-amber-900 tabular-nums">{{ number_format($summary['waiting'], 0, ',', '.') }}</span>
    </button>
    <button type="button" data-card="status" data-card-value="aktif" aria-pressed="false" class="{{ $cardBase }} border-emerald-200 bg-white flex md:block items-center justify-between gap-3">
      <span>
        <span class="block text-sm font-bold text-emerald-800">Disetujui / akan hadir</span>
        <span class="block text-xs text-slate-500">Luring <strong class="text-slate-900">{{ $summary['offline'] }}</strong> · daring <strong class="text-slate-900">{{ $summary['online'] }}</strong></span>
      </span>
      <span class="block md:mt-1 font-display text-3xl md:text-4xl font-extrabold text-emerald-900 tabular-nums">{{ number_format($summary['active'], 0, ',', '.') }}</span>
    </button>
    <button type="button" data-card="checkin" data-card-value="sudah" aria-pressed="false" class="{{ $cardBase }} border-indigo-200 bg-white">
      <span class="flex items-baseline justify-between md:block gap-3">
        <span class="block text-sm font-bold text-brand-blue">Sudah check-in</span>
        <span class="block md:mt-1 font-display text-3xl md:text-4xl font-extrabold text-brand-navy tabular-nums">{{ number_format($summary['checked_in'], 0, ',', '.') }} <span class="text-base font-bold text-slate-500">dari {{ number_format($summary['offline'], 0, ',', '.') }}</span></span>
      </span>
      <span class="mt-2 block h-2 rounded-full bg-slate-200 overflow-hidden" role="progressbar" aria-label="Peserta luring yang sudah check-in" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ min(100, (int) round($summary['checked_in'] / $expectedOffline * 100)) }}">
        <span class="block h-full rounded-full bg-brand-blue" style="width: {{ min(100, (int) round($summary['checked_in'] / $expectedOffline * 100)) }}%"></span>
      </span>
      <span class="mt-2 block text-xs text-slate-500">{{ min(100, (int) round($summary['checked_in'] / $expectedOffline * 100)) }}% peserta luring sudah datang · {{ $summary['onsite'] }} daftar di tempat</span>
    </button>
  </section>

  {{-- Baris 3: grafik --}}
  <div class="mt-4 grid gap-4 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
    <section class="rounded-3xl border border-slate-200 bg-white p-4 sm:p-5" aria-labelledby="monitorTrend">
      <div class="flex items-start justify-between gap-3">
        <div>
          <h2 id="monitorTrend" class="font-display text-base sm:text-lg font-extrabold text-brand-navy">Tren pendaftar &amp; check-in</h2>
          <p class="mt-1 text-xs text-slate-500">Jumlah kumulatif dari jam daftar dan jam check-in</p>
        </div>
        <div class="flex gap-0.5 rounded-xl bg-slate-100 p-1" role="group" aria-label="Rentang waktu grafik">
          <button type="button" data-range="day" aria-pressed="true" class="rounded-lg px-3 py-1.5 text-xs sm:text-sm font-semibold text-slate-500 aria-pressed:bg-white aria-pressed:text-brand-navy aria-pressed:shadow-sm">Hari ini</button>
          <button type="button" data-range="week" aria-pressed="false" class="rounded-lg px-3 py-1.5 text-xs sm:text-sm font-semibold text-slate-500 aria-pressed:bg-white aria-pressed:text-brand-navy aria-pressed:shadow-sm">7 hari</button>
        </div>
      </div>
      <div class="mt-3 flex gap-4 text-xs text-slate-700">
        <span class="flex items-center gap-1.5"><span class="h-[3px] w-3.5 rounded bg-brand-blue" aria-hidden="true"></span>Pendaftar ({{ number_format($summary['total'], 0, ',', '.') }})</span>
        <span class="flex items-center gap-1.5"><span class="h-[3px] w-3.5 rounded bg-emerald-600" aria-hidden="true"></span>Check-in ({{ number_format($summary['checked_in'], 0, ',', '.') }})</span>
      </div>
      <div class="relative mt-2 h-56 sm:h-64">
        <canvas id="monitorChart" role="img" aria-label="Grafik kumulatif: {{ $summary['total'] }} pendaftar dan {{ $summary['checked_in'] }} check-in sampai saat ini">Total {{ $summary['total'] }} pendaftar, {{ $summary['checked_in'] }} sudah check-in.</canvas>
      </div>
    </section>
    <section class="rounded-3xl border border-slate-200 bg-white p-4 sm:p-5 space-y-4" aria-labelledby="monitorMode">
      <div>
        <h2 id="monitorMode" class="font-display text-base sm:text-lg font-extrabold text-brand-navy">Luring vs daring</h2>
        <p class="mt-1 text-xs text-slate-500">Dari {{ number_format($summary['active'], 0, ',', '.') }} peserta yang disetujui / akan hadir</p>
        @php
            $offlinePercent = $summary['active'] > 0 ? (int) round($summary['offline'] / $summary['active'] * 100) : 0;
        @endphp
        <div class="mt-3 flex h-3.5 overflow-hidden rounded-full bg-slate-200" aria-hidden="true">
          <span class="bg-brand-blue" style="width: {{ $summary['active'] > 0 ? $offlinePercent : 0 }}%"></span>
          <span class="bg-sky-400" style="width: {{ $summary['active'] > 0 ? 100 - $offlinePercent : 0 }}%"></span>
        </div>
        <div class="mt-2 flex justify-between text-sm">
          <span><strong class="tabular-nums">{{ $summary['offline'] }}</strong> luring ({{ $offlinePercent }}%)</span>
          <span><strong class="tabular-nums">{{ $summary['online'] }}</strong> daring ({{ $summary['active'] > 0 ? 100 - $offlinePercent : 0 }}%)</span>
        </div>
      </div>
      <div class="border-t border-slate-100 pt-4">
        <h3 class="text-sm font-bold text-brand-navy">Jawaban tamu undangan</h3>
        <dl class="mt-2 grid grid-cols-[1fr_auto] gap-x-3 gap-y-1.5 text-sm">
          <dt class="text-slate-600">Hadir</dt><dd class="font-bold tabular-nums">{{ $summary['inv_present'] }}</dd>
          <dt class="text-slate-600">Diwakilkan</dt><dd class="font-bold tabular-nums">{{ $summary['inv_represented'] }}</dd>
          <dt class="text-slate-600">Tidak hadir</dt><dd class="font-bold tabular-nums">{{ $summary['inv_absent'] }}</dd>
          <dt class="text-slate-600">Belum menjawab</dt><dd class="font-bold tabular-nums">{{ $summary['inv_unanswered'] }}</dd>
        </dl>
      </div>
    </section>
  </div>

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

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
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

    // Grafik tren (Chart.js); tanpa animasi supaya pembaruan tiap menit tidak berkedip
    const trend = @json($trend);
    const canvas = document.getElementById('monitorChart');
    if (window.Chart && canvas) {
      const chart = new Chart(canvas, {
        type: 'line',
        data: { labels: trend.day.labels, datasets: [
          { label: 'Pendaftar', data: trend.day.registered, borderColor: '#16256F', backgroundColor: '#16256F', tension: 0.3, pointRadius: 2.5 },
          { label: 'Check-in', data: trend.day.checked_in, borderColor: '#059669', backgroundColor: 'rgba(16,185,129,0.12)', fill: 'origin', tension: 0.3, pointRadius: 2.5 },
        ] },
        options: {
          animation: false, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
          plugins: { legend: { display: false } },
          scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { ticks: { maxTicksLimit: 9, autoSkip: true } } },
        },
      });
      document.querySelectorAll('[data-range]').forEach((button) => button.addEventListener('click', () => {
        const range = trend[button.dataset.range];
        chart.data.labels = range.labels;
        chart.data.datasets[0].data = range.registered;
        chart.data.datasets[1].data = range.checked_in;
        chart.update();
        document.querySelectorAll('[data-range]').forEach((item) => item.setAttribute('aria-pressed', String(item === button)));
      }));
    }
    // Muat ulang tiap menit, kecuali saat sedang mencari supaya ketikan tidak hilang
    setInterval(() => { if (!input.value && !document.hidden) location.reload(); }, 60000);
  })();
</script>
@endsection
