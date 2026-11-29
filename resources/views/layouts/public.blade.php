<!doctype html>
<html lang="{{ $lang ?? 'id' }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>@yield('title') · Indonesia SEZ Outlook 2026</title>
  <link rel="icon" type="image/x-icon" href="/favicon.ico">
  <meta name="theme-color" content="#FFFFFF">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: { brand: { navy: '#0B1640', deep: '#060D27', blue: '#1A3BC7', light: '#F0F4FD', amber: '#F59E0B' } },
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
    <div class="max-w-3xl mx-auto flex h-16 items-center justify-between px-4 sm:px-6">
      <a href="{{ route('landing') }}" class="flex items-center gap-3">
        <img src="{{ asset('img/logo-denas-01-sm.png') }}" width="334" height="96" alt="Dewan Nasional KEK" class="h-8 w-auto">
        <span class="h-6 w-px bg-slate-300" aria-hidden="true"></span>
        <img src="{{ asset('img/logo-iso-sm.png') }}" width="87" height="96" alt="Indonesia SEZ Outlook 2026" class="h-8 w-auto">
      </a>
      @hasSection('lang_switch')
        @yield('lang_switch')
      @endif
    </div>
  </header>

  <main id="main" class="flex-1">
    @yield('content')
  </main>

  <footer class="border-t border-slate-200 bg-white py-6 text-center text-xs text-slate-500">
    {{ config('forum.event.organizer')[($lang ?? 'id') === 'en' ? 1 : 0] }} · {{ config('forum.event.contact_email') }}
  </footer>
</body>
</html>
