<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS Login – Indonesia SEZ Outlook 2026</title>
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        denas: {
                            maroon: '#820000',
                            'maroon-dark': '#5a0000',
                            yellow: '#FFD900',
                        }
                    }
                }
            }
        }
    </script>
    <style>body { font-family: 'Montserrat', sans-serif; }</style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-slate-800 rounded-3xl p-8 border border-slate-700 shadow-2xl">
        <div class="text-center mb-8">
            <a href="/" class="inline-block mb-4">
                <img class="h-12 w-auto mx-auto object-contain" src="/logo-denas-white.png" alt="Dewan Nasional KEK" onerror="this.src='/logo-denas.png'">
            </a>
            <h1 class="text-xl font-extrabold text-white">CMS Panel Meja Panitia</h1>
            <p class="text-xs text-slate-400 mt-1 uppercase tracking-wider">Indonesia SEZ Outlook 2026</p>
        </div>

        @if(session('error'))
            <div class="p-3 mb-4 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-300 text-xs font-semibold text-center">
                {{ session('error') }}
            </div>
        @endif

        @if(session('info'))
            <div class="p-3 mb-4 rounded-xl bg-blue-500/10 border border-blue-500/20 text-blue-300 text-xs font-semibold text-center">
                {{ session('info') }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Kata Sandi Administrator</label>
                <input type="password" name="password" required autofocus placeholder="Masukkan kata sandi panitia (default: admin123)"
                    class="w-full px-4 py-3 rounded-xl bg-slate-900 border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-denas-yellow text-sm">
                <p class="text-[11px] text-slate-500 mt-2">Password default: <code class="bg-slate-900 px-1.5 py-0.5 rounded text-amber-400 font-mono">admin123</code></p>
            </div>

            <button type="submit" class="w-full py-3.5 px-4 rounded-full bg-denas-maroon hover:bg-denas-maroon-dark text-denas-yellow font-bold text-xs uppercase tracking-wider shadow-lg transition-all cursor-pointer">
                Masuk ke Dashboard CMS
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-slate-700/60 text-center">
            <a href="{{ route('landing') }}" class="text-xs text-slate-400 hover:text-white transition-colors flex items-center justify-center gap-1">
                &larr; <span>Kembali ke Halaman Acara</span>
            </a>
        </div>
    </div>
</body>
</html>
