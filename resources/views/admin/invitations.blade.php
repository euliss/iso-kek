<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Khusus – CMS Indonesia SEZ Outlook 2026</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
    <header class="bg-[#820000] text-white sticky top-0 z-30 shadow-md border-b-2 border-amber-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img class="h-8 w-auto object-contain brightness-0 invert" src="/logo-denas.png" alt="Logo KEK">
                <span class="font-extrabold text-xs sm:text-sm tracking-tight uppercase">Indonesia SEZ Outlook 2026 – CMS Panitia</span>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-full bg-black/20 hover:bg-black/40 text-xs font-bold">Keluar</button>
            </form>
        </div>
    </header>
    @include('admin.partials.nav')

    @php
        $input = 'w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-blue-600 focus:outline-none';
        $statusStyles = [
            'Belum menjawab' => 'bg-slate-100 text-slate-700',
            'Hadir' => 'bg-emerald-100 text-emerald-800',
            'Menunggu kurasi' => 'bg-amber-100 text-amber-800',
            'Terkurasi' => 'bg-blue-100 text-blue-800',
            'Tidak hadir' => 'bg-rose-100 text-rose-800',
        ];
        $tierStyles = ['vvip' => 'bg-[#820000] text-white', 'vip' => 'bg-amber-400 text-slate-900', 'undangan' => 'bg-slate-200 text-slate-800'];
    @endphp

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        @if(session('success'))
            <div role="status" class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-xs font-semibold">{{ session('success') }}</div>
        @endif
        @if($errors->any() && ! $errors->manual->any())
            <div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-xs">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        @if($report = session('import_report'))
            <div class="rounded-2xl bg-white border border-slate-200 p-5 text-xs space-y-2">
                <div class="font-bold text-slate-900 text-sm">Hasil import</div>
                <div><span class="font-bold text-emerald-700">{{ $report['created'] }}</span> undangan ditambahkan ·
                    <span class="font-bold text-amber-700">{{ count($report['duplicates']) }}</span> dilewati karena sudah ada ·
                    <span class="font-bold text-rose-700">{{ count($report['errors']) }}</span> baris bermasalah</div>
                @foreach($report['duplicates'] as $duplicate)
                    <div class="text-amber-800">Baris {{ $duplicate['row'] }} ({{ $duplicate['name'] }}): sudah ada, dilewati.</div>
                @endforeach
                @foreach($report['errors'] as $error)
                    <div class="text-rose-800">Baris {{ $error['row'] }} ({{ $error['name'] ?? '-' }}): {{ implode(' ', $error['messages']) }}</div>
                @endforeach
            </div>
        @endif

        <!-- KPI -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 tabular-nums">
            @foreach([
                ['Total Undangan', $metrics['total'], 'text-slate-900', 'all'],
                ['Belum Menjawab', $metrics['belum_menjawab'], 'text-slate-700', 'belum_menjawab'],
                ['Hadir', $metrics['hadir'], 'text-emerald-700', 'hadir'],
                ['Menunggu Kurasi', $metrics['menunggu'], 'text-amber-600', 'menunggu'],
                ['Terkurasi', $metrics['terkurasi'], 'text-blue-700', 'terkurasi'],
                ['Tidak Hadir', $metrics['tidak_hadir'], 'text-rose-700', 'tidak_hadir'],
            ] as [$label, $value, $color, $statusKey])
                <a href="{{ route('admin.invitations.index', ['status' => $statusKey]) }}" class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm hover:border-slate-400">
                    <div class="text-[11px] font-bold uppercase text-slate-400">{{ $label }}</div>
                    <div class="text-2xl font-black mt-1 {{ $color }}">{{ $value }}</div>
                </a>
            @endforeach
        </div>

        <!-- Rekap kursi -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex flex-wrap items-baseline justify-between gap-2">
                <h2 class="text-sm font-extrabold text-slate-900">Rekap kursi hadir luring</h2>
                <p class="text-[11px] text-slate-500">Undangan hadir + wakil terkurasi (menurut kategorinya). Tambahkan cadangan ±10% untuk Investor & Umum.</p>
            </div>
            <div class="mt-3 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 text-xs tabular-nums">
                @foreach([
                    ['vvip', 'VVIP · baris depan'], ['vip', 'VIP · baris depan'], ['undangan', 'Undangan'],
                    ['investor', 'Investor · blok tengah'], ['umum', 'Umum · blok belakang'], ['media', 'Media · area media'],
                ] as [$key, $label])
                    <div class="rounded-xl border border-slate-200 p-3">
                        <div class="font-semibold text-slate-500">{{ $label }}</div>
                        <div class="text-xl font-black text-slate-900">{{ $seats[$key]['people'] }}</div>
                        @if($seats[$key]['companions'] > 0)
                            <div class="text-[11px] text-slate-500">+ {{ $seats[$key]['companions'] }} pendamping (kursi terpisah)</div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Import & tambah manual -->
        <div class="grid gap-6 lg:grid-cols-2">
            <form method="POST" action="{{ route('admin.invitations.import') }}" enctype="multipart/form-data" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3 text-xs">
                @csrf
                <h2 class="text-sm font-extrabold text-slate-900">Import dari Excel</h2>
                <p class="text-slate-600">Pakai <a href="/templates/Template_Daftar_Undangan_ISO2026.xlsx" class="font-bold text-blue-700 underline">template daftar undangan</a>. Email yang sudah ada otomatis dilewati, jadi file yang sama aman diimport ulang setelah ditambah baris baru.</p>
                <input type="file" name="file" accept=".xlsx" required class="block w-full text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-slate-900 file:px-3 file:py-2 file:text-white">
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#820000] text-white font-bold">Import</button>
            </form>

            <details class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm text-xs" @if($errors->manual->any()) open @endif>
                <summary class="text-sm font-extrabold text-slate-900 cursor-pointer">Tambah undangan manual</summary>
                @if($errors->manual->any())
                    <div class="mt-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 px-3 py-2">
                        @foreach($errors->manual->all() as $error)<div>{{ $error }}</div>@endforeach
                    </div>
                @endif
                <form method="POST" action="{{ route('admin.invitations.store') }}" class="mt-4 grid gap-3 sm:grid-cols-2">
                    @csrf
                    <select name="category" required class="{{ $input }} sm:col-span-2">
                        <option value="">Kategori *</option>
                        @foreach($categories as $key => $definition)
                            <option value="{{ $key }}" @selected(old('category') === $key)>{{ $definition['label'][0] }}</option>
                        @endforeach
                    </select>
                    <select name="tier" class="{{ $input }}">
                        <option value="">Tingkat (ikut kategori)</option>
                        @foreach($tiers as $key => $labels)
                            <option value="{{ $key }}" @selected(old('tier') === $key)>{{ $labels[0] }}</option>
                        @endforeach
                    </select>
                    <input name="protocol_order" type="number" min="1" value="{{ old('protocol_order') }}" placeholder="Urutan protokol" class="{{ $input }}">
                    <input name="full_name" value="{{ old('full_name') }}" required placeholder="Nama lengkap *" class="{{ $input }}">
                    <input name="job_title" value="{{ old('job_title') }}" required placeholder="Jabatan *" class="{{ $input }}">
                    <input name="organization" value="{{ old('organization') }}" required placeholder="Instansi *" class="{{ $input }} sm:col-span-2">
                    <input name="email" type="email" value="{{ old('email') }}" placeholder="Email (wajib kecuali VVIP/Pejabat Negara)" class="{{ $input }}">
                    <input name="phone" value="{{ old('phone') }}" placeholder="No HP" class="{{ $input }}">
                    <input name="aide_name" value="{{ old('aide_name') }}" placeholder="Nama ajudan/protokol" class="{{ $input }}">
                    <input name="aide_phone" value="{{ old('aide_phone') }}" placeholder="HP ajudan/protokol" class="{{ $input }}">
                    <input name="aide_email" type="email" value="{{ old('aide_email') }}" placeholder="Email ajudan/protokol" class="{{ $input }}">
                    <select name="email_lang" class="{{ $input }}">
                        <option value="id">Bahasa email: Indonesia</option>
                        <option value="en" @selected(old('email_lang') === 'en')>Bahasa email: English</option>
                    </select>
                    <textarea name="committee_notes" rows="2" placeholder="Catatan panitia" class="{{ $input }} sm:col-span-2">{{ old('committee_notes') }}</textarea>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white font-bold sm:col-span-2">Simpan undangan</button>
                </form>
            </details>
        </div>

        <!-- Filter -->
        <form method="GET" action="{{ route('admin.invitations.index') }}" class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-wrap items-center gap-3 text-xs">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, instansi, email, wakil…" aria-label="Cari undangan" class="{{ $input }} flex-1 min-w-[220px] !w-auto">
            <select name="category" aria-label="Filter kategori" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 font-semibold">
                <option value="all">Semua kategori</option>
                @foreach($categories as $key => $definition)
                    <option value="{{ $key }}" @selected(request('category') === $key)>{{ $definition['label'][0] }}</option>
                @endforeach
            </select>
            <select name="status" aria-label="Filter status" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 font-semibold">
                @foreach(['all' => 'Semua status', 'belum_menjawab' => 'Belum menjawab', 'hadir' => 'Hadir', 'menunggu' => 'Menunggu kurasi', 'terkurasi' => 'Terkurasi', 'tidak_hadir' => 'Tidak hadir'] as $key => $label)
                    <option value="{{ $key }}" @selected(request('status', 'all') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white font-bold">Cari</button>
            <a href="{{ route('admin.invitations.export', request()->only(['search', 'category', 'status'])) }}" class="ml-auto px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold">Export Excel</a>
        </form>

        <!-- Tabel -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-[11px] uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Undangan</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Detail jawaban</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($invitations as $item)
                        @php($label = $item->statusLabel())
                        <tr class="align-top hover:bg-slate-50/80">
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $item->full_name }}</div>
                                <div class="text-slate-600">{{ $item->job_title }}</div>
                                <div class="text-slate-500">{{ $item->organization }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">{{ $item->email ?: 'Ajudan: '.$item->aide_email }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold {{ $tierStyles[$item->tier] ?? '' }}">{{ \App\Models\Invitation::tierLabel($item->tier) }}</span>
                                <div class="mt-1 text-slate-600">{{ $item->categoryLabel() }}</div>
                                @if($item->protocol_order)<div class="text-[11px] text-slate-400">Urutan protokol {{ $item->protocol_order }}</div>@endif
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold {{ $statusStyles[$label] ?? '' }}">{{ $label }}</span>
                                @if($item->responded_at)<div class="text-[11px] text-slate-400 mt-1">{{ $item->responded_at->format('d M H:i') }}</div>@endif
                            </td>
                            <td class="py-3 px-4 text-slate-600 space-y-0.5">
                                @if(in_array($item->rsvp_status, ['hadir', 'diwakilkan'], true))
                                    <div>{{ $item->attendance_mode === 'daring' ? 'Daring' : 'Luring' }} · {{ $item->companions_count }} pendamping</div>
                                    @if($item->special_needs)<div>{{ collect($item->special_needs)->map(fn ($key) => config("forum.special_needs.{$key}.0", $key))->implode(', ') }}</div>@endif
                                    @if($item->signatory_name)<div>Penandatangan: {{ $item->signatory_name }} ({{ $item->signatory_job_title }})</div>@endif
                                @endif
                                @if($item->rsvp_status === 'diwakilkan')
                                    <div class="font-semibold text-slate-800">Wakil: {{ $item->rep_name }}</div>
                                    <div>{{ $item->rep_job_title }} · {{ $item->rep_role }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $item->rep_email }} · {{ $item->rep_phone }}</div>
                                    @if($item->curation_status === 'terkurasi')
                                        <div class="text-blue-700 font-semibold">Dikurasi: {{ \App\Models\Invitation::tierLabel($item->rep_tier) }}</div>
                                    @endif
                                @endif
                                @if($item->rsvp_status === 'tidak_hadir')
                                    <div>{{ $item->decline_reason ?: '–' }}</div>
                                    @if($item->wants_materials)<div class="font-semibold">Minta materi/rekaman</div>@endif
                                @endif
                                @if($item->aide_name)<div class="text-[11px] text-slate-400">Ajudan: {{ $item->aide_name }} · {{ $item->aide_phone }}</div>@endif
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex flex-col items-end gap-1.5">
                                    <button type="button" onclick="copyLink(this, {{ \Illuminate\Support\Js::from($item->rsvpLink()) }})" class="px-3 py-1.5 rounded-lg border border-slate-300 font-bold hover:bg-slate-50">Salin link</button>
                                    <a href="{{ $item->rsvpLink() }}" target="_blank" class="px-3 py-1.5 rounded-lg border border-slate-300 font-bold hover:bg-slate-50">Isi form</a>
                                    @if($item->rsvp_status === 'diwakilkan')
                                        <form method="POST" action="{{ route('admin.invitations.curate', $item->id) }}" class="flex items-center gap-1"
                                              onsubmit="return confirm('Tetapkan kategori dan kirim email kedua ke perwakilan?')">
                                            @csrf
                                            <select name="rep_tier" aria-label="Kategori wakil" required class="px-2 py-1.5 rounded-lg border border-slate-300 font-semibold">
                                                <option value="">Kategori wakil</option>
                                                @foreach($tiers as $key => $labels)
                                                    <option value="{{ $key }}" @selected($item->rep_tier === $key)>{{ $labels[0] }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-blue-700 text-white font-bold">{{ $item->curation_status === 'terkurasi' ? 'Kurasi ulang' : 'Kurasi' }}</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('admin.invitations.destroy', $item->id) }}" onsubmit="return confirm('Hapus undangan {{ addslashes($item->full_name) }}? Link undangannya ikut tidak berlaku.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg text-rose-700 font-bold hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 text-center text-slate-400">Belum ada undangan. Import dari Excel atau tambah manual.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $invitations->links() }}</div>
    </main>

    <script>
        async function copyLink(button, link) {
            try {
                await navigator.clipboard.writeText(link);
            } catch (e) {
                window.prompt('Salin link undangan:', link);
                return;
            }
            const original = button.textContent;
            button.textContent = 'Tersalin ✓';
            setTimeout(() => { button.textContent = original; }, 1500);
        }
    </script>
</body>
</html>
