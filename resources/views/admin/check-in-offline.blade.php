<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Check-in offline · Indonesia SEZ Business Forum 2026</title>
    {{-- Sengaja tanpa CDN/font luar: file ini harus jalan tanpa internet --}}
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; background: #f1f5f9; color: #1e293b; font-size: 14px; }
        header { background: #16256f; color: #fff; padding: 12px 16px; }
        header h1 { margin: 0; font-size: 16px; }
        header p { margin: 4px 0 0; font-size: 12px; color: #c7d2fe; }
        main { max-width: 1100px; margin: 0 auto; padding: 16px; display: grid; gap: 16px; grid-template-columns: minmax(0, 1fr) 300px; align-items: start; }
        @media (max-width: 800px) { main { grid-template-columns: 1fr; } }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px; }
        .warn { background: #fffbeb; border-color: #fcd34d; color: #78350f; font-size: 12px; }
        label.big { font-weight: 800; font-size: 15px; display: block; margin-bottom: 8px; }
        input[type=search] { width: 100%; padding: 12px 14px; font-size: 16px; border: 1px solid #cbd5e1; border-radius: 12px; }
        input[type=search]:focus-visible, button:focus-visible { outline: 3px solid #16256f; outline-offset: 2px; }
        .hint { font-size: 12px; color: #64748b; margin: 8px 0 0; }
        ul { list-style: none; margin: 12px 0 0; padding: 0; display: grid; gap: 8px; }
        li.person { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 12px 14px; display: flex; gap: 12px; align-items: center; justify-content: space-between; flex-wrap: wrap; }
        li.person.done { border-color: #6ee7b7; }
        li.person.attention { border-color: #fcd34d; }
        .name { font-weight: 800; font-size: 16px; }
        .rep { color: #1e40af; font-weight: 700; }
        .meta { font-size: 12px; color: #64748b; margin-top: 2px; }
        .alert { font-size: 12px; font-weight: 800; color: #92400e; margin-top: 4px; }
        button { font: inherit; cursor: pointer; border: 0; border-radius: 12px; font-weight: 800; }
        .primary { background: #059669; color: #fff; padding: 12px 22px; font-size: 14px; }
        .primary:hover { background: #047857; }
        .caution { background: #d97706; }
        .caution:hover { background: #b45309; }
        .link { background: none; color: #64748b; text-decoration: underline; padding: 0; font-size: 12px; }
        .done-label { color: #047857; font-weight: 800; }
        .download { width: 100%; background: #16256f; color: #fff; padding: 12px; margin-top: 12px; }
        .download:hover { background: #0e1a52; }
        .big-number { font-size: 30px; font-weight: 900; font-variant-numeric: tabular-nums; }
        #notice { margin-top: 12px; }
        #notice div { border-radius: 12px; padding: 10px 14px; font-weight: 800; border: 1px solid; }
        .ok { background: #ecfdf5; border-color: #6ee7b7; color: #064e3b; }
        .info { background: #fffbeb; border-color: #fcd34d; color: #78350f; }
        ol { margin: 8px 0 0; padding-left: 18px; font-size: 12px; }
        ol li { margin: 4px 0; }
        .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); }
    </style>
</head>
<body>
    <header>
        <h1>Check-in offline · Indonesia SEZ Business Forum 2026</h1>
        <p>Data per {{ $generatedAt->format('d/m/Y H.i') }} WIB · {{ $people->count() }} peserta. Check-in dicatat di browser ini saja sampai hasilnya diimpor ke admin.</p>
    </header>
    <main>
        <section>
            <div class="card">
                <label class="big" for="query">Cari peserta</label>
                <input id="query" type="search" autocomplete="off" spellcheck="false" autofocus placeholder="Nama, instansi, email, atau kode SEZ-…">
                <p class="hint">Ketik nama atau kode, lalu Enter. Tekan Enter sekali lagi untuk check-in bila hanya ada satu hasil.</p>
                <div id="notice" role="status" aria-live="polite"></div>
            </div>
            <ul id="results" aria-label="Hasil pencarian"></ul>
        </section>
        <aside style="display:grid; gap:16px;">
            <div class="card">
                <div style="font-weight:800;">Dicatat di perangkat ini</div>
                <div class="big-number" id="localCount">0</div>
                <div class="meta" id="serverCount"></div>
                <button type="button" class="download" id="downloadButton">Unduh hasil check-in (CSV)</button>
                <p class="hint" id="downloadHint"></p>
            </div>
            <div class="card warn">
                <strong>Setelah internet kembali:</strong>
                <ol>
                    <li>Klik <em>Unduh hasil check-in (CSV)</em>.</li>
                    <li>Buka admin → tab Check-in → <em>Impor hasil offline</em>, pilih file CSV tadi.</li>
                    <li>Ulangi dari setiap laptop/HP yang dipakai offline.</li>
                </ol>
                <p style="margin:8px 0 0;">Jangan menghapus riwayat browser sebelum hasil diunduh. File ini berisi data pribadi peserta: hapus setelah acara selesai.</p>
            </div>
        </aside>
    </main>

    <script>
        (() => {
            const PEOPLE = @json($people);
            const STORAGE_KEY = @json($storageKey);
            const LIMIT = 30;
            const input = document.getElementById('query');
            const results = document.getElementById('results');
            const notice = document.getElementById('notice');
            let storageWorks = true;
            let local = load();
            let downloadedAt = null;

            const normalize = text => String(text || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
            PEOPLE.forEach(person => {
                person.haystack = normalize([person.name, person.relation, person.extra, person.detail, person.code, person.email, person.group].join(' '));
            });

            function load() {
                try {
                    return JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
                } catch (error) {
                    storageWorks = false;
                    return {};
                }
            }

            function save() {
                try {
                    localStorage.setItem(STORAGE_KEY, JSON.stringify(local));
                } catch (error) {
                    storageWorks = false;
                }
                renderCounts();
            }

            const pad = number => String(number).padStart(2, '0');
            function isoNow() {
                const date = new Date();
                const offset = -date.getTimezoneOffset();
                const sign = offset >= 0 ? '+' : '-';
                return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}T${pad(date.getHours())}:${pad(date.getMinutes())}:${pad(date.getSeconds())}`
                    + `${sign}${pad(Math.floor(Math.abs(offset) / 60))}:${pad(Math.abs(offset) % 60)}`;
            }
            const clock = iso => iso.slice(11, 16).replace(':', '.');

            function showNotice(kind, message) {
                notice.replaceChildren();
                const box = document.createElement('div');
                box.className = kind;
                box.textContent = message;
                notice.appendChild(box);
            }

            function element(tag, className, text) {
                const node = document.createElement(tag);
                if (className) { node.className = className; }
                if (text !== undefined && text !== null && text !== '') { node.textContent = text; }
                return node;
            }

            function render() {
                const query = normalize(input.value.trim());
                results.replaceChildren();
                if (query.length < 2) { return; }

                const words = query.split(/\s+/);
                const found = PEOPLE.filter(person => words.every(word => person.haystack.includes(word)));
                const exact = found.filter(person => person.code && normalize(person.code) === query);
                const list = (exact.length ? exact : found).slice(0, LIMIT);

                if (list.length === 0) {
                    results.appendChild(element('li', 'card', `Tidak ada peserta yang cocok dengan “${input.value.trim()}”. Data di file ini per jam pembuatan file; pendaftar sesudahnya tidak ada di sini.`));
                    return;
                }

                list.forEach(person => {
                    const localTime = local[person.key];
                    const isDone = Boolean(person.checkedInAt || localTime);
                    const item = element('li', 'person' + (isDone ? ' done' : (person.warning ? ' attention' : '')));
                    const info = element('div');
                    info.style.minWidth = '0';
                    info.appendChild(element('div', 'name', person.name));
                    if (person.relation) { info.appendChild(element('div', 'rep', person.relation)); }
                    if (person.detail) { info.appendChild(element('div', 'meta', person.detail)); }
                    info.appendChild(element('div', 'meta', [person.group, person.seat, person.extra || (person.companions ? `+${person.companions} pendamping` : ''), person.code].filter(Boolean).join(' · ')));
                    if (person.warning && !isDone) { info.appendChild(element('div', 'alert', 'Perhatian: ' + person.warning)); }
                    item.appendChild(info);

                    const action = element('div');
                    if (person.checkedInAt) {
                        action.appendChild(element('div', 'done-label', `Sudah hadir · ${person.checkedInAt} (tercatat di server)`));
                    } else if (localTime) {
                        action.appendChild(element('div', 'done-label', `Sudah hadir · ${clock(localTime)}`));
                        const undo = element('button', 'link', 'Batalkan check-in');
                        undo.type = 'button';
                        undo.addEventListener('click', () => {
                            if (!confirm(`Batalkan check-in ${person.name}?`)) { return; }
                            delete local[person.key];
                            save();
                            render();
                            showNotice('info', `Check-in ${person.name} dibatalkan.`);
                        });
                        action.appendChild(undo);
                    } else {
                        const button = element('button', 'primary' + (person.warning ? ' caution' : ''), person.warning ? 'Check-in tetap' : 'Check-in');
                        button.type = 'button';
                        button.dataset.ready = '1';
                        button.addEventListener('click', () => checkIn(person));
                        action.appendChild(button);
                    }
                    item.appendChild(action);
                    results.appendChild(item);
                });
            }

            function checkIn(person) {
                if (person.warning && !confirm(`${person.name}: ${person.warning}. Tetap catat hadir?`)) { return; }
                local[person.key] = isoNow();
                save();
                render();
                showNotice('ok', `${person.name} tercatat hadir pukul ${clock(local[person.key])}.`);
                input.focus();
                input.select();
            }

            function renderCounts() {
                const count = Object.keys(local).length;
                document.getElementById('localCount').textContent = count;
                document.getElementById('serverCount').textContent = `${PEOPLE.filter(person => person.checkedInAt).length} sudah tercatat di server sebelum file ini dibuat.`;
                const hint = document.getElementById('downloadHint');
                if (!storageWorks) {
                    hint.textContent = 'Browser ini tidak bisa menyimpan catatan. Jangan tutup tab ini, dan unduh hasil sesering mungkin.';
                } else if (downloadedAt) {
                    hint.textContent = `Terakhir diunduh pukul ${downloadedAt}.`;
                } else {
                    hint.textContent = 'Catatan tetap tersimpan walau tab ditutup, selama memakai browser & file yang sama.';
                }
            }

            const csvCell = value => `"${String(value).replace(/"/g, '""')}"`;
            document.getElementById('downloadButton').addEventListener('click', () => {
                const lines = ['jenis,id,nama,waktu_checkin'];
                Object.entries(local).forEach(([key, time]) => {
                    const [kind, id] = key.split('-');
                    const person = PEOPLE.find(candidate => candidate.key === key);
                    lines.push([kind, id, csvCell(person ? person.name : ''), time].join(','));
                });
                const blob = new Blob(['﻿' + lines.join('\r\n') + '\r\n'], { type: 'text/csv;charset=utf-8' });
                const link = document.createElement('a');
                const stamp = isoNow().slice(0, 16).replace(/[-:T]/g, '');
                link.href = URL.createObjectURL(blob);
                link.download = `hasil-checkin-offline-${stamp}.csv`;
                document.body.appendChild(link);
                link.click();
                link.remove();
                setTimeout(() => URL.revokeObjectURL(link.href), 1000);
                downloadedAt = clock(isoNow());
                renderCounts();
            });

            let debounce = null;
            input.addEventListener('input', () => {
                clearTimeout(debounce);
                debounce = setTimeout(render, 150);
            });
            input.addEventListener('keydown', event => {
                if (event.key !== 'Enter') { return; }
                event.preventDefault();
                clearTimeout(debounce);
                render();
                const ready = results.querySelectorAll('button[data-ready]');
                if (ready.length === 1) { ready[0].focus(); }
            });

            renderCounts();
        })();
    </script>
</body>
</html>
