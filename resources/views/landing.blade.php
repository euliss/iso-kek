<!doctype html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Indonesia Special Economic Zone Outlook 2026</title>
  <meta name="description" content="Ministerial Perspectives on Investment, Economic Growth & Strategic Partnership Signing. Sekretariat Jenderal Dewan Nasional Kawasan Ekonomi Khusus.">
  <link rel="icon" type="image/x-icon" href="/favicon.ico">
  <meta name="theme-color" content="#0B1640">
  <link rel="preconnect" href="https://upload.wikimedia.org">

  <!-- Tailwind CSS & Fonts -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              navy: '#0B1640',
              deep: '#060D27',
              blue: '#1A3BC7',
              accent: '#2F5BFF',
              light: '#F0F4FD',
              gold: '#D97706',
              amber: '#F59E0B',
              emerald: '#059669',
            }
          },
          fontFamily: {
            display: ['Manrope', 'sans-serif'],
            sans: ['Plus Jakarta Sans', 'sans-serif']
          }
        }
      }
    }
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    summary::-webkit-details-marker { display: none; }
    summary { list-style: none; }
    details[open] summary .plus-icon { transform: rotate(45deg); }
  </style>
  <style>
    h1, h2, h3 { text-wrap: balance; }
    section[id] { scroll-margin-top: 6rem; }
    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto !important; }
      *, *::before, *::after { animation: none !important; transition: none !important; }
    }
  </style>
</head>
<body class="[&_a:focus-visible]:outline [&_a:focus-visible]:outline-2 [&_a:focus-visible]:outline-offset-2 [&_a:focus-visible]:outline-brand-blue [&_button:focus-visible]:outline [&_button:focus-visible]:outline-2 [&_button:focus-visible]:outline-offset-2 [&_button:focus-visible]:outline-brand-blue bg-slate-50 font-sans text-slate-800 antialiased selection:bg-brand-blue selection:text-white flex flex-col min-h-screen">

  <!-- TOP BAR -->
  <div class="bg-brand-deep text-white text-[11px] py-2 px-4 border-b border-white/10 font-medium">
    <div class="max-w-6xl mx-auto flex items-center justify-between">
      <div class="flex items-center gap-2">
        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
        <span class="tracking-wide uppercase font-semibold text-slate-300" data-i18n="top_bar_title">Sekretariat Jenderal Dewan Nasional Kawasan Ekonomi Khusus</span>
      </div>
    </div>
  </div>

  <!-- HEADER -->
  <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-bold focus:text-brand-blue focus:shadow-lg">Langsung ke konten</a>
  <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/90 shadow-xs">
    <div class="max-w-6xl mx-auto flex h-20 items-center justify-between px-4 sm:px-6">
      <a class="flex items-center gap-2 sm:gap-3 font-display shrink-0" href="#top">
        <img src="{{ asset('img/logo-denas-01-sm.png') }}" width="334" height="96" alt="Logo Dewan Nasional KEK" class="h-8 sm:h-10 w-auto object-contain" fetchpriority="high">
        <span class="h-7 w-px bg-slate-300" aria-hidden="true"></span>
        <img src="{{ asset('img/logo-iso-sm.png') }}" width="87" height="96" alt="Logo Indonesia SEZ Outlook 2026" class="h-8 sm:h-10 w-auto object-contain" fetchpriority="high">
      </a>

      <nav class="flex items-center gap-4 sm:gap-6 text-xs font-semibold text-slate-600">
        <a class="hidden hover:text-brand-blue transition-colors md:block" href="#about" data-i18n="nav_about">Tentang Acara</a>
        <a class="hidden hover:text-brand-blue transition-colors md:block" href="#speakers" data-i18n="nav_speakers">Narasumber</a>
        <a class="hidden hover:text-brand-blue transition-colors md:block" href="#agenda" data-i18n="nav_agenda">Agenda</a>
        <a class="hidden hover:text-brand-blue transition-colors md:block" href="#venue" data-i18n="nav_venue">Lokasi</a>
        <a class="hidden hover:text-brand-blue transition-colors md:block" href="#faq" data-i18n="nav_faq">Tanya Jawab</a>

        <!-- Bilingual Switcher -->
        <div class="inline-flex items-center rounded-full border border-slate-200 bg-slate-100 p-0.5 text-[11px] font-bold">
          <button type="button" onclick="setLanguage('id')" id="lang-btn-id" aria-pressed="true" aria-label="Bahasa Indonesia" class="rounded-full px-2.5 py-1 text-white bg-brand-blue transition cursor-pointer">
            ID
          </button>
          <button type="button" onclick="setLanguage('en')" id="lang-btn-en" aria-pressed="false" aria-label="English" class="rounded-full px-2.5 py-1 text-slate-500 hover:text-brand-blue transition cursor-pointer">
            EN
          </button>
        </div>

        <a class="hidden sm:inline-flex items-center gap-2 rounded-xl bg-brand-blue px-4 py-2.5 font-bold text-white hover:bg-blue-800 transition shadow-md shadow-blue-900/15" href="#register">
          <span data-i18n="btn_register">Daftar Sekarang</span> <span aria-hidden="true">↗</span>
        </a>
      </nav>
    </div>
  </header>

  <main id="top">
    <!-- HERO SECTION (Vibrant Navy Gradient with Gold Badges) -->
    <section class="relative overflow-hidden bg-gradient-to-br from-brand-deep via-brand-navy to-[#0F2B6B] text-white py-16 sm:py-24">
      <!-- Glow & Geometric accents -->
      <div class="absolute -right-20 -top-20 w-96 h-96 rounded-full bg-brand-accent/20 blur-3xl pointer-events-none"></div>
      <div class="absolute right-1/4 bottom-0 w-80 h-80 rounded-full bg-amber-500/10 blur-3xl pointer-events-none"></div>

      <div class="relative max-w-6xl mx-auto px-4 sm:px-6">
        <div class="max-w-3xl">
          <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/20 text-brand-amber text-xs font-bold uppercase tracking-wider mb-6">
            <span class="w-2 h-2 rounded-full bg-brand-amber animate-pulse"></span>
            <span data-i18n="hero_tag">Forum Nasional · Jakarta</span>
          </div>

          <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.12] mb-6">
            Indonesia<br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-300 via-yellow-200 to-amber-400">Special Economic Zone</span><br>
            Outlook 2026
          </h1>

          <p class="font-medium text-base sm:text-lg text-blue-100/90 leading-relaxed mb-8" data-i18n="hero_subhead">
            Ministerial Perspectives on Investment, Economic Growth &amp; Strategic Partnership Signing
          </p>

          <div class="flex flex-wrap gap-3 sm:gap-6 text-xs text-slate-200 mb-10">
            <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm px-3.5 py-2 rounded-xl border border-white/15 font-semibold">
              <svg class="w-4 h-4 text-brand-amber shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/></svg>
              <span data-i18n="hero_date">Selasa, 8 Desember 2026</span>
            </div>
            <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm px-3.5 py-2 rounded-xl border border-white/15 font-semibold">
              <svg class="w-4 h-4 text-brand-amber shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-6.1-7-11.5a7 7 0 1114 0C19 14.9 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
              <span data-i18n="hero_venue">Hotel Borobudur Jakarta</span>
            </div>
            <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm px-3.5 py-2 rounded-xl border border-white/15 font-semibold">
              <svg class="w-4 h-4 text-brand-amber shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V10m14 11V10M12 3l9 5H3l9-5zM9 21v-7m6 7v-7"/></svg>
              <span data-i18n="hero_format">Sesi pleno dan penandatanganan MoU</span>
            </div>
          </div>

          <div class="flex flex-wrap items-center gap-4">
            <a href="#register" class="inline-flex items-center gap-2 rounded-xl bg-brand-amber hover:bg-amber-400 text-brand-deep font-extrabold px-6 py-3.5 text-xs sm:text-sm shadow-lg shadow-amber-500/20 transition">
              <span data-i18n="btn_register">Daftar Sekarang</span> <span aria-hidden="true">↗</span>
            </a>
            <a class="inline-flex items-center gap-2 rounded-xl border border-white/30 bg-white/10 hover:bg-white/20 text-white font-bold px-5 py-3.5 text-xs sm:text-sm backdrop-blur-sm transition" href="#about" data-i18n="btn_explore">
              Lihat agenda ↓
            </a>
          </div>

          <p class="mt-12 text-sm text-slate-300 max-w-xl" data-i18n="hero_slogan">
            Keynote Menko Perekonomian, enam sesi menteri, dan penandatanganan MoU dalam satu hari.
          </p>
        </div>
      </div>
    </section>

    <!-- METADATA STRIP -->
    <div class="border-b border-slate-200 bg-white">
      <div class="max-w-6xl mx-auto grid grid-cols-1 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 px-4 sm:px-6 py-4 sm:grid-cols-3 text-xs">
        <div class="py-2 sm:py-0 sm:pr-6">
          <small class="block text-[10px] font-bold uppercase tracking-wider text-slate-400" data-i18n="meta_date_label">Tanggal Acara</small>
          <strong class="font-display text-sm font-extrabold text-brand-navy" data-i18n="meta_date_val">Selasa, 8 Desember 2026</strong>
        </div>
        <div class="py-2 sm:py-0 sm:px-6">
          <small class="block text-[10px] font-bold uppercase tracking-wider text-slate-400" data-i18n="meta_venue_label">Lokasi</small>
          <strong class="font-display text-sm font-extrabold text-brand-navy">Hotel Borobudur Jakarta</strong>
          <span class="block text-[11px] text-slate-500">DKI Jakarta, Indonesia</span>
        </div>
        <div class="py-2 sm:py-0 sm:pl-6">
          <small class="block text-[10px] font-bold uppercase tracking-wider text-slate-400" data-i18n="meta_org_label">Penyelenggara</small>
          <strong class="font-display text-sm font-extrabold text-brand-navy" data-i18n="meta_org_val">Sekretariat Jenderal Dewan Nasional KEK</strong>
        </div>
      </div>
    </div>

    <!-- SECTION 01: ABOUT / EVENT OVERVIEW -->
    <section id="about" class="py-16 sm:py-24 bg-white border-b border-slate-200">
      <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="mb-10 flex flex-col justify-between gap-5 md:flex-row md:items-end">
          <div>
            <div class="text-xs font-bold uppercase tracking-wider text-brand-blue" data-i18n="sec1_tag">01 / Ikhtisar Acara</div>
            <h2 class="mt-2 font-display text-2xl sm:text-4xl font-extrabold text-brand-navy leading-tight" data-i18n="sec1_title">
              Forum investasi KEK bersama tujuh menteri.
            </h2>
          </div>
          <p class="max-w-md text-xs sm:text-sm leading-relaxed text-slate-600" data-i18n="sec1_desc">
            Para pemimpin kementerian, badan usaha pengelola KEK (BUPP), investor, serta mitra strategis berkumpul untuk merumuskan arah masa depan Kawasan Ekonomi Khusus Indonesia.
          </p>
        </div>

        <div class="grid gap-8 md:grid-cols-2 mb-12">
          <div class="bg-blue-50/50 p-6 rounded-2xl border border-blue-100">
            <p class="font-display text-base sm:text-lg font-bold leading-relaxed text-brand-navy" data-i18n="sec1_highlight">
              Dalam mengejar target pertumbuhan ekonomi nasional 8% menuju 2029, <span class="text-brand-blue">KEK memegang peran strategis dalam memperkuat daya saing investasi dan pemerataan ekonomi di luar Jawa.</span>
            </p>
          </div>
          <div class="space-y-4 text-xs sm:text-sm leading-relaxed text-slate-600">
            <p data-i18n="sec1_p1">Indonesia SEZ Outlook 2026 diselenggarakan oleh Sekretariat Jenderal Dewan Nasional Kawasan Ekonomi Khusus.</p>
            <p data-i18n="sec1_p2">Melalui pandangan para menteri, diskusi strategis lintas sektor, serta seremoni penandatanganan Nota Kesepahaman (MoU), acara ini bertujuan mempertegas komitmen pemerintah, membangun kemitraan strategis, dan memperkuat kepastian investasi di ekosistem KEK Indonesia.</p>
          </div>
        </div>

        <!-- 3 Color Pillar Cards -->
        <div class="grid gap-4 sm:grid-cols-3">
          <article class="bg-gradient-to-br from-blue-50 to-white p-6 rounded-2xl border border-blue-200 shadow-xs">
            <span class="text-[10px] font-extrabold tracking-wider text-brand-blue uppercase" data-i18n="pill_1_tag">01 — PERSPEKTIF</span>
            <h3 class="mt-3 font-display text-base font-extrabold text-brand-navy" data-i18n="pill_1_title">Pandangan Para Menteri</h3>
            <p class="mt-2 text-xs leading-relaxed text-slate-600" data-i18n="pill_1_desc">Arah kebijakan, kepastian regulasi, dan peluang di berbagai sektor prioritas.</p>
          </article>
          <article class="bg-gradient-to-br from-amber-50 to-white p-6 rounded-2xl border border-amber-200 shadow-xs">
            <span class="text-[10px] font-extrabold tracking-wider text-amber-700 uppercase" data-i18n="pill_2_tag">02 — KEMITRAAN</span>
            <h3 class="mt-3 font-display text-base font-extrabold text-brand-navy" data-i18n="pill_2_title">Penandatanganan Strategis</h3>
            <p class="mt-2 text-xs leading-relaxed text-slate-600" data-i18n="pill_2_desc">Kolaborasi konkret lintas sektor untuk mempercepat realisasi proyek KEK.</p>
          </article>
          <article class="bg-gradient-to-br from-emerald-50 to-white p-6 rounded-2xl border border-emerald-200 shadow-xs">
            <span class="text-[10px] font-extrabold tracking-wider text-emerald-700 uppercase" data-i18n="pill_3_tag">03 — INVESTASI</span>
            <h3 class="mt-3 font-display text-base font-extrabold text-brand-navy" data-i18n="pill_3_title">Peluang Investasi</h3>
            <p class="mt-2 text-xs leading-relaxed text-slate-600" data-i18n="pill_3_desc">Menghubungkan peluang penanaman modal dengan ekosistem bisnis KEK.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- SECTION 02: MINISTERIAL PERSPECTIVES (VIBRANT SPEAKER TILES) -->
    <section id="speakers" class="py-16 sm:py-24 bg-slate-100">
      <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="mb-10 flex flex-col justify-between gap-5 md:flex-row md:items-end">
          <div>
            <div class="text-xs font-bold uppercase tracking-wider text-brand-blue" data-i18n="sec2_tag">02 / Pandangan Para Menteri</div>
            <h2 class="mt-2 font-display text-2xl sm:text-4xl font-extrabold text-brand-navy leading-tight" data-i18n="sec2_title">
              Keynote dan enam sesi menteri.
            </h2>
          </div>
          <p class="max-w-md text-xs sm:text-sm leading-relaxed text-slate-600" data-i18n="sec2_desc">
            Peluang investasi, arah kebijakan fiskal &amp; regulasi, dan peran strategis KEK dalam memacu pertumbuhan ekonomi Indonesia.
          </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          
          <!-- Speaker 1: Menko -->
          <article class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-brand-blue hover:shadow-md transition sm:col-span-2 flex flex-col justify-between">
            <div>
              <div class="flex items-center gap-4 mb-4">
                <img src="https://upload.wikimedia.org/wikipedia/commons/c/cf/Airlangga_Hartarto%2C_Menko_Perekonomian_2026_Official_Portrait.jpg" 
                  alt="Airlangga Hartarto" 
                  width="64" height="80" loading="lazy" class="text-[0px] overflow-hidden w-16 h-20 rounded-xl object-cover border border-slate-200 bg-slate-100 shrink-0" decoding="async">
                <div>
                  <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 uppercase">Keynote Remarks</span>
                  <h3 class="font-display font-extrabold text-base text-brand-navy mt-1">Airlangga Hartarto</h3>
                  <span class="text-xs font-semibold text-brand-blue block" data-i18n="spk7_role">Menteri Koordinator Bidang Perekonomian</span>
                </div>
              </div>
              <p class="text-xs font-bold text-amber-700 italic mb-2" data-i18n="spk7_topic">
                "Indonesia Economic Outlook: KEK as a Strategic Engine of National Economic Growth"
              </p>
              <p class="text-xs text-slate-600 leading-relaxed">
                Arah kebijakan makroekonomi, prospek investasi terintegrasi, dan proyeksi New Indonesia SEZ dalam mencapai target pertumbuhan nasional.
              </p>
            </div>
          </article>

          <!-- Speaker 3: Prof Yassierli -->
          <article class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-brand-blue hover:shadow-md transition flex flex-col justify-between">
            <div>
              <div class="flex items-center gap-3 mb-3">
                <img src="https://upload.wikimedia.org/wikipedia/commons/1/14/Yassierli%2C_Menteri_Ketenagakerjaan_2024.png" 
                  alt="Prof. Yassierli" 
                  width="48" height="64" loading="lazy" class="text-[0px] overflow-hidden w-12 h-16 rounded-lg object-cover border border-slate-200 bg-slate-100 shrink-0" decoding="async">
                <div>
                  <small class="text-[10px] font-bold text-slate-400">SESSION 01</small>
                  <h3 class="font-display font-bold text-sm text-brand-navy leading-snug">Prof. Yassierli</h3>
                  <span class="text-[11px] font-semibold text-brand-blue block" data-i18n="spk1_role">Menteri Ketenagakerjaan</span>
                </div>
              </div>
              <p class="text-[11px] font-bold text-slate-700 italic mb-2" data-i18n="spk1_topic">
                SEZs & Employment: Job Creation & Workforce Development
              </p>
            </div>
          </article>

          <!-- Speaker 2: Rosan Roeslani -->
          <article class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-brand-blue hover:shadow-md transition flex flex-col justify-between">
            <div>
              <div class="flex items-center gap-3 mb-3">
                <img src="https://upload.wikimedia.org/wikipedia/commons/1/1f/Rosan_Perkasa_Roeslani%2C_Menteri_Investasi_dan_Hilirisasi_%282024%29.webp" 
                  alt="Rosan Perkasa Roeslani" 
                  width="48" height="64" loading="lazy" class="text-[0px] overflow-hidden w-12 h-16 rounded-lg object-cover border border-slate-200 bg-slate-100 shrink-0" decoding="async">
                <div>
                  <small class="text-[10px] font-bold text-slate-400">SESSION 02</small>
                  <h3 class="font-display font-bold text-sm text-brand-navy leading-snug">Rosan Perkasa Roeslani</h3>
                  <span class="text-[11px] font-semibold text-brand-blue block" data-i18n="spk2_role">Menteri Investasi / BKPM</span>
                </div>
              </div>
              <p class="text-[11px] font-bold text-slate-700 italic mb-2" data-i18n="spk2_topic">
                National Investment Outlook: Realizing Opportunities through SEZ
              </p>
            </div>
          </article>

          <!-- Speaker 6: Menpar -->
          <article class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-brand-blue hover:shadow-md transition flex flex-col justify-between">
            <div>
              <div class="flex items-center gap-3 mb-3">
                <div class="w-12 h-16 rounded-lg bg-slate-100 border border-slate-200 flex flex-col items-center justify-center text-slate-400 shrink-0" title="Foto resmi menyusul"><svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path stroke-linecap="round" d="M5 20c1.2-3.6 3.9-5.5 7-5.5s5.8 1.9 7 5.5"/></svg></div>
                <div>
                  <small class="text-[10px] font-bold text-slate-400">SESSION 03</small>
                  <h3 class="font-display font-bold text-sm text-brand-navy leading-snug">Menteri Pariwisata</h3>
                  <span class="text-[11px] font-semibold text-cyan-700 block" data-i18n="spk3_role">Kementerian Pariwisata RI</span>
                </div>
              </div>
              <p class="text-[11px] font-bold text-slate-700 italic mb-2" data-i18n="spk3_topic">
                Unlocking Sustainable Tourism Opportunities through SEZs
              </p>
            </div>
          </article>

          <!-- Speaker 4: Menkes -->
          <article class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-brand-blue hover:shadow-md transition flex flex-col justify-between">
            <div>
              <div class="flex items-center gap-3 mb-3">
                <div class="w-12 h-16 rounded-lg bg-slate-100 border border-slate-200 flex flex-col items-center justify-center text-slate-400 shrink-0" title="Foto resmi menyusul"><svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path stroke-linecap="round" d="M5 20c1.2-3.6 3.9-5.5 7-5.5s5.8 1.9 7 5.5"/></svg></div>
                <div>
                  <small class="text-[10px] font-bold text-slate-400">SESSION 04</small>
                  <h3 class="font-display font-bold text-sm text-brand-navy leading-snug">Menteri Kesehatan</h3>
                  <span class="text-[11px] font-semibold text-emerald-700 block" data-i18n="spk4_role">Kementerian Kesehatan RI</span>
                </div>
              </div>
              <p class="text-[11px] font-bold text-slate-700 italic mb-2" data-i18n="spk4_topic">
                Advancing Healthcare Services & Medical Tourism through SEZs
              </p>
            </div>
          </article>

          <!-- Speaker 5: Menperin -->
          <article class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-brand-blue hover:shadow-md transition flex flex-col justify-between">
            <div>
              <div class="flex items-center gap-3 mb-3">
                <div class="w-12 h-16 rounded-lg bg-slate-100 border border-slate-200 flex flex-col items-center justify-center text-slate-400 shrink-0" title="Foto resmi menyusul"><svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path stroke-linecap="round" d="M5 20c1.2-3.6 3.9-5.5 7-5.5s5.8 1.9 7 5.5"/></svg></div>
                <div>
                  <small class="text-[10px] font-bold text-slate-400">SESSION 05</small>
                  <h3 class="font-display font-bold text-sm text-brand-navy leading-snug">Menteri Perindustrian</h3>
                  <span class="text-[11px] font-semibold text-slate-700 block" data-i18n="spk5_role">Kementerian Perindustrian RI</span>
                </div>
              </div>
              <p class="text-[11px] font-bold text-slate-700 italic mb-2" data-i18n="spk5_topic">
                Strengthening Industrial Ecosystems & Integrated Supply Chains
              </p>
            </div>
          </article>

          <!-- Speaker 7: MenEkraf -->
          <article class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-brand-blue hover:shadow-md transition flex flex-col justify-between">
            <div>
              <div class="flex items-center gap-3 mb-3">
                <div class="w-12 h-16 rounded-lg bg-slate-100 border border-slate-200 flex flex-col items-center justify-center text-slate-400 shrink-0" title="Foto resmi menyusul"><svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path stroke-linecap="round" d="M5 20c1.2-3.6 3.9-5.5 7-5.5s5.8 1.9 7 5.5"/></svg></div>
                <div>
                  <small class="text-[10px] font-bold text-slate-400">SESSION 06</small>
                  <h3 class="font-display font-bold text-sm text-brand-navy leading-snug">Menteri Ekonomi Kreatif</h3>
                  <span class="text-[11px] font-semibold text-purple-700 block" data-i18n="spk6_role">Badan Ekonomi Kreatif RI</span>
                </div>
              </div>
              <p class="text-[11px] font-bold text-slate-700 italic mb-2" data-i18n="spk6_topic">
                Creative Economy: AI & Creative-Tech Ecosystems in SEZs
              </p>
            </div>
          </article>

        </div>
      </div>
    </section>

    <!-- SECTION 03: AGENDA (CLEAN TIMELINE) -->
    <section id="agenda" class="py-16 sm:py-24 bg-white border-b border-slate-200">
      <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-[.7fr_1.3fr] gap-10">
          <div>
            <div class="text-xs font-bold uppercase tracking-wider text-brand-blue" data-i18n="sec3_tag">03 / Agenda Kegiatan</div>
            <h2 class="mt-2 font-display text-2xl sm:text-3xl font-extrabold text-brand-navy leading-tight" data-i18n="sec3_title">
              Agenda Selasa, 8 Desember 2026.
            </h2>
            <p class="mt-4 text-xs sm:text-sm leading-relaxed text-slate-600" data-i18n="sec3_desc">
              Jadwal pelaksanaan forum Indonesia Special Economic Zone Outlook 2026.
            </p>
          </div>

          <div class="bg-slate-50 rounded-2xl border border-slate-200 divide-y divide-slate-200 text-xs">
            <div class="p-4 sm:p-5 flex items-start gap-4">
              <span class="font-mono font-bold text-brand-blue bg-blue-100 px-2.5 py-1 rounded-md shrink-0">09:30 – 09:35</span>
              <div>
                <h3 class="font-bold text-sm text-brand-navy" data-i18n="agenda_1_title">Sesi Pembukaan & Sambutan MC</h3>
                <p class="text-slate-500 mt-1">Pembukaan resmi, lagu Indonesia Raya, dan pengantar moderator.</p>
              </div>
            </div>

            <div class="p-4 sm:p-5 flex items-start gap-4">
              <span class="font-mono font-bold text-brand-blue bg-blue-100 px-2.5 py-1 rounded-md shrink-0">09:35 – 11:20</span>
              <div>
                <h3 class="font-bold text-sm text-brand-navy" data-i18n="agenda_2_title">Ministerial Perspectives on Investment & Economic Growth</h3>
                <p class="text-slate-600 mt-1 leading-relaxed" data-i18n="agenda_2_desc">
                  Paparan komprehensif prospek ekonomi, peluang investasi, dan peran strategis KEK dari 7 Menteri Kabinet RI.
                </p>
              </div>
            </div>

            <div class="p-4 sm:p-5 flex items-start gap-4 bg-amber-50/60">
              <span class="font-mono font-bold text-amber-800 bg-amber-200/80 px-2.5 py-1 rounded-md shrink-0">11:20 – 12:10</span>
              <div>
                <h3 class="font-bold text-sm text-amber-950" data-i18n="agenda_3_title">Penandatanganan Kerja Sama Strategis (MoU Signing)</h3>
                <p class="text-amber-800 mt-1 leading-relaxed" data-i18n="agenda_3_desc">
                  Seremoni nota kesepahaman antara BUPP KEK bersama mitra investor (Manufaktur, Pariwisata, Kesehatan, AI/Ekraf).
                </p>
              </div>
            </div>

            <div class="p-4 sm:p-5 flex items-start gap-4">
              <span class="font-mono font-bold text-brand-blue bg-blue-100 px-2.5 py-1 rounded-md shrink-0">12:30 – Selesai</span>
              <div>
                <h3 class="font-bold text-sm text-brand-navy" data-i18n="agenda_4_title">Executive Luncheon & Bilateral Networking</h3>
                <p class="text-slate-600 mt-1 leading-relaxed" data-i18n="agenda_4_desc">
                  Jamuan makan siang dan networking bersama pejabat KEK dan calon mitra.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 04: VIDEO TEASER & DIRECTORY (RICH COLOR) -->
    <section class="py-16 sm:py-24 bg-gradient-to-br from-brand-deep via-brand-navy to-[#0F2B6B] text-white">
      <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="mb-10 flex flex-col justify-between gap-5 md:flex-row md:items-end">
          <div>
            <div class="text-xs font-bold uppercase tracking-wider text-amber-400" data-i18n="sec4_tag">04 / Jelajahi KEK Indonesia</div>
            <h2 class="mt-2 font-display text-2xl sm:text-4xl font-extrabold text-white leading-tight" data-i18n="sec4_title">
              25 Kawasan Ekonomi Khusus di Indonesia.
            </h2>
          </div>
          <p class="max-w-md text-xs sm:text-sm leading-relaxed text-blue-100" data-i18n="sec4_desc">
            Informasi lengkap dan profil potensi 25 Kawasan Ekonomi Khusus yang tersebar di wilayah strategis Indonesia.
          </p>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
          <div class="aspect-video rounded-2xl overflow-hidden bg-black/40 border border-white/20 shadow-xl">
            <iframe class="h-full w-full" loading="lazy" src="https://www.youtube-nocookie.com/embed/yYtU1Z_wDhs" title="Indonesia SEZ Teaser" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
          </div>
          <div class="bg-white/10 backdrop-blur-md rounded-2xl p-7 border border-white/20 flex flex-col justify-between">
            <div>
              <div class="text-4xl font-black text-amber-300 font-display">25 <span class="text-base font-bold text-white tracking-normal">Kawasan Ekonomi Khusus</span></div>
              <h3 class="mt-3 font-display text-lg font-bold text-white" data-i18n="sec4_box_title">
                Profil, sektor, dan insentif setiap KEK.
              </h3>
              <p class="mt-3 text-xs leading-relaxed text-slate-200" data-i18n="sec4_box_desc">
                Pelajari fokus sektor, fasilitas insentif fiskal, masterplan kawasan, dan infrastruktur penunjang dari setiap KEK.
              </p>
            </div>
            <a href="https://kek.go.id" target="_blank" class="mt-6 inline-flex items-center gap-2 text-xs font-extrabold text-amber-300 hover:text-amber-200 hover:underline">
              <span data-i18n="sec4_box_link">Buka Direktori Resmi KEK ↗</span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 05: VENUE & GOOGLE MAPS -->
    <section id="venue" class="py-16 sm:py-24 bg-white border-b border-slate-200">
      <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-[.8fr_1.2fr] gap-8 items-center">
          <div>
            <div class="text-xs font-bold uppercase tracking-wider text-brand-blue" data-i18n="sec5_tag">05 / Lokasi Acara</div>
            <h2 class="mt-2 font-display text-2xl sm:text-3xl font-extrabold text-brand-navy" data-i18n="sec5_title">
              Hotel Borobudur, Jakarta Pusat.
            </h2>
            <p class="mt-4 text-xs sm:text-sm leading-relaxed text-slate-600" data-i18n="sec5_desc">
              Indonesia SEZ Outlook 2026 akan diselenggarakan di Hotel Borobudur Jakarta.
            </p>
            <div class="mt-6 p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs leading-relaxed">
              <strong class="block font-bold text-sm text-brand-navy">Hotel Borobudur Jakarta</strong>
              <span>Jl. Lapangan Banteng Selatan No.1, Pasar Baru, Sawah Besar, Jakarta Pusat</span>
            </div>
          </div>
          <div class="h-64 sm:h-72 rounded-2xl overflow-hidden border border-slate-200 shadow-sm">
            <iframe class="h-full w-full" title="Map to Hotel Borobudur Jakarta" src="https://maps.google.com/maps?q=Hotel%20Borobudur%20Jakarta&t=&z=14&ie=UTF8&iwloc=&output=embed" loading="lazy"></iframe>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 06: REGISTRATION GATEWAY (2 VIBRANT CARDS) -->
    <section id="register" class="py-16 sm:py-24 bg-brand-light border-b border-blue-100">
      <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="mb-10 text-center max-w-2xl mx-auto">
          <span class="text-xs font-bold uppercase tracking-wider text-brand-blue" data-i18n="sec6_tag">06 / Registrasi Peserta</span>
          <h2 class="mt-2 font-display text-2xl sm:text-4xl font-extrabold text-brand-navy" data-i18n="sec6_title">
            Pendaftaran investor, media, dan umum.
          </h2>
          <p class="mt-3 text-xs sm:text-sm text-slate-600" data-i18n="sec6_desc">
            Pilih kategori yang paling sesuai dengan profil Anda sebelum melanjutkan ke formulir pendaftaran resmi.
          </p>
        </div>

        <!-- 3 kartu registrasi publik. Undangan khusus mendaftar lewat link undangan, tidak tampil di sini. -->
        <div class="grid gap-6 md:grid-cols-3 max-w-5xl mx-auto">

          <div class="bg-white rounded-3xl p-7 border border-slate-200 shadow-md hover:border-brand-blue hover:shadow-xl transition flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between mb-4">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">01</span>
                <svg class="w-6 h-6 text-brand-blue" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18v12H3zM8 7V5a2 2 0 012-2h4a2 2 0 012 2v2M3 12h18"/></svg>
              </div>
              <h3 class="font-display font-extrabold text-xl text-brand-navy mb-2" data-i18n="cat_investor_title">Investor</h3>
              <p class="text-xs text-slate-600 leading-relaxed mb-6" data-i18n="cat_investor_desc">Investor domestik dan asing yang ingin menjajaki peluang investasi di Kawasan Ekonomi Khusus Indonesia.</p>
            </div>
            <a href="{{ route('daftar.show', ['type' => 'investor']) }}" data-lang-link class="w-full py-3.5 px-5 rounded-xl bg-brand-blue hover:bg-blue-800 text-white font-bold text-xs uppercase tracking-wider shadow-md transition flex items-center justify-center gap-2">
              <span data-i18n="btn_reg_investor">Daftar sebagai Investor</span> <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8"/></svg>
            </a>
          </div>

          <div class="bg-white rounded-3xl p-7 border border-slate-200 shadow-md hover:border-brand-blue hover:shadow-xl transition flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between mb-4">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">02</span>
                <svg class="w-6 h-6 text-brand-blue" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5h13v14H6a2 2 0 01-2-2V5zm13 4h3v8a2 2 0 01-2 2M8 9h5M8 13h5M8 16h3"/></svg>
              </div>
              <h3 class="font-display font-extrabold text-xl text-brand-navy mb-2" data-i18n="cat_media_title">Media</h3>
              <p class="text-xs text-slate-600 leading-relaxed mb-6" data-i18n="cat_media_desc">Jurnalis dan perwakilan media cetak, online, TV, dan radio yang akan meliput acara.</p>
            </div>
            <a href="{{ route('daftar.show', ['type' => 'media']) }}" data-lang-link class="w-full py-3.5 px-5 rounded-xl bg-brand-blue hover:bg-blue-800 text-white font-bold text-xs uppercase tracking-wider shadow-md transition flex items-center justify-center gap-2">
              <span data-i18n="btn_reg_media">Daftar sebagai Media</span> <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8"/></svg>
            </a>
          </div>

          <div class="bg-white rounded-3xl p-7 border border-slate-200 shadow-md hover:border-brand-blue hover:shadow-xl transition flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between mb-4">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">03</span>
                <svg class="w-6 h-6 text-brand-blue" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path stroke-linecap="round" d="M3 20c.8-3.2 3.1-5 6-5s5.2 1.8 6 5M16 5.5a3 3 0 010 5.5M18 15c1.6.6 2.6 2.2 3 5"/></svg>
              </div>
              <h3 class="font-display font-extrabold text-xl text-brand-navy mb-2" data-i18n="cat_general_title">Umum</h3>
              <p class="text-xs text-slate-600 leading-relaxed mb-6" data-i18n="cat_general_desc">Masyarakat, praktisi, akademisi, dan mahasiswa.</p>
            </div>
            <a href="{{ route('daftar.show', ['type' => 'umum']) }}" data-lang-link class="w-full py-3.5 px-5 rounded-xl bg-brand-blue hover:bg-blue-800 text-white font-bold text-xs uppercase tracking-wider shadow-md transition flex items-center justify-center gap-2">
              <span data-i18n="btn_reg_general">Daftar sebagai Peserta Umum</span> <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8"/></svg>
            </a>
          </div>

        </div>
        <p class="mt-6 text-center text-xs text-slate-500" data-i18n="reg_invite_note">Tamu undangan (pejabat, perwakilan negara, mitra, dan pengisi acara) mendaftar melalui link undangan yang dikirim panitia.</p>
      </div>
    </section>

    <!-- SECTION 07: FAQ ACCORDION -->
    <section id="faq" class="py-16 sm:py-24 bg-white">
      <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-[.7fr_1.3fr] gap-10">
          <div>
            <div class="text-xs font-bold uppercase tracking-wider text-brand-blue" data-i18n="sec7_tag">07 / Tanya Jawab</div>
            <h2 class="mt-2 font-display text-2xl sm:text-3xl font-extrabold text-brand-navy leading-tight" data-i18n="sec7_title">
              Informasi penting sebelum Anda hadir.
            </h2>
            <p class="mt-4 text-xs sm:text-sm leading-relaxed text-slate-600" data-i18n="sec7_desc">
              Rincian informasi untuk membantu persiapan kehadiran Anda di Indonesia SEZ Outlook 2026.
            </p>
          </div>

          <div class="border-t border-slate-200 divide-y divide-slate-200">
            <details class="py-4">
              <summary class="flex cursor-pointer items-center justify-between gap-4 font-display font-bold text-sm text-brand-navy">
                <span data-i18n="faq_1_q">Apa itu Indonesia SEZ Outlook 2026?</span>
                <span class="plus-icon text-lg text-brand-blue transition-transform">+</span>
              </summary>
              <p class="mt-2 text-xs leading-relaxed text-slate-600" data-i18n="faq_1_a">
                Indonesia SEZ Outlook 2026 adalah forum tingkat tinggi yang mempertemukan badan usaha pembangun dan pengelola KEK (BUPP), calon investor, serta pemangku kebijakan pemerintah. Diselenggarakan oleh Sekretariat Jenderal Dewan Nasional KEK.
              </p>
            </details>

            <details class="py-4">
              <summary class="flex cursor-pointer items-center justify-between gap-4 font-display font-bold text-sm text-brand-navy">
                <span data-i18n="faq_2_q">Kapan dan di mana acara berlangsung?</span>
                <span class="plus-icon text-lg text-brand-blue transition-transform">+</span>
              </summary>
              <p class="mt-2 text-xs leading-relaxed text-slate-600" data-i18n="faq_2_a">
                Acara akan berlangsung pada tanggal 8 Desember 2026 di Hotel Borobudur Jakarta, Indonesia.
              </p>
            </details>

            <details class="py-4">
              <summary class="flex cursor-pointer items-center justify-between gap-4 font-display font-bold text-sm text-brand-navy">
                <span data-i18n="faq_3_q">Bagaimana cara mendaftar?</span>
                <span class="plus-icon text-lg text-brand-blue transition-transform">+</span>
              </summary>
              <p class="mt-2 text-xs leading-relaxed text-slate-600" data-i18n="faq_3_a">
                Pilih kategori Investor, Media, atau Umum, lalu isi formulirnya. Setelah dikirim, konfirmasi tampil di layar dan dikirim ke email Anda. Tamu undangan mendaftar melalui link undangan dari panitia.
              </p>
            </details>

            <details class="py-4">
              <summary class="flex cursor-pointer items-center justify-between gap-4 font-display font-bold text-sm text-brand-navy">
                <span data-i18n="faq_4_q">Bagaimana jika email saya sudah terdaftar sebelumnya?</span>
                <span class="plus-icon text-lg text-brand-blue transition-transform">+</span>
              </summary>
              <p class="mt-2 text-xs leading-relaxed text-slate-600" data-i18n="faq_4_a">
                Anda tidak perlu mendaftar lagi. Sistem tidak membuat data ganda dan akan mengirim ulang konfirmasi ke email tersebut.
              </p>
            </details>

            <details class="py-4">
              <summary class="flex cursor-pointer items-center justify-between gap-4 font-display font-bold text-sm text-brand-navy">
                <span data-i18n="faq_5_q">Apakah dapat mengikuti acara secara online (daring)?</span>
                <span class="plus-icon text-lg text-brand-blue transition-transform">+</span>
              </summary>
              <p class="mt-2 text-xs leading-relaxed text-slate-600" data-i18n="faq_5_a">
                Ya, pada formulir registrasi tersedia opsi kehadiran Daring (Online). Akses live streaming interaktif akan dikirimkan ke email terdaftar.
              </p>
            </details>
          </div>
        </div>
      </div>
    </section>

    <!-- CONTACT BANNER -->
    <section class="bg-brand-navy py-12 text-white">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div>
          <span class="text-[10px] font-bold uppercase tracking-wider text-brand-amber" data-i18n="contact_tag">Kontak Panitia</span>
          <h2 class="font-display font-bold text-xl sm:text-2xl mt-1" data-i18n="contact_title">Ada pertanyaan seputar acara atau investasi KEK?</h2>
          <p class="text-xs text-slate-300 mt-1" data-i18n="contact_desc">Email: businessforum@kek.go.id | Telepon: (021) 3912491</p>
        </div>
        <a href="mailto:businessforum@kek.go.id" class="px-5 py-3 rounded-xl bg-brand-amber hover:bg-amber-400 text-brand-deep font-bold text-xs uppercase tracking-wider transition shrink-0">
          <span data-i18n="contact_btn">Hubungi Panitia</span> <span>↗</span>
        </a>
      </div>
    </section>
  </main>

  <!-- FOOTER -->
  <footer class="bg-brand-deep text-slate-400 py-8 text-xs border-t border-slate-800">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-4">
      <div class="flex items-center gap-3">
        <img src="/img/logo-denas-sm.png" width="136" height="96" alt="Dewan Nasional KEK" class="h-8 w-auto object-contain brightness-0 invert" loading="lazy">
        <span class="font-bold text-white tracking-wide">INDONESIA SEZ OUTLOOK 2026</span>
      </div>
      <p class="text-slate-400 text-center" data-i18n="footer_org">Diselenggarakan oleh Sekretariat Jenderal Dewan Nasional KEK</p>
      <span>&copy; 2026</span>
    </div>
  </footer>

  <!-- ========================================== -->
  <!-- JAVASCRIPT: BILINGUAL & FORM LOGIC         -->
  <!-- ========================================== -->
  <script>
    const i18n = {
      id: {
        top_bar_title: 'Sekretariat Jenderal Dewan Nasional Kawasan Ekonomi Khusus',
        nav_about: 'Tentang Acara',
        nav_speakers: 'Narasumber',
        nav_agenda: 'Agenda',
        nav_venue: 'Lokasi',
        nav_faq: 'Tanya Jawab',
        btn_register: 'Daftar Sekarang',
        hero_tag: 'Forum Nasional · Jakarta',
        hero_subhead: 'Ministerial Perspectives on Investment, Economic Growth & Strategic Partnership Signing',
        hero_date: 'Selasa, 8 Desember 2026',
        hero_venue: 'Hotel Borobudur Jakarta',
        hero_format: 'Sesi pleno dan penandatanganan MoU',
        btn_explore: 'Lihat agenda ↓',
        hero_slogan: 'Keynote Menko Perekonomian, enam sesi menteri, dan penandatanganan MoU dalam satu hari.',
        meta_date_label: 'Tanggal Acara',
        meta_date_val: 'Selasa, 8 Desember 2026',
        meta_venue_label: 'Lokasi',
        meta_org_label: 'Penyelenggara',
        meta_org_val: 'Sekretariat Jenderal Dewan Nasional KEK',
        sec1_tag: '01 / Ikhtisar Acara',
        sec1_title: 'Forum investasi KEK bersama tujuh menteri.',
        sec1_desc: 'Para pemimpin kementerian, badan usaha pengelola KEK (BUPP), investor, serta mitra strategis berkumpul untuk merumuskan arah masa depan Kawasan Ekonomi Khusus Indonesia.',
        sec1_highlight: 'Dalam mengejar target pertumbuhan ekonomi nasional 8% menuju 2029, KEK memegang peran strategis dalam memperkuat daya saing investasi dan pemerataan ekonomi di luar Jawa.',
        sec1_p1: 'Indonesia SEZ Outlook 2026 diselenggarakan oleh Sekretariat Jenderal Dewan Nasional Kawasan Ekonomi Khusus.',
        sec1_p2: 'Melalui pandangan para menteri, diskusi strategis lintas sektor, serta seremoni penandatanganan Nota Kesepahaman (MoU), acara ini bertujuan mempertegas komitmen pemerintah, membangun kemitraan strategis, dan memperkuat kepastian investasi di ekosistem KEK Indonesia.',
        pill_1_tag: '01 — PERSPEKTIF',
        pill_1_title: 'Pandangan Para Menteri',
        pill_1_desc: 'Arah kebijakan, kepastian regulasi, dan peluang di berbagai sektor prioritas.',
        pill_2_tag: '02 — KEMITRAAN',
        pill_2_title: 'Penandatanganan Strategis',
        pill_2_desc: 'Kolaborasi konkret lintas sektor untuk mempercepat realisasi proyek KEK.',
        pill_3_tag: '03 — INVESTASI',
        pill_3_title: 'Peluang Investasi',
        pill_3_desc: 'Menghubungkan peluang penanaman modal dengan ekosistem bisnis KEK.',
        sec2_tag: '02 / Pandangan Para Menteri',
        sec2_title: 'Keynote dan enam sesi menteri.',
        sec2_desc: 'Peluang investasi, arah kebijakan fiskal & regulasi, dan peran strategis KEK dalam memacu pertumbuhan ekonomi Indonesia.',
        spk1_topic: 'SEZs and Employment: Job Creation & Workforce Development',
        spk1_role: 'Menteri Ketenagakerjaan',
        spk2_topic: 'National Investment Outlook: Realizing Opportunities through SEZ',
        spk2_role: 'Menteri Investasi / BKPM',
        spk3_topic: 'Unlocking Sustainable Tourism Opportunities through SEZs',
        spk3_role: 'Menteri Pariwisata',
        spk4_topic: 'Advancing Healthcare Services & Medical Tourism through SEZs',
        spk4_role: 'Menteri Kesehatan',
        spk5_topic: 'Strengthening Industrial Ecosystems & Integrated Supply Chains',
        spk5_role: 'Menteri Perindustrian',
        spk6_topic: 'Creative Economy: AI & Creative-Tech Ecosystems in SEZs',
        spk6_role: 'Badan Ekonomi Kreatif RI',
        spk7_topic: 'Indonesia Economic Outlook: KEK as a Strategic Engine of National Economic Growth',
        spk7_role: 'Menteri Koordinator Bidang Perekonomian',
        sec3_tag: '03 / Agenda Kegiatan',
        sec3_title: 'Agenda Selasa, 8 Desember 2026.',
        sec3_desc: 'Jadwal pelaksanaan forum Indonesia Special Economic Zone Outlook 2026.',
        agenda_1_title: 'Sesi Pembukaan & Sambutan MC',
        agenda_2_title: 'Ministerial Perspectives on Investment & Economic Growth',
        agenda_2_desc: 'Paparan komprehensif prospek ekonomi, peluang investasi, dan peran strategis KEK dari 7 Menteri Kabinet RI.',
        agenda_3_title: 'Penandatanganan Kerja Sama Strategis (MoU Signing)',
        agenda_3_desc: 'Seremoni nota kesepahaman antara BUPP KEK bersama mitra investor (Manufaktur, Pariwisata, Kesehatan, AI/Ekraf).',
        agenda_4_title: 'Executive Luncheon & Bilateral Networking',
        agenda_4_desc: 'Jamuan makan siang dan networking bersama pejabat KEK dan calon mitra.',
        sec4_tag: '04 / Jelajahi KEK Indonesia',
        sec4_title: '25 Kawasan Ekonomi Khusus di Indonesia.',
        sec4_desc: 'Informasi lengkap dan profil potensi 25 Kawasan Ekonomi Khusus yang tersebar di wilayah strategis Indonesia.',
        sec4_box_title: 'Profil, sektor, dan insentif setiap KEK.',
        sec4_box_desc: 'Pelajari fokus sektor, fasilitas insentif fiskal, masterplan kawasan, dan infrastruktur penunjang dari setiap KEK.',
        sec4_box_link: 'Buka Direktori Resmi KEK ↗',
        sec5_tag: '05 / Lokasi Acara',
        sec5_title: 'Hotel Borobudur, Jakarta Pusat.',
        sec5_desc: 'Indonesia SEZ Outlook 2026 akan diselenggarakan di Hotel Borobudur Jakarta.',
        sec6_tag: '06 / Registrasi Peserta',
        sec6_title: 'Pendaftaran investor, media, dan umum.',
        sec6_desc: 'Pilih kategori yang paling sesuai dengan profil Anda sebelum melanjutkan ke formulir pendaftaran resmi.',
        cat_investor_title: 'Investor',
        cat_investor_desc: 'Investor domestik dan asing yang ingin menjajaki peluang investasi di Kawasan Ekonomi Khusus Indonesia.',
        cat_media_title: 'Media',
        cat_media_desc: 'Jurnalis dan perwakilan media cetak, online, TV, dan radio yang akan meliput acara.',
        cat_general_title: 'Umum',
        cat_general_desc: 'Masyarakat, praktisi, akademisi, dan mahasiswa.',
        btn_reg_investor: 'Daftar sebagai Investor',
        btn_reg_media: 'Daftar sebagai Media',
        btn_reg_general: 'Daftar sebagai Peserta Umum',
        reg_invite_note: 'Tamu undangan (pejabat, perwakilan negara, mitra, dan pengisi acara) mendaftar melalui link undangan yang dikirim panitia.',
        sec7_tag: '07 / Tanya Jawab',
        sec7_title: 'Informasi penting sebelum Anda hadir.',
        sec7_desc: 'Rincian informasi untuk membantu persiapan kehadiran Anda di Indonesia SEZ Outlook 2026.',
        faq_1_q: 'Apa itu Indonesia SEZ Outlook 2026?',
        faq_1_a: 'Indonesia SEZ Outlook 2026 adalah forum tingkat tinggi yang mempertemukan badan usaha pembangun dan pengelola KEK (BUPP), calon investor, serta pemangku kebijakan pemerintah. Diselenggarakan oleh Sekretariat Jenderal Dewan Nasional KEK.',
        faq_2_q: 'Kapan dan di mana acara berlangsung?',
        faq_2_a: 'Acara akan berlangsung pada tanggal 8 Desember 2026 di Hotel Borobudur Jakarta, Indonesia.',
        faq_3_q: 'Bagaimana cara mendaftar?',
        faq_3_a: 'Pilih kategori Investor, Media, atau Umum, lalu isi formulirnya. Setelah dikirim, konfirmasi tampil di layar dan dikirim ke email Anda. Tamu undangan mendaftar melalui link undangan dari panitia.',
        faq_4_q: 'Bagaimana jika email saya sudah terdaftar sebelumnya?',
        faq_4_a: 'Anda tidak perlu mendaftar lagi. Sistem tidak membuat data ganda dan akan mengirim ulang konfirmasi ke email tersebut.',
        faq_5_q: 'Apakah dapat mengikuti acara secara online (daring)?',
        faq_5_a: 'Ya, pada formulir registrasi tersedia opsi kehadiran Daring (Online). Akses live streaming interaktif akan dikirimkan ke email terdaftar.',
        contact_tag: 'Kontak Panitia',
        contact_title: 'Ada pertanyaan seputar acara atau investasi KEK?',
        contact_desc: 'Email: businessforum@kek.go.id | Telepon: (021) 3912491',
        contact_btn: 'Hubungi Panitia',
        footer_org: 'Diselenggarakan oleh Sekretariat Jenderal Dewan Nasional KEK',
      },
      en: {
        top_bar_title: 'Secretariat General of the National Council for Special Economic Zones',
        nav_about: 'About',
        nav_speakers: 'Speakers',
        nav_agenda: 'Agenda',
        nav_venue: 'Venue',
        nav_faq: 'FAQ',
        btn_register: 'Register Now',
        hero_tag: 'National Forum · Jakarta',
        hero_subhead: 'Ministerial Perspectives on Investment, Economic Growth & Strategic Partnership Signing',
        hero_date: 'Tuesday, 8 December 2026',
        hero_venue: 'Hotel Borobudur Jakarta',
        hero_format: 'Plenary sessions and MoU signing',
        btn_explore: 'See the agenda ↓',
        hero_slogan: 'A keynote by the Coordinating Minister for Economic Affairs, six ministerial sessions and MoU signings in one day.',
        meta_date_label: 'Event Date',
        meta_date_val: 'Tuesday, 8 December 2026',
        meta_venue_label: 'Venue',
        meta_org_label: 'Organized by',
        meta_org_val: 'Secretariat General of the National Council for SEZs',
        sec1_tag: '01 / Event overview',
        sec1_title: 'An SEZ investment forum with seven ministers.',
        sec1_desc: 'Government leaders, SEZ developers and operators, investors, and strategic partners come together to shape the future direction of Indonesia\'s Special Economic Zones.',
        sec1_highlight: 'As Indonesia pursues its target of 8% national economic growth by 2029, SEZs play a strategic role in strengthening investment competitiveness and balanced development.',
        sec1_p1: 'Indonesia SEZ Outlook 2026 is organized by the Secretariat General of the National Council for Special Economic Zones.',
        sec1_p2: 'Through ministerial insights, strategic discussions, and cross-sectoral Memorandum of Understanding (MoU) signings, the event aims to strengthen government commitment, foster strategic partnerships, and enhance investor confidence in Indonesia\'s SEZ ecosystem.',
        pill_1_tag: '01 — PERSPECTIVE',
        pill_1_title: 'Ministerial insights',
        pill_1_desc: 'Policy direction and outlook across priority sectors.',
        pill_2_tag: '02 — PARTNERSHIP',
        pill_2_title: 'Strategic signings',
        pill_2_desc: 'Cross-sector collaboration to support SEZ development.',
        pill_3_tag: '03 — INVESTMENT',
        pill_3_title: 'Investment opportunities',
        pill_3_desc: 'Connecting opportunities with Indonesia\'s SEZ ecosystem.',
        sec2_tag: '02 / Ministerial perspectives',
        sec2_title: 'One keynote and six ministerial sessions.',
        sec2_desc: 'Investment opportunities, policy direction, and the strategic role of SEZs in supporting national economic growth.',
        spk1_topic: 'SEZs & Employment: Job Creation & Workforce Development',
        spk1_role: 'Minister of Manpower',
        spk2_topic: 'National Investment Outlook: Realizing Opportunities through SEZ',
        spk2_role: 'Minister of Investment / BKPM',
        spk3_topic: 'Unlocking Sustainable Tourism Opportunities through SEZs',
        spk3_role: 'Minister of Tourism',
        spk4_topic: 'Advancing Healthcare Services & Medical Tourism through SEZs',
        spk4_role: 'Minister of Health',
        spk5_topic: 'Strengthening Industrial Ecosystems & Integrated Supply Chains',
        spk5_role: 'Minister of Industry',
        spk6_topic: 'Creative Economy: AI & Creative-Tech Ecosystems in SEZs',
        spk6_role: 'Creative Economy Agency',
        spk7_topic: 'Indonesia Economic Outlook: KEK as a Strategic Engine of National Economic Growth',
        spk7_role: 'Coordinating Minister for Economic Affairs',
        sec3_tag: '03 / Programme',
        sec3_title: 'Agenda for Tuesday, 8 December 2026.',
        sec3_desc: 'Programme schedule for Indonesia Special Economic Zone Outlook 2026.',
        agenda_1_title: 'Opening Session & Welcome Remarks',
        agenda_2_title: 'Ministerial Perspectives on Investment & Economic Growth',
        agenda_2_desc: 'Comprehensive economic outlook, investment opportunities, and the strategic role of SEZs delivered by 7 Cabinet Ministers.',
        agenda_3_title: 'Strategic Partnership Signing (MoU Signing)',
        agenda_3_desc: 'Official signing ceremony between SEZ developers and investors across Manufacturing, Tourism, Health, and Creative AI sectors.',
        agenda_4_title: 'Executive Luncheon & Bilateral Networking',
        agenda_4_desc: 'Luncheon and networking with SEZ officials and prospective partners.',
        sec4_tag: '04 / Explore Indonesia\'s SEZs',
        sec4_title: '25 Special Economic Zones across Indonesia.',
        sec4_desc: 'Get to know the profiles and key information of Indonesia\'s 25 Special Economic Zones.',
        sec4_box_title: 'Profiles, sectors and incentives of every SEZ.',
        sec4_box_desc: 'Browse each zone\'s focus sectors, fiscal incentives, and infrastructure readiness.',
        sec4_box_link: 'Open Official SEZ Directory ↗',
        sec5_tag: '05 / Venue',
        sec5_title: 'Hotel Borobudur, Central Jakarta.',
        sec5_desc: 'Indonesia SEZ Outlook 2026 will take place at Hotel Borobudur Jakarta.',
        sec6_tag: '06 / Registration',
        sec6_title: 'Registration for investors, media and the public.',
        sec6_desc: 'Select the category that best describes you before continuing to the corresponding registration form.',
        cat_investor_title: 'Investor',
        cat_investor_desc: 'Domestic and foreign investors exploring investment opportunities in Indonesia\'s Special Economic Zones.',
        cat_media_title: 'Media',
        cat_media_desc: 'Journalists and representatives of print, online, TV, and radio media covering the event.',
        cat_general_title: 'General',
        cat_general_desc: 'The public, practitioners, academics, and students.',
        btn_reg_investor: 'Register as Investor',
        btn_reg_media: 'Register as Media',
        btn_reg_general: 'Register as General Attendee',
        reg_invite_note: 'Invited guests (officials, foreign representatives, partners, and speakers) register through the invitation link sent by the committee.',
        sec7_tag: '07 / Frequently asked questions',
        sec7_title: 'Good to know before you go.',
        sec7_desc: 'Details to help you prepare for Indonesia SEZ Outlook 2026.',
        faq_1_q: 'What is Indonesia SEZ Outlook 2026?',
        faq_1_a: 'Indonesia SEZ Outlook 2026 is a high-level forum connecting SEZ developers and operators (BUPP), investors, and policymakers. Organized by the Secretariat General of the National Council for SEZs.',
        faq_2_q: 'When and where will the event take place?',
        faq_2_a: 'The event will take place on December 8, 2026, at Hotel Borobudur Jakarta, Indonesia.',
        faq_3_q: 'How can I register for the event?',
        faq_3_a: 'Choose Investor, Media, or General, then complete the form. After you submit, a confirmation appears on screen and is sent to your email. Invited guests register through the invitation link from the committee.',
        faq_4_q: 'What happens if my email is already registered?',
        faq_4_a: 'There is no need to register again. The system will not create a duplicate and will resend the confirmation to that email.',
        faq_5_q: 'Can I attend the event online?',
        faq_5_a: 'If an online attendance option is available for your registration category, you may select it during registration. Interactive streaming info will be emailed to you.',
        contact_tag: 'Contact the organizers',
        contact_title: 'Questions about the event or Indonesia\'s SEZs?',
        contact_desc: 'Email: businessforum@kek.go.id | Phone: (021) 3912491',
        contact_btn: 'Contact Organizers',
        footer_org: 'Organized by the Secretariat General of the National Council for SEZs',
      }
    };

    let currentLang = 'id';

    function setLanguage(lang) {
      currentLang = lang;
      document.documentElement.lang = lang;
      
      const btnId = document.getElementById('lang-btn-id');
      const btnEn = document.getElementById('lang-btn-en');
      btnId.setAttribute('aria-pressed', String(lang === 'id'));
      btnEn.setAttribute('aria-pressed', String(lang === 'en'));
      if (lang === 'id') {
        btnId.className = 'rounded-full px-2.5 py-1 text-white bg-brand-blue transition cursor-pointer';
        btnEn.className = 'rounded-full px-2.5 py-1 text-slate-500 hover:text-brand-blue transition cursor-pointer';
      } else {
        btnEn.className = 'rounded-full px-2.5 py-1 text-white bg-brand-blue transition cursor-pointer';
        btnId.className = 'rounded-full px-2.5 py-1 text-slate-500 hover:text-brand-blue transition cursor-pointer';
      }

      document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        if (i18n[lang] && i18n[lang][key]) {
          el.innerHTML = i18n[lang][key];
        }
      });

      document.querySelectorAll('[data-lang-link]').forEach(link => {
        const url = new URL(link.href, window.location.origin);
        url.searchParams.set('lang', lang);
        link.href = url.toString();
      });

      try { localStorage.setItem('sez_language', lang); } catch (e) { /* storage dinonaktifkan */ }
    }

    window.addEventListener('DOMContentLoaded', () => {
      let saved = null;
      try { saved = localStorage.getItem('sez_language'); } catch (e) { /* storage dinonaktifkan */ }
      setLanguage(saved === 'en' ? 'en' : 'id');
    });

  </script>
</body>
</html>
