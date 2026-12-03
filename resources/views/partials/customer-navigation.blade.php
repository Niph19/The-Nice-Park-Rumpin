@php
    $navigationItems = [
        ['id' => 'Tiket dan paket', 'en' => 'Tickets and packages', 'route' => 'catalog.index', 'active' => 'catalog.*'],
        ['id' => 'Kalender', 'en' => 'Calendar', 'route' => 'calendar.index', 'active' => 'calendar.*'],
    ];
    if (auth()->user()?->role === 'pengunjung') {
        $navigationItems = array_merge($navigationItems, [
            ['id' => 'Riwayat pesanan', 'en' => 'Order history', 'route' => 'orders.index', 'active' => 'orders.*'],
            ['id' => 'Permintaan sekolah', 'en' => 'School requests', 'route' => 'school-requests.index', 'active' => 'school-requests.*'],
        ]);
    }
    $navigationItems[] = ['id' => 'Panduan', 'en' => 'Guide', 'route' => 'guide', 'active' => 'guide'];
@endphp
<style>
    body > header:not(.customer-navigation) { display: none !important; }
</style>
<header class="customer-navigation sticky top-0 z-40 border-b border-park-border bg-white">
    <nav class="mx-auto max-w-7xl px-4 py-3 sm:px-6 lg:px-8" aria-label="Navigasi pengunjung" data-aria-id="Navigasi pengunjung" data-aria-en="Visitor navigation">
        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2 font-semibold text-park-green-dark">
                <img src="{{ asset('assets/brand/logo/logo.svg') }}" alt="" class="h-9 w-9 object-contain">
                <span>The Nice Park</span>
            </a>
            <div class="hidden flex-1 items-center gap-1 lg:flex">
                @include('partials.customer-navigation-links')
            </div>
            <div class="ml-auto flex shrink-0 items-center gap-2">
                <button type="button" id="language-toggle" aria-label="Ganti bahasa ke English" aria-pressed="false" class="rounded-lg border border-park-border px-2.5 py-2 text-sm font-semibold text-park-green-dark hover:bg-park-paper focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-park-green" data-id="ID" data-en="EN">ID</button>
                @if (auth()->user()?->role === 'pengunjung')
                    <details class="relative">
                        <summary aria-label="Akun {{ auth()->user()->name }}" class="inline-flex max-w-20 cursor-pointer list-none items-center gap-1 truncate rounded-full bg-park-soft px-3 py-2 text-sm font-semibold text-park-green-dark sm:max-w-36 [&::-webkit-details-marker]:hidden">
                            <span class="sm:hidden" data-id="Akun" data-en="Account">Akun</span>
                            <span class="hidden truncate sm:inline">{{ auth()->user()->name }}</span>
                            <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 shrink-0"><path d="m5 7.5 5 5 5-5"/></svg>
                        </summary>
                        <div class="absolute right-0 z-50 mt-2 w-48 rounded-xl border border-park-border bg-white p-2 shadow-lg">
                            <p class="truncate px-3 py-2 text-xs font-semibold text-park-muted sm:hidden">{{ auth()->user()->name }}</p>
                            <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm text-park-ink hover:bg-park-paper" data-id="Cek profil" data-en="View profile">Cek profil</a>
                            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sm text-park-ink hover:bg-park-paper" data-id="Keluar" data-en="Log out">Keluar</button></form>
                        </div>
                    </details>
                @elseif (auth()->check())
                    <a href="{{ route('management.dashboard') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-park-green-dark hover:bg-park-soft" data-id="Dashboard" data-en="Dashboard">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-park-green-dark hover:bg-park-soft" data-id="Masuk" data-en="Log in">Masuk</a>
                @endif
                <details class="relative lg:hidden">
                    <summary class="cursor-pointer list-none rounded-lg border border-park-border px-3 py-2 text-sm font-semibold text-park-green-dark hover:bg-park-paper focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-park-green [&::-webkit-details-marker]:hidden" data-id="Menu" data-en="Menu">Menu</summary>
                    <div class="absolute right-0 z-50 mt-2 w-72 max-w-[calc(100vw-2rem)] rounded-xl border border-park-border bg-white p-2 shadow-lg">
                        @include('partials.customer-navigation-links')
                    </div>
                </details>
            </div>
        </div>
    </nav>
</header>
