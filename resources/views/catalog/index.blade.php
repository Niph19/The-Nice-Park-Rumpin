<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title data-id="Katalog tiket dan paket - The Nice Park Rumpin" data-en="Ticket and package catalog - The Nice Park Rumpin">Katalog tiket dan paket - The Nice Park Rumpin</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        :root { --park-green:#356B45; --park-leaf:#78A66A; --park-paper:#F7F5ED; --park-border:#DDE4DA; --park-ink:#1F2A1F; }
        body { background: var(--park-paper); color: var(--park-ink); font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif; }
        img { max-width: 100%; }
        .price { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="antialiased">

    @php($transparentHero = false)
    @include('partials.public-navigation')

    <main class="mx-auto max-w-7xl px-5 py-12 sm:px-8 sm:py-16">
        <p class="text-sm font-semibold uppercase tracking-[.18em] text-[var(--park-green)]" data-id="Katalog" data-en="Catalog">Katalog</p>
        <h1 class="mt-3 max-w-3xl text-4xl font-semibold tracking-tight sm:text-5xl" data-id="Pilih tiket atau paket kunjungan." data-en="Choose an admission ticket or package.">Pilih tiket atau paket kunjungan.</h1>
        <p class="mt-4 max-w-2xl leading-7 text-slate-600" data-id="Harga ditampilkan per peserta. Tarif yang berlaku mengikuti hari kunjungan: hari biasa atau akhir pekan/libur nasional." data-en="Prices are per participant. The applicable rate is based on the visit date: weekday or weekend/national holiday.">Harga ditampilkan per peserta. Tarif yang berlaku mengikuti hari kunjungan: hari biasa atau akhir pekan/libur nasional.</p>

        @if ($products->isEmpty())
            <p role="status" class="mt-10 rounded-xl border border-[var(--park-border)] bg-white p-6 text-slate-700" data-id="Belum ada tiket atau paket aktif untuk ditampilkan." data-en="There are no active tickets or packages to show yet.">Belum ada tiket atau paket aktif untuk ditampilkan.</p>
        @else
            <div class="mt-10 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($products as $product)
                    @php($copy = $product->localizedCopy())
                    <article class="flex flex-col rounded-2xl border border-[var(--park-border)] bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
                        <p class="text-sm font-semibold text-[var(--park-green)]"
                           data-id="{{ $product->category === 'tiket_umum' ? 'Tiket umum' : ($product->category === 'paket_rombongan' ? 'Paket rombongan' : 'Paket sekolah') }}"
                           data-en="{{ $product->category === 'tiket_umum' ? 'General admission' : ($product->category === 'paket_rombongan' ? 'Group package' : 'School package') }}">{{ $product->category === 'tiket_umum' ? 'Tiket umum' : ($product->category === 'paket_rombongan' ? 'Paket rombongan' : 'Paket sekolah') }}</p>
                        <h2 class="mt-2 text-2xl font-semibold" data-id="{{ $copy['name_id'] }}" data-en="{{ $copy['name_en'] }}">{{ $copy['name_id'] }}</h2>
                        <p class="mt-3 flex-1 leading-6 text-slate-600" data-id="{{ $copy['description_id'] }}" data-en="{{ $copy['description_en'] }}">{{ $copy['description_id'] }}</p>
                        @if ($copy['terms_id'])
                            <p class="mt-4 border-t border-slate-100 pt-4 text-sm leading-6 text-slate-600">
                                <span class="font-semibold text-slate-800" data-id="Syarat dan ketentuan" data-en="Terms and conditions">Syarat dan ketentuan</span><br>
                                <span data-id="{{ $copy['terms_id'] }}" data-en="{{ $copy['terms_en'] }}">{{ $copy['terms_id'] }}</span>
                            </p>
                        @endif
                        <dl class="mt-5 space-y-3 border-t border-slate-100 pt-5 text-sm">
                            <div class="flex justify-between gap-4"><dt class="text-slate-600" data-id="Hari biasa / peserta" data-en="Weekday / participant">Hari biasa / peserta</dt><dd class="price whitespace-nowrap font-semibold">Rp{{ number_format((float) $product->price_weekday, 0, ',', '.') }}</dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-slate-600" data-id="Akhir pekan/libur / peserta" data-en="Weekend/holiday / participant">Akhir pekan/libur / peserta</dt><dd class="price whitespace-nowrap font-semibold">Rp{{ number_format((float) $product->price_holiday, 0, ',', '.') }}</dd></div>
                            @if ($product->min_quantity)
                                <div class="flex justify-between gap-4"><dt class="text-slate-600" data-id="Minimum peserta" data-en="Minimum participants">Minimum peserta</dt><dd class="whitespace-nowrap font-semibold">{{ $product->min_quantity }} <span data-id="orang" data-en="people">orang</span></dd></div>
                            @endif
                        </dl>
                        <a href="{{ route('catalog.show', $product) }}" class="mt-5 inline-flex items-center justify-center rounded-lg bg-[var(--park-green)] px-4 py-3 font-semibold text-white transition-colors hover:bg-[#285539] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)] focus:ring-offset-2" data-id="Lihat detail" data-en="View details">Lihat detail</a>
                    </article>
                @endforeach
            </div>
        @endif

        <p class="mt-8 text-sm leading-6 text-slate-600" data-id="Semua kategori tiket mengikuti kebijakan akses fasilitas tiket masuk umum. Harga dihitung sesuai tanggal kunjungan." data-en="All ticket categories follow the general admission facility access policy. Prices are determined by the visit date.">Semua kategori tiket mengikuti kebijakan akses fasilitas tiket masuk umum. Harga dihitung sesuai tanggal kunjungan.</p>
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
