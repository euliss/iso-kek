<nav class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex gap-1 text-xs font-bold overflow-x-auto">
        @foreach([['admin.dashboard', 'admin.dashboard', 'Pendaftar Publik'], ['admin.invitations.index', 'admin.invitations.*', 'Tamu Undangan'], ['admin.checkin.index', 'admin.checkin.*', 'Check-in'], ['admin.onsite.create', 'admin.onsite.*', 'Daftar di Tempat'], ['admin.blasts.index', 'admin.blasts.*', 'Blasting & Log'], ['admin.landing.edit', 'admin.landing.*', 'Tampilan Depan']] as [$routeName, $pattern, $label])
            <a href="{{ route($routeName) }}" @if(request()->routeIs($pattern)) aria-current="page" @endif
               class="px-4 py-3 border-b-2 whitespace-nowrap {{ request()->routeIs($pattern) ? 'border-[#16256F] text-[#16256F]' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
</nav>
