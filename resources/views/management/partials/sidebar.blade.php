@php
    $user = auth()->user();
    $items = [
        ['name' => 'Dashboard', 'en' => 'Dashboard', 'route' => 'management.dashboard', 'icon' => '<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z"/>'],
        ['name' => 'Pesanan', 'en' => 'Orders', 'route' => 'management.orders.index', 'icon' => '<path d="M6 3h12l2 4H4l2-4ZM4 7v13h16V7M9 11h6"/>'],
        ['name' => 'Pembayaran', 'en' => 'Payments', 'route' => 'management.payments.index', 'icon' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h4"/>'],
        ['name' => 'Validasi tiket', 'en' => 'Validate tickets', 'route' => 'management.tickets.validation', 'icon' => '<path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h2v2h-2zM18 14h2v6h-2z"/>'],
        ['name' => 'Permintaan sekolah', 'en' => 'School requests', 'route' => 'management.school-requests.index', 'icon' => '<path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/>'],
    ];
    if ($user?->role === 'admin') {
        $items = array_merge($items, [
            ['name' => 'Akun petugas', 'en' => 'Staff accounts', 'route' => 'management.staff.index', 'icon' => '<circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1M16 5a3 3 0 0 1 0 6M18 14a5 5 0 0 1 3 5v1"/>'],
            ['name' => 'Tiket', 'en' => 'Tickets', 'route' => 'management.tickets.index', 'icon' => '<path d="M4 5h16v4a3 3 0 0 0 0 6v4H4v-4a3 3 0 0 0 0-6z"/>'],
            ['name' => 'Paket', 'en' => 'Packages', 'route' => 'management.packages.index', 'icon' => '<path d="m12 3 9 5-9 5-9-5 9-5ZM3 12l9 5 9-5M3 16l9 5 9-5"/>'],
            ['name' => 'Kuota tanggal', 'en' => 'Daily quotas', 'route' => 'management.quotas.index', 'icon' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>'],
            ['name' => 'Hari libur', 'en' => 'Holidays', 'route' => 'management.holidays.index', 'icon' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4"/>'],
            ['name' => 'Laporan', 'en' => 'Reports', 'route' => 'management.reports.index', 'icon' => '<path d="M4 19V5M4 19h17M8 15l4-4 3 2 5-6"/>'],
            ['name' => 'Konten situs', 'en' => 'Site content', 'route' => 'management.content.index', 'icon' => '<path d="M4 4h16v16H4zM8 8h8M8 12h8M8 16h5"/>'],
        ]);
    }
@endphp
<style>
    body > header:not(.management-sidebar) { display: none !important; }
    @media (min-width: 1024px) {
        body > main { margin-left: 16rem !important; }
        body { padding-left: 0 !important; }
    }
</style>
<aside class="management-sidebar sticky top-0 z-40 border-b border-[var(--park-border,#dde4da)] bg-white lg:fixed lg:inset-y-0 lg:left-0 lg:flex lg:w-64 lg:flex-col lg:border-b-0 lg:border-r">
    <div class="flex items-center justify-between gap-3 px-4 py-3 lg:px-5 lg:py-6">
        <a href="{{ route('management.dashboard') }}" class="flex items-center gap-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#356b45]"><img src="{{ asset('assets/brand/logo/logo.svg') }}" alt="The Nice Park Rumpin" class="h-10 w-10 object-contain"><span class="text-sm font-semibold leading-tight">The Nice Park<br>Rumpin</span></a>
        <button type="button" id="language-toggle" aria-label="Ganti bahasa ke English" aria-pressed="false" class="language-toggle rounded border px-2 py-1 text-sm font-semibold" data-id="ID" data-en="EN">ID</button>
    </div>
    <nav class="flex gap-1 overflow-x-auto px-3 pb-3 lg:flex-1 lg:flex-col lg:overflow-y-auto" aria-label="Navigasi pengelola" data-aria-id="Navigasi pengelola" data-aria-en="Management navigation">
        @foreach ($items as $item)
            @php
                $active = request()->routeIs($item['route']);
            @endphp
            <a href="{{ route($item['route']) }}" @if ($active) aria-current="page" @endif class="flex shrink-0 items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#356b45] lg:w-full {{ $active ? 'bg-[#eaf2e8] text-[#285539]' : 'text-slate-700 hover:bg-slate-50' }}">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 shrink-0">{!! $item['icon'] !!}</svg>
                <span data-id="{{ $item['name'] }}" data-en="{{ $item['en'] }}">{{ $item['name'] }}</span>
            </a>
        @endforeach
        <form method="POST" action="{{ route('logout') }}" class="shrink-0 lg:mt-auto">@csrf<button type="submit" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-red-50 hover:text-red-700 focus:outline-none focus:ring-2 focus:ring-red-600 lg:w-full" data-id="Keluar" data-en="Log out"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><path d="m10 17 5-5-5-5M15 12H3m9-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg><span>Keluar</span></button></form>
    </nav>
    <div class="hidden border-t p-4 lg:block"><p class="truncate text-xs text-slate-600">{{ $user->name }} · <span class="font-semibold">{{ ucfirst($user->role) }}</span></p></div>
</aside>
