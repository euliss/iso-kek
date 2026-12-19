@extends('layouts.admin')

@section('title', 'Sudah hadir')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <a href="{{ route('admin.checkin.index') }}" class="text-xs font-bold text-[#16256F] underline">Kembali ke meja check-in</a>
            <h1 class="mt-2 text-lg font-extrabold text-slate-900">Daftar yang sudah hadir</h1>
        </div>
        <a href="{{ route('admin.checkin.export') }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">{{ \App\Http\Middleware\RestrictOperator::isOperator() ? 'Unduh daftar peserta (tanpa data kontak)' : 'Export Excel' }}</a>
    </div>

    {{-- Ringkasan: angka besar + jumlah hadir per kelompok, sekaligus filter --}}
    <section id="attendedSummary" aria-label="Ringkasan kehadiran" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm tabular-nums">
        <p class="text-3xl font-black text-slate-900">{{ $stats['checked'] }}<span class="text-base font-bold text-slate-500"> orang hadir dari {{ $stats['expected'] }} yang diharapkan</span></p>
        <p class="mt-1 text-xs text-slate-500">Data per {{ now()->format('H.i') }} WIB, diperbarui otomatis.</p>
        <nav aria-label="Filter kelompok" class="mt-4 flex flex-wrap gap-2 text-xs font-bold">
            <a href="{{ route('admin.checkin.attended', array_filter(['q' => $search, 'urut' => $sort === 'nama' ? 'nama' : null])) }}"
               @if($group === null) aria-current="page" @endif
               class="px-3 py-1.5 rounded-full border {{ $group === null ? 'bg-slate-900 border-slate-900 text-white' : 'border-slate-300 text-slate-700 hover:bg-slate-50' }}">
                Semua · {{ $stats['checked'] }}
            </a>
            @foreach($stats['groups'] as $key => $item)
                <a href="{{ route('admin.checkin.attended', array_filter(['kelompok' => $key, 'q' => $search, 'urut' => $sort === 'nama' ? 'nama' : null])) }}"
                   @if($group === $key) aria-current="page" @endif
                   class="px-3 py-1.5 rounded-full border {{ $group === $key ? 'bg-slate-900 border-slate-900 text-white' : 'border-slate-300 text-slate-700 hover:bg-slate-50' }}">
                    {{ $item['label'] }} · {{ $item['checked'] }}
                </a>
            @endforeach
        </nav>
    </section>

    <form method="GET" action="{{ route('admin.checkin.attended') }}" role="search" class="flex flex-wrap gap-2 text-sm">
        @if($group)<input type="hidden" name="kelompok" value="{{ $group }}">@endif
        <label for="attendedSearch" class="sr-only">Cari yang sudah hadir</label>
        <input id="attendedSearch" name="q" type="search" value="{{ $search }}" autocomplete="off" spellcheck="false" placeholder="Cari nama, instansi, atau kode…"
               class="flex-1 min-w-[12rem] px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#16256F] focus:outline-none">
        <label for="attendedSort" class="sr-only">Urutkan</label>
        <select id="attendedSort" name="urut" onchange="this.form.submit()" class="px-3 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
            <option value="jam" @selected($sort === 'jam')>Terbaru hadir</option>
            <option value="nama" @selected($sort === 'nama')>Nama A–Z</option>
        </select>
        <button type="submit" class="px-5 rounded-xl bg-slate-900 hover:bg-slate-700 text-white font-bold">Cari</button>
    </form>

    <section id="attendedList" aria-label="Daftar yang sudah hadir" class="space-y-3">
        @if($attended->isEmpty())
            <p class="rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-8 text-center text-sm text-slate-500">
                {{ $search !== '' || $group ? 'Tidak ada yang hadir dengan filter ini.' : 'Belum ada yang check-in.' }}
            </p>
        @else
            <p class="text-xs font-semibold text-slate-500 tabular-nums">
                Menampilkan {{ $attended->firstItem() }}–{{ $attended->lastItem() }} dari {{ $attended->total() }} orang
            </p>
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <table class="w-full text-left text-xs stack">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-[11px]">
                        <tr>
                            <th scope="col" class="py-2.5 px-4 w-12 text-right">No</th>
                            <th scope="col" class="py-2.5 px-4 w-20">Jam</th>
                            <th scope="col" class="py-2.5 px-4">Nama</th>
                            <th scope="col" class="py-2.5 px-4">Jabatan · Instansi</th>
                            <th scope="col" class="py-2.5 px-4">Kelompok</th>
                            <th scope="col" class="py-2.5 px-4">Kode</th>
                            <th scope="col" class="py-2.5 px-4">Dicatat oleh</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($attended as $row)
                            <tr>
                                <td data-l="No" class="py-2.5 px-4 text-right tabular-nums text-slate-500">{{ $attended->firstItem() + $loop->index }}</td>
                                <td data-l="Jam" class="py-2.5 px-4 font-bold tabular-nums whitespace-nowrap">{{ $row['checkedInAt']->format('H.i') }}</td>
                                <td data-l="Nama" class="py-2.5 px-4">
                                    <div class="font-bold text-slate-900 break-words">{{ $row['name'] }}</div>
                                    @if($row['relation'])<div class="text-blue-800 font-semibold break-words">{{ $row['relation'] }}</div>@endif
                                </td>
                                <td data-l="Jabatan · Instansi" class="py-2.5 px-4 text-slate-600 break-words">{{ $row['detail'] }}</td>
                                <td data-l="Kelompok" class="py-2.5 px-4 text-slate-700">{{ $row['group'] }}</td>
                                <td data-l="Kode" class="py-2.5 px-4 font-mono text-[11px] text-slate-500" translate="no">{{ $row['code'] ?? '–' }}</td>
                                <td data-l="Dicatat oleh" class="py-2.5 px-4 text-slate-600">{{ $row['checkedInBy'] ?? '–' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div>{{ $attended->links() }}</div>
        @endif
    </section>

    <style>
        @media (max-width: 640px) {
            table.stack thead { display: none; }
            table.stack tr { display: grid; padding: 10px 16px; }
            table.stack td { display: flow-root; padding: 2px 0; padding-inline-start: 7em; text-align: start; }
            table.stack td::before { content: attr(data-l); float: inline-start; width: 6.5em; margin-inline-start: -7em; color: #64748b; font-weight: 600; }
        }
    </style>
@endsection

@push('scripts')
    @include('admin.partials.live-update', ['liveKey' => 'checkins', 'liveRegions' => ['#attendedSummary', '#attendedList']])
@endpush
