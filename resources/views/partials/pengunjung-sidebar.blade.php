{{--
    Sidebar for authenticated pengunjung pages.
    Usage: @include('partials.pengunjung-sidebar')
    Body must have class="pengunjung-shell".
--}}
@php
    $user = auth()->user();
    $sidebarItems = [
        [
            'id' => 'Riwayat pesanan',
            'en' => 'Order history',
            'route' => 'orders.index',
            'active' => 'orders.*',
            'icon' => '<path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>',
        ],
        [
            'id' => 'Permintaan sekolah',
            'en' => 'School requests',
            'route' => 'school-requests.index',
            'active' => 'school-requests.*',
            'icon' => '<path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/>',
        ],
        [
            'id' => 'Kalender',
            'en' => 'Availability calendar',
            'route' => 'calendar.index',
            'active' => 'calendar.*',
            'icon' => '<rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
        ],
        [
            'id' => 'Profil saya',
            'en' => 'My profile',
            'route' => 'profile.edit',
            'active' => 'profile.*',
            'icon' => '<path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        ],
    ];
@endphp

<style>
    body.pengunjung-shell > header:not(.pengunjung-sidebar-header) { display: none !important; }

    .pengunjung-sidebar-header {
        position: sticky;
        top: 0;
        z-index: 50;
    }

    @media (min-width: 1024px) {
        .pengunjung-sidebar-header {
            position: fixed;
            inset-block: 0;
            left: 0;
            width: 16rem;
            display: flex;
            flex-direction: column;
            border-right: 1px solid var(--park-border, #DDE4DA);
            border-bottom: none;
        }
        .pengunjung-main-content {
            margin-left: 16rem;
        }
    }

    .pengunjung-sidebar-header {
        background: #fff;
        border-bottom: 1px solid var(--park-border, #DDE4DA);
    }

    .pgsb-nav-item {
        display: flex;
        align-items: center;
        gap: .625rem;
        border-radius: .625rem;
        padding: .5rem .75rem;
        font-size: .875rem;
        font-weight: 500;
        color: var(--park-ink, #1F2A1F);
        transition: background-color .15s ease, color .15s ease;
        text-decoration: none;
    }
    .pgsb-nav-item:hover { background: var(--park-paper, #F7F5ED); }
    .pgsb-nav-item[aria-current="page"] {
        background: #eaf2e8;
        color: var(--park-green, #356B45);
        font-weight: 600;
    }
    .pgsb-nav-item svg { flex-shrink: 0; }
    .pgsb-mobile-dropdown summary::-webkit-details-marker { display: none; }
</style>

<aside class="pengunjung-sidebar-header">
    {{-- Top bar (always visible) --}}
    <div class="flex items-center justify-between gap-3 px-4 py-3 lg:px-5 lg:py-5">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-park-green">
            <img src="{{ asset('assets/brand/logo/logo.svg') }}" alt="The Nice Park Rumpin" class="h-9 w-9 object-contain">
            <span class="text-sm font-semibold leading-tight">The Nice Park<br>Rumpin</span>
        </a>
        <div class="flex items-center gap-2">
            <button type="button" id="pgsb-lang-toggle" aria-label="Ganti bahasa ke English" aria-pressed="false"
                    class="rounded-lg border border-park-border px-2.5 py-1.5 text-sm font-semibold text-park-green-dark hover:bg-park-paper focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-park-green"
                    data-id="ID" data-en="EN">ID</button>
            {{-- Mobile hamburger --}}
            <details class="pgsb-mobile-dropdown relative lg:hidden">
                <summary class="cursor-pointer rounded-lg border border-park-border px-3 py-1.5 text-sm font-semibold text-park-ink hover:bg-park-paper focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-park-green">
                    <span data-id="Menu" data-en="Menu">Menu</span>
                </summary>
                <nav class="absolute right-0 top-full z-50 mt-2 flex max-h-[70vh] w-72 max-w-[calc(100vw-2rem)] flex-col gap-1 overflow-y-auto rounded-xl border border-park-border bg-white p-2 shadow-lg"
                     aria-label="Navigasi pengunjung" data-aria-id="Navigasi pengunjung" data-aria-en="Visitor navigation">
                    @foreach ($sidebarItems as $item)
                        @php $active = request()->routeIs($item['active']); @endphp
                        <a href="{{ route($item['route']) }}"
                           @if($active) aria-current="page" @endif
                           class="pgsb-nav-item"
                           data-id="{{ $item['id'] }}" data-en="{{ $item['en'] }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $item['icon'] !!}</svg>
                            <span>{{ $item['id'] }}</span>
                        </a>
                    @endforeach
                    <div class="my-1 border-t border-park-border"></div>
                    <a href="{{ route('catalog.index') }}" class="pgsb-nav-item" data-id="Tiket &amp; paket" data-en="Tickets &amp; packages">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5h16v4a3 3 0 0 0 0 6v4H4v-4a3 3 0 0 0 0-6z"/></svg>
                        <span data-id="Tiket &amp; paket" data-en="Tickets &amp; packages">Tiket &amp; paket</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button type="submit" class="pgsb-nav-item w-full text-red-700 hover:bg-red-50" data-id="Keluar" data-en="Log out">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            <span data-id="Keluar" data-en="Log out">Keluar</span>
                        </button>
                    </form>
                </nav>
            </details>
        </div>
    </div>

    {{-- Desktop sidebar nav --}}
    <nav class="hidden flex-1 flex-col gap-1 overflow-y-auto px-3 pb-3 lg:flex"
         aria-label="Navigasi pengunjung" data-aria-id="Navigasi pengunjung" data-aria-en="Visitor navigation">
        @foreach ($sidebarItems as $item)
            @php $active = request()->routeIs($item['active']); @endphp
            <a href="{{ route($item['route']) }}"
               @if($active) aria-current="page" @endif
               class="pgsb-nav-item"
               data-id="{{ $item['id'] }}" data-en="{{ $item['en'] }}">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $item['icon'] !!}</svg>
                <span>{{ $item['id'] }}</span>
            </a>
        @endforeach

        <div class="my-2 border-t border-park-border"></div>

        <a href="{{ route('catalog.index') }}" class="pgsb-nav-item">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5h16v4a3 3 0 0 0 0 6v4H4v-4a3 3 0 0 0 0-6z"/></svg>
            <span data-id="Tiket &amp; paket" data-en="Tickets &amp; packages">Tiket &amp; paket</span>
        </a>
    </nav>

    {{-- Desktop user footer --}}
    <div class="hidden border-t border-park-border p-4 lg:block">
        <p class="truncate text-xs text-park-muted">{{ $user->name }}</p>
        <p class="truncate text-xs font-semibold text-park-green-dark">Pengunjung</p>
        <form method="POST" action="{{ route('logout') }}" class="mt-2">@csrf
            <button type="submit" class="text-xs text-red-700 underline underline-offset-2 hover:text-red-900" data-id="Keluar" data-en="Log out">Keluar</button>
        </form>
    </div>
</aside>

<script>
(function () {
    var btn = document.getElementById('pgsb-lang-toggle');
    if (!btn) { return; }
    btn.addEventListener('click', function () {
        var isEnglish = document.documentElement.lang !== 'en';
        document.documentElement.lang = isEnglish ? 'en' : 'id';
        btn.textContent = isEnglish ? 'EN' : 'ID';
        btn.setAttribute('aria-label', isEnglish ? 'Switch to Bahasa Indonesia' : 'Ganti bahasa ke English');
        btn.setAttribute('aria-pressed', String(isEnglish));
        document.querySelectorAll('[data-id][data-en]').forEach(function (el) {
            el.textContent = isEnglish ? el.dataset.en : el.dataset.id;
        });
        document.querySelectorAll('[data-aria-id][data-aria-en]').forEach(function (el) {
            el.setAttribute('aria-label', isEnglish ? el.dataset.ariaEn : el.dataset.ariaId);
        });
    });
})();
</script>
