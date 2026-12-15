{{--
    Dashboard kehadiran bersama untuk halaman pantau (/pantau/{token}) dan CMS > Peserta.
    Variabel: $summary dan $trend dari App\Support\AttendanceSummary.
    $cardLinks = null  → kartu jadi tombol filter di halaman (pantau, data-card).
    $cardLinks = [...] → kartu jadi link ('kategori:umum' => url); kunci tanpa url = kartu biasa (CMS).
    $activeCards       → kunci kartu yang sedang aktif (CMS), ditandai aria-current.
    Grafik digambar oleh partials.attendance-dashboard-script (sekali per halaman, di luar bagian yang diperbarui otomatis).
--}}
@php
    $cardLinks = $cardLinks ?? null;
    $activeCards = $activeCards ?? [];
    $percent = fn (int $count): int => $summary['total'] > 0 ? (int) round($count / $summary['total'] * 100) : 0;
    $expectedOffline = max($summary['offline'], 1);
    $checkedPercent = min(100, (int) round($summary['checked_in'] / $expectedOffline * 100));
    $offlinePercent = $summary['active'] > 0 ? (int) round($summary['offline'] / $summary['active'] * 100) : 0;
    $sparkMax = max(max($trend['week']['registered']), 1);
    $sparkPoints = collect($trend['week']['registered'])->values()
        ->map(fn (int $value, int $index): string => round($index * 220 / 6, 1).','.round(44 - $value / $sparkMax * 40, 1))
        ->implode(' ');
    $cardBase = 'block w-full text-left rounded-2xl border p-4 transition-colors hover:border-[#16256F] aria-pressed:border-2 aria-pressed:border-[#16256F] aria-pressed:bg-indigo-50 aria-[current=true]:border-2 aria-[current=true]:border-[#16256F] aria-[current=true]:bg-indigo-50';
@endphp

  {{-- Baris 1: total + kategori (kartu bisa diklik untuk memfilter daftar) --}}
  <div class="mt-6 grid gap-4 lg:grid-cols-[20rem_minmax(0,1fr)]">
    <div class="rounded-3xl bg-[#0B1640] bg-cover bg-center p-5 sm:p-6 text-white flex lg:flex-col justify-between gap-4" style="background-image: url('{{ \App\Models\AppSetting::imageUrl('banner') }}')">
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
        <h2 id="monitorCategories" class="font-display text-base sm:text-lg font-extrabold text-[#0B1640]">Kategori</h2>
        <p class="text-xs text-slate-500">Klik kartu untuk memfilter daftar</p>
      </div>
      <div class="mt-3 grid grid-cols-2 gap-2 sm:gap-3 {{ $summary['categories']->count() > 4 ? 'md:grid-cols-5' : 'md:grid-cols-4' }}">
        @foreach($summary['categories'] as $key => $category)
          @include('partials.attendance-card-open', ['card' => 'kategori', 'value' => $key, 'classes' => 'border-slate-200 bg-white min-h-[5.5rem]'])
            <span class="block text-sm font-bold text-slate-700">{{ $category['label'] }}</span>
            <span class="block mt-1 font-display text-3xl font-extrabold text-[#0B1640] tabular-nums">{{ number_format($category['count'], 0, ',', '.') }}</span>
            <span class="block text-xs text-slate-500">{{ $percent($category['count']) }}%</span>
          @include('partials.attendance-card-close', ['card' => 'kategori', 'value' => $key])
        @endforeach
      </div>
    </section>
  </div>

  {{-- Baris 2: status & kehadiran --}}
  <section class="mt-4 grid gap-3 sm:gap-4 md:grid-cols-3" aria-label="Status dan kehadiran">
    @include('partials.attendance-card-open', ['card' => 'status', 'value' => 'menunggu', 'classes' => 'border-amber-200 bg-white flex md:block items-center justify-between gap-3'])
      <span>
        <span class="block text-sm font-bold text-amber-800">Menunggu verifikasi</span>
        <span class="block text-xs text-slate-500 md:order-last">{{ $summary['waiting_public'] }} pendaftar publik · {{ $summary['waiting_invited'] }} tamu undangan</span>
      </span>
      <span class="block md:mt-1 font-display text-3xl md:text-4xl font-extrabold text-amber-900 tabular-nums">{{ number_format($summary['waiting'], 0, ',', '.') }}</span>
    @include('partials.attendance-card-close', ['card' => 'status', 'value' => 'menunggu'])
    @include('partials.attendance-card-open', ['card' => 'status', 'value' => 'aktif', 'classes' => 'border-emerald-200 bg-white flex md:block items-center justify-between gap-3'])
      <span>
        <span class="block text-sm font-bold text-emerald-800">Disetujui / akan hadir</span>
        <span class="block text-xs text-slate-500">Luring <strong class="text-slate-900">{{ $summary['offline'] }}</strong> · daring <strong class="text-slate-900">{{ $summary['online'] }}</strong></span>
      </span>
      <span class="block md:mt-1 font-display text-3xl md:text-4xl font-extrabold text-emerald-900 tabular-nums">{{ number_format($summary['active'], 0, ',', '.') }}</span>
    @include('partials.attendance-card-close', ['card' => 'status', 'value' => 'aktif'])
    @include('partials.attendance-card-open', ['card' => 'checkin', 'value' => 'sudah', 'classes' => 'border-indigo-200 bg-white'])
      <span class="flex items-baseline justify-between md:block gap-3">
        <span class="block text-sm font-bold text-[#16256F]">Sudah check-in</span>
        <span class="block md:mt-1 font-display text-3xl md:text-4xl font-extrabold text-[#0B1640] tabular-nums">{{ number_format($summary['checked_in'], 0, ',', '.') }} <span class="text-base font-bold text-slate-500">dari {{ number_format($summary['offline'], 0, ',', '.') }}</span></span>
      </span>
      <span class="mt-2 block h-2 rounded-full bg-slate-200 overflow-hidden" role="progressbar" aria-label="Peserta luring yang sudah check-in" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $checkedPercent }}">
        <span class="block h-full rounded-full bg-[#16256F]" style="width: {{ $checkedPercent }}%"></span>
      </span>
      <span class="mt-2 block text-xs text-slate-500">{{ $checkedPercent }}% peserta luring sudah datang · {{ $summary['onsite'] }} daftar di tempat</span>
    @include('partials.attendance-card-close', ['card' => 'checkin', 'value' => 'sudah'])
  </section>

  {{-- Baris 3: grafik --}}
  <div class="mt-4 grid gap-4 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
    <section class="rounded-3xl border border-slate-200 bg-white p-4 sm:p-5" aria-labelledby="monitorTrend">
      <div class="flex items-start justify-between gap-3">
        <div>
          <h2 id="monitorTrend" class="font-display text-base sm:text-lg font-extrabold text-[#0B1640]">Tren pendaftar &amp; check-in</h2>
          <p class="mt-1 text-xs text-slate-500">Jumlah kumulatif dari jam daftar dan jam check-in</p>
        </div>
        <div class="flex gap-0.5 rounded-xl bg-slate-100 p-1" role="group" aria-label="Rentang waktu grafik">
          <button type="button" data-range="day" aria-pressed="true" class="rounded-lg px-3 py-1.5 text-xs sm:text-sm font-semibold text-slate-500 aria-pressed:bg-white aria-pressed:text-[#0B1640] aria-pressed:shadow-sm">Hari ini</button>
          <button type="button" data-range="week" aria-pressed="false" class="rounded-lg px-3 py-1.5 text-xs sm:text-sm font-semibold text-slate-500 aria-pressed:bg-white aria-pressed:text-[#0B1640] aria-pressed:shadow-sm">7 hari</button>
        </div>
      </div>
      <div class="mt-3 flex gap-4 text-xs text-slate-700">
        <span class="flex items-center gap-1.5"><span class="h-[3px] w-3.5 rounded bg-[#16256F]" aria-hidden="true"></span>Pendaftar ({{ number_format($summary['total'], 0, ',', '.') }})</span>
        <span class="flex items-center gap-1.5"><span class="h-[3px] w-3.5 rounded bg-emerald-600" aria-hidden="true"></span>Check-in ({{ number_format($summary['checked_in'], 0, ',', '.') }})</span>
      </div>
      <script type="application/json" data-attendance-trend>@json($trend)</script>
      <div class="relative mt-2 h-56 sm:h-64">
        <canvas data-attendance-chart role="img" aria-label="Grafik kumulatif: {{ $summary['total'] }} pendaftar dan {{ $summary['checked_in'] }} check-in sampai saat ini">Total {{ $summary['total'] }} pendaftar, {{ $summary['checked_in'] }} sudah check-in.</canvas>
      </div>
    </section>
    <section class="rounded-3xl border border-slate-200 bg-white p-4 sm:p-5 space-y-4" aria-labelledby="monitorMode">
      <div>
        <h2 id="monitorMode" class="font-display text-base sm:text-lg font-extrabold text-[#0B1640]">Luring vs daring</h2>
        <p class="mt-1 text-xs text-slate-500">Dari {{ number_format($summary['active'], 0, ',', '.') }} peserta yang disetujui / akan hadir</p>
        <div class="mt-3 flex h-3.5 overflow-hidden rounded-full bg-slate-200" aria-hidden="true">
          <span class="bg-[#16256F]" style="width: {{ $summary['active'] > 0 ? $offlinePercent : 0 }}%"></span>
          <span class="bg-sky-400" style="width: {{ $summary['active'] > 0 ? 100 - $offlinePercent : 0 }}%"></span>
        </div>
        <div class="mt-2 flex justify-between text-sm">
          <span><strong class="tabular-nums">{{ $summary['offline'] }}</strong> luring ({{ $offlinePercent }}%)</span>
          <span><strong class="tabular-nums">{{ $summary['online'] }}</strong> daring ({{ $summary['active'] > 0 ? 100 - $offlinePercent : 0 }}%)</span>
        </div>
      </div>
      <div class="border-t border-slate-100 pt-4">
        <h3 class="text-sm font-bold text-[#0B1640]">Jawaban tamu undangan</h3>
        <dl class="mt-2 grid grid-cols-[1fr_auto] gap-x-3 gap-y-1.5 text-sm">
          <dt class="text-slate-600">Hadir</dt><dd class="font-bold tabular-nums">{{ $summary['inv_present'] }}</dd>
          <dt class="text-slate-600">Diwakilkan</dt><dd class="font-bold tabular-nums">{{ $summary['inv_represented'] }}</dd>
          <dt class="text-slate-600">Tidak hadir</dt><dd class="font-bold tabular-nums">{{ $summary['inv_absent'] }}</dd>
          <dt class="text-slate-600">Belum menjawab</dt><dd class="font-bold tabular-nums">{{ $summary['inv_unanswered'] }}</dd>
        </dl>
      </div>
    </section>
  </div>
