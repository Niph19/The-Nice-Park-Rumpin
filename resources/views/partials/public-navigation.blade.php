{{--
    Public navigation — shared across landing, catalog, guide, and calendar pages.
    Usage: @include('partials.public-navigation')
    Accepts optional $transparentHero = true to start transparent (landing page hero).
--}}
@php
    $transparentHero = $transparentHero ?? false;
@endphp
<style>
    #pub-nav {
        position: {{ $transparentHero ? 'absolute' : 'sticky' }};
        inset-inline: 0;
        top: 0;
        z-index: 50;
        @if ($transparentHero)
        border-bottom: 1px solid rgba(255,255,255,0.18);
        color: #fff;
        transition: background-color .25s ease, box-shadow .25s ease, color .25s ease;
        @else
        border-bottom: 1px solid var(--park-border, #DDE4DA);
        background: #fff;
        color: var(--park-ink, #1F2A1F);
        @endif
    }
    @if ($transparentHero)
    #pub-nav.pub-nav-scrolled {
        position: fixed;
        background: rgba(255,255,255,0.93);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border-bottom: 1px solid var(--park-border, #DDE4DA);
        box-shadow: 0 1px 0 0 var(--park-border, #DDE4DA), 0 4px 24px -4px rgba(53,107,69,.08);
        color: var(--park-ink, #1F2A1F);
    }
    #pub-nav.pub-nav-scrolled .pub-nav-link { color: var(--park-ink, #1F2A1F); }
    #pub-nav.pub-nav-scrolled .pub-nav-link:hover { color: var(--park-green, #356B45); }
    #pub-nav.pub-nav-scrolled .pub-nav-btn-outline {
        border-color: var(--park-green, #356B45);
        color: var(--park-green, #356B45);
    }
    #pub-nav.pub-nav-scrolled .pub-nav-btn-outline:hover {
        background: var(--park-green, #356B45);
        color: #fff;
    }
    #pub-nav.pub-nav-scrolled .pub-nav-btn-solid {
        background: var(--park-green, #356B45);
        color: #fff;
    }
    #pub-nav.pub-nav-scrolled .pub-nav-lang { color: var(--park-ink, #1F2A1F); border-color: var(--park-border, #DDE4DA); }
    @endif
    .pub-nav-link {
        font-size: .875rem;
        font-weight: 500;
        transition: color .15s ease, opacity .15s ease;
    }
    @if (!$transparentHero)
    .pub-nav-link { color: var(--park-ink, #1F2A1F); }
    .pub-nav-link:hover { color: var(--park-green, #356B45); }
    .pub-nav-link.pub-nav-active {
        color: var(--park-green, #356B45);
        font-weight: 600;
        text-decoration: underline;
        text-underline-offset: 4px;
    }
    @else
    .pub-nav-link { color: rgba(255,255,255,.92); }
    .pub-nav-link:hover { color: #fff; }
    .pub-nav-link.pub-nav-active { color: #fff; font-weight: 600; text-decoration: underline; text-underline-offset: 4px; }
    @endif
    .pub-nav-btn-outline {
        display: inline-flex;
        align-items: center;
        border-radius: 9999px;
        border: 1px solid rgba(255,255,255,.65);
        padding: .4rem 1rem;
        font-size: .875rem;
        font-weight: 600;
        transition: background-color .18s ease, color .18s ease, border-color .18s ease;
        @if (!$transparentHero)
        border-color: var(--park-green, #356B45);
        color: var(--park-green, #356B45);
        @endif
    }
    .pub-nav-btn-outline:hover {
        @if ($transparentHero)
        background: rgba(255,255,255,.15);
        @else
        background: var(--park-green, #356B45);
        color: #fff;
        @endif
    }
    .pub-nav-btn-solid {
        display: inline-flex;
        align-items: center;
        border-radius: 9999px;
        padding: .4rem 1.1rem;
        font-size: .875rem;
        font-weight: 600;
        transition: background-color .18s ease;
        @if ($transparentHero)
        background: #fff;
        color: var(--park-green, #356B45);
        @else
        background: var(--park-green, #356B45);
        color: #fff;
        @endif
    }
    .pub-nav-btn-solid:hover {
        @if ($transparentHero)
        background: #e8f4e8;
        @else
        background: #285338;
        @endif
    }
    .pub-nav-lang {
        font-size: .8125rem;
        font-weight: 700;
        padding: .35rem .6rem;
        border-radius: .4rem;
        border: 1px solid rgba(255,255,255,.45);
        text-decoration: underline;
        text-underline-offset: 3px;
        transition: border-color .15s ease, color .15s ease;
        @if (!$transparentHero)
        border-color: var(--park-border, #DDE4DA);
        color: var(--park-ink, #1F2A1F);
        @endif
    }
    .pub-nav-account summary::-webkit-details-marker { display: none; }
    .pub-nav-mobile-btn { display: none; }
    @media (max-width: 767px) {
        .pub-nav-desktop-links { display: none; }
        .pub-nav-mobile-btn { display: inline-flex; }
    }
</style>

<header id="pub-nav">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8" aria-label="Navigasi utama" data-aria-id="Navigasi utama" data-aria-en="Main navigation">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-current rounded-lg" aria-label="The Nice Park Rumpin, beranda">
            <img src="{{ asset('assets/brand/logo/logo.svg') }}" alt="" class="h-10 w-10 rounded-full {{ $transparentHero ? 'bg-white' : 'bg-park-paper' }} object-contain p-1">
            <span class="text-sm font-semibold leading-tight">The Nice Park<br>Rumpin</span>
        </a>

        {{-- Desktop links --}}
        <div class="pub-nav-desktop-links hidden items-center gap-1 sm:flex">
            <a href="{{ route('catalog.index') }}"
               class="pub-nav-link rounded-lg px-3 py-2 {{ request()->routeIs('catalog.*') ? 'pub-nav-active' : '' }}"
               data-id="Tiket &amp; paket" data-en="Tickets &amp; packages">Tiket &amp; paket</a>
            <a href="{{ route('calendar.index') }}"
               class="pub-nav-link rounded-lg px-3 py-2 {{ request()->routeIs('calendar.*') ? 'pub-nav-active' : '' }}"
               data-id="Kalender" data-en="Calendar">Kalender</a>
            <a href="{{ route('guide') }}"
               class="pub-nav-link rounded-lg px-3 py-2 {{ request()->routeIs('guide') ? 'pub-nav-active' : '' }}"
               data-id="Panduan" data-en="Guide">Panduan</a>
        </div>

        {{-- Right side controls --}}
        <div class="flex shrink-0 items-center gap-2 sm:gap-3">
            <button type="button" id="pub-lang-toggle" aria-label="Ganti bahasa ke English" aria-pressed="false"
                    class="pub-nav-lang focus:outline-none focus-visible:ring-2 focus-visible:ring-current"
                    data-id="ID" data-en="EN">ID</button>

            @auth
                @if (auth()->user()->role === 'pengunjung')
                    {{-- Pengunjung account dropdown --}}
                    <details class="pub-nav-account relative">
                        <summary class="inline-flex cursor-pointer items-center gap-1.5 rounded-full {{ $transparentHero ? 'border border-white/60' : 'border border-park-border' }} px-3 py-1.5 text-sm font-semibold transition-colors hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-current"
                                 aria-label="Akun {{ auth()->user()->name }}">
                            <span class="hidden max-w-28 truncate sm:inline">{{ auth()->user()->name }}</span>
                            <span class="sm:hidden" data-id="Akun" data-en="Account">Akun</span>
                            <svg aria-hidden="true" class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"><path d="m5 7.5 5 5 5-5"/></svg>
                        </summary>
                        <div class="absolute right-0 z-50 mt-2 w-52 rounded-xl border border-park-border bg-white p-2 shadow-xl text-park-ink">
                            <p class="truncate px-3 py-1.5 text-xs text-slate-500">{{ auth()->user()->email }}</p>
                            <a href="{{ route('orders.index') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-park-paper" data-id="Riwayat pesanan" data-en="Order history">Riwayat pesanan</a>
                            <a href="{{ route('school-requests.index') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-park-paper" data-id="Permintaan sekolah" data-en="School requests">Permintaan sekolah</a>
                            <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-park-paper" data-id="Profil saya" data-en="My profile">Profil saya</a>
                            <div class="my-1 border-t border-park-border"></div>
                            <form method="POST" action="{{ route('logout') }}">@csrf
                                <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sm text-red-700 hover:bg-red-50" data-id="Keluar" data-en="Log out">Keluar</button>
                            </form>
                        </div>
                    </details>
                @else
                    {{-- Petugas / admin --}}
                    <a href="{{ route('management.dashboard') }}"
                       class="pub-nav-btn-solid"
                       data-id="Dashboard" data-en="Dashboard">Dashboard</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="pub-nav-btn-outline" data-id="Masuk" data-en="Sign in">Masuk</a>
                <a href="{{ route('register') }}" class="pub-nav-btn-solid hidden sm:inline-flex" data-id="Daftar" data-en="Register">Daftar</a>
            @endauth

            {{-- Mobile hamburger --}}
            <details class="pub-nav-account relative sm:hidden">
                <summary class="pub-nav-mobile-btn cursor-pointer items-center rounded-lg border border-current/40 p-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-current">
                    <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <span class="sr-only" data-id="Buka menu" data-en="Open menu">Buka menu</span>
                </summary>
                <div class="absolute right-0 z-50 mt-2 w-64 rounded-xl border border-park-border bg-white p-2 shadow-xl text-park-ink">
                    <a href="{{ route('catalog.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium hover:bg-park-paper" data-id="Tiket &amp; paket" data-en="Tickets &amp; packages">Tiket &amp; paket</a>
                    <a href="{{ route('calendar.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium hover:bg-park-paper" data-id="Kalender" data-en="Calendar">Kalender</a>
                    <a href="{{ route('guide') }}" class="block rounded-lg px-3 py-2 text-sm font-medium hover:bg-park-paper" data-id="Panduan" data-en="Guide">Panduan</a>
                    <div class="my-1 border-t border-park-border"></div>
                    @auth
                        @if (auth()->user()->role === 'pengunjung')
                            <a href="{{ route('orders.index') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-park-paper" data-id="Riwayat pesanan" data-en="Order history">Riwayat pesanan</a>
                            <a href="{{ route('school-requests.index') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-park-paper" data-id="Permintaan sekolah" data-en="School requests">Permintaan sekolah</a>
                            <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-park-paper" data-id="Profil" data-en="Profile">Profil</a>
                            <form method="POST" action="{{ route('logout') }}">@csrf
                                <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sm text-red-700 hover:bg-red-50" data-id="Keluar" data-en="Log out">Keluar</button>
                            </form>
                        @else
                            <a href="{{ route('management.dashboard') }}" class="block rounded-lg px-3 py-2 text-sm font-semibold text-park-green-dark hover:bg-park-paper" data-id="Dashboard" data-en="Dashboard">Dashboard</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="block rounded-lg px-3 py-2 text-sm font-medium hover:bg-park-paper" data-id="Masuk" data-en="Sign in">Masuk</a>
                        <a href="{{ route('register') }}" class="block rounded-lg px-3 py-2 text-sm font-medium hover:bg-park-paper" data-id="Daftar" data-en="Register">Daftar</a>
                    @endauth
                </div>
            </details>
        </div>
    </nav>
</header>

@if ($transparentHero)
<script>
(function () {
    var nav = document.getElementById('pub-nav');
    function tick() { nav.classList.toggle('pub-nav-scrolled', window.scrollY > 55); }
    window.addEventListener('scroll', tick, { passive: true });
    tick();
})();
</script>
@endif
