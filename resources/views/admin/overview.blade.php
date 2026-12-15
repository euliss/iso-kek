@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2">
        <div>
            <h1 class="text-lg font-extrabold text-slate-900">Dashboard kehadiran</h1>
            <p class="mt-1 text-xs text-slate-500">Pendaftar publik + tamu undangan, angka sama dengan link pantau. Diperbarui otomatis.</p>
        </div>
        <p class="text-xs text-slate-500">Klik kartu untuk membuka daftar yang sesuai.</p>
    </div>

    <div id="liveMetrics">
        @include('partials.attendance-dashboard', ['activeCards' => []])
    </div>
@endsection

@push('scripts')
    @include('admin.partials.live-update', ['liveKey' => 'overview', 'liveRegions' => ['#liveMetrics']])
    @include('partials.attendance-dashboard-script')
@endpush
