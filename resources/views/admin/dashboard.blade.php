<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS Dashboard – Indonesia SEZ Outlook 2026</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">

    <!-- Top Admin Bar -->
    <header class="bg-[#820000] text-white sticky top-0 z-30 shadow-md border-b-2 border-amber-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img class="h-8 w-auto object-contain brightness-0 invert" src="/logo-denas.png" alt="Logo KEK">
                <span class="font-extrabold text-xs sm:text-sm tracking-tight text-white uppercase">Indonesia SEZ Outlook 2026 – CMS Panitia</span>
            </div>

            <div class="flex items-center gap-4 text-xs font-semibold">
                <a href="{{ route('landing') }}" target="_blank" class="text-amber-200 hover:text-white flex items-center gap-1 font-bold">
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

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        <!-- Toast Notification Area -->
        <div id="toastNotification" class="fixed top-20 right-6 z-50 hidden transition-all">
            <div class="bg-slate-900 text-white px-5 py-3 rounded-2xl shadow-2xl flex items-center gap-3 border border-slate-700 text-xs font-semibold">
                <span id="toastIcon">✅</span>
                <span id="toastMessage">Pembaruan berhasil!</span>
            </div>
        </div>

        <!-- Metric KPI Cards Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
                <div class="text-[11px] font-bold uppercase text-slate-400">Total Pendaftar</div>
                <div class="text-2xl font-black text-slate-900 mt-1">{{ $metrics['total'] }}</div>
                <div class="text-[10px] text-slate-500 mt-1">Seluruh partisipan</div>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-blue-200 bg-blue-50/30 shadow-sm">
                <div class="text-[11px] font-bold uppercase text-blue-600">Kategori Umum</div>
                <div class="text-2xl font-black text-blue-900 mt-1">{{ $metrics['umum'] }}</div>
                <div class="text-[10px] text-blue-700 mt-1">K/L, Media, BUPP</div>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-amber-200 bg-amber-50/30 shadow-sm">
                <div class="text-[11px] font-bold uppercase text-amber-700">Investor (VIP)</div>
                <div class="text-2xl font-black text-amber-900 mt-1">{{ $metrics['investor'] }}</div>
                <div class="text-[10px] text-amber-800 mt-1">Jalur Prioritas Bisnis</div>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
                <div class="text-[11px] font-bold uppercase text-emerald-600">Terkonfirmasi</div>
                <div class="text-2xl font-black text-emerald-700 mt-1">{{ $metrics['confirmed'] }}</div>
                <div class="text-[10px] text-slate-500 mt-1">Siap hadir</div>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
                <div class="text-[11px] font-bold uppercase text-amber-600">Perlu Kurasi</div>
                <div class="text-2xl font-black text-amber-600 mt-1">{{ $metrics['under_review'] }}</div>
                <div class="text-[10px] text-slate-500 mt-1">Investor Under Review</div>
            </div>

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
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, instansi, atau ID..."
                            class="w-full pl-9 pr-4 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-blue-600 focus:outline-none">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>

                    <!-- Type Filter -->
                    <select name="type" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 focus:ring-2 focus:ring-blue-600">
                        <option value="all" {{ request('type') == 'all' ? 'selected' : '' }}>Semua Kategori</option>
                        <option value="umum" {{ request('type') == 'umum' ? 'selected' : '' }}>Hanya Umum</option>
                        <option value="investor" {{ request('type') == 'investor' ? 'selected' : '' }}>Hanya Investor</option>
                    </select>

                    <!-- Status Filter -->
                    <select name="status" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 focus:ring-2 focus:ring-blue-600">
                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua Status</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="under_review" {{ request('status') == 'under_review' ? 'selected' : '' }}>Under Review</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>

                    <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-xs font-bold hover:bg-slate-700 transition-colors">
                        Filter
                    </button>
                    @if(request()->hasAny(['search', 'type', 'status']))
                        <a href="{{ route('admin.dashboard') }}" class="text-xs text-slate-500 hover:text-slate-800 underline">Reset</a>
                    @endif
                </div>

                <!-- Export Excel Button -->
                <div>
                    <a href="{{ route('admin.export.excel', request()->all()) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-600/20 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span>Tarik Data Excel (.xlsx)</span>
                    </a>
                </div>
            </form>
        </div>

        <!-- Master Data Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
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
                                        <div class="text-[11px] text-slate-600 font-medium">{{ $item->business_sector ?? '-' }}</div>
                                    @else
                                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-800 uppercase mb-1">
                                            UMUM
                                        </span>
                                        <div class="text-[11px] text-slate-600">{{ $item->category_type ?? '-' }}</div>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    <span class="font-semibold uppercase text-slate-700">
                                        {{ $item->attendance_type }}
                                    </span>
                                    @if($item->business_matching_need)
                                        <div class="text-[10px] text-blue-600 font-bold mt-0.5">⭐ 1-on-1 Meeting</div>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    <select onchange="updateStatus({{ $item->id }}, this.value)" class="text-xs font-bold rounded-lg border px-2 py-1 focus:ring-2 focus:ring-blue-600 cursor-pointer
                                        {{ $item->status === 'confirmed' ? 'bg-emerald-50 text-emerald-700 border-emerald-300' : '' }}
                                        {{ $item->status === 'under_review' ? 'bg-amber-50 text-amber-700 border-amber-300' : '' }}
                                        {{ $item->status === 'approved' ? 'bg-blue-50 text-blue-700 border-blue-300' : '' }}
                                        {{ $item->status === 'rejected' ? 'bg-rose-50 text-rose-700 border-rose-300' : '' }}">
                                        <option value="confirmed" {{ $item->status === 'confirmed' ? 'selected' : '' }}>CONFIRMED</option>
                                        <option value="under_review" {{ $item->status === 'under_review' ? 'selected' : '' }}>UNDER REVIEW</option>
                                        <option value="approved" {{ $item->status === 'approved' ? 'selected' : '' }}>APPROVED</option>
                                        <option value="rejected" {{ $item->status === 'rejected' ? 'selected' : '' }}>REJECTED</option>
                                    </select>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <button onclick="toggleCheckIn({{ $item->id }})" id="checkin-btn-{{ $item->id }}"
                                        class="px-3 py-1 rounded-lg text-xs font-bold transition-all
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
                                <td colspan="9" class="py-8 text-center text-slate-400">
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

        async function updateStatus(id, newStatus) {
            try {
                const res = await fetch(`/admin/registrations/${id}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ status: newStatus })
                });
                const data = await res.json();
                if (data.success) {
                    showToast(data.message, '🔄');
                } else {
                    alert(data.error || 'Gagal mengubah status');
                }
            } catch (e) {
                alert('Gagal menghubungkan ke server');
            }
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
                        btn.className = 'px-3 py-1 rounded-lg text-xs font-bold transition-all bg-indigo-600 text-white';
                        btn.textContent = '✓ Hadir';
                    } else {
                        btn.className = 'px-3 py-1 rounded-lg text-xs font-bold transition-all bg-slate-100 text-slate-600 hover:bg-slate-200';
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
                    showToast(data.message, '🗑️');
                }
            } catch (e) {
                alert('Gagal menghapus data');
            }
        }
    </script>
</body>
</html>
