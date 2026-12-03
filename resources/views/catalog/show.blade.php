@php($copy = $product->localizedCopy())
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title data-id="{{ $copy['name_id'] }} - The Nice Park Rumpin" data-en="{{ $copy['name_en'] }} - The Nice Park Rumpin">{{ $copy['name_id'] }} - The Nice Park Rumpin</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        :root { --park-green:#356B45; --park-leaf:#78A66A; --park-paper:#F7F5ED; --park-border:#DDE4DA; --park-ink:#1F2A1F; }
        body { background: var(--park-paper); color: var(--park-ink); font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="antialiased">

    @php($transparentHero = false)
    @include('partials.public-navigation')

    <main class="mx-auto max-w-4xl px-5 py-12 sm:px-8 sm:py-16">
        <a href="{{ route('catalog.index') }}" class="font-medium text-[var(--park-green)] underline underline-offset-4 hover:opacity-80" data-id="← Kembali ke katalog" data-en="← Back to catalog">← Kembali ke katalog</a>

        <article class="mt-8 rounded-2xl border border-[var(--park-border)] bg-white p-6 shadow-sm sm:p-10">
            <p class="text-sm font-semibold uppercase tracking-[.15em] text-[var(--park-green)]"
               data-id="{{ $product->category === 'tiket_umum' ? 'Tiket umum' : ($product->category === 'paket_rombongan' ? 'Paket rombongan' : 'Paket sekolah') }}"
               data-en="{{ $product->category === 'tiket_umum' ? 'General admission' : ($product->category === 'paket_rombongan' ? 'Group package' : 'School package') }}">{{ $product->category === 'tiket_umum' ? 'Tiket umum' : ($product->category === 'paket_rombongan' ? 'Paket rombongan' : 'Paket sekolah') }}</p>
            <h1 class="mt-3 text-4xl font-semibold tracking-tight" data-id="{{ $copy['name_id'] }}" data-en="{{ $copy['name_en'] }}">{{ $copy['name_id'] }}</h1>
            <p class="mt-5 text-lg leading-8 text-slate-700" data-id="{{ $copy['description_id'] }}" data-en="{{ $copy['description_en'] }}">{{ $copy['description_id'] }}</p>

            <section class="mt-8 border-t border-slate-100 pt-7">
                <h2 class="text-xl font-semibold" data-id="Harga per peserta" data-en="Price per participant">Harga per peserta</h2>
                <dl class="mt-4 space-y-4">
                    <div class="flex justify-between gap-4"><dt data-id="Hari biasa" data-en="Weekday">Hari biasa</dt><dd class="font-semibold">Rp{{ number_format((float) $product->price_weekday, 0, ',', '.') }}</dd></div>
                    <div class="flex justify-between gap-4"><dt data-id="Akhir pekan / libur nasional" data-en="Weekend / national holiday">Akhir pekan / libur nasional</dt><dd class="font-semibold">Rp{{ number_format((float) $product->price_holiday, 0, ',', '.') }}</dd></div>
                    @if ($product->min_quantity)
                        <div class="flex justify-between gap-4"><dt data-id="Minimum peserta" data-en="Minimum participants">Minimum peserta</dt><dd class="font-semibold">{{ $product->min_quantity }} <span data-id="orang" data-en="people">orang</span></dd></div>
                    @endif
                </dl>
                <p class="mt-4 text-sm leading-6 text-slate-600" data-id="Harga mengikuti tanggal kunjungan. Semua kategori mengikuti kebijakan akses fasilitas tiket masuk umum." data-en="Price follows the visit date. All categories follow the general admission facility access policy.">Harga mengikuti tanggal kunjungan. Semua kategori mengikuti kebijakan akses fasilitas tiket masuk umum.</p>
            </section>

            @if ($copy['terms_id'])
                <section class="mt-8 border-t border-slate-100 pt-7">
                    <h2 class="text-xl font-semibold" data-id="Syarat dan ketentuan" data-en="Terms and conditions">Syarat dan ketentuan</h2>
                    <p class="mt-3 whitespace-pre-line leading-7 text-slate-700" data-id="{{ $copy['terms_id'] }}" data-en="{{ $copy['terms_en'] }}">{{ $copy['terms_id'] }}</p>
                </section>
            @endif

            <div class="mt-8 flex flex-wrap gap-3 border-t border-slate-100 pt-7">
                @if (in_array($product->category, ['tiket_umum', 'paket_rombongan'], true))
                    <a href="{{ route('calendar.index', ['product_id' => $product->id]) }}"
                       class="inline-flex rounded-lg bg-[var(--park-green)] px-5 py-3 font-semibold text-white transition-colors hover:bg-[#285539] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)] focus:ring-offset-2"
                       data-id="Pilih tanggal kunjungan" data-en="Choose a visit date">Pilih tanggal kunjungan</a>
                @elseif ($product->category === 'paket_sekolah')
                    @auth
                        <a href="{{ route('school-requests.create', ['product_id' => $product->id]) }}"
                           class="inline-flex rounded-lg bg-[var(--park-green)] px-5 py-3 font-semibold text-white transition-colors hover:bg-[#285539] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)] focus:ring-offset-2"
                           data-id="Ajukan paket sekolah" data-en="Request school package">Ajukan paket sekolah</a>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex rounded-lg bg-[var(--park-green)] px-5 py-3 font-semibold text-white transition-colors hover:bg-[#285539] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)] focus:ring-offset-2"
                           data-id="Masuk untuk mengajukan" data-en="Sign in to request">Masuk untuk mengajukan</a>
                    @endauth
                @endif
                <a href="{{ route('catalog.index') }}"
                   class="inline-flex rounded-lg border border-[var(--park-border)] px-5 py-3 font-semibold text-slate-700 transition-colors hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2"
                   data-id="Lihat pilihan lain" data-en="Browse other options">Lihat pilihan lain</a>
            </div>
        </article>
    </main>

    <footer class="mt-12 bg-[#203d2b] px-5 py-7 text-sm text-white sm:px-8">
        <div class="mx-auto flex max-w-7xl justify-between gap-4">
            <span>The Nice Park Rumpin</span>
            <a href="{{ route('home') }}" class="underline underline-offset-4 hover:text-white/80" data-id="Kembali ke beranda" data-en="Back to home">Kembali ke beranda</a>
        </div>
    </footer>

    @include('partials.lang-toggle-script')
</body>
</html>
