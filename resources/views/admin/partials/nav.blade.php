@php
    /**
     * Menu CMS: sidebar di layar lebar, deretan tab yang bisa digeser di layar kecil.
     *
     * @var array<string, array<int, array{0: string, 1: string, 2: string, 3: string}>> $menuGroups
     */
    $menuGroups = [
        'Ringkasan' => [
            ['admin.overview', 'admin.overview', 'Dashboard', 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z'],
        ],
        'Peserta' => [
            ['admin.dashboard', 'admin.dashboard', 'Pendaftar Publik', 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z'],
            ['admin.invitations.index', 'admin.invitations.*', 'Tamu Undangan', 'M21.75 9v.906a2.25 2.25 0 0 1-1.183 1.981l-6.478 3.488M2.25 9v.906a2.25 2.25 0 0 0 1.183 1.981l6.478 3.488m8.839 2.51-4.66-2.51m0 0-1.023-.55a2.25 2.25 0 0 0-2.134 0l-1.022.55m0 0-4.661 2.51m16.5 1.615a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V8.844a2.25 2.25 0 0 1 1.183-1.981l7.5-4.039a2.25 2.25 0 0 1 2.134 0l7.5 4.039a2.25 2.25 0 0 1 1.183 1.98V19.5Z'],
        ],
        'Hari H' => [
            ['admin.checkin.index', 'admin.checkin.*', 'Check-in', 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
            ['admin.onsite.create', 'admin.onsite.*', 'Daftar di Tempat', 'M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z'],
            ['admin.operators.index', 'admin.operators.*', 'Akun Operator', 'M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z'],
        ],
        'Komunikasi & situs' => [
            ['admin.blasts.index', 'admin.blasts.*', 'Blasting & Log', 'M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5'],
            ['admin.landing.edit', 'admin.landing.*', 'Tampilan Depan', 'M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25'],
        ],
    ];

    // Akun operator hari H hanya melihat menu yang boleh dibukanya (Check-in & Daftar di Tempat)
    if (\App\Http\Middleware\RestrictOperator::isOperator()) {
        $menuGroups = ['Hari H' => array_values(array_filter(
            $menuGroups['Hari H'],
            fn (array $item): bool => in_array($item[0], \App\Http\Middleware\RestrictOperator::ALLOWED_ROUTES, true),
        ))];
    }
@endphp
<nav aria-label="Menu CMS" class="bg-white border-b border-slate-200 lg:border-b-0 lg:border-r lg:w-60 lg:shrink-0 lg:sticky lg:top-16 lg:h-[calc(100vh-4rem)] lg:overflow-y-auto">
    <div class="flex gap-1 overflow-x-auto px-4 sm:px-6 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:px-3 lg:py-4">
        @foreach($menuGroups as $groupLabel => $items)
            <p class="hidden lg:block px-3 pb-1 text-xs font-semibold text-slate-400 {{ $loop->first ? '' : 'pt-5' }}">{{ $groupLabel }}</p>
            @foreach($items as [$routeName, $pattern, $label, $iconPath])
                @php($isActive = request()->routeIs($pattern))
                <a href="{{ route($routeName) }}" @if($isActive) aria-current="page" @endif
                   class="flex items-center gap-2.5 whitespace-nowrap px-3 py-3 text-xs font-bold border-b-2 lg:border-b-0 lg:rounded-lg lg:py-2.5 lg:text-sm lg:font-semibold transition-colors {{ $isActive ? 'border-[#16256F] text-[#16256F] lg:bg-[#EEF2FB]' : 'border-transparent text-slate-500 hover:text-slate-800 lg:hover:bg-slate-50' }}">
                    <svg class="hidden lg:block w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPath }}"/></svg>
                    <span>{{ $label }}</span>
                </a>
            @endforeach
        @endforeach
        <a href="{{ route('landing') }}" target="_blank" rel="noopener" class="hidden lg:flex items-center gap-2.5 mt-6 px-3 py-2.5 rounded-lg text-sm font-semibold text-slate-500 hover:text-slate-800 hover:bg-slate-50 border-t border-slate-100 pt-4">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
            <span>Lihat halaman publik <span class="sr-only">(tab baru)</span></span>
        </a>
    </div>
</nav>
