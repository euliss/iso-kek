{{--
    Pembaruan otomatis daftar admin tanpa refresh.
    Variabel: $liveKey ('registrations' | 'invitations' | 'checkins' | 'overview'), $liveRegions (selector bagian yang diganti), $live (penanda awal dari controller).
    Cara kerja: tiap 15 detik menanyakan penanda ke server. Bila berubah, halaman yang sama diambil ulang di belakang layar
    dan hanya bagian $liveRegions yang ditukar. Saat panitia sedang mengetik/klik di daftar, penukaran ditunda
    dan muncul tombol "Tampilkan" supaya baris tidak bergeser di bawah kursor.
--}}
<div id="liveUpdateBar" role="status" aria-live="polite"
     class="hidden fixed bottom-5 left-5 z-40 max-w-xs bg-white border border-slate-300 shadow-xl rounded-2xl px-4 py-3 text-xs font-semibold text-slate-800 flex items-center gap-3">
    <span id="liveUpdateText"></span>
    <button type="button" id="liveUpdateApply" hidden class="shrink-0 px-3 py-1.5 rounded-lg bg-[#16256F] hover:bg-[#0f1a52] text-white font-bold">Tampilkan</button>
</div>

<script>
    (() => {
        const ENDPOINT = @json(route('admin.live'));
        const KEY = @json($liveKey);
        const REGIONS = @json($liveRegions);
        const POLL_EVERY = 15000;
        const IDLE_AFTER = 8000;
        const NOUN = { invitations: 'isian tamu undangan', checkins: 'check-in', registrations: 'pendaftar', overview: 'data kehadiran' }[KEY] || 'data';

        let version = @json($live['version']);
        let count = @json($live['count']);
        let pending = null;
        let applying = false;
        let lastInteraction = 0;
        let stopped = false;
        let hideTimer = null;

        const bar = document.getElementById('liveUpdateBar');
        const barText = document.getElementById('liveUpdateText');
        const applyButton = document.getElementById('liveUpdateApply');
        const inRegion = (node) => node instanceof Element && REGIONS.some(selector => node.closest(selector));

        function showBar(message, withButton) {
            clearTimeout(hideTimer);
            barText.textContent = message;
            applyButton.hidden = !withButton;
            bar.classList.remove('hidden');
        }

        function flashBar(message) {
            showBar(message, false);
            hideTimer = setTimeout(() => { bar.classList.add('hidden'); }, 4000);
        }

        function pendingMessage() {
            const added = pending.count - count;
            return added > 0 ? `${added} ${NOUN} baru masuk.` : `Ada perubahan data ${NOUN}.`;
        }

        // Jangan tukar daftar saat panitia sedang memakainya: baru klik/ketik, fokus di kolom isian, atau ada isian yang belum disimpan.
        function isBusy() {
            if (Date.now() - lastInteraction < IDLE_AFTER) { return true; }
            const active = document.activeElement;
            if (active && inRegion(active) && active.matches('input, select, textarea, [data-live-hold]')) { return true; }
            return REGIONS.some(selector => document.querySelector(`${selector} [data-live-dirty]`));
        }

        ['pointerdown', 'keydown', 'focusin'].forEach(type => document.addEventListener(type, event => {
            if (inRegion(event.target)) { lastInteraction = Date.now(); }
        }, true));
        document.addEventListener('input', event => {
            if (!inRegion(event.target)) { return; }
            lastInteraction = Date.now();
            event.target.closest('form')?.setAttribute('data-live-dirty', '');
        }, true);

        async function apply() {
            if (!pending || applying) { return; }
            applying = true;
            const target = pending;
            try {
                const response = await fetch(window.location.href, { headers: { Accept: 'text/html' }, cache: 'no-store', credentials: 'same-origin' });
                if (!response.ok || response.redirected) { return; }
                const fresh = new DOMParser().parseFromString(await response.text(), 'text/html');
                if (!REGIONS.every(selector => fresh.querySelector(selector))) { return; }
                REGIONS.forEach(selector => document.querySelector(selector)?.replaceWith(fresh.querySelector(selector)));

                const added = target.count - count;
                version = target.version;
                count = target.count;
                if (pending === target) { pending = null; }
                document.dispatchEvent(new CustomEvent('admin:live-updated'));
                if (added > 0) { flashBar(`${added} ${NOUN} baru ditambahkan ke daftar.`); } else { bar.classList.add('hidden'); }
            } catch (error) {
                /* jaringan putus sesaat: dicoba lagi pada putaran berikutnya */
            } finally {
                applying = false;
            }
        }

        function tryApply() {
            if (!pending) { return; }
            if (isBusy()) {
                showBar(pendingMessage(), true);
                return;
            }
            apply();
        }

        async function poll() {
            if (stopped || document.hidden) { return; }
            try {
                const response = await fetch(ENDPOINT, { headers: { Accept: 'application/json' }, cache: 'no-store', credentials: 'same-origin' });
                if (response.status === 401) {
                    stopped = true;
                    showBar('Sesi admin habis. Muat ulang halaman untuk login lagi.', false);
                    return;
                }
                if (!response.ok) { return; }
                const latest = (await response.json())[KEY];
                if (latest && latest.version !== version) { pending = latest; }
            } catch (error) {
                return;
            }
            tryApply();
        }

        applyButton.addEventListener('click', () => {
            const dirty = REGIONS.some(selector => document.querySelector(`${selector} [data-live-dirty]`));
            if (dirty && !confirm('Ada isian yang belum disimpan di daftar. Tetap tampilkan data terbaru? Isian tersebut akan hilang.')) { return; }
            lastInteraction = 0;
            apply();
        });

        setInterval(poll, POLL_EVERY);
        setInterval(() => { if (pending && !applying && !isBusy()) { apply(); } }, 3000);
        document.addEventListener('visibilitychange', () => { if (!document.hidden) { poll(); } });
    })();
</script>
