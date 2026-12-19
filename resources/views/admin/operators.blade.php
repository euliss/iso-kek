@extends('layouts.admin')

@section('title', 'Akun Operator')

@section('content')
    <div>
        <h1 class="text-lg font-extrabold text-slate-900">Akun operator hari H</h1>
        <p class="mt-1 text-xs text-slate-500">Sandi bisa ditentukan sendiri lewat <strong>Ubah sandi</strong>, atau dibuatkan acak lewat <strong>Sandi acak</strong>. Operator login dengan nama pengguna + sandi dan hanya bisa membuka Check-in dan Daftar di Tempat. Setiap check-in dan pendaftaran di tempat tercatat atas nama akunnya.</p>
    </div>

    @if(session('credentials'))
        <section aria-labelledby="credHeading" class="rounded-2xl border-2 border-amber-400 bg-amber-50 p-5 text-xs print:border-0 print:bg-white">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 id="credHeading" class="text-sm font-extrabold text-slate-900">Sandi akun (hanya tampil sekali)</h2>
                <button type="button" onclick="window.print()" class="rounded-xl bg-slate-900 px-4 py-2 font-bold text-white hover:bg-slate-700 print:hidden">Cetak</button>
            </div>
            <p class="mt-1 text-amber-900 print:hidden">Cetak atau catat sekarang, lalu bagikan ke tiap petugas. Setelah halaman ini ditinggalkan, sandi tidak bisa dilihat lagi (hanya bisa direset).</p>
            <div class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach(session('credentials') as $credential)
                    <div class="rounded-xl border border-slate-300 bg-white p-3 break-inside-avoid">
                        <p class="font-extrabold text-slate-900">{{ $credential['name'] }}</p>
                        <p class="mt-1 text-slate-600">Nama pengguna: <span class="font-mono font-bold text-slate-900" translate="no">{{ $credential['username'] }}</span></p>
                        <p class="text-slate-600">Sandi: <span class="font-mono font-bold text-slate-900" translate="no">{{ $credential['password'] }}</span></p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section aria-labelledby="accountsHeading" class="rounded-2xl border border-slate-200 bg-white p-5 text-xs print:hidden">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <h2 id="accountsHeading" class="text-sm font-extrabold text-slate-900">Akun <span class="tabular-nums text-slate-500">({{ $operators->count() }})</span></h2>
            <div class="flex flex-wrap gap-2">
                <form method="POST" action="{{ route('admin.operators.generate') }}" class="flex items-center gap-2">
                    @csrf
                    <label for="genCount" class="font-semibold text-slate-600">Buat akun Meja sekaligus</label>
                    <input id="genCount" type="number" name="count" value="{{ $operators->isEmpty() ? 10 : 1 }}" min="1" max="30" class="w-16 rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                    <button type="submit" class="rounded-xl bg-[#16256F] px-4 py-2 font-bold text-white hover:bg-[#0E1A52]">Buat</button>
                </form>
            </div>
        </div>

        @if($operators->isEmpty())
            <p class="mt-4 text-slate-500">Belum ada akun. Klik <strong>Buat</strong> untuk membuat akun Meja 1 sampai Meja 10.</p>
        @else
            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[44rem] text-left">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th scope="col" class="px-3 py-2">Akun</th>
                            <th scope="col" class="px-3 py-2">Nama pengguna</th>
                            <th scope="col" class="px-3 py-2">Status</th>
                            <th scope="col" class="px-3 py-2">Login terakhir</th>
                            <th scope="col" class="px-3 py-2 text-right">Check-in</th>
                            <th scope="col" class="px-3 py-2 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($operators as $operator)
                            <tr>
                                <td class="px-3 py-2.5 font-bold text-slate-900">{{ $operator->name }}</td>
                                <td class="px-3 py-2.5 font-mono" translate="no">{{ $operator->username }}</td>
                                <td class="px-3 py-2.5">
                                    <span class="rounded-md px-2 py-0.5 font-bold {{ $operator->is_active ? 'bg-emerald-50 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ $operator->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                </td>
                                <td class="px-3 py-2.5 tabular-nums text-slate-600">{{ $operator->last_login_at?->translatedFormat('j M, H.i') ?? '–' }}</td>
                                <td class="px-3 py-2.5 text-right tabular-nums font-bold">{{ $checkIns[$operator->name] ?? 0 }}</td>
                                <td class="px-3 py-2.5">
                                    <div class="flex flex-wrap justify-end gap-2">
                                        <details class="relative" @if($errors->{"name{$operator->id}"}->any()) open @endif>
                                            <summary class="cursor-pointer list-none rounded-lg border border-slate-300 px-3 py-1.5 font-bold text-slate-700 hover:bg-slate-50">Ganti nama</summary>
                                            <form method="POST" action="{{ route('admin.operators.rename', $operator) }}" class="absolute right-0 z-10 mt-1 w-64 space-y-2 rounded-xl border border-slate-200 bg-white p-3 shadow-lg">
                                                @csrf
                                                <label for="nm{{ $operator->id }}" class="block font-semibold text-slate-600">Nama baru <span class="font-normal text-slate-500">(login tetap <span class="font-mono" translate="no">{{ $operator->username }}</span>)</span></label>
                                                <input id="nm{{ $operator->id }}" name="display_name" value="{{ $errors->{"name{$operator->id}"}->any() ? old('display_name') : $operator->name }}" maxlength="60" required autocomplete="off" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-sm">
                                                @error('display_name', "name{$operator->id}")<p class="font-semibold text-rose-700">{{ $message }}</p>@enderror
                                                <p class="text-slate-500">Check-in dan catatan lama akun ini ikut memakai nama baru.</p>
                                                <button type="submit" class="w-full rounded-lg bg-[#16256F] px-3 py-2 font-bold text-white hover:bg-[#0E1A52]">Simpan nama</button>
                                            </form>
                                        </details>
                                        <details class="relative" @if($errors->{"password{$operator->id}"}->any()) open @endif>
                                            <summary class="cursor-pointer list-none rounded-lg border border-slate-300 px-3 py-1.5 font-bold text-slate-700 hover:bg-slate-50">Ubah sandi</summary>
                                            <form method="POST" action="{{ route('admin.operators.password', $operator) }}" class="absolute right-0 z-10 mt-1 w-64 space-y-2 rounded-xl border border-slate-200 bg-white p-3 shadow-lg">
                                                @csrf
                                                <label for="pw{{ $operator->id }}" class="block font-semibold text-slate-600">Sandi baru {{ $operator->name }} <span class="font-normal text-slate-500">(min. 8 karakter)</span></label>
                                                <input id="pw{{ $operator->id }}" type="text" name="password" minlength="8" maxlength="100" required autocomplete="off" autocapitalize="none" spellcheck="false" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 font-mono text-sm">
                                                @error('password', "password{$operator->id}")<p class="font-semibold text-rose-700">{{ $message }}</p>@enderror
                                                <button type="submit" class="w-full rounded-lg bg-[#16256F] px-3 py-2 font-bold text-white hover:bg-[#0E1A52]">Simpan sandi</button>
                                            </form>
                                        </details>
                                        <form method="POST" action="{{ route('admin.operators.reset', $operator) }}" onsubmit="return confirm('Buat sandi acak baru untuk {{ $operator->name }}? Sandi lama langsung tidak berlaku.')">
                                            @csrf
                                            <button type="submit" class="rounded-lg border border-slate-300 px-3 py-1.5 font-bold text-slate-700 hover:bg-slate-50">Sandi acak</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.operators.toggle', $operator) }}">
                                            @csrf
                                            <button type="submit" class="rounded-lg border px-3 py-1.5 font-bold {{ $operator->is_active ? 'border-rose-300 text-rose-700 hover:bg-rose-50' : 'border-emerald-300 text-emerald-700 hover:bg-emerald-50' }}">{{ $operator->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.operators.store') }}" class="mt-5 grid gap-2 border-t border-slate-100 pt-4 sm:grid-cols-[1fr_1fr_1fr_auto] sm:items-end">
            @csrf
            <div>
                <label for="opName" class="block font-semibold text-slate-600">Tambah akun lain: nama</label>
                <input id="opName" name="name" value="{{ old('name') }}" placeholder="mis. Meja VIP" maxlength="60" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('name')<p class="mt-1 font-semibold text-rose-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="opUsername" class="block font-semibold text-slate-600">Nama pengguna (huruf kecil/angka)</label>
                <input id="opUsername" name="username" value="{{ old('username') }}" placeholder="mis. mejavip" maxlength="30" required autocapitalize="none" spellcheck="false" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono">
                @error('username')<p class="mt-1 font-semibold text-rose-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="opPassword" class="block font-semibold text-slate-600">Sandi <span class="font-normal text-slate-500">(kosongkan = acak)</span></label>
                <input id="opPassword" type="text" name="password" minlength="8" maxlength="100" autocomplete="off" autocapitalize="none" spellcheck="false" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono">
                @error('password')<p class="mt-1 font-semibold text-rose-700">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="rounded-xl border border-slate-300 px-4 py-2 font-bold text-slate-700 hover:bg-slate-50">Tambah</button>
        </form>
    </section>

    <section aria-labelledby="logLinkHeading" class="rounded-2xl border border-slate-200 bg-white p-5 text-xs print:hidden">
        <h2 id="logLinkHeading" class="text-sm font-extrabold text-slate-900">Link pantau kerja operator
            <span class="ml-1 rounded-md px-2 py-0.5 font-bold {{ $logToken ? 'bg-emerald-50 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ $logToken ? 'aktif' : 'mati' }}</span>
        </h2>
        <p class="mt-1 text-slate-500">Untuk koordinator yang perlu memantau rekap per meja dan catatan aktivitas tanpa login. Hanya bisa dilihat; nama pengguna dan sandi tidak tampil.</p>
        @if($logToken)
            <div class="mt-3 flex flex-col gap-2 sm:flex-row">
                <label for="logLink" class="sr-only">Link pantau kerja operator</label>
                <input id="logLink" type="text" readonly value="{{ route('monitor.operators', $logToken) }}" onclick="this.select()" class="min-w-0 flex-1 rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 font-mono text-[11px] text-slate-700">
                <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('logLink').value).then(() => { this.textContent = 'Tersalin ✓'; setTimeout(() => this.textContent = 'Salin link', 2000); })" class="rounded-xl bg-slate-900 px-4 py-2 font-bold text-white hover:bg-slate-700">Salin link</button>
                <a href="{{ route('monitor.operators', $logToken) }}" target="_blank" rel="noopener" class="rounded-xl border border-slate-300 px-4 py-2 text-center font-bold text-slate-700 hover:bg-slate-50">Buka</a>
            </div>
        @endif
        <div class="mt-3 flex flex-wrap gap-2">
            <form method="POST" action="{{ route('admin.operators.loglink.store') }}" @if($logToken) onsubmit="return confirm('Buat link baru? Link lama yang sudah dibagikan tidak bisa dibuka lagi.')" @endif>
                @csrf
                <button type="submit" class="rounded-xl bg-blue-700 px-4 py-2 font-bold text-white hover:bg-blue-800">{{ $logToken ? 'Buat link baru' : 'Aktifkan link pantau' }}</button>
            </form>
            @if($logToken)
                <form method="POST" action="{{ route('admin.operators.loglink.destroy') }}" onsubmit="return confirm('Matikan link pantau kerja operator?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-xl border border-rose-300 px-4 py-2 font-bold text-rose-700 hover:bg-rose-50">Matikan link</button>
                </form>
            @endif
        </div>
    </section>

    <section aria-labelledby="logHeading" class="rounded-2xl border border-slate-200 bg-white p-5 text-xs print:hidden">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <h2 id="logHeading" class="text-sm font-extrabold text-slate-900">Catatan aktivitas <span class="font-normal text-slate-500">(300 terakhir)</span></h2>
            <form method="GET" action="{{ route('admin.operators.index') }}" class="flex items-center gap-2">
                <label for="logActor" class="font-semibold text-slate-600">Pelaku</label>
                <select id="logActor" name="pelaku" onchange="this.form.submit()" class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                    <option value="">Semua</option>
                    @foreach($actors as $name)
                        <option value="{{ $name }}" @selected($actor === $name)>{{ $name }}</option>
                    @endforeach
                </select>
                <noscript><button type="submit" class="rounded-lg border px-3 py-1.5 font-bold">Terapkan</button></noscript>
            </form>
        </div>
        @if($logs->isEmpty())
            <p class="mt-4 text-slate-500">Belum ada aktivitas.</p>
        @else
            <div class="mt-3 overflow-x-auto">
                <table class="w-full min-w-[40rem] text-left">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th scope="col" class="px-3 py-2 w-32">Waktu</th>
                            <th scope="col" class="px-3 py-2 w-32">Pelaku</th>
                            <th scope="col" class="px-3 py-2 w-36">Aksi</th>
                            <th scope="col" class="px-3 py-2">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($logs as $log)
                            <tr>
                                <td class="px-3 py-2 tabular-nums text-slate-600 whitespace-nowrap">{{ $log->created_at?->translatedFormat('j M, H.i.s') }}</td>
                                <td class="px-3 py-2 font-bold text-slate-900">{{ $log->actor }}</td>
                                <td class="px-3 py-2">{{ $log->actionLabel() }}</td>
                                <td class="px-3 py-2 text-slate-700 break-words">{{ $log->description }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
