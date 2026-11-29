<!doctype html>
<html lang="{{ $lang ?? 'id' }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>@yield('title') · Indonesia SEZ Outlook 2026</title>
  <link rel="icon" type="image/x-icon" href="/favicon.ico">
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
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased min-h-screen flex flex-col">
  <header class="bg-white border-b border-slate-200">
    <div class="max-w-3xl mx-auto flex h-16 items-center justify-between px-4 sm:px-6">
      <a href="{{ route('landing') }}" class="flex items-center gap-3">
        <img src="{{ asset('logo-denas-01.png') }}" alt="Dewan Nasional KEK" class="h-8 w-auto">
        <span class="h-6 w-px bg-slate-300" aria-hidden="true"></span>
        <img src="{{ asset('logo-iso.png') }}" alt="Indonesia SEZ Outlook 2026" class="h-8 w-auto">
      </a>
      @hasSection('lang_switch')
        @yield('lang_switch')
      @endif
    </div>
  </header>

  <main class="flex-1">
    @yield('content')
  </main>

  <footer class="border-t border-slate-200 bg-white py-6 text-center text-xs text-slate-500">
    {{ config('forum.event.organizer')[($lang ?? 'id') === 'en' ? 1 : 0] }} · {{ config('forum.event.contact_email') }}
  </footer>
</body>
</html>
