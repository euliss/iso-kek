@extends('layouts.admin')

@section('title', 'Tamu Undangan')

@section('content')
    @php
        $input = 'w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#16256F] focus:outline-none';
        $approvalStyles = [
            'menunggu' => 'bg-amber-100 text-amber-800',
            'disetujui' => 'bg-emerald-100 text-emerald-800',
        ];
        $answerStyles = ['hadir' => 'text-emerald-700', 'diwakilkan' => 'text-blue-700', 'tidak_hadir' => 'text-rose-700'];
        $tierStyles = ['vvip' => 'bg-[#16256F] text-white', 'vip' => 'bg-amber-400 text-slate-900', 'undangan' => 'bg-slate-200 text-slate-800'];
        $categoryTiers = collect($categories)->map(fn ($definition) => $definition['tier'])->all();
    @endphp

    @if($errors->any())
        <div role="alert" class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-xs">
            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <!-- Link bersama -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm text-xs">
        <h2 class="text-sm font-extrabold text-slate-900">Link konfirmasi tamu undangan</h2>
        <p class="mt-1 text-slate-500">Cantumkan di surat undangan. Link ini tidak muncul di halaman depan, tetapi siapa pun yang memegangnya bisa mengisi, jadi setiap isian wajib diverifikasi di bawah. Isian yang bukan tamu undangan cukup dihapus.</p>
        <div class="mt-3 grid gap-3 sm:grid-cols-2">
            @foreach($links as $key => $definition)
                @php $url = route('undangan.show', ['link' => $key]); @endphp
                <div class="rounded-xl border border-slate-200 p-3 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="font-bold text-slate-800">{{ $definition['label'] }}</div>
                        <div class="font-mono text-[11px] text-slate-500 truncate">{{ $url }}</div>
                    </div>
                    <div class="flex gap-1.5 shrink-0">
                        <button type="button" onclick="copyLink(this, {{ \Illuminate\Support\Js::from($url) }})" class="px-3 py-1.5 rounded-lg border border-slate-300 font-bold hover:bg-slate-50">Salin</button>
                        <a href="{{ $url }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-lg border border-slate-300 font-bold hover:bg-slate-50">Buka</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- KPI -->
    <div id="liveMetrics" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 tabular-nums">
        @foreach([
            ['Menunggu verifikasi', $metrics['menunggu'], 'text-amber-600', ['approval' => 'menunggu']],
            ['Disetujui', $metrics['disetujui'], 'text-emerald-700', ['approval' => 'disetujui']],
            ['Dialihkan daring', $metrics['daring'], 'text-sky-700', ['approval' => 'disetujui']],
            ['Hadir (disetujui)', $metrics['hadir'], 'text-slate-900', ['approval' => 'disetujui', 'status' => 'hadir']],
            ['Diwakilkan (disetujui)', $metrics['diwakilkan'], 'text-blue-700', ['approval' => 'disetujui', 'status' => 'diwakilkan']],
            ['Tidak hadir (disetujui)', $metrics['tidak_hadir'], 'text-slate-500', ['approval' => 'disetujui', 'status' => 'tidak_hadir']],
        ] as [$label, $value, $color, $query])
            <a href="{{ route('admin.invitations.index', $query) }}" class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm hover:border-slate-400">
                <div class="text-[11px] font-bold uppercase text-slate-400">{{ $label }}</div>
                <div class="text-2xl font-black mt-1 {{ $color }}">{{ $value }}</div>
            </a>
        @endforeach
    </div>

    <!-- Rekap kursi -->
    <div id="liveSeats" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div class="flex flex-wrap items-baseline justify-between gap-2">
            <h2 class="text-sm font-extrabold text-slate-900">Rekap kursi hadir luring</h2>
            <p class="text-[11px] text-slate-500">Hanya yang sudah disetujui. Wakil dihitung menurut kursinya. Tambahkan cadangan ±10% untuk Investor &amp; Umum.</p>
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

    <!-- Filter -->
    <form method="GET" action="{{ route('admin.invitations.index') }}" class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-wrap items-center gap-3 text-xs">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, instansi, email, ajudan, wakil…" aria-label="Cari tamu" class="{{ $input }} flex-1 min-w-[220px] !w-auto">
        <select name="approval" aria-label="Filter verifikasi" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 font-semibold">
            <option value="">Semua verifikasi</option>
            @foreach($approvalStatuses as $key => $label)
                <option value="{{ $key }}" @selected(request('approval') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="link" aria-label="Filter link" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 font-semibold">
            <option value="">Semua link</option>
            @foreach($links as $key => $definition)
                <option value="{{ $key }}" @selected(request('link') === $key)>/und-{{ $key }} · {{ $definition['label'] }}</option>
            @endforeach
            <option value="{{ \App\Models\Invitation::ONSITE_LINK }}" @selected(request('link') === \App\Models\Invitation::ONSITE_LINK)>On-site · daftar di tempat</option>
        </select>
        <select name="status" aria-label="Filter jawaban" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 font-semibold">
            @foreach(['' => 'Semua jawaban', 'hadir' => 'Hadir', 'diwakilkan' => 'Diwakilkan', 'tidak_hadir' => 'Tidak hadir'] as $key => $label)
                <option value="{{ $key }}" @selected(request('status', '') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white font-bold">Cari</button>
        <a href="{{ route('admin.invitations.export', request()->only(['search', 'approval', 'link', 'status'])) }}" class="ml-auto px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold">Export Excel</a>
    </form>

    <!-- Daftar isian (diperbarui otomatis saat ada isian baru) -->
    <div id="liveList">
    <div class="space-y-3">
        @forelse($invitations as $item)
            @php
                $bag = $errors->getBag('decision'.$item->id);
                $useOld = old('_invitation') == $item->id;
                $allowed = $links[$item->linkKey()]['categories'] ?? array_keys($categories);
            @endphp
            <article id="tamu-{{ $item->id }}" class="bg-white rounded-2xl border {{ $item->approval_status === 'menunggu' ? 'border-amber-300' : 'border-slate-200' }} shadow-sm p-5 text-xs grid gap-5 lg:grid-cols-[1fr_1fr_minmax(0,22rem)] scroll-mt-32">
                <div class="min-w-0 space-y-1">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $approvalStyles[$item->approval_status] ?? '' }}">{{ $item->approvalLabel() }}</span>
                        @if($item->isOnsite())
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-900">On-site</span>
                        @else
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600">/und-{{ $item->linkKey() }}</span>
                        @endif
                        @if($item->emailLang() === 'en')
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-violet-100 text-violet-800" title="Email & blasting dalam Bahasa Inggris">EN · English</span>
                        @else
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700" title="Email & blasting dalam Bahasa Indonesia">ID · Indonesia</span>
                        @endif
                        @if($item->isApproved())
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $tierStyles[$item->tier] ?? '' }}">{{ \App\Models\Invitation::tierLabel($item->tier) }}</span>
                        @endif
                        @if($item->checked_in_at)
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-600 text-white tabular-nums">Hadir {{ $item->checked_in_at->format('H.i') }}</span>
                        @endif
                    </div>
                    <div class="text-sm font-bold text-slate-900 break-words">{{ $item->full_name }}</div>
                    <div class="text-slate-600">{{ $item->job_title }} · {{ $item->organization }}</div>
                    @if($item->email)<div class="text-[11px] text-slate-500">{{ $item->email }} · {{ $item->phone }}</div>@endif
                    @if($item->aide_name)<div class="text-[11px] text-slate-500">Ajudan: {{ $item->aide_name }} · {{ $item->aide_phone }} · {{ $item->aide_email }}</div>@endif
                    <div class="text-[11px] text-slate-400">Dikirim {{ $item->responded_at?->format('d M H:i') }}@if($item->decided_at) · diputuskan {{ $item->decided_at->format('d M H:i') }}@endif</div>
                </div>

                <div class="min-w-0 space-y-0.5 text-slate-600">
                    <div class="font-bold {{ $answerStyles[$item->rsvp_status] ?? '' }}">{{ $item->statusLabel() }}</div>
                    @if($item->institution_type)<div>Jenis institusi: {{ config("forum.institution_types.{$item->institution_type}.0", $item->institution_type) }}</div>@endif
                    @if(in_array($item->rsvp_status, ['hadir', 'diwakilkan'], true))
                        @if($item->linkKey() === 'vip')
                            <div>{{ $item->attendance_mode === 'daring' ? 'Daring' : 'Luring' }}</div>
                            @if($item->companion)
                                <div class="font-semibold text-slate-800">Pendamping: {{ $item->companion->full_name }} <span class="font-normal text-slate-500">({{ $item->companion->statusLabel() }} · {{ $item->companion->reg_code }})</span></div>
                            @else
                                <div class="text-slate-400">Pendamping: belum mendaftar</div>
                            @endif
                        @else
                            <div>{{ $item->attendance_mode === 'daring' ? 'Daring' : 'Luring' }} · {{ $item->companions_count }} pendamping</div>
                        @endif
                        @if($item->special_needs)<div>{{ collect($item->special_needs)->map(fn ($key) => config("forum.special_needs.{$key}.0", $key))->implode(', ') }}</div>@endif
                        @if($item->special_needs_note)<div>{{ $item->special_needs_note }}</div>@endif
                    @endif
                    @if($item->rsvp_status === 'diwakilkan')
                        <div class="pt-1 font-semibold text-slate-800">Wakil: {{ $item->rep_name }}</div>
                        <div>{{ $item->rep_job_title }} · {{ $item->rep_role }}</div>
                        <div class="text-[11px] text-slate-400">{{ $item->rep_email }} · {{ $item->rep_phone }}</div>
                    @endif
                    @if($item->rsvp_status === 'tidak_hadir')
                        <div>{{ $item->decline_reason ?: 'Tanpa alasan' }}</div>
                        @if($item->wants_materials)<div class="font-semibold">Minta materi/rekaman</div>@endif
                    @endif
                </div>

                <div class="space-y-2">
                    @if($bag->any())
                        <div role="alert" class="rounded-lg bg-rose-50 border border-rose-200 text-rose-800 px-3 py-2">
                            @foreach($bag->all() as $error)<div>{{ $error }}</div>@endforeach
                        </div>
                    @endif
                    <form method="POST" action="{{ route('admin.invitations.decide', $item) }}" class="grid grid-cols-2 gap-2" data-decision-form @if($bag->any() || $useOld) data-live-dirty @endif>
                        @csrf
                        <input type="hidden" name="_invitation" value="{{ $item->id }}">
                        <label class="col-span-2">
                            <span class="block font-semibold text-slate-600 mb-1">Kategori</span>
                            <select name="category" required class="{{ $input }}" data-category>
                                @foreach($categories as $key => $definition)
                                    <option value="{{ $key }}" data-tier="{{ $definition['tier'] }}" @selected(($useOld ? old('category') : $item->category) === $key)>
                                        {{ $definition['label'][0] }}{{ in_array($key, $allowed, true) ? '' : ' (link lain)' }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <label>
                            <span class="block font-semibold text-slate-600 mb-1">Tingkat kursi</span>
                            <select name="tier" required class="{{ $input }}" data-tier-select>
                                @foreach($tiers as $key => $labels)
                                    <option value="{{ $key }}" @selected(($useOld ? old('tier') : ($item->tier ?: ($categoryTiers[$item->category] ?? 'undangan'))) === $key)>{{ $labels[0] }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label>
                            <span class="block font-semibold text-slate-600 mb-1">Urutan protokol</span>
                            <input type="number" name="protocol_order" min="1" max="999" value="{{ $useOld ? old('protocol_order') : $item->protocol_order }}" class="{{ $input }}">
                        </label>
                        @if($item->rsvp_status === 'diwakilkan')
                            <label class="col-span-2">
                                <span class="block font-semibold text-slate-600 mb-1">Kursi perwakilan</span>
                                <select name="rep_tier" required class="{{ $input }}">
                                    <option value="">Pilih</option>
                                    @foreach($tiers as $key => $labels)
                                        <option value="{{ $key }}" @selected(($useOld ? old('rep_tier') : $item->rep_tier) === $key)>{{ $labels[0] }}</option>
                                    @endforeach
                                </select>
                            </label>
                        @endif
                        <label class="col-span-2">
                            <span class="block font-semibold text-slate-600 mb-1">Catatan panitia</span>
                            <input type="text" name="committee_notes" maxlength="1000" value="{{ $useOld ? old('committee_notes') : $item->committee_notes }}" class="{{ $input }}">
                        </label>
                        <button type="submit" name="decision" value="approve" class="px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold">
                            {{ $item->isApproved() ? 'Simpan data' : 'Setujui' }}
                        </button>
                        @if($item->rsvp_status !== 'tidak_hadir' && ! ($item->isApproved() && $item->attendance_mode === 'daring'))
                            <button type="submit" name="decision" value="online"
                                    onclick="return confirm('Setujui {{ addslashes($item->full_name) }} dan alihkan kehadirannya ke daring? Email pemberitahuan akan dikirim.')"
                                    class="px-3 py-2 rounded-xl border border-sky-300 text-sky-700 hover:bg-sky-50 font-bold">Alihkan ke daring</button>
                        @elseif($item->attendance_mode === 'daring' && $item->rsvp_status !== 'tidak_hadir')
                            <span class="self-center text-center text-sky-700 font-semibold">Hadir daring</span>
                        @endif
                    </form>
                    <form method="POST" action="{{ route('admin.invitations.destroy', $item) }}" class="text-right" onsubmit="return confirm('Hapus isian {{ addslashes($item->full_name) }}? Gunakan untuk isian palsu atau data uji coba. Tidak ada email yang dikirim.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-[11px] font-bold text-slate-400 hover:text-rose-700">Hapus isian</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 py-10 text-center text-xs text-slate-400">
                Belum ada isian yang cocok. Isian masuk setelah tamu membuka link konfirmasi di atas.
            </div>
        @endforelse
    </div>

    <div>{{ $invitations->links() }}</div>
    </div>
@endsection

@push('scripts')
    <script>
        async function copyLink(button, link) {
            try {
                await navigator.clipboard.writeText(link);
            } catch (e) {
                window.prompt('Salin link:', link);
                return;
            }
            const original = button.textContent;
            button.textContent = 'Tersalin';
            setTimeout(() => { button.textContent = original; }, 1500);
        }

        // Ganti kategori -> tingkat kursi ikut menyesuaikan (bisa diubah manual sesudahnya).
        // Didelegasikan ke document supaya tetap jalan setelah daftar diperbarui otomatis.
        document.addEventListener('change', event => {
            const category = event.target.closest('[data-category]');
            if (!category) { return; }
            const tier = category.closest('[data-decision-form]')?.querySelector('[data-tier-select]');
            const suggested = category.selectedOptions[0]?.dataset.tier;
            if (tier && suggested) { tier.value = suggested; }
        });
    </script>
    @include('admin.partials.live-update', ['liveKey' => 'invitations', 'liveRegions' => ['#liveMetrics', '#liveSeats', '#liveList']])
@endpush
