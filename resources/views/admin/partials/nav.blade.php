<nav class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex gap-1 text-xs font-bold">
        @foreach([['admin.dashboard', 'Pendaftar Publik'], ['admin.invitations.index', 'Undangan Khusus']] as [$routeName, $label])
            <a href="{{ route($routeName) }}"
               class="px-4 py-3 border-b-2 {{ request()->routeIs($routeName) ? 'border-[#820000] text-[#820000]' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
</nav>
