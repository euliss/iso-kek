<!doctype html>
<html lang="{{ $lang ?? 'id' }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>@yield('title') · Indonesia SEZ Outlook 2027</title>
  <link rel="icon" href="{{ \App\Models\AppSetting::imageUrl('favicon') }}">
  <link rel="apple-touch-icon" href="{{ \App\Models\AppSetting::imageIsUploaded('favicon') ? \App\Models\AppSetting::imageUrl('favicon') : asset('apple-touch-icon.png') }}">
  <meta name="theme-color" content="#FFFFFF">
  @include('partials.share-meta', ['shareTitle' => trim($__env->yieldContent('title')).' · '.config('forum.event.name')])
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: { brand: { navy: '#0B1640', deep: '#060D27', blue: '#16256F', kvdeep: '#0E1A52', light: '#F0F4FD', amber: '#F59E0B' } },
          fontFamily: { display: ['Manrope', 'sans-serif'], sans: ['Plus Jakarta Sans', 'sans-serif'] }
        }
      }
    }
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    h1, h2, h3 { text-wrap: balance; }
    section[id] { scroll-margin-top: 6rem; }
    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto !important; }
      *, *::before, *::after { animation: none !important; transition: none !important; }
    }
  </style>
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased min-h-screen flex flex-col [&_a:focus-visible]:outline [&_a:focus-visible]:outline-2 [&_a:focus-visible]:outline-offset-2 [&_a:focus-visible]:outline-brand-blue [&_button:focus-visible]:outline [&_button:focus-visible]:outline-2 [&_button:focus-visible]:outline-offset-2 [&_button:focus-visible]:outline-brand-blue">
  <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-bold focus:text-brand-blue focus:shadow-lg">{{ ($lang ?? 'id') === 'en' ? 'Skip to content' : 'Langsung ke konten' }}</a>
  <header class="bg-white border-b border-slate-200">
    <div class="{{ ($wide ?? false) ? 'max-w-6xl' : 'max-w-3xl' }} mx-auto flex h-16 items-center justify-between px-4 sm:px-6">
      <a href="{{ route('landing') }}" class="flex items-center gap-3">
        <img src="{{ asset('img/logo-denas-01-sm.png') }}" width="334" height="96" alt="Dewan Nasional KEK" class="h-8 w-auto">
        <span class="h-6 w-px bg-slate-300" aria-hidden="true"></span>
        <img src="{{ \App\Models\AppSetting::imageUrl('logo') }}" width="245" height="288" alt="Indonesia SEZ Outlook 2027" class="h-8 w-auto">
      </a>
      @hasSection('lang_switch')
        @yield('lang_switch')
      @endif
    </div>
  </header>

  {{-- Strip key visual resmi, sama dengan hero halaman depan --}}
  <div class="bg-brand-blue bg-cover bg-center text-white" style="background-image: url('{{ \App\Models\AppSetting::imageUrl('banner') }}')">
    <div class="{{ ($wide ?? false) ? 'max-w-6xl' : 'max-w-3xl' }} mx-auto flex items-center gap-4 px-4 sm:px-6 py-5">
      <img src="{{ \App\Models\AppSetting::imageUrl('logo_white') }}" width="409" height="480" alt="" class="h-14 sm:h-16 w-auto shrink-0">
      <span class="w-px self-stretch bg-white/70" aria-hidden="true"></span>
      <div class="min-w-0">
        <p class="font-display text-lg sm:text-2xl font-extrabold leading-tight">INDONESIA SEZ OUTLOOK 2027</p>
        <p class="mt-1.5 text-xs sm:text-sm text-blue-100">Jakarta · {{ config('forum.event.date')[($lang ?? 'id') === 'en' ? 1 : 0] }}</p>
      </div>
    </div>
  </div>

  <main id="main" class="flex-1">
    @yield('content')
  </main>

  <footer class="border-t border-slate-200 bg-white py-6 text-center text-xs text-slate-500">
    {{ config('forum.event.organizer')[($lang ?? 'id') === 'en' ? 1 : 0] }} · {{ config('forum.event.contact_email') }}
  </footer>
</body>
</html>
