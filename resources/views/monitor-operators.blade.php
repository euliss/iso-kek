@extends('layouts.public')

@php
    $actionTones = [
        'check_in' => 'bg-emerald-50 text-emerald-800',
        'undo_check_in' => 'bg-rose-50 text-rose-800',
        'onsite' => 'bg-blue-50 text-blue-800',
        'export' => 'bg-amber-50 text-amber-800',
    ];
    $totalCheckIns = $summary->sum('check_ins');
    $totalOnsite = $summary->sum('onsite');
@endphp

@section('title', 'Pantau kerja operator')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
  <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-brand-navy">Pantau kerja operator meja</h1>
  <p class="mt-1 text-sm text-slate-600">Hanya untuk dilihat. Diperbarui {{ now()->translatedFormat('j F Y, H.i') }} WIB, otomatis setiap 1 menit.</p>

  <p role="note" class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
    Halaman ini memuat nama peserta yang dicatat petugas. Mohon tidak diteruskan ke pihak lain.
  </p>

  <section aria-labelledby="operatorSummaryHeading" class="mt-6">
    <div class="flex flex-wrap items-baseline justify-between gap-2">
      <h2 id="operatorSummaryHeading" class="font-display text-lg font-extrabold text-brand-navy">Rekap per meja</h2>
      <p class="text-sm text-slate-600">Total <strong class="tabular-nums text-slate-900">{{ $totalCheckIns }}</strong> check-in · <strong class="tabular-nums text-slate-900">{{ $totalOnsite }}</strong> daftar di tempat</p>
    </div>

    @if($summary->isEmpty())
      <p class="mt-3 text-sm text-slate-500">Belum ada akun operator.</p>
    @else
      <ul class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($summary as $operator)
          <li class="rounded-2xl border border-slate-200 bg-white p-4">
            <div class="flex items-start justify-between gap-2">
              <p class="font-bold text-slate-900 break-words">{{ $operator['name'] }}</p>
              <span class="shrink-0 rounded-md px-2 py-0.5 text-xs font-bold {{ $operator['active'] ? 'bg-emerald-50 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ $operator['active'] ? 'Aktif' : 'Nonaktif' }}</span>
            </div>
            <dl class="mt-3 grid grid-cols-2 gap-2 text-sm">
              <div>
                <dt class="text-xs text-slate-500">Check-in</dt>
                <dd class="text-xl font-extrabold tabular-nums text-slate-900">{{ $operator['check_ins'] }}</dd>
              </div>
              <div>
                <dt class="text-xs text-slate-500">Daftar di tempat</dt>
                <dd class="text-xl font-extrabold tabular-nums text-slate-900">{{ $operator['onsite'] }}</dd>
              </div>
              <div>
                <dt class="text-xs text-slate-500">Login terakhir</dt>
                <dd class="tabular-nums text-slate-700">{{ $operator['last_login_at']?->translatedFormat('j M, H.i') ?? '–' }}</dd>
              </div>
              <div>
                <dt class="text-xs text-slate-500">Aktivitas terakhir</dt>
                <dd class="tabular-nums text-slate-700">{{ $operator['last_activity_at']?->translatedFormat('j M, H.i') ?? '–' }}</dd>
              </div>
            </dl>
          </li>
        @endforeach
      </ul>
    @endif
  </section>

  <section aria-labelledby="operatorLogHeading" class="mt-8">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
      <h2 id="operatorLogHeading" class="font-display text-lg font-extrabold text-brand-navy">Catatan aktivitas <span class="text-slate-400 font-semibold">(300 terakhir)</span></h2>
      <form method="GET" action="{{ route('monitor.operators', $token) }}" class="flex items-center gap-2">
        <label for="logActor" class="text-sm font-semibold text-slate-600">Pelaku</label>
        <select id="logActor" name="pelaku" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-base sm:text-sm text-slate-700 focus:border-brand-blue focus:outline-none focus:ring-2 focus:ring-brand-blue/30">
          <option value="">Semua</option>
          @foreach($actors as $name)
            <option value="{{ $name }}" @selected($actor === $name)>{{ $name }}</option>
          @endforeach
        </select>
        <noscript><button type="submit" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-bold">Terapkan</button></noscript>
      </form>
    </div>

    @if($logs->isEmpty())
      <p class="mt-3 text-sm text-slate-500">Belum ada aktivitas.</p>
    @else
      <ol class="mt-3 divide-y divide-slate-100 rounded-2xl border border-slate-200 bg-white">
        @foreach($logs as $log)
          <li class="flex flex-col gap-1 px-4 py-3 sm:flex-row sm:items-baseline sm:gap-4">
            <time datetime="{{ $log->created_at?->toIso8601String() }}" class="shrink-0 text-xs tabular-nums text-slate-500 sm:w-28">{{ $log->created_at?->translatedFormat('j M, H.i.s') }}</time>
            <span class="shrink-0 text-sm font-bold text-slate-900 sm:w-32 break-words">{{ $log->actor }}</span>
            <span class="shrink-0"><span class="rounded-md px-2 py-0.5 text-xs font-bold {{ $actionTones[$log->action] ?? 'bg-slate-100 text-slate-700' }}">{{ $log->actionLabel() }}</span></span>
            <span class="text-sm text-slate-700 break-words min-w-0">{{ $log->description }}</span>
          </li>
        @endforeach
      </ol>
    @endif
  </section>
</div>

<script>
  // Muat ulang tiap 1 menit selama tab sedang dilihat; filter pelaku ikut tersimpan di alamat halaman.
  setInterval(() => { if (!document.hidden) location.reload(); }, 60000);
</script>
@endsection
