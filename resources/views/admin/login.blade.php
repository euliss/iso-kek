<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#16256F">
    <title>CMS Login – Indonesia SEZ Business Forum 2026</title>
    <link rel="icon" type="image/x-icon" href="/favicon.ico?v=isbf2026">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 bg-[#16256F] bg-[url('/img/kv-bg-2027.jpg')] bg-cover bg-center text-slate-800">
    <main class="w-full max-w-md">
        <div class="flex items-center justify-center gap-5 mb-8 text-white">
            <img class="h-24 w-auto" src="/img/logo-isbf-2026-white.png" width="398" height="480" alt="Indonesia SEZ Business Forum 2026">
            <span class="w-px self-stretch bg-white/70" aria-hidden="true"></span>
            <div>
                <p class="text-xl font-extrabold leading-tight">INDONESIA SEZ<br>BUSINESS FORUM</p>
                <p class="mt-2 text-sm text-blue-100">CMS Panitia · Jakarta, 8 Desember 2026</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-8 shadow-2xl shadow-black/30">
            <h1 class="text-lg font-extrabold text-[#0E1A52]">Masuk ke CMS</h1>
            <p class="text-xs text-slate-500 mt-1 mb-6">Khusus operator panitia Indonesia SEZ Business Forum 2026.</p>

            @if(session('error'))
                <div role="alert" class="p-3 mb-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('info'))
                <div role="status" class="p-3 mb-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-xs font-semibold">
                    {{ session('info') }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="password" class="block text-xs font-bold text-slate-600 mb-2">Kata sandi administrator</label>
                    <input type="password" id="password" name="password" required autofocus autocomplete="current-password"
                        class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-300 text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#16256F] focus:border-[#16256F] text-sm">
                </div>

                <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-[#16256F] hover:bg-[#0E1A52] active:scale-[0.98] text-white font-bold text-sm shadow-lg transition cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#16256F]">
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-200 text-center">
                <a href="{{ route('landing') }}" class="text-xs font-semibold text-slate-500 hover:text-[#16256F] transition-colors">
                    &larr; Kembali ke halaman acara
                </a>
            </div>
        </div>
    </main>
</body>
</html>
