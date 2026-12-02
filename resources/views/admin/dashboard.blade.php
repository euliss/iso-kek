<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS Dashboard – Indonesia SEZ Business Forum 2026</title>
    <link rel="icon" type="image/x-icon" href="/favicon.ico?v=isbf2026">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">

    <!-- Top Admin Bar -->
    <header class="bg-[#16256F] bg-[url('/img/kv-bg-2027.jpg')] bg-cover bg-center text-white sticky top-0 z-30 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img class="h-8 w-auto object-contain brightness-0 invert" src="/img/logo-denas-01-sm.png" width="334" height="96" alt="Dewan Nasional KEK">
                <span class="h-7 w-px bg-white/60" aria-hidden="true"></span>
                <img class="h-9 w-auto object-contain" src="/img/logo-isbf-2026-white.png" width="398" height="480" alt="Indonesia SEZ Business Forum 2026">
                <span class="font-extrabold text-xs sm:text-sm tracking-tight text-white uppercase">Indonesia SEZ Business Forum 2026 – CMS Panitia</span>
            </div>

            <div class="flex items-center gap-4 text-xs font-semibold">
                <a href="{{ route('landing') }}" target="_blank" class="text-blue-100 hover:text-white flex items-center gap-1 font-bold">
                    <span>Lihat Halaman Publik</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-full bg-black/20 hover:bg-black/40 text-white font-bold transition-colors cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>
    @include('admin.partials.nav')

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        @if(session('success'))
            <div role="status" class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-xs font-semibold">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div role="alert" class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-xs font-semibold">{{ $errors->first() }}</div>
        @endif

        <!-- Toast Notification Area -->
        <div id="toastNotification" class="fixed top-20 right-6 z-50 hidden" role="status" aria-live="polite">
            <div class="bg-slate-900 text-white px-5 py-3 rounded-2xl shadow-2xl flex items-center gap-3 border border-slate-700 text-xs font-semibold">
                <span id="toastIcon" aria-hidden="true">✅</span>
                <span id="toastMessage">Pembaruan berhasil!</span>
            </div>
        </div>

        <!-- Metric KPI Cards Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-4 tabular-nums">
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
                <div class="text-[11px] font-bold uppercase text-slate-400">Total Pendaftar</div>
                <div class="text-2xl font-black text-slate-900 mt-1">{{ $metrics['total'] }}</div>
                <div class="text-[10px] text-slate-500 mt-1">Seluruh partisipan</div>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-blue-200 bg-blue-50/30 shadow-sm">
                <div class="text-[11px] font-bold uppercase text-blue-600">Umum</div>
                <div class="text-2xl font-black text-blue-900 mt-1">{{ $metrics['umum'] }}</div>
                <div class="text-[10px] text-blue-700 mt-1">Form publik</div>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-teal-200 bg-teal-50/30 shadow-sm">
                <div class="text-[11px] font-bold uppercase text-teal-700">Media</div>
                <div class="text-2xl font-black text-teal-900 mt-1">{{ $metrics['media'] }}</div>
                <div class="text-[10px] text-teal-700 mt-1">Jurnalis &amp; redaksi</div>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-amber-200 bg-amber-50/30 shadow-sm">
                <div class="text-[11px] font-bold uppercase text-amber-700">Investor</div>
                <div class="text-2xl font-black text-amber-900 mt-1">{{ $metrics['investor'] }}</div>
                <div class="text-[10px] text-amber-800 mt-1">Form publik</div>
            </div>

            <a href="{{ route('admin.dashboard', ['status' => 'under_review']) }}" class="block bg-white p-4 rounded-2xl border border-amber-300 bg-amber-50/40 shadow-sm hover:border-amber-500">
                <div class="text-[11px] font-bold uppercase text-amber-700">Menunggu Verifikasi</div>
                <div class="text-2xl font-black text-amber-700 mt-1 tabular-nums">{{ $metrics['under_review'] }}</div>
                <div class="text-[10px] text-slate-500 mt-1">Perlu diverifikasi</div>
            </a>

            <a href="{{ route('admin.dashboard', ['status' => 'approved']) }}" class="block bg-white p-4 rounded-2xl border border-slate-200 shadow-sm hover:border-emerald-400">
                <div class="text-[11px] font-bold uppercase text-emerald-600">Disetujui</div>
                <div class="text-2xl font-black text-emerald-700 mt-1 tabular-nums">{{ $metrics['approved'] }}</div>
                <div class="text-[10px] text-slate-500 mt-1">Di antaranya daring: {{ $metrics['approved_online'] }}</div>
            </a>

            <div class="bg-white p-4 rounded-2xl border border-indigo-200 bg-indigo-50/30 shadow-sm">
                <div class="text-[11px] font-bold uppercase text-indigo-700">Hadir Onsite</div>
                <div class="text-2xl font-black text-indigo-900 mt-1">{{ $metrics['checked_in'] }}</div>
                <div class="text-[10px] text-indigo-700 mt-1">Sudah check-in meja</div>
            </div>
        </div>

        <!-- Filter & Action Bar -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-3 flex-1">
                    <!-- Search Input -->
                    <div class="relative flex-1 min-w-[220px]">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, instansi, atau ID…" aria-label="Cari pendaftar"
                            class="w-full pl-9 pr-4 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-blue-600 focus:outline-none">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>

                    <!-- Type Filter -->
                    <select name="type" aria-label="Filter kategori" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 focus:ring-2 focus:ring-blue-600">
                        <option value="all" {{ request('type') == 'all' ? 'selected' : '' }}>Semua Kategori</option>
                        <option value="umum" {{ request('type') == 'umum' ? 'selected' : '' }}>Hanya Umum</option>
                        <option value="investor" {{ request('type') == 'investor' ? 'selected' : '' }}>Hanya Investor</option>
                        <option value="media" {{ request('type') == 'media' ? 'selected' : '' }}>Hanya Media</option>
                    </select>

                    <!-- Status Filter -->
                    <select name="status" aria-label="Filter status" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 focus:ring-2 focus:ring-blue-600">
                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua Status</option>
                        @foreach(\App\Models\Registration::STATUSES as $statusKey => $statusLabel)
                            <option value="{{ $statusKey }}" @selected(request('status') === $statusKey)>{{ $statusLabel }}</option>
                        @endforeach
                    </select>

                    <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-xs font-bold hover:bg-slate-700 transition-colors">
                        Filter
                    </button>
                    @if(request()->hasAny(['search', 'type', 'status']))
                        <a href="{{ route('admin.dashboard') }}" class="text-xs text-slate-500 hover:text-slate-800 underline">Reset</a>
                    @endif
                </div>

                <!-- Export Excel Button & status antrean email -->
                <div class="flex flex-col items-stretch md:items-end gap-1.5">
                    <a href="{{ route('admin.export.excel', request()->all()) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-600/20 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span>Tarik Data Excel (.xlsx)</span>
                    </a>
                    <div class="text-[10px] font-semibold text-slate-500" title="Email blasting yang masih menunggu dikirim / gagal setelah 3x percobaan">
                        📨 Antrean email: <span class="text-slate-800">{{ $mailQueue['pending'] }} menunggu</span>
                        @if($mailQueue['failed'] > 0)
                            · <span class="text-rose-600">{{ $mailQueue['failed'] }} gagal</span>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- Master Data Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                            <th class="py-3 pl-4 pr-1 w-8">
                                <input type="checkbox" id="checkAllPage" onchange="toggleAllOnPage(this.checked)" title="Pilih semua di halaman ini" class="rounded border-slate-300 text-blue-700 focus:ring-blue-600 cursor-pointer">
                            </th>
                            <th class="py-3 px-4">No</th>
                            <th class="py-3 px-4">ID Registrasi</th>
                            <th class="py-3 px-4">Nama Lengkap & Kontak</th>
                            <th class="py-3 px-4">Instansi & Jabatan</th>
                            <th class="py-3 px-4">Kategori / Sektor</th>
                            <th class="py-3 px-4">Kehadiran</th>
                            <th class="py-3 px-4">Status Verifikasi</th>
                            <th class="py-3 px-4 text-center">Check-in Onsite</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($registrations as $index => $item)
                            <tr class="hover:bg-slate-50/80 transition-colors" id="row-{{ $item->id }}">
                                <td class="py-3 pl-4 pr-1">
                                    <input type="checkbox" class="blast-check rounded border-slate-300 text-blue-700 focus:ring-blue-600 cursor-pointer"
                                        value="{{ $item->id }}" data-name="{{ $item->full_name }}" data-email="{{ $item->email }}" data-code="{{ $item->reg_code }}"
                                        onchange="toggleOne(this)">
                                </td>
                                <td class="py-3 px-4 text-slate-400 font-medium">{{ $registrations->firstItem() + $index }}</td>
                                <td class="py-3 px-4">
                                    <span class="font-mono font-bold text-blue-900 bg-blue-50 px-2 py-0.5 rounded border border-blue-100">
                                        {{ $item->reg_code }}
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-bold text-slate-900 text-sm">{{ $item->full_name }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $item->email }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $item->phone }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-slate-800">{{ $item->organization }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $item->job_title }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    @if($item->type === 'investor')
                                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 uppercase mb-1">
                                            INVESTOR
                                        </span>
                                        <div class="text-[11px] text-slate-600 font-medium">{{ config("forum.business_sectors.{$item->business_sector}.0", $item->business_sector ?? '-') }}</div>
                                    @elseif($item->type === 'media')
                                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-teal-100 text-teal-800 uppercase mb-1">
                                            MEDIA
                                        </span>
                                        <div class="text-[11px] text-slate-600">{{ config("forum.media_types.{$item->media_type}.0", $item->media_type ?? '-') }} · {{ $item->media_desk ?? '-' }}</div>
                                    @else
                                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-800 uppercase mb-1">
                                            UMUM
                                        </span>
                                        <div class="text-[11px] text-slate-600">{{ config("forum.institution_types.{$item->category_type}.0", $item->category_type ?? '-') }}</div>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    <span class="font-semibold uppercase text-slate-700">
                                        {{ $item->attendance_type }}
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    @php
                                        $statusStyle = match ($item->status) {
                                            'approved', 'confirmed' => $item->attendance_type === 'daring' ? 'bg-sky-50 text-sky-700 border-sky-300' : 'bg-emerald-50 text-emerald-700 border-emerald-300',
                                            default => 'bg-amber-50 text-amber-700 border-amber-300',
                                        };
                                    @endphp
                                    <span class="inline-block px-2 py-0.5 rounded-lg border text-[11px] font-bold {{ $statusStyle }}">{{ $item->statusLabel() }}</span>
                                    @if($item->decided_at)
                                        <div class="text-[10px] text-slate-400 mt-0.5 tabular-nums">{{ $item->decided_at->format('d/m H:i') }}</div>
                                    @endif
                                    <div class="mt-1.5 flex gap-1">
                                        @if($item->status !== 'approved')
                                            <form method="POST" action="{{ route('admin.registrations.decide') }}">
                                                @csrf
                                                <input type="hidden" name="ids[]" value="{{ $item->id }}">
                                                <button type="submit" name="decision" value="approve" class="px-2 py-1 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold">Setujui</button>
                                            </form>
                                        @endif
                                        @if(! ($item->status === 'approved' && $item->attendance_type === 'daring'))
                                            <form method="POST" action="{{ route('admin.registrations.decide') }}" onsubmit="return confirm('Setujui {{ $item->reg_code }} sebagai peserta daring? Email pemberitahuan akan dikirim.')">
                                                @csrf
                                                <input type="hidden" name="ids[]" value="{{ $item->id }}">
                                                <button type="submit" name="decision" value="online" class="px-2 py-1 rounded-md border border-sky-300 text-sky-700 hover:bg-sky-50 text-[11px] font-bold">Alihkan ke daring</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <button onclick="toggleCheckIn({{ $item->id }})" id="checkin-btn-{{ $item->id }}"
                                        class="px-3 py-1 rounded-lg text-xs font-bold transition-colors
                                        {{ $item->is_checked_in ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                        {{ $item->is_checked_in ? '✓ Hadir' : 'Belum' }}
                                    </button>
                                </td>
                                <td class="py-3 px-4 text-right whitespace-nowrap">
                                    <button onclick="deleteParticipant({{ $item->id }}, '{{ $item->reg_code }}')" class="p-1.5 rounded-lg text-rose-500 hover:bg-rose-50 transition-colors" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="py-8 text-center text-slate-400">
                                    Belum ada data pendaftar yang cocok dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($registrations->hasPages())
                <div class="p-4 border-t border-slate-200">
                    {{ $registrations->links() }}
                </div>
            @endif
        </div>
    </main>


    <!-- Bar Pilihan Blasting (muncul bila ada peserta dipilih) -->
    <div id="blastBar" class="hidden fixed bottom-5 left-1/2 -translate-x-1/2 z-40 bg-slate-900 text-white rounded-2xl shadow-2xl border border-slate-700 px-5 py-3 flex items-center gap-4 text-xs font-semibold">
        <span><span id="blastCount">0</span> peserta dipilih</span>
        <button type="button" onclick="clearSelection()" class="text-slate-300 hover:text-white underline">Kosongkan</button>
        <button type="button" onclick="decideSelected('approve')" class="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-white font-extrabold">
            Setujui terpilih
        </button>
        <button type="button" onclick="decideSelected('online')" class="px-4 py-2 rounded-xl border border-sky-300 text-sky-100 hover:bg-sky-900/40 font-extrabold">
            Alihkan ke daring
        </button>
        <button type="button" onclick="openBlastModal()" class="px-4 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 font-extrabold">
            Kirim Email
        </button>
    </div>

    <form id="bulkDecisionForm" method="POST" action="{{ route('admin.registrations.decide') }}" class="hidden">
        @csrf
        <input type="hidden" name="decision" id="bulkDecision">
    </form>

    <!-- Modal Tulis Email Blasting -->
    <div id="blastModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[92vh] flex flex-col">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="font-extrabold text-slate-900 text-sm">Kirim Email ke Peserta</h2>
                    <p class="text-[11px] text-slate-500">Dikirim dari {{ config('mail.from.address') }} · jeda 3 detik per email</p>
                </div>
                <button type="button" onclick="closeBlastModal()" aria-label="Tutup" class="text-slate-400 hover:text-slate-700 text-xl leading-none">&times;</button>
            </div>

            <div class="px-6 py-4 space-y-4 overflow-y-auto text-xs">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="font-bold text-slate-700 uppercase">Penerima (<span id="blastModalCount">0</span>)</label>
                        <span class="text-[10px] text-slate-400">Klik × untuk mengeluarkan dari daftar</span>
                    </div>
                    <div id="blastRecipients" class="max-h-32 overflow-y-auto border border-slate-200 rounded-xl p-2 flex flex-wrap gap-1.5 bg-slate-50"></div>
                </div>

                <div>
                    <label for="blastSubject" class="block font-bold text-slate-700 uppercase mb-1">Subjek *</label>
                    <input type="text" id="blastSubject" maxlength="200" placeholder="[Indonesia SEZ Business Forum 2026] Informasi untuk {nama}"
                        class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-600 focus:outline-none">
                </div>

                <div>
                    <label for="blastBody" class="block font-bold text-slate-700 uppercase mb-1">Isi Pesan *</label>
                    <textarea id="blastBody" rows="9" maxlength="10000"
                        class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-600 focus:outline-none leading-relaxed"
                        placeholder="Yth. Bapak/Ibu {nama},&#10;&#10;Tulis pesan Anda di sini...&#10;&#10;Hormat kami,&#10;Panitia Indonesia SEZ Business Forum 2026"></textarea>
                    <div class="mt-1.5 flex flex-wrap items-center gap-1.5 text-[10px] text-slate-500">
                        <span>Sisipkan data peserta:</span>
                        <button type="button" onclick="insertPlaceholder('{nama}')" class="px-2 py-0.5 rounded bg-blue-50 text-blue-800 font-mono font-bold border border-blue-100">{nama}</button>
                        <button type="button" onclick="insertPlaceholder('{kode}')" class="px-2 py-0.5 rounded bg-blue-50 text-blue-800 font-mono font-bold border border-blue-100">{kode}</button>
                        <button type="button" onclick="insertPlaceholder('{instansi}')" class="px-2 py-0.5 rounded bg-blue-50 text-blue-800 font-mono font-bold border border-blue-100">{instansi}</button>
                        <button type="button" onclick="insertPlaceholder('{jabatan}')" class="px-2 py-0.5 rounded bg-blue-50 text-blue-800 font-mono font-bold border border-blue-100">{jabatan}</button>
                    </div>
                </div>

                <div class="bg-amber-50 border border-amber-200 text-amber-800 rounded-xl px-3 py-2 text-[11px] leading-relaxed">
                    ⚠️ Email yang sudah masuk antrean <strong>tidak bisa dibatalkan</strong> dari halaman ini. Biasakan klik <strong>Kirim Uji</strong> dulu untuk melihat hasilnya di inbox panitia.
                </div>
            </div>

            <div class="px-6 py-4 border-t border-slate-200 flex flex-col sm:flex-row justify-end gap-2">
                <button type="button" id="blastTestBtn" onclick="sendBlast(true)" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 font-bold text-xs">
                    Kirim Uji ke Panitia
                </button>
                <button type="button" id="blastSendBtn" onclick="sendBlast(false)" class="px-5 py-2.5 rounded-xl bg-[#16256F] hover:bg-[#0E1A52] text-white font-bold text-xs">
                    Kirim ke <span id="blastSendCount">0</span> Peserta
                </button>
            </div>
        </div>
    </div>

    <!-- AJAX Scripts -->
    <script>
        function showToast(msg, icon = '✅') {
            const toast = document.getElementById('toastNotification');
            document.getElementById('toastMessage').textContent = msg;
            document.getElementById('toastIcon').textContent = icon;
            toast.classList.remove('hidden');
            setTimeout(() => {
                toast.classList.add('hidden');
            }, 3000);
        }

        // Setujui / alihkan ke daring semua peserta yang dipilih (pilihan yang sama dengan bar Kirim Email)
        function decideSelected(decision) {
            const ids = Object.keys(blastSelection);
            if (ids.length === 0) return;
            const action = decision === 'approve' ? 'Setujui' : 'Setujui sebagai peserta daring';
            if (!confirm(`${action} ${ids.length} pendaftar terpilih? Email pemberitahuan akan dikirim ke masing-masing pendaftar.`)) return;

            const form = document.getElementById('bulkDecisionForm');
            form.querySelectorAll('input[name="ids[]"]').forEach(input => input.remove());
            ids.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = id;
                form.appendChild(input);
            });
            document.getElementById('bulkDecision').value = decision;
            blastSelection = {};
            saveSelection();
            form.submit();
        }

        async function toggleCheckIn(id) {
            try {
                const res = await fetch(`/admin/registrations/${id}/check-in`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (data.success) {
                    const btn = document.getElementById(`checkin-btn-${id}`);
                    if (data.is_checked_in) {
                        btn.className = 'px-3 py-1 rounded-lg text-xs font-bold transition-colors bg-indigo-600 text-white';
                        btn.textContent = '✓ Hadir';
                    } else {
                        btn.className = 'px-3 py-1 rounded-lg text-xs font-bold transition-colors bg-slate-100 text-slate-600 hover:bg-slate-200';
                        btn.textContent = 'Belum';
                    }
                    showToast(data.message, '📍');
                }
            } catch (e) {
                alert('Gagal check in peserta');
            }
        }

        async function deleteParticipant(id, code) {
            if (!confirm(`Apakah Anda yakin ingin menghapus data peserta ${code}?`)) return;

            try {
                const res = await fetch(`/admin/registrations/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (data.success) {
                    document.getElementById(`row-${id}`).remove();
                    delete blastSelection[id];
                    saveSelection();
                    showToast(data.message, '🗑️');
                }
            } catch (e) {
                alert('Gagal menghapus data');
            }
        }

        // ===== Email Blasting: pilihan disimpan di browser supaya tetap ada saat pindah halaman/filter =====
        const BLAST_KEY = 'isoKekBlastSelection';
        let blastSelection = loadSelection();

        function loadSelection() {
            try {
                return JSON.parse(localStorage.getItem(BLAST_KEY) || '{}');
            } catch (e) {
                return {};
            }
        }

        function saveSelection() {
            try {
                localStorage.setItem(BLAST_KEY, JSON.stringify(blastSelection));
            } catch (e) { /* storage penuh/dinonaktifkan: pilihan hanya bertahan di halaman ini */ }
            renderSelection();
        }

        function toggleOne(checkbox) {
            if (checkbox.checked) {
                blastSelection[checkbox.value] = { name: checkbox.dataset.name, email: checkbox.dataset.email, code: checkbox.dataset.code };
            } else {
                delete blastSelection[checkbox.value];
            }
            saveSelection();
        }

        function toggleAllOnPage(checked) {
            document.querySelectorAll('.blast-check').forEach(cb => {
                cb.checked = checked;
                if (checked) {
                    blastSelection[cb.value] = { name: cb.dataset.name, email: cb.dataset.email, code: cb.dataset.code };
                } else {
                    delete blastSelection[cb.value];
                }
            });
            saveSelection();
        }

        function clearSelection() {
            blastSelection = {};
            saveSelection();
        }

        function removeFromSelection(id) {
            delete blastSelection[id];
            saveSelection();
            if (Object.keys(blastSelection).length === 0) {
                closeBlastModal();
            }
        }

        function renderSelection() {
            const ids = Object.keys(blastSelection);
            const count = ids.length;

            document.querySelectorAll('.blast-check').forEach(cb => { cb.checked = !!blastSelection[cb.value]; });
            const pageBoxes = document.querySelectorAll('.blast-check');
            const checkAll = document.getElementById('checkAllPage');
            if (checkAll) {
                checkAll.checked = pageBoxes.length > 0 && [...pageBoxes].every(cb => cb.checked);
            }

            document.getElementById('blastBar').classList.toggle('hidden', count === 0);
            ['blastCount', 'blastModalCount', 'blastSendCount'].forEach(id => {
                const el = document.getElementById(id);
                if (el) { el.textContent = count; }
            });

            const list = document.getElementById('blastRecipients');
            list.innerHTML = '';
            ids.forEach(id => {
                const person = blastSelection[id];
                const chip = document.createElement('span');
                chip.className = 'inline-flex items-center gap-1 bg-white border border-slate-200 rounded-lg pl-2 pr-1 py-0.5 text-[11px]';
                chip.title = person.email;
                const label = document.createElement('span');
                label.textContent = person.name;
                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'text-slate-400 hover:text-rose-600 px-1 font-bold';
                remove.textContent = '×';
                remove.onclick = () => removeFromSelection(id);
                chip.append(label, remove);
                list.appendChild(chip);
            });
        }

        function openBlastModal() {
            if (Object.keys(blastSelection).length === 0) return;
            document.getElementById('blastModal').classList.remove('hidden');
        }

        function closeBlastModal() {
            document.getElementById('blastModal').classList.add('hidden');
        }

        function insertPlaceholder(tag) {
            const area = document.getElementById('blastBody');
            const start = area.selectionStart ?? area.value.length;
            area.value = area.value.slice(0, start) + tag + area.value.slice(area.selectionEnd ?? start);
            area.focus();
            area.selectionStart = area.selectionEnd = start + tag.length;
        }

        async function sendBlast(isTest) {
            const ids = Object.keys(blastSelection).map(Number);
            const subject = document.getElementById('blastSubject').value.trim();
            const body = document.getElementById('blastBody').value.trim();

            if (ids.length === 0) { alert('Belum ada peserta yang dipilih.'); return; }
            if (!subject || !body) { alert('Subjek dan isi pesan wajib diisi.'); return; }
            if (ids.length > 500) { alert('Maksimal 500 penerima sekali kirim (batas harian Gmail ±2.000). Kurangi pilihan dulu.'); return; }
            if (!isTest && !confirm(`Kirim email "${subject}" ke ${ids.length} peserta?\n\nSetelah masuk antrean, pengiriman tidak bisa dibatalkan.`)) return;

            const btn = document.getElementById(isTest ? 'blastTestBtn' : 'blastSendBtn');
            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.textContent = 'Mengirim...';

            try {
                const res = await fetch('{{ route('admin.blast') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ ids, subject, body, test: isTest })
                });
                const data = await res.json().catch(() => ({}));

                if (res.ok && data.success) {
                    showToast(data.message, isTest ? '🧪' : '📨');
                    if (!isTest) {
                        clearSelection();
                        closeBlastModal();
                        document.getElementById('blastSubject').value = '';
                        document.getElementById('blastBody').value = '';
                        setTimeout(() => { window.location.href = data.campaign_url || window.location.href; }, 1500);
                    }
                } else if (res.status === 429) {
                    alert('Terlalu sering mengirim. Tunggu 1 menit lalu coba lagi.');
                } else {
                    const firstError = data.errors ? Object.values(data.errors)[0][0] : null;
                    alert(data.error || firstError || data.message || 'Gagal mengirim email.');
                }
            } catch (e) {
                alert('Gagal menghubungkan ke server');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                renderSelection();
            }
        }

        renderSelection();
    </script>
</body>
</html>
