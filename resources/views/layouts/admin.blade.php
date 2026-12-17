<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>@yield('title') – CMS Indonesia SEZ Outlook 2027</title>
    <link rel="icon" href="{{ \App\Models\AppSetting::imageUrl('favicon') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important; } }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen [&_a:focus-visible]:outline [&_a:focus-visible]:outline-2 [&_a:focus-visible]:outline-offset-2 [&_a:focus-visible]:outline-blue-700 [&_button:focus-visible]:outline [&_button:focus-visible]:outline-2 [&_button:focus-visible]:outline-offset-2 [&_button:focus-visible]:outline-blue-700">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-bold">Langsung ke konten</a>
    <header class="bg-[#16256F] bg-cover bg-center text-white sticky top-0 z-30 shadow-md" style="background-image: url('{{ \App\Models\AppSetting::imageUrl('banner') }}')">
        <div class="px-4 sm:px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img class="h-8 w-auto object-contain brightness-0 invert" src="/img/logo-denas-01-sm.png" width="334" height="96" alt="Dewan Nasional KEK">
                <span class="h-7 w-px bg-white/60" aria-hidden="true"></span>
                <img class="h-9 w-auto object-contain" src="{{ \App\Models\AppSetting::imageUrl('logo_white') }}" width="409" height="480" alt="Indonesia SEZ Outlook 2027">
                <span class="font-extrabold text-xs sm:text-sm tracking-tight uppercase">Indonesia SEZ Outlook 2027 – CMS Panitia</span>
                @if(\App\Http\Middleware\RestrictOperator::isOperator())
                    <span class="rounded-full bg-amber-400 px-2.5 py-0.5 text-[11px] font-extrabold text-slate-900">Operator: {{ session('operator_name') }}</span>
                @endif
            </div>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-full bg-black/20 hover:bg-black/40 text-xs font-bold transition-colors">Keluar</button>
            </form>
        </div>
    </header>
    <div class="lg:flex">
    @include('admin.partials.nav')

    <main id="main" class="flex-1 min-w-0 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        @if(session('success'))
            <div role="status" class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-xs font-semibold">{{ session('success') }}</div>
        @endif
        @if(session('warning'))
            <div role="status" class="rounded-xl bg-amber-50 border border-amber-300 text-amber-900 px-4 py-3 text-xs font-semibold">{{ session('warning') }}</div>
        @endif
        @yield('content')
    </main>
    </div>
    @stack('scripts')
</body>
</html>
