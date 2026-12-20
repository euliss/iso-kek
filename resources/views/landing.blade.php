<!doctype html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Indonesia SEZ Outlook 2027</title>
  <meta name="description" content="Indonesia SEZ Outlook 2027: Unlocking Economic Value, Accelerating Investment &amp; Strengthening Strategic Partnerships. Senin, 21 Desember 2026, Hotel Borobudur Jakarta. Diselenggarakan Sekretariat Jenderal Dewan Nasional KEK.">
  @include('partials.share-meta')
  <link rel="icon" href="{{ \App\Models\AppSetting::imageUrl('favicon') }}">
  <link rel="apple-touch-icon" href="{{ \App\Models\AppSetting::imageIsUploaded('favicon') ? \App\Models\AppSetting::imageUrl('favicon') : asset('apple-touch-icon.png') }}">
  <meta name="theme-color" content="#16256F">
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
              kv: '#16256F',
              kvdeep: '#0E1A52',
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
@php $t = fn (string $key): string => $texts[$key]['id']; @endphp
<body class="[&_a:focus-visible]:outline [&_a:focus-visible]:outline-2 [&_a:focus-visible]:outline-offset-2 [&_a:focus-visible]:outline-brand-kv [&_button:focus-visible]:outline [&_button:focus-visible]:outline-2 [&_button:focus-visible]:outline-offset-2 [&_button:focus-visible]:outline-brand-kv bg-slate-50 font-sans text-slate-800 antialiased selection:bg-brand-kv selection:text-white flex flex-col min-h-screen">

  <!-- TOP BAR -->
  <div class="bg-brand-kvdeep text-white text-[11px] py-2 px-4 border-b border-white/10 font-medium">
    <div class="max-w-6xl mx-auto flex items-center justify-between">
      <div class="flex items-center gap-2">
        <span class="font-semibold text-slate-300" data-i18n="top_bar_title">{{ $t('top_bar_title') }}</span>
      </div>
    </div>
  </div>

  <!-- HEADER -->
  <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-bold focus:text-brand-kv focus:shadow-lg">Langsung ke konten</a>
  <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/90 shadow-xs">
    <div class="max-w-6xl mx-auto flex h-20 items-center justify-between px-4 sm:px-6">
      <a class="flex items-center gap-2 sm:gap-3 font-display shrink-0" href="#top">
        <img src="{{ asset('img/logo-denas-01-sm.png') }}" width="334" height="96" alt="Logo Dewan Nasional KEK" class="h-8 sm:h-10 w-auto object-contain" fetchpriority="high">
        <span class="h-7 w-px bg-slate-300" aria-hidden="true"></span>
        <img src="{{ \App\Models\AppSetting::imageUrl('logo') }}" width="245" height="288" alt="Logo Indonesia SEZ Outlook 2027" class="h-8 sm:h-10 w-auto object-contain" fetchpriority="high">
      </a>

      <nav class="flex items-center gap-4 sm:gap-6 text-xs font-semibold text-slate-600">
        <a class="hidden hover:text-brand-kv transition-colors md:block" href="#about" data-i18n="nav_about">{{ $t('nav_about') }}</a>
        <a class="hidden hover:text-brand-kv transition-colors md:block" href="#speakers" data-i18n="nav_speakers">{{ $t('nav_speakers') }}</a>
        <a class="hidden hover:text-brand-kv transition-colors md:block" href="#agenda" data-i18n="nav_agenda">{{ $t('nav_agenda') }}</a>
        <a class="hidden hover:text-brand-kv transition-colors md:block" href="#venue" data-i18n="nav_venue">{{ $t('nav_venue') }}</a>
        <a class="hidden hover:text-brand-kv transition-colors md:block" href="#faq" data-i18n="nav_faq">{{ $t('nav_faq') }}</a>
        @if($liveVisible)
          <a class="hidden md:inline-flex items-center gap-1.5 hover:text-brand-kv transition-colors" href="{{ route('live') }}"><span class="h-2 w-2 rounded-full bg-red-600 motion-safe:animate-pulse" aria-hidden="true"></span><span data-i18n="nav_live">{{ $t('nav_live') }}</span></a>
        @endif
        @if($photosUrl)
          <a class="hidden hover:text-brand-kv transition-colors md:block" href="{{ $photosUrl }}" target="_blank" rel="noopener" data-i18n="nav_photos">{{ $t('nav_photos') }}</a>
        @endif

        <!-- Bilingual Switcher -->
        <div class="inline-flex items-center rounded-full border border-slate-200 bg-slate-100 p-0.5 text-[11px] font-bold">
          <button type="button" onclick="setLanguage('id')" id="lang-btn-id" aria-pressed="true" aria-label="Bahasa Indonesia" class="rounded-full px-2.5 py-1 text-white bg-brand-kv transition cursor-pointer">
            ID
          </button>
          <button type="button" onclick="setLanguage('en')" id="lang-btn-en" aria-pressed="false" aria-label="English" class="rounded-full px-2.5 py-1 text-slate-500 hover:text-brand-kv transition cursor-pointer">
            EN
          </button>
        </div>

        {{-- Tombol utama berganti sesuai tahap acara; untuk Live & Unduh foto juga tampil di HP --}}
        @if($primaryAction === 'live')
          <a class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-3 sm:px-4 py-2.5 font-bold text-white hover:bg-red-700 transition shadow-md shadow-red-900/15" href="{{ route('live') }}">
            <span class="h-2 w-2 rounded-full bg-white motion-safe:animate-pulse" aria-hidden="true"></span>
            <span class="sm:hidden" data-i18n="nav_live">{{ $t('nav_live') }}</span>
            <span class="hidden sm:inline" data-i18n="btn_watch_live">{{ $t('btn_watch_live') }}</span>
          </a>
        @elseif($primaryAction === 'photos')
          <a class="inline-flex items-center gap-2 rounded-xl bg-brand-kv px-3 sm:px-4 py-2.5 font-bold text-white hover:bg-brand-kvdeep transition shadow-md shadow-blue-900/15" href="{{ $photosUrl }}" target="_blank" rel="noopener">
            <span data-i18n="nav_photos">{{ $t('nav_photos') }}</span>
          </a>
        @else
          <a class="hidden sm:inline-flex items-center gap-2 rounded-xl bg-brand-kv px-4 py-2.5 font-bold text-white hover:bg-brand-kvdeep transition shadow-md shadow-blue-900/15" href="#register">
            <span data-i18n="btn_register">{{ $t('btn_register') }}</span>
          </a>
        @endif
      </nav>
    </div>
  </header>

  <main id="top">
    <!-- HERO: key visual resmi (latar gelombang biru) -->
    <section class="relative overflow-hidden bg-brand-kv text-white">
      <div class="absolute inset-0 bg-cover bg-center" aria-hidden="true" style="background-image: url('{{ \App\Models\AppSetting::imageUrl('banner') }}')"></div>
      <div class="absolute inset-0 bg-gradient-to-b from-brand-kv/70 via-brand-kv/30 to-transparent" aria-hidden="true"></div>

      <div class="relative max-w-6xl mx-auto px-4 sm:px-6 py-14 sm:py-20 lg:py-24">
        <div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:gap-12">
          <img src="{{ \App\Models\AppSetting::imageUrl('logo_white') }}" width="409" height="480" alt="Logo Indonesia SEZ Outlook 2027" class="h-32 w-auto sm:h-40 lg:h-52 shrink-0 self-start lg:self-center" fetchpriority="high">
          <span class="hidden lg:block w-px self-stretch bg-white/80" aria-hidden="true"></span>

          <div class="min-w-0">
            <h1 class="font-display font-extrabold tracking-tight leading-none">
              <span class="block text-4xl sm:text-5xl lg:text-6xl">INDONESIA SEZ OUTLOOK 2027</span>
            </h1>
            <p class="mt-4 max-w-3xl font-display text-lg sm:text-2xl font-bold italic leading-snug" data-i18n="hero_subhead">{{ $t('hero_subhead') }}</p>
            <p class="mt-3 text-base sm:text-xl text-blue-100" data-i18n="hero_city_date">{{ $t('hero_city_date') }}</p>
          </div>
        </div>

        <div class="mt-10 lg:mt-14 flex flex-wrap items-center gap-4">
          @if($primaryAction === 'live')
            <a href="{{ route('live') }}" class="inline-flex items-center gap-2 rounded-xl bg-red-600 hover:bg-red-700 active:scale-[0.98] text-white font-extrabold px-6 py-3.5 text-xs sm:text-sm shadow-lg shadow-black/20 transition">
              <span class="h-2.5 w-2.5 rounded-full bg-white motion-safe:animate-pulse" aria-hidden="true"></span>
              <span data-i18n="btn_watch_live">{{ $t('btn_watch_live') }}</span>
            </a>
          @elseif($primaryAction === 'photos')
            <a href="{{ $photosUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-xl bg-white hover:bg-blue-50 active:scale-[0.98] text-brand-kv font-extrabold px-6 py-3.5 text-xs sm:text-sm shadow-lg shadow-black/20 transition">
              <span data-i18n="nav_photos">{{ $t('nav_photos') }}</span>
            </a>
          @else
            <a href="#register" class="inline-flex items-center gap-2 rounded-xl bg-white hover:bg-blue-50 active:scale-[0.98] text-brand-kv font-extrabold px-6 py-3.5 text-xs sm:text-sm shadow-lg shadow-black/20 transition">
              <span data-i18n="btn_register">{{ $t('btn_register') }}</span>
            </a>
          @endif
          {{-- Tombol tambahan supaya Daftar dan Unduh foto tetap terjangkau (juga di HP) saat bukan tombol utama --}}
          @if($registrationOpen && $primaryAction !== 'register')
            <a class="inline-flex items-center gap-2 rounded-xl border border-white/40 bg-white/10 hover:bg-white/20 text-white font-bold px-5 py-3.5 text-xs sm:text-sm backdrop-blur-sm transition" href="#register" data-i18n="btn_register">{{ $t('btn_register') }}</a>
          @endif
          @if($photosUrl && $primaryAction !== 'photos')
            <a class="inline-flex items-center gap-2 rounded-xl border border-white/40 bg-white/10 hover:bg-white/20 text-white font-bold px-5 py-3.5 text-xs sm:text-sm backdrop-blur-sm transition" href="{{ $photosUrl }}" target="_blank" rel="noopener" data-i18n="nav_photos">{{ $t('nav_photos') }}</a>
          @endif
          <a class="inline-flex items-center gap-2 rounded-xl border border-white/40 bg-white/10 hover:bg-white/20 text-white font-bold px-5 py-3.5 text-xs sm:text-sm backdrop-blur-sm transition" href="#agenda" data-i18n="btn_explore">{{ $t('btn_explore') }}</a>
        </div>
      </div>
    </section>

    <!-- METADATA STRIP -->
    <div class="border-b border-slate-200 bg-white">
      <div class="max-w-6xl mx-auto grid grid-cols-1 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 px-4 sm:px-6 py-4 sm:grid-cols-3 text-xs">
        <div class="py-2 sm:py-0 sm:pr-6">
          <small class="block text-xs font-semibold text-slate-500" data-i18n="meta_date_label">{{ $t('meta_date_label') }}</small>
          <strong class="font-display text-sm font-extrabold text-brand-navy" data-i18n="meta_date_val">{{ $t('meta_date_val') }}</strong>
        </div>
        <div class="py-2 sm:py-0 sm:px-6">
          <small class="block text-xs font-semibold text-slate-500" data-i18n="meta_venue_label">{{ $t('meta_venue_label') }}</small>
          <strong class="font-display text-sm font-extrabold text-brand-navy" data-i18n="meta_venue_val">{{ $t('meta_venue_val') }}</strong>
          <span class="block text-[11px] text-slate-500" data-i18n="meta_venue_sub">{{ $t('meta_venue_sub') }}</span>
        </div>
        <div class="py-2 sm:py-0 sm:pl-6">
          <small class="block text-xs font-semibold text-slate-500" data-i18n="meta_org_label">{{ $t('meta_org_label') }}</small>
          <strong class="font-display text-sm font-extrabold text-brand-navy" data-i18n="meta_org_val">{{ $t('meta_org_val') }}</strong>
        </div>
      </div>
    </div>

    <!-- SECTION 01: ABOUT / EVENT OVERVIEW -->
    <section id="about" class="py-16 sm:py-24 bg-white border-b border-slate-200">
      <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="mb-10 flex flex-col justify-between gap-5 md:flex-row md:items-end">
          <div>
            <h2 class="mt-2 font-display text-2xl sm:text-4xl font-extrabold text-brand-navy leading-tight" data-i18n="sec1_title">{{ $t('sec1_title') }}</h2>
          </div>
          <p class="max-w-md text-xs sm:text-sm leading-relaxed text-slate-600" data-i18n="sec1_desc">{{ $t('sec1_desc') }}</p>
        </div>

        <div class="grid gap-8 md:grid-cols-2 mb-12">
          <div class="bg-blue-50/50 p-6 rounded-2xl border border-blue-100">
            <p class="font-display text-base sm:text-lg font-bold leading-relaxed text-brand-navy" data-i18n="sec1_highlight">{{ $t('sec1_highlight') }}</p>
          </div>
          <div class="space-y-4 text-xs sm:text-sm leading-relaxed text-slate-600">
            <p data-i18n="sec1_p1">{{ $t('sec1_p1') }}</p>
            <p data-i18n="sec1_p2">{{ $t('sec1_p2') }}</p>
          </div>
        </div>

        <!-- 3 Color Pillar Cards -->
        <div class="grid gap-4 sm:grid-cols-3">
          <article class="bg-white p-6 rounded-2xl border border-slate-200">
            <h3 class="mt-3 font-display text-base font-extrabold text-brand-navy" data-i18n="pill_1_title">{{ $t('pill_1_title') }}</h3>
            <p class="mt-2 text-xs leading-relaxed text-slate-600" data-i18n="pill_1_desc">{{ $t('pill_1_desc') }}</p>
          </article>
          <article class="bg-white p-6 rounded-2xl border border-slate-200">
            <h3 class="mt-3 font-display text-base font-extrabold text-brand-navy" data-i18n="pill_2_title">{{ $t('pill_2_title') }}</h3>
            <p class="mt-2 text-xs leading-relaxed text-slate-600" data-i18n="pill_2_desc">{{ $t('pill_2_desc') }}</p>
          </article>
          <article class="bg-white p-6 rounded-2xl border border-slate-200">
            <h3 class="mt-3 font-display text-base font-extrabold text-brand-navy" data-i18n="pill_3_title">{{ $t('pill_3_title') }}</h3>
            <p class="mt-2 text-xs leading-relaxed text-slate-600" data-i18n="pill_3_desc">{{ $t('pill_3_desc') }}</p>
          </article>
        </div>
      </div>
    </section>

    <!-- SECTION 02: MINISTERIAL PERSPECTIVES (VIBRANT SPEAKER TILES) -->
    <section id="speakers" class="py-16 sm:py-24 bg-slate-100">
      <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="mb-10 flex flex-col justify-between gap-5 md:flex-row md:items-end">
          <div>
            <h2 class="mt-2 font-display text-2xl sm:text-4xl font-extrabold text-brand-navy leading-tight" data-i18n="sec2_title">{{ $t('sec2_title') }}</h2>
          </div>
          <p class="max-w-md text-xs sm:text-sm leading-relaxed text-slate-600" data-i18n="sec2_desc">{{ $t('sec2_desc') }}</p>
        </div>

        @php
          // Bagian narasumber diatur di CMS (Bagian narasumber): urutan, judul, dan gaya tampilan (featured/panel/logo).
          // Narasumber yang bagiannya sudah dihapus tetap tampil di baris tanpa judul paling bawah.
          $sectionOf = fn ($speaker) => $speaker->text('section') ?: ($speaker->flag('featured') ? 'opening' : 'lainnya');
          $grouped = $speakers->groupBy($sectionOf);
          $speakerBlocks = $speakerGroups->map(fn ($group) => [
            'type' => in_array($group->text('style'), ['featured', 'panel', 'logo'], true) ? $group->text('style') : 'panel',
            'group' => $group,
            'items' => $grouped->get($group->groupCode(), collect()),
          ])->all();
          $knownCodes = $speakerGroups->map(fn ($group) => $group->groupCode())->all();
          $speakerBlocks[] = ['type' => 'panel', 'group' => null, 'items' => $speakers->reject(fn ($speaker) => in_array($sectionOf($speaker), $knownCodes, true))->values()];
          $personIcon = '<svg class="w-1/2 h-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path stroke-linecap="round" d="M5 20c1.2-3.6 3.9-5.5 7-5.5s5.8 1.9 7 5.5"/></svg>';
        @endphp

        <div class="space-y-12">
          @foreach($speakerBlocks as $block)
            @continue($block['items']->isEmpty())

            @php
              $group = $block['group'];
            @endphp
            <div>
            @if($group && filled($group->text('title')))
              <div class="mb-6 text-center">
                <h3 class="font-display text-xl sm:text-2xl font-extrabold text-brand-navy" data-i18n="item_{{ $group->id }}_title">{{ $group->text('title') }}</h3>
                @if(filled($group->text('subtitle')))
                  <p class="mt-1 text-sm sm:text-base italic text-slate-600" data-i18n="item_{{ $group->id }}_subtitle">{{ $group->text('subtitle') }}</p>
                @endif
              </div>
            @endif

            @if($block['type'] === 'featured')
              {{-- Opening & Closing Remarks: satu baris penuh, foto besar --}}
              <div class="space-y-4">
                @foreach($block['items'] as $speaker)
                  <article class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center gap-5 sm:gap-8">
                    @if($photo = $speaker->photoUrl())
                      <img src="{{ $photo }}" alt="{{ $speaker->text('name') }}" width="176" height="220" loading="lazy" decoding="async" class="text-[0px] overflow-hidden w-36 h-44 sm:w-44 sm:h-56 rounded-2xl object-cover object-top border border-slate-200 bg-slate-100 shrink-0">
                    @else
                      <div class="w-36 h-44 sm:w-44 sm:h-56 rounded-2xl bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 shrink-0" title="Foto menyusul">{!! $personIcon !!}</div>
                    @endif
                    <div class="min-w-0">
                      <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800" data-i18n="item_{{ $speaker->id }}_badge">{{ $speaker->text('badge') }}</span>
                      <h3 class="mt-3 font-display font-extrabold text-xl sm:text-2xl text-brand-navy">{{ $speaker->text('name') }}</h3>
                      @if(filled($speaker->text('role')))
                        <p class="mt-1 text-sm font-semibold text-brand-kv" data-i18n="item_{{ $speaker->id }}_role">{{ $speaker->text('role') }}</p>
                      @endif
                      @if(filled($speaker->text('topic')))
                        <p class="mt-4 text-sm font-bold text-amber-700 italic" data-i18n="item_{{ $speaker->id }}_topic">{{ $speaker->text('topic') }}</p>
                      @endif
                      @if(filled($speaker->text('description')))
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed max-w-2xl" data-i18n="item_{{ $speaker->id }}_description">{{ $speaker->text('description') }}</p>
                      @endif
                    </div>
                  </article>
                @endforeach
              </div>
            @else
              {{-- Panel / logo: pembicara dan moderator (atau logo BUPP) berjajar di bawah judul bagian --}}
              <div>
                @php
                  /* Enam orang (5 pembicara + moderator) dibagi 3 + 3, selain itu maksimal 5 per baris. */
                  $isSixPeople = $block['items']->count() === 6;
                  $isLogo = $block['type'] === 'logo';
                @endphp
                <div class="flex flex-wrap justify-center gap-y-10">
                  @foreach($block['items'] as $speaker)
                    @php
                      $isModerator = $speaker->text('badge') === 'Moderator';
                    @endphp
                    <article @class(['w-1/2 sm:w-1/3 px-2 flex flex-col items-center text-center', 'lg:w-1/4' => $isLogo, 'lg:w-1/3 xl:w-1/6' => ! $isLogo && $isSixPeople, 'lg:w-1/5' => ! $isLogo && ! $isSixPeople])>
                      {{-- Foto bulat (atau logo utuh tanpa dipotong) di atas, lalu nama dan jabatan --}}
                      @if($isLogo)
                        @if($photo = $speaker->photoUrl())
                          <img src="{{ $photo }}" alt="Logo {{ $speaker->text('name') }}" width="192" height="112" loading="lazy" decoding="async" class="text-[0px] overflow-hidden w-40 h-24 sm:w-48 sm:h-28 rounded-2xl object-contain bg-white border border-slate-200 p-4 shadow-sm">
                        @else
                          <div class="w-40 h-24 sm:w-48 sm:h-28 rounded-2xl bg-white border border-dashed border-slate-300 flex items-center justify-center text-xs text-slate-400">Logo menyusul</div>
                        @endif
                      @elseif($photo = $speaker->photoUrl())
                        <img src="{{ $photo }}" alt="{{ $speaker->text('name') }}" width="144" height="144" loading="lazy" decoding="async" class="text-[0px] overflow-hidden w-28 h-28 sm:w-36 sm:h-36 rounded-full object-cover object-top bg-slate-100 ring-4 ring-white outline outline-2 outline-offset-2 outline-brand-kv/70 shadow-md">
                      @else
                        <div class="w-28 h-28 sm:w-36 sm:h-36 rounded-full bg-white text-slate-400 flex items-center justify-center ring-4 ring-white outline outline-2 outline-offset-2 outline-brand-kv/40" title="Foto menyusul">{!! $personIcon !!}</div>
                      @endif
                      <h4 class="mt-4 font-display font-bold text-sm sm:text-base text-brand-navy leading-snug break-words">{{ $speaker->text('name') }}</h4>
                      @if(filled($speaker->text('role')))
                        <p class="mt-1 text-xs italic text-slate-600 leading-relaxed" data-i18n="item_{{ $speaker->id }}_role">{{ $speaker->text('role') }}</p>
                      @endif
                      <span @class(['mt-2 text-[11px] font-semibold uppercase tracking-wide', 'text-amber-700' => $isModerator, 'text-slate-500' => ! $isModerator]) data-i18n="item_{{ $speaker->id }}_badge">{{ $speaker->text('badge') }}</span>
                      @if(filled($speaker->text('topic')))
                        <p class="mt-2 text-xs font-bold text-slate-700 italic leading-relaxed" data-i18n="item_{{ $speaker->id }}_topic">{{ $speaker->text('topic') }}</p>
                      @endif
                      @if(filled($speaker->text('description')))
                        <p class="mt-1 text-xs text-slate-600 leading-relaxed" data-i18n="item_{{ $speaker->id }}_description">{{ $speaker->text('description') }}</p>
                      @endif
                    </article>
                  @endforeach
                </div>
              </div>
            @endif
            </div>
          @endforeach
        </div>
      </div>
    </section>

    <!-- SECTION 03: AGENDA (CLEAN TIMELINE) -->
    <section id="agenda" class="py-16 sm:py-24 bg-white border-b border-slate-200">
      <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-[.7fr_1.3fr] gap-10">
          <div>
            <h2 class="mt-2 font-display text-2xl sm:text-3xl font-extrabold text-brand-navy leading-tight" data-i18n="sec3_title">{{ $t('sec3_title') }}</h2>
            <p class="mt-4 text-xs sm:text-sm leading-relaxed text-slate-600" data-i18n="sec3_desc">{{ $t('sec3_desc') }}</p>
          </div>

          @if($agendaItems->isNotEmpty())
          <div class="bg-slate-50 rounded-2xl border border-slate-200 divide-y divide-slate-200 text-xs">
            @foreach($agendaItems as $agendaItem)
              @php $highlighted = $agendaItem->flag('highlighted'); @endphp
              <div class="p-4 sm:p-5 flex items-start gap-4 {{ $highlighted ? 'bg-amber-50/60' : '' }}">
                <span class="font-mono font-bold px-2.5 py-1 rounded-md shrink-0 {{ $highlighted ? 'text-amber-800 bg-amber-200/80' : 'text-brand-kv bg-blue-100' }}" data-i18n="item_{{ $agendaItem->id }}_time">{{ $agendaItem->text('time') }}</span>
                <div class="min-w-0">
                  <h3 class="font-bold text-sm {{ $highlighted ? 'text-amber-950' : 'text-brand-navy' }}" data-i18n="item_{{ $agendaItem->id }}_title">{{ $agendaItem->text('title') }}</h3>
                  @if(filled($agendaItem->text('description')))
                    <p class="mt-1 leading-relaxed whitespace-pre-line {{ $highlighted ? 'text-amber-800' : 'text-slate-600' }}" data-i18n="item_{{ $agendaItem->id }}_description">{{ $agendaItem->text('description') }}</p>
                  @endif
                </div>
              </div>
            @endforeach
          </div>
          @endif
        </div>
      </div>
    </section>

    <!-- SECTION 04: VIDEO TEASER & DIRECTORY (RICH COLOR) -->
    <section class="relative py-16 sm:py-24 bg-brand-kv bg-cover bg-center text-white" style="background-image: url('{{ \App\Models\AppSetting::imageUrl('banner') }}')">
      <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="mb-10 flex flex-col justify-between gap-5 md:flex-row md:items-end">
          <div>
            <h2 class="mt-2 font-display text-2xl sm:text-4xl font-extrabold text-white leading-tight" data-i18n="sec4_title">{{ $t('sec4_title') }}</h2>
          </div>
          <p class="max-w-md text-xs sm:text-sm leading-relaxed text-blue-100" data-i18n="sec4_desc">{{ $t('sec4_desc') }}</p>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
          <div class="aspect-video rounded-2xl overflow-hidden bg-black/40 border border-white/20 shadow-xl">
            <iframe class="h-full w-full" loading="lazy" src="https://www.youtube-nocookie.com/embed/{{ $youtubeId }}" title="Indonesia SEZ Teaser" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
          </div>
          <div class="bg-white/10 backdrop-blur-md rounded-2xl p-7 border border-white/20 flex flex-col justify-between">
            <div>
              <div class="text-4xl font-black text-white font-display">{{ $t('sec4_box_count') }} <span class="text-base font-bold text-white tracking-normal" data-i18n="sec4_box_count_label">{{ $t('sec4_box_count_label') }}</span></div>
              <h3 class="mt-3 font-display text-lg font-bold text-white" data-i18n="sec4_box_title">{{ $t('sec4_box_title') }}</h3>
              <p class="mt-3 text-xs leading-relaxed text-slate-200" data-i18n="sec4_box_desc">{{ $t('sec4_box_desc') }}</p>
            </div>
            <a href="{{ $t('sec4_box_url') }}" target="_blank" rel="noopener" class="mt-6 self-start inline-flex items-center gap-2 rounded-xl bg-white hover:bg-blue-50 active:scale-[0.98] text-brand-kv font-extrabold px-6 py-3.5 text-xs sm:text-sm shadow-lg shadow-black/20 transition">
              <span data-i18n="sec4_box_link">{{ $t('sec4_box_link') }}</span>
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
            <h2 class="mt-2 font-display text-2xl sm:text-3xl font-extrabold text-brand-navy" data-i18n="sec5_title">{{ $t('sec5_title') }}</h2>
            <p class="mt-4 text-xs sm:text-sm leading-relaxed text-slate-600" data-i18n="sec5_desc">{{ $t('sec5_desc') }}</p>
            <div class="mt-6 p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs leading-relaxed">
              <strong class="block font-bold text-sm text-brand-navy">{{ $t('venue_name') }}</strong>
              <span>{{ $t('venue_address') }}</span>
            </div>
          </div>
          <div class="h-64 sm:h-72 rounded-2xl overflow-hidden border border-slate-200 shadow-sm">
            <iframe class="h-full w-full" title="Peta {{ $t('venue_name') }}" src="https://maps.google.com/maps?q={{ rawurlencode($t('venue_map_query')) }}&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=&amp;output=embed" loading="lazy"></iframe>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 06: REGISTRATION GATEWAY (2 VIBRANT CARDS) -->
    <section id="register" class="py-16 sm:py-24 bg-brand-light border-b border-blue-100">
      <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="mb-10 text-center max-w-2xl mx-auto">
          <h2 class="mt-2 font-display text-2xl sm:text-4xl font-extrabold text-brand-navy" data-i18n="sec6_title">{{ $t('sec6_title') }}</h2>
          <p class="mt-3 text-xs sm:text-sm text-slate-600" data-i18n="sec6_desc">{{ $t('sec6_desc') }}</p>
        </div>

        <!-- 3 kartu registrasi publik. Undangan khusus mendaftar lewat link undangan, tidak tampil di sini. -->
        <div class="grid gap-6 md:grid-cols-3 max-w-5xl mx-auto">

          <div class="bg-white rounded-3xl p-7 border border-slate-200 shadow-sm hover:border-brand-kv hover:shadow-lg hover:-translate-y-0.5 transition flex flex-col justify-between">
            <div>
              <div class="mb-4">
                <svg class="w-6 h-6 text-brand-kv" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18v12H3zM8 7V5a2 2 0 012-2h4a2 2 0 012 2v2M3 12h18"/></svg>
              </div>
              <h3 class="font-display font-extrabold text-xl text-brand-navy mb-2" data-i18n="cat_investor_title">{{ $t('cat_investor_title') }}</h3>
              <p class="text-xs text-slate-600 leading-relaxed mb-6" data-i18n="cat_investor_desc">{{ $t('cat_investor_desc') }}</p>
            </div>
            @if($registrationOpen)
              <a href="{{ route('daftar.show', ['type' => 'investor']) }}" data-lang-link class="w-full py-3.5 px-5 rounded-xl bg-brand-kv hover:bg-brand-kvdeep active:scale-[0.98] text-white font-bold text-sm shadow-md transition flex items-center justify-center gap-2">
                <span data-i18n="btn_reg_investor">{{ $t('btn_reg_investor') }}</span>
              </a>
            @else
              <p class="w-full py-3.5 px-5 rounded-xl bg-slate-100 text-slate-600 font-bold text-sm text-center">Pendaftaran online ditutup · Online registration closed</p>
            @endif
          </div>

          <div class="bg-white rounded-3xl p-7 border border-slate-200 shadow-sm hover:border-brand-kv hover:shadow-lg hover:-translate-y-0.5 transition flex flex-col justify-between">
            <div>
              <div class="mb-4">
                <svg class="w-6 h-6 text-brand-kv" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5h13v14H6a2 2 0 01-2-2V5zm13 4h3v8a2 2 0 01-2 2M8 9h5M8 13h5M8 16h3"/></svg>
              </div>
              <h3 class="font-display font-extrabold text-xl text-brand-navy mb-2" data-i18n="cat_media_title">{{ $t('cat_media_title') }}</h3>
              <p class="text-xs text-slate-600 leading-relaxed mb-6" data-i18n="cat_media_desc">{{ $t('cat_media_desc') }}</p>
            </div>
            @if($mediaRegistrationOpen)
              <a href="{{ route('daftar.show', ['type' => 'media']) }}" data-lang-link class="w-full py-3.5 px-5 rounded-xl bg-brand-kv hover:bg-brand-kvdeep active:scale-[0.98] text-white font-bold text-sm shadow-md transition flex items-center justify-center gap-2">
                <span data-i18n="btn_reg_media">{{ $t('btn_reg_media') }}</span>
              </a>
            @elseif($registrationOpen)
              <p class="w-full py-3.5 px-5 rounded-xl bg-slate-100 text-slate-600 font-bold text-sm text-center">Pendaftaran media ditutup · Media registration closed</p>
            @else
              <p class="w-full py-3.5 px-5 rounded-xl bg-slate-100 text-slate-600 font-bold text-sm text-center">Pendaftaran online ditutup · Online registration closed</p>
            @endif
          </div>

          <div class="bg-white rounded-3xl p-7 border border-slate-200 shadow-sm hover:border-brand-kv hover:shadow-lg hover:-translate-y-0.5 transition flex flex-col justify-between">
            <div>
              <div class="mb-4">
                <svg class="w-6 h-6 text-brand-kv" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path stroke-linecap="round" d="M3 20c.8-3.2 3.1-5 6-5s5.2 1.8 6 5M16 5.5a3 3 0 010 5.5M18 15c1.6.6 2.6 2.2 3 5"/></svg>
              </div>
              <h3 class="font-display font-extrabold text-xl text-brand-navy mb-2" data-i18n="cat_general_title">{{ $t('cat_general_title') }}</h3>
              <p class="text-xs text-slate-600 leading-relaxed mb-6" data-i18n="cat_general_desc">{{ $t('cat_general_desc') }}</p>
            </div>
            @if($registrationOpen)
              <a href="{{ route('daftar.show', ['type' => 'umum']) }}" data-lang-link class="w-full py-3.5 px-5 rounded-xl bg-brand-kv hover:bg-brand-kvdeep active:scale-[0.98] text-white font-bold text-sm shadow-md transition flex items-center justify-center gap-2">
                <span data-i18n="btn_reg_general">{{ $t('btn_reg_general') }}</span>
              </a>
            @else
              <p class="w-full py-3.5 px-5 rounded-xl bg-slate-100 text-slate-600 font-bold text-sm text-center">Pendaftaran online ditutup · Online registration closed</p>
            @endif
          </div>

        </div>
      </div>
    </section>

    <!-- SECTION 07: FAQ ACCORDION -->
    <section id="faq" class="py-16 sm:py-24 bg-white">
      <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-[.7fr_1.3fr] gap-10">
          <div>
            <h2 class="mt-2 font-display text-2xl sm:text-3xl font-extrabold text-brand-navy leading-tight" data-i18n="sec7_title">{{ $t('sec7_title') }}</h2>
            <p class="mt-4 text-xs sm:text-sm leading-relaxed text-slate-600" data-i18n="sec7_desc">{{ $t('sec7_desc') }}</p>
          </div>

          <div class="border-t border-slate-200 divide-y divide-slate-200">
            @foreach($faqs as $faq)
              <details class="py-4">
                <summary class="flex cursor-pointer items-center justify-between gap-4 font-display font-bold text-sm text-brand-navy">
                  <span data-i18n="item_{{ $faq->id }}_question">{{ $faq->text('question') }}</span>
                  <span class="plus-icon text-lg text-brand-kv transition-transform" aria-hidden="true">+</span>
                </summary>
                <p class="mt-2 text-xs leading-relaxed text-slate-600 whitespace-pre-line" data-i18n="item_{{ $faq->id }}_answer">{{ $faq->text('answer') }}</p>
              </details>
            @endforeach
          </div>
        </div>
      </div>
    </section>

    <!-- CONTACT BANNER -->
    <section class="bg-brand-kvdeep py-12 text-white">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div>
          <span class="text-sm font-semibold text-blue-200" data-i18n="contact_tag">{{ $t('contact_tag') }}</span>
          <h2 class="font-display font-bold text-xl sm:text-2xl mt-1" data-i18n="contact_title">{{ $t('contact_title') }}</h2>
          <p class="text-xs text-slate-300 mt-1" data-i18n="contact_desc">{{ $t('contact_desc') }}</p>
        </div>
        <a href="mailto:{{ $t('contact_email') }}" class="shrink-0 inline-flex items-center gap-2 rounded-xl bg-white hover:bg-blue-50 active:scale-[0.98] text-brand-kv font-extrabold px-6 py-3.5 text-xs sm:text-sm shadow-lg shadow-black/20 transition">
          <span data-i18n="contact_btn">{{ $t('contact_btn') }}</span>
        </a>
      </div>
    </section>
  </main>

  <!-- FOOTER -->
  <footer class="bg-brand-deep text-slate-400 py-8 text-xs border-t border-slate-800">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-4">
      <div class="flex items-center gap-3">
        <img src="/img/logo-denas-sm.png" width="136" height="96" alt="Dewan Nasional KEK" class="h-8 w-auto object-contain brightness-0 invert" loading="lazy">
        <span class="font-bold text-white tracking-wide">INDONESIA SEZ OUTLOOK 2027</span>
      </div>
      <p class="text-slate-400 text-center" data-i18n="footer_org">{{ $t('footer_org') }}</p>
      <span>&copy; 2026</span>
    </div>
  </footer>

  <!-- ========================================== -->
  <!-- JAVASCRIPT: BILINGUAL & FORM LOGIC         -->
  <!-- ========================================== -->
  <script>
    const i18n = {{ \Illuminate\Support\Js::from($translations) }};

    let currentLang = 'id';

    function setLanguage(lang) {
      currentLang = lang;
      document.documentElement.lang = lang;
      
      const btnId = document.getElementById('lang-btn-id');
      const btnEn = document.getElementById('lang-btn-en');
      btnId.setAttribute('aria-pressed', String(lang === 'id'));
      btnEn.setAttribute('aria-pressed', String(lang === 'en'));
      if (lang === 'id') {
        btnId.className = 'rounded-full px-2.5 py-1 text-white bg-brand-kv transition cursor-pointer';
        btnEn.className = 'rounded-full px-2.5 py-1 text-slate-500 hover:text-brand-kv transition cursor-pointer';
      } else {
        btnEn.className = 'rounded-full px-2.5 py-1 text-white bg-brand-kv transition cursor-pointer';
        btnId.className = 'rounded-full px-2.5 py-1 text-slate-500 hover:text-brand-kv transition cursor-pointer';
      }

      document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        if (i18n[lang] && i18n[lang][key]) {
          el.textContent = i18n[lang][key];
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
