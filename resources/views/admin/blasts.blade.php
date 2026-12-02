@extends('layouts.admin')

@section('title', 'Blasting & Log')

@php
    $input = 'w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-slate-800 text-xs focus:ring-2 focus:ring-blue-600 focus:outline-none';
    $check = 'rounded border-slate-300 text-blue-700 focus:ring-blue-600';
    $source = old('source', $selectedRegistrations->isNotEmpty() ? 'registrations' : 'invitations');
@endphp

@section('content')
    @if($errors->any())
        <div role="alert" class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-xs">
            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    @if($appUrlProblem)
        <div role="alert" class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-xs font-semibold">{{ $appUrlProblem }}</div>
    @endif

    @if(session('import_issues'))
        <div role="status" class="rounded-xl bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 text-xs space-y-0.5">
            <div class="font-bold">Baris Excel yang dilewati:</div>
            @foreach(session('import_issues') as $issue)<div>{{ $issue }}</div>@endforeach
        </div>
    @endif

    {{-- Kontak impor Excel --}}
    <section class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm text-xs space-y-4" aria-labelledby="contactsTitle">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 id="contactsTitle" class="text-sm font-extrabold text-slate-900">Kontak impor Excel</h2>
                <p class="mt-1 text-slate-500 max-w-2xl">Untuk blasting awal ke calon tamu yang belum mengisi form apa pun. Isi template, impor, lalu pilih sumber "Kontak impor Excel" di langkah 1. Kolom Link (vip/tamu) menentukan isi <code>{link}</code>; Bahasa "en" membuka link dalam Bahasa Inggris.</p>
            </div>
            <a href="{{ route('admin.blasts.contacts.template') }}" class="px-4 py-2 rounded-xl border border-slate-300 hover:bg-slate-50 font-bold transition-colors">Unduh template</a>
        </div>

        <form method="POST" action="{{ route('admin.blasts.contacts.import') }}" enctype="multipart/form-data" class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto] sm:items-end">
            @csrf
            <div>
                <label for="list_name" class="block font-bold text-slate-700 mb-1">Nama daftar *</label>
                <input type="text" id="list_name" name="list_name" required maxlength="100" autocomplete="off" list="contactListNames"
                    value="{{ old('list_name') }}" placeholder="mis. Undangan awal – Kementerian" class="{{ $input }}">
                <datalist id="contactListNames">
                    @foreach($contactLists as $list)<option value="{{ $list->list_name }}"></option>@endforeach
                </datalist>
            </div>
            <div>
                <label for="contactFile" class="block font-bold text-slate-700 mb-1">File Excel (.xlsx) *</label>
                <input type="file" id="contactFile" name="file" required accept=".xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                    class="block w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:font-bold file:text-blue-800 hover:file:bg-blue-100">
            </div>
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-700 text-white font-bold transition-colors">Impor</button>
        </form>
        <p class="text-slate-500">Nama daftar yang sudah ada = data ditambahkan ke daftar itu; email yang sama diperbarui, bukan digandakan.</p>

        @if($contactLists->isNotEmpty())
            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-[11px] uppercase text-slate-500">
                        <tr>
                            <th class="py-2 px-3">Daftar</th>
                            <th class="py-2 px-3 text-right">Kontak</th>
                            <th class="py-2 px-3 text-right">/und-vip</th>
                            <th class="py-2 px-3 text-right">/und-tamu</th>
                            <th class="py-2 px-3 text-right">Bahasa EN</th>
                            <th class="py-2 px-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 tabular-nums">
                        @foreach($contactLists as $list)
                            <tr>
                                <td class="py-2 px-3 font-semibold text-slate-900 break-words">{{ $list->list_name }}</td>
                                <td class="py-2 px-3 text-right">{{ $list->total }}</td>
                                <td class="py-2 px-3 text-right">{{ $list->vip }}</td>
                                <td class="py-2 px-3 text-right">{{ $list->tamu }}</td>
                                <td class="py-2 px-3 text-right">{{ $list->english }}</td>
                                <td class="py-2 px-3 text-right">
                                    <form method="POST" action="{{ route('admin.blasts.contacts.destroy') }}" onsubmit="return confirm('Hapus daftar ini beserta {{ $list->total }} kontaknya? Log blasting yang sudah terkirim tetap ada.')">
                                        @csrf
                                        <input type="hidden" name="list_name" value="{{ $list->list_name }}">
                                        <button type="submit" class="font-bold text-rose-700 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <form method="POST" action="{{ route('admin.blasts.send') }}" id="blastForm" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)]">
        @csrf
        <input type="hidden" name="confirm_count" id="confirmCount" value="">

        <div class="space-y-6">
            {{-- 1. Penerima --}}
            <fieldset class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-4 text-xs">
                <legend class="sr-only">Penerima</legend>
                <h2 class="text-sm font-extrabold text-slate-900">1. Penerima</h2>

                <div class="flex flex-wrap gap-2">
                    @foreach(['invitations' => 'Undangan khusus', 'registrations' => 'Pendaftar publik', 'contacts' => 'Kontak impor Excel'] as $value => $label)
                        <label class="inline-flex items-center gap-2 rounded-xl border border-slate-300 px-3 py-2 cursor-pointer has-[:checked]:border-blue-700 has-[:checked]:bg-blue-50 font-semibold">
                            <input type="radio" name="source" value="{{ $value }}" class="text-blue-700 focus:ring-blue-600" @checked($source === $value) data-audience>
                            {{ $label }}
                        </label>
                    @endforeach
                </div>

                <div data-source-panel="invitations" class="space-y-3">
                    <p class="text-slate-500">Di dalam satu kelompok, centang beberapa = salah satunya cocok. Antar kelompok = harus cocok semua. Kosong = semua. Angka dalam kurung = jumlah data saat ini.</p>
                    @foreach(['links' => 'Link', 'approvals' => 'Verifikasi', 'answers' => 'Jawaban', 'modes' => 'Kehadiran'] as $field => $title)
                        <div>
                            <div class="font-bold text-slate-700 mb-1.5">{{ $title }}</div>
                            <div class="flex flex-wrap gap-x-4 gap-y-1.5">
                                @foreach($invitationFilters[$field] as $key => $label)
                                    <label class="flex items-center gap-2">
                                        <input type="checkbox" name="{{ $field }}[]" value="{{ $key }}" class="{{ $check }}" @checked(in_array($key, old($field, []), true)) data-audience data-filter>
                                        <span>{{ $label }} <span class="text-slate-400 tabular-nums">({{ $filterCounts[$field][$key] ?? 0 }})</span></span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                    <div>
                        <div class="font-bold text-slate-700 mb-1.5">Kategori</div>
                        <div class="grid gap-1.5 sm:grid-cols-2">
                            @foreach($categories as $key => $definition)
                                <label class="flex items-start gap-2">
                                    <input type="checkbox" name="categories[]" value="{{ $key }}" class="{{ $check }} mt-0.5" @checked(in_array($key, old('categories', []), true)) data-audience data-filter>
                                    <span>{{ $definition['label'][0] }} <span class="text-slate-400 tabular-nums">({{ $filterCounts['categories'][$key] ?? 0 }})</span></span>
                                </label>
                            @endforeach
                        </div>
                        <p class="mt-1 text-slate-500">Kategori VIP ditetapkan saat verifikasi; tamu yang belum diverifikasi masih memakai kategori awal (VVIP untuk /und-vip, Mitra/pemangku untuk /und-tamu).</p>
                    </div>
                    <p class="text-slate-500">Undangan yang diwakilkan menerima email lewat perwakilannya. Ajudan/protokol selalu mendapat tembusan (CC).</p>
                </div>

                <div data-source-panel="registrations" class="space-y-2">
                    @if($selectedRegistrations->isNotEmpty())
                        <div class="rounded-xl border border-blue-200 bg-blue-50 p-3 space-y-2">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="font-bold text-slate-900">{{ $selectedRegistrations->count() }} peserta terpilih dari tab Pendaftar Publik</div>
                                <a href="{{ route('admin.blasts.index') }}" class="font-bold text-blue-800 hover:underline">Batalkan pilihan</a>
                            </div>
                            <div class="flex flex-wrap gap-1.5 max-h-28 overflow-y-auto">
                                @foreach($selectedRegistrations as $registration)
                                    <span class="rounded-lg bg-white border border-blue-100 px-2 py-0.5" title="{{ $registration->email }}">{{ $registration->full_name }}</span>
                                    <input type="hidden" name="registration_ids[]" value="{{ $registration->id }}" data-audience>
                                @endforeach
                            </div>
                            <p class="text-slate-600">Hanya peserta ini yang dikirimi; filter kategori di bawah diabaikan.</p>
                        </div>
                    @endif
                    @foreach(['public_types' => 'Kategori', 'public_statuses' => 'Verifikasi', 'public_modes' => 'Kehadiran'] as $field => $title)
                        <div>
                            <div class="font-bold text-slate-700 mb-1.5">{{ $title }} <span class="font-normal text-slate-400">(kosong = semua)</span></div>
                            <div class="flex flex-wrap gap-x-4 gap-y-1.5">
                                @foreach($registrationFilters[$field] as $key => $label)
                                    <label class="flex items-center gap-2">
                                        <input type="checkbox" name="{{ $field }}[]" value="{{ $key }}" class="{{ $check }}" @checked(in_array($key, old($field, []), true)) data-audience data-filter>
                                        <span>{{ $label }} <span class="text-slate-400 tabular-nums">({{ $filterCounts[$field][$key] ?? 0 }})</span></span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                    <p class="text-slate-500">Untuk memilih pendaftar satu per satu, centang mereka di tab Pendaftar Publik lalu klik <strong>Tulis email</strong>.</p>
                </div>

                <div data-source-panel="contacts" class="space-y-2">
                    <div class="font-bold text-slate-700">Daftar <span class="font-normal text-slate-400">(kosong = semua)</span></div>
                    @forelse($contactLists as $list)
                        <label class="flex items-start gap-2">
                            <input type="checkbox" name="contact_lists[]" value="{{ $list->list_name }}" class="{{ $check }} mt-0.5" @checked(in_array($list->list_name, old('contact_lists', []), true)) data-audience data-filter>
                            <span>{{ $list->list_name }} <span class="text-slate-400">({{ $list->total }})</span></span>
                        </label>
                    @empty
                        <p class="text-slate-500">Belum ada kontak. Impor file Excel di bagian atas.</p>
                    @endforelse
                    <p class="text-slate-500">Email yang tercatat di beberapa daftar hanya dikirimi sekali. Tamu luar negeri: buat daftar terpisah dan kirim pesan berbahasa Inggris.</p>
                </div>
            </fieldset>

            {{-- 2. Pesan --}}
            <fieldset class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-4 text-xs">
                <legend class="sr-only">Pesan</legend>
                <h2 class="text-sm font-extrabold text-slate-900">2. Pesan</h2>
                <div>
                    <div class="rounded-xl bg-slate-50 border border-slate-200 px-3 py-2 text-slate-600">Penerima yang memilih <strong>Bahasa Inggris</strong> (di formulir pendaftaran, form undangan, atau kolom Bahasa di Excel) menerima <strong>Versi English</strong> bila diisi. Selain itu semua menerima Versi Indonesia.</div>
                <h3 class="font-bold text-slate-900">Versi Bahasa Indonesia</h3>
                <label for="subject" class="block font-bold text-slate-700 mb-1">Subjek *</label>
                    <input type="text" id="subject" name="subject" value="{{ old('subject') }}" required maxlength="200" autocomplete="off"
                        placeholder="[Indonesia SEZ Business Forum 2026] Undangan untuk {nama}" class="{{ $input }}" data-audience>
                </div>
                <div>
                    <label for="body" class="block font-bold text-slate-700 mb-1">Isi pesan *</label>
                    <textarea id="body" name="body" rows="11" required maxlength="10000" class="{{ $input }} leading-relaxed" data-audience data-placeholder-target
                        placeholder="Yth. Bapak/Ibu {nama},&#10;&#10;Informasi terbaru dapat dilihat melalui tautan berikut:&#10;{link}&#10;&#10;Hormat kami,&#10;Panitia Indonesia SEZ Business Forum 2026">{{ old('body') }}</textarea>
                    <div class="mt-1.5 flex flex-wrap items-center gap-1.5 text-[11px] text-slate-500">
                        <span>Sisipkan:</span>
                        @foreach(['{nama}', '{jabatan}', '{instansi}', '{link}', '{kode}'] as $tag)
                            <button type="button" data-insert="{{ $tag }}" class="px-2 py-0.5 rounded bg-blue-50 text-blue-800 font-mono font-bold border border-blue-100 hover:bg-blue-100">{{ $tag }}</button>
                        @endforeach
                    </div>
                    <p class="mt-1 text-[11px] text-slate-500"><code>{link}</code> = link konfirmasi bersama sesuai kelompok tamu (/und-vip atau /und-tamu; untuk kontak Excel mengikuti kolom Link &amp; Bahasa). <code>{kode}</code> = kode registrasi pendaftar publik.</p>
                </div>
                <details class="rounded-xl border border-slate-200" @if(old('subject_en') || old('body_en')) open @endif>
                    <summary class="cursor-pointer select-none px-3 py-2 font-bold text-slate-900">Versi English <span class="font-normal text-slate-500">(opsional, untuk penerima berbahasa Inggris)</span></summary>
                    <div class="space-y-3 px-3 pb-3">
                        <div>
                            <label for="subject_en" class="block font-bold text-slate-700 mb-1">Subject</label>
                            <input type="text" id="subject_en" name="subject_en" value="{{ old('subject_en') }}" maxlength="200" autocomplete="off" lang="en"
                                placeholder="[Indonesia SEZ Business Forum 2026] Invitation for {nama}" class="{{ $input }}" data-audience>
                        </div>
                        <div>
                            <label for="body_en" class="block font-bold text-slate-700 mb-1">Message</label>
                            <textarea id="body_en" name="body_en" rows="9" maxlength="10000" lang="en" class="{{ $input }} leading-relaxed" data-audience data-placeholder-target
                                placeholder="Dear {nama},&#10;&#10;Please find the latest information at the following link:&#10;{link}&#10;&#10;Best regards,&#10;Indonesia SEZ Business Forum 2026 Committee">{{ old('body_en') }}</textarea>
                            <p class="mt-1 text-[11px] text-slate-500">Tombol "Sisipkan" di atas mengisi kolom pesan yang terakhir diklik. Isi subject dan message dua-duanya, atau kosongkan dua-duanya.</p>
                        </div>
                    </div>
                </details>

                <div>
                    <label for="attachments" class="block font-bold text-slate-700 mb-1">Lampiran <span class="font-normal text-slate-500">(opsional)</span></label>
                    @if(count($stagedAttachments))
                        <ul class="mb-2 divide-y divide-slate-100 rounded-xl border border-slate-200" aria-label="Lampiran terpasang">
                            @foreach($stagedAttachments as $file)
                                <li class="flex items-center justify-between gap-3 px-3 py-2">
                                    <span class="min-w-0 break-words"><span class="font-semibold text-slate-800" data-staged-attachment>{{ $file['name'] }}</span> <span class="text-slate-500 tabular-nums">({{ number_format($file['size'] / 1048576, 1, ',', '.') }} MB)</span></span>
                                    <label class="shrink-0 inline-flex items-center gap-1.5 font-bold text-rose-700">
                                        <input type="checkbox" name="remove_attachments[]" value="{{ $file['path'] }}" class="{{ $check }}" data-remove-attachment data-audience> Hapus
                                    </label>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                    <input type="file" id="attachments" name="attachments[]" multiple aria-describedby="attachmentsHint" data-audience
                        accept="{{ collect(\App\Models\BlastCampaign::ATTACHMENT_EXTENSIONS)->map(fn ($ext) => '.'.$ext)->implode(',') }}"
                        class="block w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:font-bold file:text-blue-800 hover:file:bg-blue-100">
                    <p id="attachmentsHint" class="mt-1 text-[11px] text-slate-500">Maks. {{ \App\Models\BlastCampaign::MAX_ATTACHMENTS }} file (PDF, Word, Excel, PowerPoint, JPG, PNG), {{ \App\Models\BlastCampaign::MAX_ATTACHMENT_KB / 1024 }} MB per file, total {{ \App\Models\BlastCampaign::MAX_ATTACHMENTS_TOTAL_KB / 1024 }} MB. Lampiran ikut ke setiap penerima; untuk file besar, lebih baik kirim link Google Drive di isi pesan. File yang sudah dipilih tetap tersimpan setelah "Kirim uji".</p>
                </div>
            </fieldset>

            {{-- 3. Kirim --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3 text-xs">
                <h2 class="text-sm font-extrabold text-slate-900">3. Periksa lalu kirim</h2>
                <div class="flex flex-wrap gap-2">
                    <button type="button" id="previewButton" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-700 text-white font-bold transition-colors">Lihat pratinjau</button>
                    <button type="submit" name="test" value="1" formnovalidate id="testButton" class="px-4 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 font-bold transition-colors">Kirim uji ke panitia</button>
                    <button type="submit" id="sendButton" disabled class="px-4 py-2.5 rounded-xl bg-[#16256F] hover:bg-[#0E1A52] text-white font-bold transition-colors disabled:opacity-40 disabled:cursor-not-allowed">Kirim ke penerima</button>
                </div>
                <p class="text-slate-500" id="sendHint">Tombol kirim aktif setelah pratinjau. Email dikirim bertahap 3 detik per penerima dan tidak bisa dibatalkan setelah masuk antrean.</p>
            </div>
        </div>

        {{-- Pratinjau --}}
        <section class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm text-xs space-y-3 lg:sticky lg:top-24 lg:self-start" aria-labelledby="previewTitle">
            <h2 id="previewTitle" class="text-sm font-extrabold text-slate-900">Pratinjau</h2>
            <div id="previewStatus" role="status" aria-live="polite" class="text-slate-500">Atur penerima dan pesan, lalu klik "Lihat pratinjau".</div>
            <ul id="previewWarnings" class="space-y-1 text-amber-800"></ul>
            <p id="previewAttachments" class="hidden text-slate-700"></p>
            <div id="previewRecipients" class="hidden max-h-56 overflow-y-auto rounded-xl border border-slate-200 divide-y divide-slate-100"></div>
            <div id="previewEmail" class="hidden">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                    <div class="font-bold text-slate-700">Contoh email untuk penerima pertama</div>
                    <div id="previewLangs" class="flex gap-1" role="group" aria-label="Bahasa contoh email"></div>
                </div>
                <div class="text-slate-500 mb-2">Subjek: <span id="previewSubject" class="font-semibold text-slate-800"></span></div>
                <iframe id="previewFrame" title="Pratinjau email" sandbox="" class="w-full h-[480px] rounded-xl border border-slate-200 bg-slate-100"></iframe>
            </div>
        </section>
    </form>

    {{-- Log kampanye --}}
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto" aria-labelledby="logTitle">
        <h2 id="logTitle" class="text-sm font-extrabold text-slate-900 px-5 pt-5">Log blasting</h2>
        <table class="mt-3 w-full text-left text-xs">
            <thead class="bg-slate-50 text-[11px] uppercase text-slate-500 border-y border-slate-200">
                <tr>
                    <th class="py-3 px-5">Waktu</th>
                    <th class="py-3 px-4">Subjek</th>
                    <th class="py-3 px-4">Penerima</th>
                    <th class="py-3 px-4 text-right">Terkirim</th>
                    <th class="py-3 px-4 text-right">Menunggu</th>
                    <th class="py-3 px-4 text-right">Gagal</th>
                    <th class="py-3 px-5"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 tabular-nums">
                @forelse($campaigns as $campaign)
                    @php($counts = $campaign->statusCounts())
                    <tr class="hover:bg-slate-50/80">
                        <td class="py-3 px-5 whitespace-nowrap text-slate-500">{{ $campaign->created_at->format('d M Y H:i') }}</td>
                        <td class="py-3 px-4 font-semibold text-slate-900 max-w-xs break-words">{{ $campaign->subject }}</td>
                        <td class="py-3 px-4 text-slate-600 max-w-xs break-words">{{ $campaign->audience }}</td>
                        <td class="py-3 px-4 text-right font-bold text-emerald-700">{{ $counts['sent'] }}</td>
                        <td class="py-3 px-4 text-right text-slate-600">{{ $counts['queued'] }}</td>
                        <td class="py-3 px-4 text-right font-bold {{ $counts['failed'] ? 'text-rose-700' : 'text-slate-400' }}">{{ $counts['failed'] }}</td>
                        <td class="py-3 px-5 text-right"><a href="{{ route('admin.blasts.show', $campaign) }}" class="font-bold text-blue-700 hover:underline">Lihat detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-10 text-center text-slate-400">Belum ada blasting.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $campaigns->links() }}</div>
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        const form = document.getElementById('blastForm');
        const sendButton = document.getElementById('sendButton');
        const confirmCount = document.getElementById('confirmCount');
        const status = document.getElementById('previewStatus');
        const warnings = document.getElementById('previewWarnings');
        const list = document.getElementById('previewRecipients');
        const emailBox = document.getElementById('previewEmail');
        const sendHint = document.getElementById('sendHint');
        const defaultHint = sendHint.textContent;
        let previewCount = null;

        function currentSource() {
            const checked = form.querySelector('input[name="source"]:checked');
            return checked ? checked.value : 'invitations';
        }

        function showSourcePanel() {
            form.querySelectorAll('[data-source-panel]').forEach(function (panel) {
                panel.hidden = panel.dataset.sourcePanel !== currentSource();
                panel.querySelectorAll('input').forEach(function (input) { input.disabled = panel.hidden; });
            });
        }

        // Ubah penerima atau pesan = pratinjau lama tidak berlaku
        function invalidatePreview() {
            previewCount = null;
            confirmCount.value = '';
            sendButton.disabled = true;
            sendButton.textContent = 'Kirim ke penerima';
            sendHint.textContent = defaultHint;
            sendHint.classList.remove('text-rose-700', 'font-semibold');
        }

        // Ganti penerima/filter = jumlah penerima langsung dihitung ulang (pratinjau otomatis)
        let autoPreviewTimer = null;
        function schedulePreview() {
            clearTimeout(autoPreviewTimer);
            autoPreviewTimer = setTimeout(function () { document.getElementById('previewButton').click(); }, 400);
        }

        form.querySelectorAll('[data-audience]').forEach(function (field) {
            field.addEventListener('input', invalidatePreview);
            field.addEventListener('change', function () {
                showSourcePanel();
                invalidatePreview();
                if (field.type === 'radio' || field.hasAttribute('data-filter')) { schedulePreview(); }
            });
        });

        let placeholderTarget = document.getElementById('body');
        form.querySelectorAll('[data-placeholder-target]').forEach(function (area) {
            area.addEventListener('focus', function () { placeholderTarget = area; });
        });

        form.querySelectorAll('[data-insert]').forEach(function (button) {
            button.addEventListener('click', function () {
                const area = placeholderTarget;
                const tag = button.dataset.insert;
                const start = area.selectionStart ?? area.value.length;
                area.value = area.value.slice(0, start) + tag + area.value.slice(area.selectionEnd ?? start);
                area.focus();
                area.selectionStart = area.selectionEnd = start + tag.length;
                invalidatePreview();
            });
        });

        document.getElementById('previewButton').addEventListener('click', async function () {
            status.textContent = 'Memuat pratinjau…';
            warnings.innerHTML = '';
            const data = new FormData(form);
            data.delete('test');
            data.delete('attachments[]'); // file tidak perlu di-upload hanya untuk pratinjau

            const attachmentNames = Array.from(document.querySelectorAll('[data-staged-attachment]'))
                .filter(function (item) { return !item.closest('li').querySelector('[data-remove-attachment]').checked; })
                .map(function (item) { return item.textContent; })
                .concat(Array.from(document.getElementById('attachments').files).map(function (file) { return file.name; }));
            const attachmentsInfo = document.getElementById('previewAttachments');
            attachmentsInfo.textContent = attachmentNames.length ? '📎 Lampiran (' + attachmentNames.length + '): ' + attachmentNames.join(', ') : '';
            attachmentsInfo.classList.toggle('hidden', attachmentNames.length === 0);

            let response;
            try {
                response = await fetch(@json(route('admin.blasts.preview')), {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token()) },
                    body: data,
                });
            } catch (error) {
                status.textContent = 'Gagal menghubungi server. Coba lagi.';
                return;
            }

            const result = await response.json().catch(function () { return {}; });
            if (!response.ok) {
                status.textContent = result.message || 'Filter tidak valid.';
                return;
            }

            previewCount = result.count;
            status.textContent = result.count + ' penerima · ' + result.audience;

            (result.warnings || []).forEach(function (text) {
                const item = document.createElement('li');
                item.textContent = '⚠ ' + text;
                warnings.appendChild(item);
            });

            list.innerHTML = '';
            (result.recipients || []).forEach(function (recipient) {
                const row = document.createElement('div');
                row.className = 'px-3 py-2';
                const name = document.createElement('div');
                name.className = 'font-semibold text-slate-800';
                name.textContent = recipient.name;
                const email = document.createElement('div');
                email.className = 'text-slate-500 break-all';
                email.textContent = recipient.email + (recipient.cc ? ' · CC ' + recipient.cc : '');
                row.append(name, email);
                list.appendChild(row);
            });
            if (result.count > 100) {
                const more = document.createElement('div');
                more.className = 'px-3 py-2 text-slate-500';
                more.textContent = '… dan ' + (result.count - 100) + ' penerima lain';
                list.appendChild(more);
            }
            list.classList.toggle('hidden', result.count === 0);

            if (result.languages && result.languages.en > 0) {
                status.textContent += ' · ' + result.languages.id + ' Indonesia, ' + result.languages.en + ' English';
            }

            const previews = result.previews || [];
            const langs = document.getElementById('previewLangs');
            langs.innerHTML = '';
            const showPreview = function (index) {
                document.getElementById('previewSubject').textContent = previews[index].subject || '';
                document.getElementById('previewFrame').srcdoc = previews[index].html;
                langs.querySelectorAll('button').forEach(function (button, i) {
                    button.setAttribute('aria-pressed', i === index ? 'true' : 'false');
                    button.className = 'px-2.5 py-1 rounded-lg border font-bold ' + (i === index ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50');
                });
            };
            if (previews.length > 1) {
                previews.forEach(function (preview, index) {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.textContent = preview.label;
                    button.addEventListener('click', function () { showPreview(index); });
                    langs.appendChild(button);
                });
            }
            if (previews.length) {
                showPreview(0);
                emailBox.classList.remove('hidden');
            } else {
                emailBox.classList.add('hidden');
            }

            const reasons = [];
            if (result.count === 0) { reasons.push('tidak ada penerima'); }
            if (result.count > {{ \App\Models\BlastCampaign::MAX_RECIPIENTS }}) { reasons.push('penerima lebih dari {{ \App\Models\BlastCampaign::MAX_RECIPIENTS }}'); }
            if (document.getElementById('subject').value.trim() === '') { reasons.push('Subjek masih kosong (teks abu-abu hanya contoh)'); }
            if (document.getElementById('body').value.trim() === '') { reasons.push('Isi pesan masih kosong'); }
            const subjectEn = document.getElementById('subject_en').value.trim();
            const bodyEn = document.getElementById('body_en').value.trim();
            if ((subjectEn === '') !== (bodyEn === '')) { reasons.push('Versi English harus diisi subject dan message-nya, atau dikosongkan dua-duanya'); }
            const canSend = reasons.length === 0;
            sendHint.textContent = canSend ? defaultHint : 'Tombol kirim belum aktif: ' + reasons.join('; ') + '. Lengkapi lalu klik "Lihat pratinjau" lagi.';
            sendHint.classList.toggle('text-rose-700', !canSend);
            sendHint.classList.toggle('font-semibold', !canSend);
            sendButton.disabled = !canSend;
            confirmCount.value = canSend ? result.count : '';
            sendButton.textContent = canSend ? 'Kirim ke ' + result.count + ' penerima' : 'Kirim ke penerima';
        });

        form.addEventListener('submit', function (event) {
            const isTest = event.submitter && event.submitter.name === 'test';
            if (isTest) {
                return;
            }
            if (previewCount === null || !confirm('Kirim email ke ' + previewCount + ' penerima?\n\nSetelah masuk antrean, pengiriman tidak bisa dibatalkan.')) {
                event.preventDefault();
                return;
            }
            sendButton.disabled = true;
            sendButton.textContent = 'Mengirim…';
        });

        showSourcePanel();
    })();
</script>
@endpush
