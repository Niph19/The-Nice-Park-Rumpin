<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#356b45">
        <title>@yield('title') - {{ config('app.name') }}</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-park-paper px-4 py-8 sm:grid sm:place-items-center sm:px-6 sm:py-12">
        <main class="mx-auto w-full max-w-5xl overflow-hidden rounded-2xl bg-white shadow-xl shadow-park-green/10 ring-1 ring-park-green/10 sm:grid sm:grid-cols-[0.9fr_1.1fr]">
            <section class="relative hidden min-h-[620px] flex-col justify-between overflow-hidden bg-park-green p-10 text-white sm:flex">
                <div class="absolute inset-0 opacity-15" aria-hidden="true" style="background: radial-gradient(ellipse at 20% 15%, #a5c98a 0, transparent 42%), radial-gradient(ellipse at 90% 90%, #75b9e7 0, transparent 38%)"></div>
                <a href="{{ route('home') }}" class="relative flex items-center gap-3">
                    <img src="{{ asset('assets/brand/logo/logo.png') }}" alt="" class="h-12 w-12 rounded-full bg-white object-contain p-1">
                    <span class="text-sm font-semibold leading-tight">The Nice Park<br>Rumpin</span>
                </a>
                <div class="relative max-w-sm">
                    <p class="text-3xl font-semibold leading-tight">Hari menyenangkan dimulai dari sini.</p>
                    <p class="mt-4 max-w-xs text-sm leading-6 text-white/80">Masuk atau buat akun untuk mengelola kunjungan Anda.</p>
                </div>
                <p class="relative text-xs text-white/70">Taman bermain dan rekreasi keluarga</p>
            </section>
            <section class="px-6 py-8 sm:px-12 sm:py-12 lg:px-16">
                <a href="{{ route('home') }}" class="flex items-center gap-3 sm:hidden">
                    <img src="{{ asset('assets/brand/logo/logo.png') }}" alt="" class="h-10 w-10 rounded-full bg-park-paper object-contain p-1">
                    <span class="text-sm font-semibold leading-tight">The Nice Park<br>Rumpin</span>
                </a>
                <div class="mt-8 sm:mt-0">
                    <h1 class="text-3xl font-semibold tracking-tight text-park-ink">@yield('heading')</h1>
                    @hasSection('description')
                        <p class="mt-3 max-w-prose text-sm leading-6 text-slate-600">@yield('description')</p>
                    @endif
                </div>
                @yield('content')
                <p class="mt-8 border-t border-[var(--park-border)] pt-5 text-xs leading-5 text-slate-500">The Nice Park Rumpin</p>
            </section>
        </main>
    </body>
</html>
