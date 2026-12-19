@extends('layouts.admin')

@section('title', 'Check-in')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem] items-start">
        <section aria-labelledby="checkinHeading" class="space-y-4 min-w-0">
            <form id="checkinSearch" method="GET" action="{{ route('admin.checkin.index') }}" role="search" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <h1 id="checkinHeading" class="text-lg font-extrabold text-slate-900">Check-in meja registrasi</h1>
                <label for="checkinQuery" class="sr-only">Cari peserta</label>
                <div class="mt-3 flex gap-2">
                    <input id="checkinQuery" name="q" type="search" value="{{ $search }}" autocomplete="off" spellcheck="false" autofocus
                           placeholder="Nama, instansi, email, atau kode SEZ-…"
                           class="flex-1 min-w-0 px-4 py-3 rounded-xl border border-slate-300 text-base focus:ring-2 focus:ring-[#16256F] focus:outline-none">
                    <button type="submit" class="px-5 rounded-xl bg-slate-900 hover:bg-slate-700 text-white text-sm font-bold">Cari</button>
                </div>
                <p class="mt-2 text-xs text-slate-500">
                    Ketik minimal {{ \App\Http\Controllers\AdminCheckInController::MIN_QUERY_LENGTH }} huruf, atau ketik kode registrasi lalu tekan Enter. Tekan Enter sekali lagi untuk check-in bila hanya ada satu hasil.
                    Tamu belum terdaftar? Pakai tab <a href="{{ route('admin.onsite.create') }}" class="font-bold text-[#16256F] underline">Daftar di Tempat</a>: tamu langsung tercatat hadir tanpa email.
                </p>
            </form>

            <div id="checkinNotice" role="status" aria-live="polite"></div>

            <div id="checkinResults">
                @if($search === '')
                    <p class="rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-8 text-center text-sm text-slate-500">Cari nama atau kode peserta yang datang.</p>
                @elseif(mb_strlen($search) < \App\Http\Controllers\AdminCheckInController::MIN_QUERY_LENGTH)
                    <p class="rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-8 text-center text-sm text-slate-500">Ketik minimal {{ \App\Http\Controllers\AdminCheckInController::MIN_QUERY_LENGTH }} huruf.</p>
                @elseif($results->isEmpty())
                    <p class="rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-8 text-center text-sm text-slate-600">
                        Tidak ada peserta yang cocok dengan “{{ $search }}”. Coba cari dengan instansi, email, atau sebagian nama.
                    </p>
                @else
                    <p class="text-xs font-semibold text-slate-500 tabular-nums">{{ $results->count() }} hasil untuk “{{ $search }}”</p>
                    <ul class="mt-2 space-y-2">
                        @foreach($results as $row)
                            @php($isCheckedIn = $row['checkedInAt'] !== null)
                            <li class="bg-white rounded-2xl border {{ $isCheckedIn ? 'border-emerald-300' : ($row['warning'] ? 'border-amber-300' : 'border-slate-200') }} shadow-sm p-4 flex flex-col sm:flex-row sm:items-center gap-3"
                                data-checkin-row data-ready="{{ $isCheckedIn ? '0' : '1' }}">
                                <div class="min-w-0 flex-1">
                                    <div class="text-base font-bold text-slate-900 break-words">{{ $row['name'] }}</div>
                                    @if($row['relation'])
                                        <div class="text-sm font-semibold text-blue-800">{{ $row['relation'] }}</div>
                                    @endif
                                    @if($row['detail'] !== '')
                                        <div class="text-sm text-slate-600 break-words">{{ $row['detail'] }}</div>
                                    @endif
                                    <div class="mt-1 text-xs text-slate-500 flex flex-wrap gap-x-3 gap-y-0.5">
                                        <span class="font-semibold text-slate-700">{{ $row['group'] }}</span>
                                        <span>{{ $row['seat'] }}</span>
                                        @if($row['extra'])<span class="font-semibold text-blue-800">{{ $row['extra'] }}</span>@elseif($row['companions'] > 0)<span>+{{ $row['companions'] }} pendamping</span>@endif
                                        @if($row['code'])<span class="font-mono" translate="no">{{ $row['code'] }}</span>@endif
                                    </div>
                                    @if($row['warning'] && ! $isCheckedIn)
                                        <div class="mt-1.5 text-xs font-bold text-amber-800">Perhatian: {{ $row['warning'] }}</div>
                                    @endif
                                </div>
                                <div class="shrink-0 sm:text-right">
                                    @if($isCheckedIn)
                                        <div class="text-sm font-bold text-emerald-700 tabular-nums">Sudah hadir · {{ $row['checkedInAt']->format('H.i') }}@if($row['checkedInBy']) <span class="font-semibold text-slate-500">· oleh {{ $row['checkedInBy'] }}</span>@endif</div>
                                        <form method="POST" action="{{ route('admin.checkin.undo', [$row['kind'], $row['id']]) }}" data-checkin-form
                                              data-confirm="Batalkan check-in {{ $row['name'] }}?">
                                            @csrf
                                            <button type="submit" class="mt-1 text-xs font-bold text-slate-500 hover:text-rose-700 underline">Batalkan check-in</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.checkin.store', [$row['kind'], $row['id']]) }}" data-checkin-form
                                              @if($row['warning']) data-confirm="{{ $row['name'] }}: {{ $row['warning'] }}. Tetap catat hadir?" @endif>
                                            @csrf
                                            <button type="submit" data-checkin-primary data-live-hold
                                                    class="w-full sm:w-auto px-6 py-3 rounded-xl text-sm font-extrabold text-white {{ $row['warning'] ? 'bg-amber-600 hover:bg-amber-700' : 'bg-emerald-600 hover:bg-emerald-700' }}">
                                                {{ $row['warning'] ? 'Check-in tetap' : 'Check-in' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>

        <aside class="space-y-4 lg:sticky lg:top-24">
            <section id="checkinStats" aria-labelledby="checkinStatsHeading" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm tabular-nums">
                <h2 id="checkinStatsHeading" class="text-sm font-extrabold text-slate-900">Kehadiran luring</h2>
                <p class="mt-2 text-3xl font-black text-slate-900">{{ $stats['checked'] }}<span class="text-base font-bold text-slate-500"> dari {{ $stats['expected'] }} hadir</span></p>
                @php($percent = $stats['expected'] > 0 ? min(100, (int) round($stats['checked'] / $stats['expected'] * 100)) : 0)
                <div class="mt-2 h-2 rounded-full bg-slate-100 overflow-hidden" role="progressbar" aria-label="Persentase hadir" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $percent }}">
                    <div class="h-full bg-emerald-600" style="width: {{ $percent }}%"></div>
                </div>
                <dl class="mt-3 space-y-1 text-xs">
                    @foreach($stats['groups'] as $group)
                        <div class="flex justify-between gap-3">
                            <dt class="text-slate-600">{{ $group['label'] }}</dt>
                            <dd class="font-bold text-slate-900">{{ $group['checked'] }} / {{ $group['expected'] }}</dd>
                        </div>
                    @endforeach
                </dl>
                <p class="mt-3 text-[11px] text-slate-500">Angka kedua = peserta disetujui yang hadir luring. Pendamping VIP dihitung di barisnya sendiri.</p>
                <a href="{{ route('admin.checkin.attended') }}" class="mt-3 inline-flex text-xs font-bold text-[#16256F] underline">Lihat semua yang sudah hadir</a>
            </section>

            <section id="checkinRecent" aria-labelledby="checkinRecentHeading" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <h2 id="checkinRecentHeading" class="text-sm font-extrabold text-slate-900">Baru check-in</h2>
                @if($recent->isEmpty())
                    <p class="mt-2 text-xs text-slate-500">Belum ada yang check-in.</p>
                @else
                    <ol class="mt-2 divide-y divide-slate-100 text-xs">
                        @foreach($recent as $row)
                            <li class="py-2 flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-900 break-words">{{ $row['name'] }}</div>
                                    <div class="text-slate-500 break-words">{{ $row['group'] }}</div>
                                </div>
                                <div class="shrink-0 text-right">
                                    <div class="font-bold text-slate-700 tabular-nums">{{ $row['checkedInAt']->format('H.i') }}</div>
                                    @if($row['checkedInBy'])<div class="text-[11px] text-slate-500">{{ $row['checkedInBy'] }}</div>@endif
                                    <form method="POST" action="{{ route('admin.checkin.undo', [$row['kind'], $row['id']]) }}" data-checkin-form
                                          data-confirm="Batalkan check-in {{ $row['name'] }}?">
                                        @csrf
                                        <button type="submit" class="text-[11px] font-bold text-slate-500 hover:text-rose-700 underline">Batalkan</button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </section>

            <section aria-labelledby="checkinBackupHeading" class="bg-white p-5 rounded-2xl border border-amber-300 shadow-sm text-xs">
                <h2 id="checkinBackupHeading" class="text-sm font-extrabold text-slate-900">Cadangan bila internet bermasalah</h2>
                <p class="mt-1 text-slate-600">Unduh keduanya sebelum acara mulai dan simpan di laptop meja registrasi.</p>
                <div class="mt-3 grid gap-2">
                    @if(\App\Http\Middleware\RestrictOperator::isOperator())
                        <a href="{{ route('admin.checkin.export') }}" class="block text-center px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold">Unduh daftar peserta (tanpa data kontak)</a>
                    @else
                        <a href="{{ route('admin.checkin.export') }}" class="block text-center px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold">Export Excel (daftar cetak)</a>
                    @endif
                    <a href="{{ route('admin.checkin.offline') }}" class="block text-center px-3 py-2 rounded-xl bg-[#16256F] hover:bg-[#0f1a52] text-white font-bold">Unduh versi offline (.html)</a>
                </div>
                @unless(\App\Http\Middleware\RestrictOperator::isOperator())
                <form method="POST" action="{{ route('admin.checkin.import') }}" enctype="multipart/form-data" class="mt-4 border-t border-slate-200 pt-3">
                    @csrf
                    <label for="offlineResult" class="block font-bold text-slate-800">Impor hasil offline (.csv)</label>
                    <input id="offlineResult" type="file" name="file" accept=".csv,text/csv" required class="mt-1.5 block w-full text-xs file:mr-2 file:px-3 file:py-1.5 file:rounded-lg file:border-0 file:bg-slate-100 file:font-bold">
                    @error('file')<p class="mt-1 text-rose-700 font-semibold">{{ $message }}</p>@enderror
                    <button type="submit" class="mt-2 w-full px-3 py-2 rounded-xl border border-slate-300 font-bold hover:bg-slate-50">Impor hasil</button>
                </form>
                @endunless
            </section>
        </aside>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const form = document.getElementById('checkinSearch');
            const input = document.getElementById('checkinQuery');
            const notice = document.getElementById('checkinNotice');
            const MIN = {{ \App\Http\Controllers\AdminCheckInController::MIN_QUERY_LENGTH }};
            const NOTICE_STYLES = {
                checked_in: 'border-emerald-300 bg-emerald-50 text-emerald-900',
                undone: 'border-slate-300 bg-white text-slate-800',
                already: 'border-amber-300 bg-amber-50 text-amber-900',
                error: 'border-rose-300 bg-rose-50 text-rose-900',
            };
            let requestId = 0;
            let debounce = null;

            function showNotice(status, message) {
                notice.innerHTML = '';
                const box = document.createElement('div');
                box.className = `rounded-xl border px-4 py-3 text-sm font-bold ${NOTICE_STYLES[status] || NOTICE_STYLES.undone}`;
                box.textContent = message;
                notice.appendChild(box);
            }

            function urlFor(query) {
                const url = new URL(form.action, window.location.origin);
                if (query) { url.searchParams.set('q', query); }
                return url;
            }

            // Ambil ulang halaman yang sama lalu tukar bagian yang berubah (hasil, angka, daftar baru check-in)
            async function refresh(regions) {
                const id = ++requestId;
                const url = urlFor(input.value.trim());
                const response = await fetch(url, { headers: { Accept: 'text/html' }, cache: 'no-store', credentials: 'same-origin' });
                if (!response.ok || response.redirected) { throw new Error('refresh'); }
                const fresh = new DOMParser().parseFromString(await response.text(), 'text/html');
                if (id !== requestId) { return false; }
                regions.forEach(selector => {
                    const next = fresh.querySelector(selector);
                    if (next) { document.querySelector(selector)?.replaceWith(next); }
                });
                window.history.replaceState(null, '', url);
                return true;
            }

            function focusSingleResult() {
                const ready = [...document.querySelectorAll('#checkinResults [data-checkin-row][data-ready="1"] [data-checkin-primary]')];
                if (ready.length === 1) { ready[0].focus(); }
            }

            async function search(focusResult) {
                const query = input.value.trim();
                if (query !== '' && query.length < MIN) { return; }
                try {
                    if (await refresh(['#checkinResults']) && focusResult) { focusSingleResult(); }
                } catch (error) {
                    showNotice('error', 'Pencarian gagal. Periksa koneksi internet, lalu coba lagi.');
                }
            }

            input.addEventListener('input', () => {
                clearTimeout(debounce);
                debounce = setTimeout(() => search(false), 300);
            });

            form.addEventListener('submit', event => {
                event.preventDefault();
                clearTimeout(debounce);
                search(true);
            });

            document.addEventListener('submit', async event => {
                const actionForm = event.target.closest('[data-checkin-form]');
                if (!actionForm) { return; }
                event.preventDefault();
                if (actionForm.dataset.confirm && !confirm(actionForm.dataset.confirm)) { return; }

                const button = actionForm.querySelector('button');
                button.disabled = true;
                try {
                    const response = await fetch(actionForm.action, {
                        method: 'POST',
                        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': actionForm.querySelector('[name="_token"]').value },
                        credentials: 'same-origin',
                    });
                    if (response.status === 401 || response.status === 419) {
                        showNotice('error', 'Sesi admin habis. Muat ulang halaman, lalu login lagi.');
                        return;
                    }
                    if (!response.ok) { throw new Error('save'); }
                    const result = await response.json();
                    showNotice(result.status, result.message);
                    await refresh(['#checkinResults', '#checkinStats', '#checkinRecent']);
                    if (result.status === 'checked_in' || result.status === 'already') {
                        input.focus();
                        input.select();
                    }
                } catch (error) {
                    button.disabled = false;
                    showNotice('error', 'Gagal menyimpan. Periksa koneksi internet, lalu coba lagi.');
                }
            });
        })();
    </script>
    @include('admin.partials.live-update', ['liveKey' => 'checkins', 'liveRegions' => ['#checkinStats', '#checkinRecent', '#checkinResults']])
@endpush
