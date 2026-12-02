<style>
    body > header:not(.customer-navigation) { display: none !important; }
</style>
<header class="customer-navigation sticky top-0 z-40 border-b border-[#dde4da] bg-white">
    <nav class="mx-auto flex max-w-7xl items-center gap-4 overflow-x-auto px-4 py-3 sm:px-6 lg:px-8" aria-label="Navigasi pengunjung" data-aria-id="Navigasi pengunjung" data-aria-en="Visitor navigation">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2 font-semibold text-[#285539]"><img src="{{ asset('assets/brand/logo/logo.svg') }}" alt="" class="h-9 w-9 object-contain"><span>The Nice Park</span></a>
        <a href="{{ route('catalog.index') }}" class="shrink-0 rounded px-2 py-2 text-sm font-medium hover:bg-[#eaf2e8]" data-id="Tiket dan paket" data-en="Tickets and packages">Tiket dan paket</a>
        <a href="{{ route('calendar.index') }}" class="shrink-0 rounded px-2 py-2 text-sm font-medium hover:bg-[#eaf2e8]" data-id="Kalender" data-en="Calendar">Kalender</a>
        @if (auth()->user()?->role === 'pengunjung')
            <a href="{{ route('orders.index') }}" class="shrink-0 rounded px-2 py-2 text-sm font-medium hover:bg-[#eaf2e8]" data-id="Riwayat pesanan" data-en="Order history">Riwayat pesanan</a>
            <a href="{{ route('school-requests.index') }}" class="shrink-0 rounded px-2 py-2 text-sm font-medium hover:bg-[#eaf2e8]" data-id="Permintaan sekolah" data-en="School requests">Permintaan sekolah</a>
        @endif
        <a href="{{ route('guide') }}" class="shrink-0 rounded px-2 py-2 text-sm font-medium hover:bg-[#eaf2e8]" data-id="Panduan" data-en="Guide">Panduan</a>
        <div class="ml-auto flex shrink-0 items-center gap-3">
            <button type="button" id="language-toggle" aria-label="Switch to English" aria-pressed="false" class="rounded border px-2 py-1 text-sm font-semibold" data-id="ID" data-en="EN">ID</button>
            @if (auth()->user()?->role === 'pengunjung')
                <details class="relative">
                    <summary class="max-w-36 cursor-pointer truncate rounded-full bg-[#eaf2e8] px-3 py-2 text-sm font-semibold text-[#285539]">{{ auth()->user()->name }}</summary>
                    <div class="absolute right-0 mt-2 w-48 rounded-xl border border-[#dde4da] bg-white p-2 shadow-lg">
                        <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50" data-id="Cek profil" data-en="View profile">Cek profil</a>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sm hover:bg-slate-50" data-id="Keluar" data-en="Log out">Keluar</button></form>
                    </div>
                </details>
            @else
                <a href="{{ route('management.dashboard') }}" class="rounded px-3 py-2 text-sm font-semibold text-[#285539]" data-id="Dashboard" data-en="Dashboard">Dashboard</a>
            @endif
        </div>
    </nav>
</header>
