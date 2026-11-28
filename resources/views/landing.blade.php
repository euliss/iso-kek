<!doctype html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Indonesia Special Economic Zone Outlook 2026</title>
  <meta name="description" content="Ministerial Perspectives on Investment, Economic Growth & Strategic Partnership Signing. Sekretariat Jenderal Dewan Nasional Kawasan Ekonomi Khusus.">
  <link rel="icon" type="image/x-icon" href="/favicon.ico">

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
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased selection:bg-brand-blue selection:text-white flex flex-col min-h-screen">

  <!-- TOP BAR -->
  <div class="bg-brand-deep text-white text-[11px] py-2 px-4 border-b border-white/10 font-medium">
    <div class="max-w-6xl mx-auto flex items-center justify-between">
      <div class="flex items-center gap-2">
        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
        <span class="tracking-wide uppercase font-semibold text-slate-300" data-i18n="top_bar_title">Sekretariat Jenderal Dewan Nasional Kawasan Ekonomi Khusus</span>
      </div>
      <div class="flex items-center gap-4 text-xs">
        <a href="{{ route('admin.login') }}" class="text-brand-amber hover:text-white font-bold flex items-center gap-1 transition-colors">
          <span>Portal CMS Panitia</span> &rarr;
        </a>
      </div>
    </div>
  </div>

  <!-- HEADER -->
  <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/90 shadow-xs">
    <div class="max-w-6xl mx-auto flex h-20 items-center justify-between px-4 sm:px-6">
      <a class="flex items-center gap-2 sm:gap-3 font-display shrink-0" href="#top">
        <img src="{{ asset('logo-denas-01.png') }}" alt="Logo Dewan Nasional KEK" class="h-8 sm:h-10 w-auto object-contain" onerror="this.src='/logo-denas-01.png'">
        <span class="text-slate-400 font-semibold text-xs sm:text-sm select-none">✕</span>
        <img src="{{ asset('logo-iso.png') }}" alt="Logo Indonesia SEZ Outlook 2026" class="h-8 sm:h-10 w-auto object-contain" onerror="this.src='/logo-iso.png'">
      </a>

      <nav class="flex items-center gap-4 sm:gap-6 text-xs font-semibold text-slate-600">
        <a class="hidden hover:text-brand-blue transition-colors md:block" href="#about" data-i18n="nav_about">Tentang Acara</a>
        <a class="hidden hover:text-brand-blue transition-colors md:block" href="#speakers" data-i18n="nav_speakers">Narasumber</a>
        <a class="hidden hover:text-brand-blue transition-colors md:block" href="#agenda" data-i18n="nav_agenda">Agenda</a>
        <a class="hidden hover:text-brand-blue transition-colors md:block" href="#venue" data-i18n="nav_venue">Lokasi</a>
        <a class="hidden hover:text-brand-blue transition-colors md:block" href="#faq" data-i18n="nav_faq">Tanya Jawab</a>

        <!-- Bilingual Switcher -->
        <div class="inline-flex items-center rounded-full border border-slate-200 bg-slate-100 p-0.5 text-[11px] font-bold">
          <button type="button" onclick="setLanguage('id')" id="lang-btn-id" class="rounded-full px-2.5 py-1 text-white bg-brand-blue transition-all cursor-pointer">
            ID
          </button>
          <button type="button" onclick="setLanguage('en')" id="lang-btn-en" class="rounded-full px-2.5 py-1 text-slate-500 hover:text-brand-blue transition-all cursor-pointer">
            EN
          </button>
        </div>

        <a class="inline-flex items-center gap-2 rounded-xl bg-brand-blue px-4 py-2.5 font-bold text-white hover:bg-blue-800 transition-all shadow-md shadow-blue-900/15" href="#register">
          <span data-i18n="btn_register">Daftar Sekarang</span> <span>↗</span>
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
              <span class="text-brand-amber">📅</span>
              <span data-i18n="hero_date">Selasa, 08 Desember 2026</span>
            </div>
            <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm px-3.5 py-2 rounded-xl border border-white/15 font-semibold">
              <span class="text-brand-amber">📍</span>
              <span data-i18n="hero_venue">Hotel Borobudur Jakarta</span>
            </div>
            <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm px-3.5 py-2 rounded-xl border border-white/15 font-semibold">
              <span class="text-brand-amber">🏛️</span>
              <span data-i18n="hero_format">VIP Roundtable & Plenary Theater</span>
            </div>
          </div>

          <div class="flex flex-wrap items-center gap-4">
            <a href="#register" class="inline-flex items-center gap-2 rounded-xl bg-brand-amber hover:bg-amber-400 text-brand-deep font-extrabold px-6 py-3.5 text-xs sm:text-sm shadow-lg shadow-amber-500/20 transition-all">
              <span data-i18n="btn_register">Daftar Sekarang</span> <span>↗</span>
            </a>
            <a class="inline-flex items-center gap-2 rounded-xl border border-white/30 bg-white/10 hover:bg-white/20 text-white font-bold px-5 py-3.5 text-xs sm:text-sm backdrop-blur-sm transition-all" href="#about" data-i18n="btn_explore">
              Pelajari Rangkaian Acara ↓
            </a>
          </div>

          <p class="mt-12 text-[11px] font-semibold uppercase tracking-widest text-slate-400" data-i18n="hero_slogan">
            Building confidence. Connecting opportunity. Moving Indonesia forward.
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
              Platform strategis untuk babak baru pertumbuhan ekonomi Indonesia.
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
            <h3 class="mt-3 font-display text-base font-extrabold text-brand-navy" data-i18n="pill_3_title">Kepercayaan Investor</h3>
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
              Tujuh lensa sektor.<br>Satu outlook nasional.
            </h2>
          </div>
          <p class="max-w-md text-xs sm:text-sm leading-relaxed text-slate-600" data-i18n="sec2_desc">
            Peluang investasi, arah kebijakan fiskal &amp; regulasi, dan peran strategis KEK dalam memacu pertumbuhan ekonomi Indonesia.
          </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          
          <!-- Speaker 1: Menko -->
          <article class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-brand-blue hover:shadow-md transition-all sm:col-span-2 flex flex-col justify-between">
            <div>
              <div class="flex items-center gap-4 mb-4">
                <img src="https://upload.wikimedia.org/wikipedia/commons/c/cf/Airlangga_Hartarto%2C_Menko_Perekonomian_2026_Official_Portrait.jpg" 
                  alt="Airlangga Hartarto" 
                  class="w-16 h-20 rounded-xl object-cover border border-slate-200 shrink-0">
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

          <!-- Speaker 2: Rosan Roeslani -->
          <article class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-brand-blue hover:shadow-md transition-all flex flex-col justify-between">
            <div>
              <div class="flex items-center gap-3 mb-3">
                <img src="https://upload.wikimedia.org/wikipedia/commons/1/1f/Rosan_Perkasa_Roeslani%2C_Menteri_Investasi_dan_Hilirisasi_%282024%29.webp" 
                  alt="Rosan Perkasa Roeslani" 
                  class="w-12 h-16 rounded-lg object-cover border border-slate-200 shrink-0">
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

          <!-- Speaker 3: Prof Yassierli -->
          <article class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-brand-blue hover:shadow-md transition-all flex flex-col justify-between">
            <div>
              <div class="flex items-center gap-3 mb-3">
                <img src="https://upload.wikimedia.org/wikipedia/commons/1/14/Yassierli%2C_Menteri_Ketenagakerjaan_2024.png" 
                  alt="Prof. Yassierli" 
                  class="w-12 h-16 rounded-lg object-cover border border-slate-200 shrink-0">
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

          <!-- Speaker 4: Menkes -->
          <article class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-brand-blue hover:shadow-md transition-all flex flex-col justify-between">
            <div>
              <div class="flex items-center gap-3 mb-3">
                <div class="w-12 h-16 rounded-lg bg-emerald-50 border border-emerald-200 flex items-center justify-center text-xl shrink-0">🩺</div>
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
          <article class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-brand-blue hover:shadow-md transition-all flex flex-col justify-between">
            <div>
              <div class="flex items-center gap-3 mb-3">
                <div class="w-12 h-16 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-xl shrink-0">🏭</div>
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

          <!-- Speaker 6: Menpar -->
          <article class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-brand-blue hover:shadow-md transition-all flex flex-col justify-between">
            <div>
              <div class="flex items-center gap-3 mb-3">
                <div class="w-12 h-16 rounded-lg bg-cyan-50 border border-cyan-200 flex items-center justify-center text-xl shrink-0">🏝️</div>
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

          <!-- Speaker 7: MenEkraf -->
          <article class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-brand-blue hover:shadow-md transition-all flex flex-col justify-between">
            <div>
              <div class="flex items-center gap-3 mb-3">
                <div class="w-12 h-16 rounded-lg bg-purple-50 border border-purple-200 flex items-center justify-center text-xl shrink-0">💡</div>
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
              Satu hari penuh gagasan, kesepakatan, dan jejaring bisnis.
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
                  Jamuan makan siang eksklusif dan sesi konsultasi bisnis 1-on-1 bersama pejabat KEK dan calon mitra.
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
              Kenali ekosistem KEK di seluruh nusantara.
            </h2>
          </div>
          <p class="max-w-md text-xs sm:text-sm leading-relaxed text-blue-100" data-i18n="sec4_desc">
            Informasi lengkap dan profil potensi 25 Kawasan Ekonomi Khusus yang tersebar di wilayah strategis Indonesia.
          </p>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
          <div class="aspect-video rounded-2xl overflow-hidden bg-black/40 border border-white/20 shadow-xl">
            <iframe class="h-full w-full" src="https://www.youtube-nocookie.com/embed/yYtU1Z_wDhs" title="Indonesia SEZ Teaser" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
          </div>
          <div class="bg-white/10 backdrop-blur-md rounded-2xl p-7 border border-white/20 flex flex-col justify-between">
            <div>
              <div class="text-4xl font-black text-amber-300 font-display">25 <span class="text-base font-bold text-white tracking-normal">Kawasan Ekonomi Khusus</span></div>
              <h3 class="mt-3 font-display text-lg font-bold text-white" data-i18n="sec4_box_title">
                Eksplorasi informasi kunci dari jaringan KEK Indonesia.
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
              Bertemu di jantung kota Jakarta.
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
            Pilih kategori kehadiran Anda.
          </h2>
          <p class="mt-3 text-xs sm:text-sm text-slate-600" data-i18n="sec6_desc">
            Pilih kategori yang paling sesuai dengan profil Anda sebelum melanjutkan ke formulir pendaftaran resmi.
          </p>
        </div>

        <!-- 2 Focused Registration Cards -->
        <div class="grid gap-6 sm:grid-cols-2 max-w-4xl mx-auto">
          
          <!-- CARD 01: INVESTOR (VIP Priority, Blue/Gold Border) -->
          <div class="bg-white rounded-3xl p-7 border-2 border-brand-blue shadow-lg hover:shadow-xl transition-all flex flex-col justify-between relative">
            <div class="absolute -top-3 right-6 bg-brand-amber text-brand-deep text-[10px] font-black uppercase tracking-wider px-3 py-1 rounded-full shadow-sm">
              Jalur VIP Prioritas
            </div>
            <div>
              <div class="flex items-center justify-between mb-3">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-brand-blue">
                  CATEGORY 01
                </span>
                <span class="text-xl">💼</span>
              </div>
              <h3 class="font-display font-extrabold text-xl text-brand-navy mb-2" data-i18n="cat_investor_title">Investor &amp; Mitra Strategis</h3>
              <p class="text-xs text-slate-600 leading-relaxed mb-6" data-i18n="cat_investor_desc">
                Investor domestik maupun internasional yang tertarik menjajaki peluang bisnis di Kawasan Ekonomi Khusus Indonesia.
              </p>
              <ul class="text-xs text-slate-700 space-y-2 mb-6 font-medium">
                <li class="flex items-center gap-2">✓ Akses VIP Roundtable & Executive Luncheon</li>
                <li class="flex items-center gap-2">✓ Fasilitasi Konsultasi Bisnis 1-on-1 dengan BUPP KEK</li>
              </ul>
            </div>
            <button type="button" onclick="openRegisterModal('investor')" class="w-full py-3.5 px-5 rounded-xl bg-brand-blue hover:bg-blue-800 text-white font-bold text-xs uppercase tracking-wider shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer">
              <span data-i18n="btn_reg_investor">Daftar sebagai Investor</span> <span>↗</span>
            </button>
          </div>

          <!-- CARD 02: UMUM / GENERAL (Slate/Navy) -->
          <div class="bg-white rounded-3xl p-7 border border-slate-300 shadow-md hover:border-brand-navy hover:shadow-xl transition-all flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between mb-3">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                  CATEGORY 02
                </span>
                <span class="text-xl">🏛️</span>
              </div>
              <h3 class="font-display font-extrabold text-xl text-brand-navy mb-2" data-i18n="cat_general_title">Peserta Umum (General Attendee)</h3>
              <p class="text-xs text-slate-600 leading-relaxed mb-6" data-i18n="cat_general_desc">
                Masyarakat, asosiasi industri, instansi kementerian/lembaga, media massa, dan praktisi di luar jalur undangan khusus.
              </p>
              <ul class="text-xs text-slate-700 space-y-2 mb-6 font-medium">
                <li class="flex items-center gap-2">✓ Akses Plenary Session (Theater Seat Layout)</li>
                <li class="flex items-center gap-2">✓ Media Room & Ringkasan Materi Outlook Digital</li>
              </ul>
            </div>
            <button type="button" onclick="openRegisterModal('umum')" class="w-full py-3.5 px-5 rounded-xl bg-brand-navy hover:bg-slate-900 text-white font-bold text-xs uppercase tracking-wider shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer">
              <span data-i18n="btn_reg_general">Daftar sebagai Peserta Umum</span> <span>↗</span>
            </button>
          </div>

        </div>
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
                Pilih kategori peserta Anda (Investor atau Peserta Umum) lalu isi formulir yang tersedia. Setelah dikirim, Anda akan menerima email notifikasi berisi konfirmasi dan kode registrasi E-Pass.
              </p>
            </details>

            <details class="py-4">
              <summary class="flex cursor-pointer items-center justify-between gap-4 font-display font-bold text-sm text-brand-navy">
                <span data-i18n="faq_4_q">Bagaimana jika email saya sudah terdaftar sebelumnya?</span>
                <span class="plus-icon text-lg text-brand-blue transition-transform">+</span>
              </summary>
              <p class="mt-2 text-xs leading-relaxed text-slate-600" data-i18n="faq_4_a">
                Sistem akan otomatis mendeteksi alamat email Anda dan menampilkan nomor ID registrasi yang sudah tersimpan serta mengirimkan ulang tiket ke email tersebut tanpa membuat data ganda.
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
        <a href="mailto:businessforum@kek.go.id" class="px-5 py-3 rounded-xl bg-brand-amber hover:bg-amber-400 text-brand-deep font-bold text-xs uppercase tracking-wider transition-all shrink-0">
          <span data-i18n="contact_btn">Hubungi Panitia</span> <span>↗</span>
        </a>
      </div>
    </section>
  </main>

  <!-- FOOTER -->
  <footer class="bg-brand-deep text-slate-400 py-8 text-xs border-t border-slate-800">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-4">
      <div class="flex items-center gap-3">
        <img src="/logo-denas.png" alt="Indonesia SEZ" class="h-8 w-auto object-contain brightness-0 invert" onerror="this.src='/LOGO%20DENAS-01.png'">
        <span class="font-bold text-white tracking-wide">INDONESIA SEZ OUTLOOK 2026</span>
      </div>
      <p class="text-slate-400 text-center" data-i18n="footer_org">Diselenggarakan oleh Sekretariat Jenderal Dewan Nasional KEK</p>
      <span>&copy; 2026</span>
    </div>
  </footer>

  <!-- ========================================== -->
  <!-- DYNAMIC REGISTRATION MODAL                 -->
  <!-- ========================================== -->
  <div id="registerModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/70 backdrop-blur-sm p-4 flex items-center justify-center">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full max-h-[92vh] overflow-y-auto border border-slate-200 text-slate-800">
      
      <div class="p-6 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white/95 backdrop-blur-md z-10">
        <div>
          <span id="modalCategoryBadge" class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-blue-100 text-brand-blue uppercase">CATEGORY</span>
          <h3 id="modalTitle" class="text-xl font-display font-bold mt-1 text-brand-navy">Formulir Pendaftaran</h3>
        </div>
        <button type="button" onclick="closeRegisterModal()" class="w-8 h-8 rounded-full hover:bg-slate-100 flex items-center justify-center text-slate-500 font-bold transition-colors cursor-pointer text-lg">
          &times;
        </button>
      </div>

      <form id="registrationForm" onsubmit="handleRegistrationSubmit(event)" class="p-6 space-y-4 text-xs font-semibold">
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
        <input type="hidden" id="formType" name="type" value="umum">

        <div>
          <label class="block text-slate-700 uppercase mb-1" data-i18n="form_name">Nama Lengkap & Gelar *</label>
          <input type="text" name="full_name" required placeholder="Contoh: Dr. Budi Santoso, M.B.A."
            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-blue text-xs font-normal">
        </div>

        <div>
          <label class="block text-slate-700 uppercase mb-1" data-i18n="form_job">Jabatan *</label>
          <input type="text" name="job_title" required placeholder="Contoh: Managing Director / Analis Kebijakan"
            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-blue text-xs font-normal">
        </div>

        <div>
          <label id="labelOrganization" class="block text-slate-700 uppercase mb-1" data-i18n="form_org">Instansi atau Perusahaan *</label>
          <input type="text" name="organization" required placeholder="Nama instansi pemerintah atau badan usaha"
            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-blue text-xs font-normal">
        </div>

        <div>
          <div class="flex items-center justify-between mb-1">
            <label class="block text-slate-700 uppercase" data-i18n="form_email">Alamat Email Resmi *</label>
            <span id="emailCheckStatus" class="text-[11px] font-bold"></span>
          </div>
          <input type="email" id="inputEmail" name="email" required onblur="checkDuplicateEmail(this.value)" placeholder="nama@perusahaan.com atau nama@instansi.go.id"
            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-blue text-xs font-normal">
          <p class="text-[11px] text-slate-400 mt-1 font-normal" data-i18n="form_email_hint">Konfirmasi pendaftaran dan E-Pass akan dikirim ke alamat ini.</p>
        </div>

        <div>
          <label class="block text-slate-700 uppercase mb-1" data-i18n="form_phone">Nomor WhatsApp / Kontak *</label>
          <input type="tel" name="phone" required placeholder="Contoh: 081234567890"
            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-blue text-xs font-normal">
        </div>

        <!-- Khusus Umum -->
        <div id="fieldsUmum" class="space-y-4">
          <div>
            <label class="block text-slate-700 uppercase mb-1" data-i18n="form_cat">Kategori Anda *</label>
            <select name="category_type" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-blue text-xs">
              <option value="Kementerian / Lembaga Pemerintah">Kementerian / Lembaga Pemerintah</option>
              <option value="Pengelola KEK (BUPP)">Pengelola KEK (BUPP)</option>
              <option value="Media Nasional & Ekonomi">Media Nasional & Ekonomi</option>
              <option value="Organisasi Internasional atau Kedutaan">Organisasi Internasional atau Kedutaan</option>
              <option value="Akademisi / Lembaga Riset">Akademisi / Lembaga Riset</option>
              <option value="Umum / Lainnya">Umum / Lainnya</option>
            </select>
          </div>

          <div>
            <label class="block text-slate-700 uppercase mb-1" data-i18n="form_country">Negara Asal</label>
            <input type="text" name="country" value="Indonesia"
              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-blue text-xs font-normal">
          </div>
        </div>

        <!-- Khusus Investor -->
        <div id="fieldsInvestor" class="space-y-4 hidden">
          <div>
            <label class="block text-slate-700 uppercase mb-1" data-i18n="form_sector">Sektor Usaha Investasi *</label>
            <select name="business_sector" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-blue text-xs">
              <option value="Industri Manufaktur & Hilirisasi">Industri Manufaktur & Hilirisasi</option>
              <option value="Pariwisata & Hospitality">Pariwisata & Hospitality</option>
              <option value="Pelayanan Kesehatan & Medical Tourism">Pelayanan Kesehatan & Medical Tourism</option>
              <option value="Pendidikan, Ekonomi Kreatif & AI/Teknologi">Pendidikan, Ekonomi Kreatif & AI/Teknologi</option>
              <option value="Infrastruktur, Energi & Logistik">Infrastruktur, Energi & Logistik</option>
              <option value="Lainnya">Lainnya</option>
            </select>
          </div>

          <div>
            <label class="block text-slate-700 uppercase mb-1" data-i18n="form_att">Jenis Kehadiran *</label>
            <select name="attendance_type" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-blue text-xs">
              <option value="luring">Luring (Tatap Muka di Hotel Borobudur)</option>
              <option value="daring">Daring (Online Interactive)</option>
            </select>
            <p class="text-[10px] text-amber-700 mt-1 font-normal" data-i18n="form_att_hint">*Kehadiran luring melewati kurasi Tim Business Matching KEK.</p>
          </div>

          <div>
            <label class="block text-slate-700 uppercase mb-1" data-i18n="form_inv_range">Perkiraan Nilai Investasi (Opsional)</label>
            <select name="investment_range" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-blue text-xs">
              <option value="Eksplorasi Peluang">Tahap Eksplorasi Peluang</option>
              <option value="< 50 Miliar IDR">&lt; 50 Miliar IDR</option>
              <option value="50 - 200 Miliar IDR">50 - 200 Miliar IDR</option>
              <option value="200 - 500 Miliar IDR">200 - 500 Miliar IDR</option>
              <option value="> 500 Miliar IDR">&gt; 500 Miliar IDR</option>
            </select>
          </div>

          <div class="bg-blue-50/70 p-3 rounded-xl border border-blue-200 flex items-start gap-2">
            <input type="checkbox" id="matchNeed" name="business_matching_need" value="1" class="mt-0.5 rounded text-brand-blue focus:ring-brand-blue">
            <label for="matchNeed" class="text-xs text-slate-700 font-semibold cursor-pointer" data-i18n="form_match">
              Saya berminat mengikuti konsultasi bisnis 1-on-1 dengan Pengelola KEK.
            </label>
          </div>
        </div>

        <div>
          <label class="block text-slate-700 uppercase mb-1" data-i18n="form_lang">Bahasa Email</label>
          <div class="flex gap-4 text-xs font-semibold text-slate-600">
            <label class="flex items-center gap-1.5 cursor-pointer text-slate-800">
              <input type="radio" name="email_lang" value="id" checked class="text-brand-blue"> Bahasa Indonesia
            </label>
            <label class="flex items-center gap-1.5 cursor-pointer text-slate-800">
              <input type="radio" name="email_lang" value="en" class="text-brand-blue"> English
            </label>
          </div>
        </div>

        <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
          <button type="button" onclick="closeRegisterModal()" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-100 text-xs font-semibold cursor-pointer" data-i18n="btn_cancel">
            Batal
          </button>
          <button type="submit" id="submitBtn" class="px-6 py-2.5 rounded-xl bg-brand-blue text-white font-bold text-xs hover:bg-blue-800 transition-colors flex items-center gap-2 cursor-pointer shadow-md shadow-blue-900/10">
            <span id="submitBtnText" data-i18n="btn_submit">Kirim Pendaftaran</span>
            <svg id="submitSpinner" class="w-4 h-4 animate-spin hidden" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- RESULT / NOTIFICATION MODAL -->
  <div id="resultModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/70 backdrop-blur-sm p-4 flex items-center justify-center">
    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full border border-slate-200 overflow-hidden text-center p-6 text-slate-800">
      <div id="resultIconBox" class="w-14 h-14 rounded-full mx-auto flex items-center justify-center text-2xl mb-4 bg-blue-100 text-brand-blue">
        ✅
      </div>
      <h3 id="resultTitle" class="text-xl font-display font-bold mb-2">Pendaftaran Berhasil!</h3>
      <p id="resultMessage" class="text-xs text-slate-600 mb-6 leading-relaxed">
        Pendaftaran Anda telah berhasil terdaftar.
      </p>

      <div id="resultCardPass" class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-left text-xs mb-6 space-y-2">
        <div class="flex justify-between border-b border-slate-200 pb-2">
          <span class="text-slate-500">Nomor Registrasi:</span>
          <span id="resultRegCode" class="font-mono font-bold text-brand-blue">SEZ-2026-0000</span>
        </div>
        <div class="flex justify-between border-b border-slate-200 pb-2">
          <span class="text-slate-500">Nama:</span>
          <span id="resultName" class="font-bold text-slate-800">-</span>
        </div>
        <div class="flex justify-between border-b border-slate-200 pb-2">
          <span class="text-slate-500">Instansi:</span>
          <span id="resultOrg" class="font-bold text-slate-800">-</span>
        </div>
        <div class="flex justify-between">
          <span class="text-slate-500">Status:</span>
          <span id="resultStatus" class="font-bold uppercase text-brand-blue">TERKONFIRMASI</span>
        </div>
      </div>

      <div class="space-y-2.5">
        <button type="button" onclick="previewEmailModal()" class="w-full py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-xs border border-slate-300 cursor-pointer">
          📩 Lihat Simulasi Email Notifikasi
        </button>
        <button type="button" onclick="closeResultModal()" class="w-full py-2.5 px-6 rounded-xl bg-brand-blue text-white font-bold text-xs hover:bg-blue-800 cursor-pointer">
          Tutup
        </button>
      </div>
    </div>
  </div>

  <!-- EMAIL PREVIEW MODAL -->
  <div id="emailPreviewModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/80 backdrop-blur-sm p-4 flex items-center justify-center">
    <div class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full max-h-[88vh] overflow-y-auto border border-slate-200 flex flex-col">
      <div class="p-4 bg-slate-100 border-b border-slate-200 flex items-center justify-between">
        <span class="text-xs font-bold text-slate-800">✉️ Pratinjau Email Notifikasi</span>
        <button type="button" onclick="document.getElementById('emailPreviewModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 font-bold text-lg cursor-pointer">
          &times;
        </button>
      </div>
      <div id="emailPreviewContainer" class="p-4 bg-slate-50 flex-1"></div>
    </div>
  </div>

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
        hero_date: 'Selasa, 08 Desember 2026',
        hero_venue: 'Hotel Borobudur Jakarta',
        hero_format: 'VIP Roundtable & Plenary Theater',
        btn_explore: 'Pelajari Rangkaian Acara ↓',
        hero_slogan: 'Building confidence. Connecting opportunity. Moving Indonesia forward.',
        meta_date_label: 'Tanggal Acara',
        meta_date_val: 'Selasa, 8 Desember 2026',
        meta_venue_label: 'Lokasi',
        meta_org_label: 'Penyelenggara',
        meta_org_val: 'Sekretariat Jenderal Dewan Nasional KEK',
        sec1_tag: '01 / Ikhtisar Acara',
        sec1_title: 'Platform strategis untuk babak baru pertumbuhan ekonomi Indonesia.',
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
        pill_3_title: 'Kepercayaan Investor',
        pill_3_desc: 'Menghubungkan peluang penanaman modal dengan ekosistem bisnis KEK.',
        sec2_tag: '02 / Pandangan Para Menteri',
        sec2_title: 'Tujuh lensa sektor.<br>Satu outlook nasional.',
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
        sec3_title: 'Satu hari penuh gagasan, kesepakatan, dan jejaring bisnis.',
        sec3_desc: 'Jadwal pelaksanaan forum Indonesia Special Economic Zone Outlook 2026.',
        agenda_1_title: 'Sesi Pembukaan & Sambutan MC',
        agenda_2_title: 'Ministerial Perspectives on Investment & Economic Growth',
        agenda_2_desc: 'Paparan komprehensif prospek ekonomi, peluang investasi, dan peran strategis KEK dari 7 Menteri Kabinet RI.',
        agenda_3_title: 'Penandatanganan Kerja Sama Strategis (MoU Signing)',
        agenda_3_desc: 'Seremoni nota kesepahaman antara BUPP KEK bersama mitra investor (Manufaktur, Pariwisata, Kesehatan, AI/Ekraf).',
        agenda_4_title: 'Executive Luncheon & Bilateral Networking',
        agenda_4_desc: 'Jamuan makan siang eksklusif dan sesi konsultasi bisnis 1-on-1 bersama pejabat KEK dan calon mitra.',
        sec4_tag: '04 / Jelajahi KEK Indonesia',
        sec4_title: 'Kenali ekosistem KEK di seluruh nusantara.',
        sec4_desc: 'Informasi lengkap dan profil potensi 25 Kawasan Ekonomi Khusus yang tersebar di wilayah strategis Indonesia.',
        sec4_box_title: 'Eksplorasi informasi kunci dari jaringan KEK Indonesia.',
        sec4_box_desc: 'Pelajari fokus sektor, fasilitas insentif fiskal, masterplan kawasan, dan infrastruktur penunjang dari setiap KEK.',
        sec4_box_link: 'Buka Direktori Resmi KEK ↗',
        sec5_tag: '05 / Lokasi Acara',
        sec5_title: 'Bertemu di jantung kota Jakarta.',
        sec5_desc: 'Indonesia SEZ Outlook 2026 akan diselenggarakan di Hotel Borobudur Jakarta.',
        sec6_tag: '06 / Registrasi Peserta',
        sec6_title: 'Pilih kategori kehadiran Anda.',
        sec6_desc: 'Pilih kategori yang paling sesuai dengan profil Anda sebelum melanjutkan ke formulir pendaftaran resmi.',
        cat_investor_title: 'Investor & Mitra Strategis',
        cat_investor_desc: 'Investor domestik maupun internasional yang tertarik menjajaki peluang bisnis di Kawasan Ekonomi Khusus Indonesia.',
        cat_general_title: 'Peserta Umum (General Attendee)',
        cat_general_desc: 'Masyarakat, asosiasi industri, instansi kementerian/lembaga, media massa, dan praktisi di luar jalur undangan khusus.',
        btn_reg_investor: 'Daftar sebagai Investor',
        btn_reg_general: 'Daftar sebagai Peserta Umum',
        sec7_tag: '07 / Tanya Jawab',
        sec7_title: 'Informasi penting sebelum Anda hadir.',
        sec7_desc: 'Rincian informasi untuk membantu persiapan kehadiran Anda di Indonesia SEZ Outlook 2026.',
        faq_1_q: 'Apa itu Indonesia SEZ Outlook 2026?',
        faq_1_a: 'Indonesia SEZ Outlook 2026 adalah forum tingkat tinggi yang mempertemukan badan usaha pembangun dan pengelola KEK (BUPP), calon investor, serta pemangku kebijakan pemerintah. Diselenggarakan oleh Sekretariat Jenderal Dewan Nasional KEK.',
        faq_2_q: 'Kapan dan di mana acara berlangsung?',
        faq_2_a: 'Acara akan berlangsung pada tanggal 8 Desember 2026 di Hotel Borobudur Jakarta, Indonesia.',
        faq_3_q: 'Bagaimana cara mendaftar?',
        faq_3_a: 'Pilih kategori peserta Anda (Investor atau Peserta Umum) lalu isi formulir yang tersedia. Setelah dikirim, Anda akan menerima email notifikasi berisi konfirmasi dan kode registrasi E-Pass.',
        faq_4_q: 'Bagaimana jika email saya sudah terdaftar sebelumnya?',
        faq_4_a: 'Sistem akan otomatis mendeteksi alamat email Anda dan menampilkan nomor ID registrasi yang sudah tersimpan serta mengirimkan ulang tiket ke email tersebut tanpa membuat data ganda.',
        faq_5_q: 'Apakah dapat mengikuti acara secara online (daring)?',
        faq_5_a: 'Ya, pada formulir registrasi tersedia opsi kehadiran Daring (Online). Akses live streaming interaktif akan dikirimkan ke email terdaftar.',
        contact_tag: 'Kontak Panitia',
        contact_title: 'Ada pertanyaan seputar acara atau investasi KEK?',
        contact_desc: 'Email: businessforum@kek.go.id | Telepon: (021) 3912491',
        contact_btn: 'Hubungi Panitia',
        footer_org: 'Diselenggarakan oleh Sekretariat Jenderal Dewan Nasional KEK',
        form_name: 'Nama Lengkap & Gelar *',
        form_job: 'Jabatan *',
        form_org: 'Instansi atau Perusahaan *',
        form_email: 'Alamat Email Resmi *',
        form_email_hint: 'Konfirmasi pendaftaran dan E-Pass akan dikirim ke alamat ini.',
        form_phone: 'Nomor WhatsApp / Kontak *',
        form_cat: 'Kategori Anda *',
        form_country: 'Negara Asal',
        form_sector: 'Sektor Usaha Investasi *',
        form_att: 'Jenis Kehadiran *',
        form_att_hint: '*Kehadiran luring melewati kurasi Tim Business Matching KEK.',
        form_inv_range: 'Perkiraan Nilai Investasi (Opsional)',
        form_match: 'Saya berminat mengikuti konsultasi bisnis 1-on-1 dengan Pengelola KEK.',
        form_lang: 'Bahasa Email',
        btn_cancel: 'Batal',
        btn_submit: 'Kirim Pendaftaran'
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
        hero_date: 'Tuesday, 08 December 2026',
        hero_venue: 'Hotel Borobudur Jakarta',
        hero_format: 'VIP Roundtable & Plenary Theater',
        btn_explore: 'Explore Programme ↓',
        hero_slogan: 'Building confidence. Connecting opportunity. Moving Indonesia forward.',
        meta_date_label: 'Event Date',
        meta_date_val: 'Tuesday, 8 December 2026',
        meta_venue_label: 'Venue',
        meta_org_label: 'Organized by',
        meta_org_val: 'Secretariat General of the National Council for SEZs',
        sec1_tag: '01 / Event overview',
        sec1_title: 'A strategic platform for Indonesia\'s next growth chapter.',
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
        pill_3_title: 'Investor confidence',
        pill_3_desc: 'Connecting opportunities with Indonesia\'s SEZ ecosystem.',
        sec2_tag: '02 / Ministerial perspectives',
        sec2_title: 'Seven sector lenses.<br>One national outlook.',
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
        sec3_title: 'A day of ideas, agreements, and connections.',
        sec3_desc: 'Programme schedule for Indonesia Special Economic Zone Outlook 2026.',
        agenda_1_title: 'Opening Session & Welcome Remarks',
        agenda_2_title: 'Ministerial Perspectives on Investment & Economic Growth',
        agenda_2_desc: 'Comprehensive economic outlook, investment opportunities, and the strategic role of SEZs delivered by 7 Cabinet Ministers.',
        agenda_3_title: 'Strategic Partnership Signing (MoU Signing)',
        agenda_3_desc: 'Official signing ceremony between SEZ developers and investors across Manufacturing, Tourism, Health, and Creative AI sectors.',
        agenda_4_title: 'Executive Luncheon & Bilateral Networking',
        agenda_4_desc: 'Exclusive luncheon and 1-on-1 bilateral business consultation with SEZ authorities and partners.',
        sec4_tag: '04 / Explore Indonesia\'s SEZs',
        sec4_title: 'Discover the ecosystem across Indonesia.',
        sec4_desc: 'Get to know the profiles and key information of Indonesia\'s 25 Special Economic Zones.',
        sec4_box_title: 'Explore key information from Indonesia\'s SEZ network.',
        sec4_box_desc: 'Browse each zone\'s focus sectors, fiscal incentives, and infrastructure readiness.',
        sec4_box_link: 'Open Official SEZ Directory ↗',
        sec5_tag: '05 / Venue',
        sec5_title: 'Meet in the heart of Jakarta.',
        sec5_desc: 'Indonesia SEZ Outlook 2026 will take place at Hotel Borobudur Jakarta.',
        sec6_tag: '06 / Registration',
        sec6_title: 'Choose your registration category.',
        sec6_desc: 'Select the category that best describes you before continuing to the corresponding registration form.',
        cat_investor_title: 'Investor & Strategic Partners',
        cat_investor_desc: 'Domestic and international investors interested in exploring investment opportunities in Indonesia\'s SEZs.',
        cat_general_title: 'General Attendee',
        cat_general_desc: 'Public, associations, government institutions, accompanying staff, and other participants outside special invitation categories.',
        btn_reg_investor: 'Register as Investor',
        btn_reg_general: 'Register as General Attendee',
        sec7_tag: '07 / Frequently asked questions',
        sec7_title: 'Good to know before you go.',
        sec7_desc: 'Details to help you prepare for Indonesia SEZ Outlook 2026.',
        faq_1_q: 'What is Indonesia SEZ Outlook 2026?',
        faq_1_a: 'Indonesia SEZ Outlook 2026 is a high-level forum connecting SEZ developers and operators (BUPP), investors, and policymakers. Organized by the Secretariat General of the National Council for SEZs.',
        faq_2_q: 'When and where will the event take place?',
        faq_2_a: 'The event will take place on December 8, 2026, at Hotel Borobudur Jakarta, Indonesia.',
        faq_3_q: 'How can I register for the event?',
        faq_3_a: 'Select your participant category and complete the corresponding registration form. Once submitted, you will receive a registration confirmation email with an E-Pass code.',
        faq_4_q: 'What happens if my email is already registered?',
        faq_4_a: 'The system will detect your email address, show your existing registration ID, and resend your pass summary without creating duplicate data.',
        faq_5_q: 'Can I attend the event online?',
        faq_5_a: 'If an online attendance option is available for your registration category, you may select it during registration. Interactive streaming info will be emailed to you.',
        contact_tag: 'Contact the organizers',
        contact_title: 'Questions about the event or Indonesia\'s SEZs?',
        contact_desc: 'Email: businessforum@kek.go.id | Phone: (021) 3912491',
        contact_btn: 'Contact Organizers',
        footer_org: 'Organized by the Secretariat General of the National Council for SEZs',
        form_name: 'Full Name & Title *',
        form_job: 'Job Title *',
        form_org: 'Organization / Company *',
        form_email: 'Official Email *',
        form_email_hint: 'Registration confirmation and E-Pass will be sent to this email address.',
        form_phone: 'WhatsApp / Phone Number *',
        form_cat: 'Your Category *',
        form_country: 'Country of Origin',
        form_sector: 'Investment Sector *',
        form_att: 'Attendance Type *',
        form_att_hint: '*In-person attendance is subject to SEZ Business Matching Team curation.',
        form_inv_range: 'Estimated Investment Value (Optional)',
        form_match: 'I am interested in a 1-on-1 business consultation with SEZ management.',
        form_lang: 'Email Language',
        btn_cancel: 'Cancel',
        btn_submit: 'Submit Registration'
      }
    };

    let currentLang = 'id';

    function setLanguage(lang) {
      currentLang = lang;
      document.documentElement.lang = lang;
      
      const btnId = document.getElementById('lang-btn-id');
      const btnEn = document.getElementById('lang-btn-en');
      if (lang === 'id') {
        btnId.className = 'rounded-full px-2.5 py-1 text-white bg-brand-blue transition-all cursor-pointer';
        btnEn.className = 'rounded-full px-2.5 py-1 text-slate-500 hover:text-brand-blue transition-all cursor-pointer';
      } else {
        btnEn.className = 'rounded-full px-2.5 py-1 text-white bg-brand-blue transition-all cursor-pointer';
        btnId.className = 'rounded-full px-2.5 py-1 text-slate-500 hover:text-brand-blue transition-all cursor-pointer';
      }

      document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        if (i18n[lang] && i18n[lang][key]) {
          el.innerHTML = i18n[lang][key];
        }
      });

      localStorage.setItem('sez_language', lang);
    }

    window.addEventListener('DOMContentLoaded', () => {
      const saved = localStorage.getItem('sez_language');
      if (saved && (saved === 'id' || saved === 'en')) {
        setLanguage(saved);
      }
    });

    let currentEmailPreviewHtml = '';

    function openRegisterModal(category) {
      const modal = document.getElementById('registerModal');
      const formType = document.getElementById('formType');
      const modalTitle = document.getElementById('modalTitle');
      const modalBadge = document.getElementById('modalCategoryBadge');
      const fieldsUmum = document.getElementById('fieldsUmum');
      const fieldsInvestor = document.getElementById('fieldsInvestor');
      const labelOrg = document.getElementById('labelOrganization');

      formType.value = category;

      if (category === 'investor') {
        modalTitle.textContent = currentLang === 'en' ? 'Investor Registration' : 'Pendaftaran Investor';
        modalBadge.textContent = 'CATEGORY 01 — INVESTOR';
        modalBadge.className = 'text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 uppercase';
        labelOrg.textContent = currentLang === 'en' ? 'Company Name *' : 'Nama Perusahaan *';
        fieldsUmum.classList.add('hidden');
        fieldsInvestor.classList.remove('hidden');
      } else {
        modalTitle.textContent = currentLang === 'en' ? 'General Registration' : 'Pendaftaran Peserta Umum';
        modalBadge.textContent = 'CATEGORY 02 — GENERAL';
        modalBadge.className = 'text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-blue-100 text-brand-blue uppercase';
        labelOrg.textContent = currentLang === 'en' ? 'Organization or Institution *' : 'Instansi atau Perusahaan *';
        fieldsUmum.classList.remove('hidden');
        fieldsInvestor.classList.add('hidden');
      }

      modal.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
    }

    function closeRegisterModal() {
      document.getElementById('registerModal').classList.add('hidden');
      document.body.style.overflow = 'auto';
    }

    function closeResultModal() {
      document.getElementById('resultModal').classList.add('hidden');
      document.body.style.overflow = 'auto';
    }

    function previewEmailModal() {
      if (currentEmailPreviewHtml) {
        document.getElementById('emailPreviewContainer').innerHTML = currentEmailPreviewHtml;
        document.getElementById('emailPreviewModal').classList.remove('hidden');
      }
    }

    async function checkDuplicateEmail(email) {
      const statusEl = document.getElementById('emailCheckStatus');
      if (!email || !email.includes('@')) {
        statusEl.textContent = '';
        return;
      }

      statusEl.textContent = currentLang === 'en' ? 'Checking email...' : 'Memeriksa email...';
      statusEl.className = 'text-[11px] font-semibold text-slate-400';

      try {
        const res = await fetch('{{ route("api.check_email") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          body: JSON.stringify({ email: email })
        });
        const data = await res.json();
        if (data.registered) {
          statusEl.textContent = currentLang === 'en' ? '⚠️ Email already registered!' : '⚠️ Email sudah terdaftar!';
          statusEl.className = 'text-[11px] font-bold text-amber-600';
        } else {
          statusEl.textContent = currentLang === 'en' ? '✓ Email available' : '✓ Email tersedia';
          statusEl.className = 'text-[11px] font-bold text-emerald-600';
        }
      } catch (err) {
        statusEl.textContent = '';
      }
    }

    async function handleRegistrationSubmit(event) {
      event.preventDefault();
      const form = event.target;
      const submitBtn = document.getElementById('submitBtn');
      const submitBtnText = document.getElementById('submitBtnText');
      const submitSpinner = document.getElementById('submitSpinner');

      submitBtn.disabled = true;
      submitBtnText.textContent = currentLang === 'en' ? 'Processing...' : 'Memproses...';
      submitSpinner.classList.remove('hidden');

      const formData = new FormData(form);

      try {
        const res = await fetch('{{ route("api.register") }}', {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
          },
          body: formData
        });

        const data = await res.json();
        closeRegisterModal();

        currentEmailPreviewHtml = data.email_preview_html || '';

        const resultModal = document.getElementById('resultModal');
        const resultIconBox = document.getElementById('resultIconBox');
        const resultTitle = document.getElementById('resultTitle');
        const resultMessage = document.getElementById('resultMessage');
        const resultRegCode = document.getElementById('resultRegCode');
        const resultName = document.getElementById('resultName');
        const resultOrg = document.getElementById('resultOrg');
        const resultStatus = document.getElementById('resultStatus');

        if (res.status === 409 || data.status === 'already_registered') {
          resultIconBox.textContent = '⚠️';
          resultIconBox.className = 'w-14 h-14 rounded-full mx-auto flex items-center justify-center text-2xl mb-4 bg-amber-100 text-amber-800';
          resultTitle.textContent = currentLang === 'en' ? 'Email Already Registered!' : 'Email Sudah Terdaftar!';
          resultMessage.textContent = data.message;
          resultStatus.textContent = data.registration.status.toUpperCase();
          resultStatus.className = 'font-bold uppercase text-amber-600';
        } else {
          resultIconBox.textContent = '✅';
          resultIconBox.className = 'w-14 h-14 rounded-full mx-auto flex items-center justify-center text-2xl mb-4 bg-blue-100 text-brand-blue';
          resultTitle.textContent = currentLang === 'en' ? 'Registration Successful!' : data.title;
          resultMessage.textContent = data.message;
          resultStatus.textContent = data.registration.status.toUpperCase();
          resultStatus.className = 'font-bold uppercase text-brand-blue font-bold';
          form.reset();
        }

        resultRegCode.textContent = data.registration.reg_code;
        resultName.textContent = data.registration.full_name;
        resultOrg.textContent = data.registration.organization;

        resultModal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

      } catch (err) {
        alert(currentLang === 'en' ? 'Network error occurred. Please try again.' : 'Terjadi kendala jaringan. Silakan coba kembali.');
      } finally {
        submitBtn.disabled = false;
        submitBtnText.textContent = currentLang === 'en' ? 'Submit Registration' : 'Kirim Pendaftaran';
        submitSpinner.classList.add('hidden');
      }
    }
  </script>
</body>
</html>
