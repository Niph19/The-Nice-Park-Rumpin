<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Informasi resmi The Nice Park Rumpin. Jam operasional, lokasi, kontak, dan harga akan ditampilkan setelah dikonfirmasi.">
    <title>The Nice Park Rumpin</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        :root {
            --park-green: #356B45;
            --park-leaf: #78A66A;
            --park-accent: #A5C98A;
            --park-sky: #75B9E7;
            --park-earth: #8B5E3C;
            --park-paper: #F7F5ED;
            --park-border: #DDE4DA;
            --park-ink: #1F2A1F;
        }

        html { scroll-behavior: smooth; }

        body {
            background: var(--park-paper);
            color: var(--park-ink);
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
        }

        img { max-width: 100%; }

        /* ── Buttons ── */
        .park-button {
            background: var(--park-green);
            transition: background-color 0.18s ease, transform 0.18s ease;
        }

        .park-button:hover {
            background: #285338;
            transform: translateY(-1px);
        }

        /* ── Gallery masonry-style grid ── */
        .gallery-grid {
            display: grid;
            gap: 12px;
            grid-template-columns: repeat(12, 1fr);
            grid-template-rows: auto;
        }

        .gallery-item-a { grid-column: span 7; grid-row: span 2; }
        .gallery-item-b { grid-column: span 5; }
        .gallery-item-c { grid-column: span 5; }
        .gallery-item-d { grid-column: span 4; }
        .gallery-item-e { grid-column: span 4; }
        .gallery-item-f { grid-column: span 4; }

        @@media (max-width: 768px) {
            .gallery-grid { grid-template-columns: repeat(2, 1fr); }
            .gallery-item-a { grid-column: span 2; grid-row: span 1; }
            .gallery-item-b { grid-column: span 1; }
            .gallery-item-c { grid-column: span 1; }
            .gallery-item-d { grid-column: span 2; }
            .gallery-item-e { grid-column: span 1; }
            .gallery-item-f { grid-column: span 1; }
        }

        .gallery-figure {
            overflow: hidden;
            border-radius: 16px;
            position: relative;
            height: 100%;
            min-height: 220px;
        }

        .gallery-figure img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .gallery-figure:hover img {
            transform: scale(1.04);
        }

        .gallery-figure figcaption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 20px 16px 14px;
            background: linear-gradient(to top, rgba(0,0,0,0.6) 0%, transparent 100%);
            color: #fff;
            font-size: 0.8125rem;
            font-weight: 600;
            letter-spacing: 0.03em;
            opacity: 0;
            transform: translateY(4px);
            transition: opacity 0.25s ease, transform 0.25s ease;
        }

        .gallery-figure:hover figcaption {
            opacity: 1;
            transform: translateY(0);
        }

        /* ── Timeline ── */
        .timeline-container {
            position: relative;
        }

        .timeline-container::before {
            content: '';
            position: absolute;
            left: 24px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(to bottom, var(--park-green), var(--park-accent), transparent);
        }

        @@media (min-width: 768px) {
            .timeline-container::before {
                left: 50%;
                transform: translateX(-50%);
            }
        }

        .timeline-item {
            position: relative;
            padding-left: 64px;
            padding-bottom: 48px;
        }

        @@media (min-width: 768px) {
            .timeline-item {
                width: 50%;
                padding-left: 48px;
                padding-right: 48px;
                padding-bottom: 56px;
            }

            .timeline-item:nth-child(even) {
                margin-left: 50%;
            }

            .timeline-item:nth-child(odd) {
                padding-left: 0;
                padding-right: 48px;
                text-align: right;
            }

            .timeline-item:nth-child(odd) .timeline-dot {
                right: -16px;
                left: auto;
            }

            .timeline-item:nth-child(even) .timeline-dot {
                left: -16px;
            }
        }

        .timeline-dot {
            position: absolute;
            left: 16px;
            top: 4px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: var(--park-green);
            border: 3px solid var(--park-paper);
            box-shadow: 0 0 0 2px var(--park-green);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .timeline-item:hover .timeline-dot {
            transform: scale(1.25);
            box-shadow: 0 0 0 3px var(--park-green), 0 0 0 6px rgba(53, 107, 69, 0.15);
        }

        .timeline-number {
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--park-leaf);
            margin-bottom: 6px;
        }

        .timeline-card {
            background: #fff;
            border: 1px solid var(--park-border);
            border-radius: 16px;
            padding: 20px 22px;
            transition: box-shadow 0.2s ease, transform 0.2s ease;
        }

        .timeline-item:hover .timeline-card {
            box-shadow: 0 4px 24px rgba(53, 107, 69, 0.1);
            transform: translateY(-2px);
        }

        /* ── FAQ unique hover ── */
        .faq-item {
            position: relative;
            border-radius: 14px;
            border: 1px solid var(--park-border);
            background: #fff;
            overflow: hidden;
            transition: border-color 0.25s ease;
        }

        .faq-item::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(53, 107, 69, 0.04) 0%, rgba(120, 166, 106, 0.08) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }

        .faq-item:hover {
            border-color: var(--park-leaf);
        }

        .faq-item:hover::before {
            opacity: 1;
        }

        .faq-item summary {
            cursor: pointer;
            padding: 20px 56px 20px 20px;
            font-weight: 600;
            font-size: 0.9375rem;
            list-style: none;
            position: relative;
            transition: color 0.2s ease;
        }

        .faq-item summary::-webkit-details-marker { display: none; }

        .faq-item summary::after {
            content: '';
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%) rotate(0deg);
            width: 20px;
            height: 20px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none' stroke='%23356B45' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M5 8l5 5 5-5'/%3E%3C/svg%3E") center / contain no-repeat;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .faq-item[open] summary::after {
            transform: translateY(-50%) rotate(180deg);
        }

        .faq-item:hover summary {
            color: var(--park-green);
        }

        .faq-item .faq-answer {
            padding: 0 20px 20px;
            font-size: 0.875rem;
            line-height: 1.7;
            color: #59645B;
        }

        /* ── Leaf tag ── */
        .section-tag {
            display: inline-block;
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--park-green);
        }

        /* ── Reduced motion ── */
        @@media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after {
                transition-duration: 0.01ms !important;
                animation-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body class="antialiased">

    {{-- ── NAVBAR — unified public navigation ── --}}
    @php($transparentHero = true)
    @include('partials.public-navigation')

    <main>

        {{-- ── HERO ── --}}
        <section id="beranda" class="relative flex min-h-[720px] items-end overflow-hidden bg-[var(--park-green)] sm:min-h-[800px]">
            <img src="{{ asset('assets/brand/gallery/Landingpage.png') }}" alt="Suasana area The Nice Park Rumpin" fetchpriority="high" class="absolute inset-0 h-full w-full object-cover object-center">
            {{-- gradient left-heavy, reference-style --}}
            <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/35 to-black/5"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
            <div class="relative mx-auto w-full max-w-7xl px-5 pb-24 pt-36 text-white sm:px-8 sm:pb-32">
                <span class="section-tag mb-5 inline-block text-white/80" data-id="Wisata keluarga · Rumpin, Bogor" data-en="Family recreation · Rumpin, Bogor">Wisata keluarga · Rumpin, Bogor</span>
                <h1 class="max-w-3xl text-5xl font-semibold leading-[1.04] tracking-tight sm:text-7xl" data-id="Ruang untuk bermain, beristirahat, dan menikmati hari." data-en="Room to play, unwind, and enjoy the day.">Ruang untuk bermain, beristirahat, dan menikmati hari.</h1>
                <p class="mt-6 max-w-xl text-base leading-7 text-white/85 sm:text-lg" data-id="Kenali The Nice Park Rumpin melalui informasi resmi taman. Rincian kunjungan akan kami tampilkan setelah dikonfirmasi." data-en="Get to know The Nice Park Rumpin through the park's official information. Visitor details will be shared once confirmed.">Kenali The Nice Park Rumpin melalui informasi resmi taman. Rincian kunjungan akan kami tampilkan setelah dikonfirmasi.</p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('catalog.index') }}" class="park-button inline-flex items-center gap-2 rounded-full px-7 py-3.5 font-semibold text-white shadow-lg focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-[var(--park-green)]" data-id="Lihat tiket dan paket" data-en="View tickets and packages">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" /></svg>
                        <span data-id="Lihat tiket dan paket" data-en="View tickets and packages">Lihat tiket dan paket</span>
                    </a>
                    <a href="#tentang" class="inline-flex items-center gap-2 rounded-full border border-white/60 px-7 py-3.5 font-semibold text-white backdrop-blur-sm transition-colors hover:bg-white/15 focus:outline-none focus:ring-2 focus:ring-white" data-id="Tentang taman" data-en="About the park">
                        <span data-id="Tentang taman" data-en="About the park">Tentang taman</span>
                    </a>
                </div>
                {{-- stat strip --}}
                <div class="mt-14 flex flex-wrap gap-8 border-t border-white/20 pt-8">
                    <div>
                        <p class="text-2xl font-bold">4+</p>
                        <p class="mt-1 text-xs text-white/70" data-id="Wahana &amp; fasilitas" data-en="Rides &amp; facilities">Wahana &amp; fasilitas</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold">1</p>
                        <p class="mt-1 text-xs text-white/70" data-id="Lokasi di Rumpin" data-en="Location in Rumpin">Lokasi di Rumpin</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold">{{ $products->count() }}+</p>
                        <p class="mt-1 text-xs text-white/70" data-id="Paket tersedia" data-en="Packages available">Paket tersedia</p>
                    </div>
                </div>
            </div>
            <span class="absolute bottom-5 right-6 text-xs text-white/60" data-id="Foto: aset resmi The Nice Park Rumpin" data-en="Photo: official The Nice Park Rumpin asset">Foto: aset resmi The Nice Park Rumpin</span>
        </section>

        {{-- ── TICKETS & PACKAGES ── --}}
        <section id="tiket-paket" class="bg-[#eaf2e8] py-16 sm:py-20" aria-labelledby="tickets-heading">
            <div class="mx-auto max-w-7xl px-5 sm:px-8">
                <div class="flex flex-wrap items-end justify-between gap-5">
                    <div>
                        <span class="section-tag" data-id="Pilih paket" data-en="Choose a package">Pilih paket</span>
                        <h2 id="tickets-heading" class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl" data-id="Tiket dan paket" data-en="Tickets and packages">Tiket dan paket</h2>
                        <p class="mt-3 max-w-xl text-sm leading-6 text-slate-700" data-id="Lihat pilihan yang tersedia dan harga sesuai hari kunjungan." data-en="Explore available options and prices by visit day.">Lihat pilihan yang tersedia dan harga sesuai hari kunjungan.</p>
                    </div>
                    <a href="{{ route('catalog.index') }}" class="font-semibold text-[var(--park-green)] underline underline-offset-4" data-id="Lihat semua pilihan" data-en="See all options">Lihat semua pilihan</a>
                </div>
                @if ($products->isEmpty())
                    <p class="mt-8 rounded-xl bg-white p-5 text-sm text-slate-700" data-id="Belum ada tiket atau paket aktif untuk ditampilkan." data-en="There are no active tickets or packages to show yet.">Belum ada tiket atau paket aktif untuk ditampilkan.</p>
                @else
                    <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($products as $product)
                            @php($copy = $product->localizedCopy())
                            <article class="flex flex-col rounded-2xl bg-white p-6 shadow-sm ring-1 ring-[var(--park-border)] transition-shadow hover:shadow-md">
                                <h3 class="text-xl font-semibold" data-id="{{ $copy['name_id'] }}" data-en="{{ $copy['name_en'] }}">{{ $copy['name_id'] }}</h3>
                                <p class="mt-3 flex-1 text-sm leading-6 text-slate-600" data-id="{{ $copy['description_id'] }}" data-en="{{ $copy['description_en'] }}">{{ $copy['description_id'] }}</p>
                                <dl class="mt-5 space-y-2 border-t border-slate-100 pt-4 text-sm">
                                    <div class="flex justify-between gap-3"><dt data-id="Hari biasa" data-en="Weekday">Hari biasa</dt><dd class="font-semibold">Rp{{ number_format((float) $product->price_weekday, 0, ',', '.') }}</dd></div>
                                    <div class="flex justify-between gap-3"><dt data-id="Akhir pekan/libur" data-en="Weekend/holiday">Akhir pekan/libur</dt><dd class="font-semibold">Rp{{ number_format((float) $product->price_holiday, 0, ',', '.') }}</dd></div>
                                </dl>
                                <a href="{{ route('catalog.show', $product) }}" class="park-button mt-5 rounded-lg px-4 py-3 text-center font-semibold text-white focus:outline-none focus:ring-2 focus:ring-[var(--park-green)] focus:ring-offset-2" data-id="Lihat detail" data-en="View details">Lihat detail</a>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- ── ABOUT ── --}}
        <section id="tentang" class="mx-auto grid max-w-7xl gap-12 px-5 py-20 sm:px-8 sm:py-28 lg:grid-cols-[.8fr_1.2fr] lg:items-end">
            <div>
                <span class="section-tag" data-id="Tentang taman" data-en="About the park">Tentang taman</span>
                <h2 class="mt-4 text-4xl font-semibold leading-tight tracking-tight sm:text-5xl" data-id="Hari yang terasa lebih dekat dengan alam." data-en="A day that feels closer to nature.">Hari yang terasa lebih dekat dengan alam.</h2>
            </div>
            <div class="max-w-2xl text-lg leading-8 text-slate-700">
                <p data-id="The Nice Park Rumpin adalah destinasi rekreasi di Rumpin. Situs ini menyiapkan informasi kunjungan dan tiket agar pengunjung dapat merencanakan perjalanan dengan lebih mudah." data-en="The Nice Park Rumpin is a recreation destination in Rumpin. This website brings visitor and ticket information together to help people plan their visit.">The Nice Park Rumpin adalah destinasi rekreasi di Rumpin. Situs ini menyiapkan informasi kunjungan dan tiket agar pengunjung dapat merencanakan perjalanan dengan lebih mudah.</p>
                <p class="mt-4 text-sm text-slate-500" data-id="Deskripsi ringkas ini bersifat informatif. Rincian fasilitas dan layanan perlu mengikuti informasi resmi pengelola." data-en="This short description is for general information. Facility and service details should follow information confirmed by the park management.">Deskripsi ringkas ini bersifat informatif. Rincian fasilitas dan layanan perlu mengikuti informasi resmi pengelola.</p>
            </div>
        </section>

        {{-- ── GALLERY ── --}}
        <section class="bg-white py-16 sm:py-20" aria-labelledby="galeri-title">
            <div class="mx-auto max-w-7xl px-5 sm:px-8">
                <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <span class="section-tag" data-id="Suasana taman" data-en="Park scenes">Suasana taman</span>
                        <h2 id="galeri-title" class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl" data-id="Lihat suasananya." data-en="A look around.">Lihat suasananya.</h2>
                    </div>
                    <p class="max-w-md text-sm leading-6 text-slate-500" data-id="Foto dari aset resmi taman. Rincian fasilitas akan ditambahkan setelah dikonfirmasi pengelola." data-en="Photos from the park's official assets. Facility details will be added after confirmation.">Foto dari aset resmi taman. Rincian fasilitas akan ditambahkan setelah dikonfirmasi pengelola.</p>
                </div>

                {{-- Masonry-style editorial grid --}}
                <div class="gallery-grid">
                    {{-- A: large hero tile --}}
                    <figure class="gallery-item-a gallery-figure">
                        <img src="{{ asset('assets/brand/gallery/kolamrenang1.jpg') }}"
                             alt="Kolam renang The Nice Park Rumpin"
                             data-alt-id="Kolam renang The Nice Park Rumpin"
                             data-alt-en="Swimming pool at The Nice Park Rumpin"
                             loading="lazy">
                        <figcaption data-id="Kolam renang" data-en="Swimming pool">Kolam renang</figcaption>
                    </figure>
                    {{-- B --}}
                    <figure class="gallery-item-b gallery-figure">
                        <img src="{{ asset('assets/brand/gallery/perosotan.jpg') }}"
                             alt="Perosotan di area taman"
                             data-alt-id="Perosotan di area taman"
                             data-alt-en="Slide at the park"
                             loading="lazy">
                        <figcaption data-id="Wahana seluncur" data-en="Water slide">Wahana seluncur</figcaption>
                    </figure>
                    {{-- C --}}
                    <figure class="gallery-item-c gallery-figure">
                        <img src="{{ asset('assets/brand/gallery/minizoo.jpeg') }}"
                             alt="Area mini zoo taman"
                             data-alt-id="Area mini zoo taman"
                             data-alt-en="Mini zoo area"
                             loading="lazy">
                        <figcaption data-id="Mini zoo" data-en="Mini zoo">Mini zoo</figcaption>
                    </figure>
                    {{-- D --}}
                    <figure class="gallery-item-d gallery-figure">
                        <img src="{{ asset('assets/brand/gallery/halaman.jpg') }}"
                             alt="Area halaman taman"
                             data-alt-id="Area halaman taman"
                             data-alt-en="Park grounds"
                             loading="lazy">
                        <figcaption data-id="Area taman" data-en="Park grounds">Area taman</figcaption>
                    </figure>
                    {{-- E --}}
                    <figure class="gallery-item-e gallery-figure">
                        <img src="{{ asset('assets/brand/gallery/foodcourt.jpeg') }}"
                             alt="Area food court taman"
                             data-alt-id="Area food court taman"
                             data-alt-en="Food court area"
                             loading="lazy">
                        <figcaption data-id="Food court" data-en="Food court">Food court</figcaption>
                    </figure>
                    {{-- F --}}
                    <figure class="gallery-item-f gallery-figure">
                        <img src="{{ asset('assets/brand/gallery/taman.jpg') }}"
                             alt="Pemandangan taman yang hijau"
                             data-alt-id="Pemandangan taman yang hijau"
                             data-alt-en="A green park view"
                             loading="lazy">
                        <figcaption data-id="Suasana hijau" data-en="Green surroundings">Suasana hijau</figcaption>
                    </figure>
                </div>
            </div>
        </section>

        {{-- ── INFORMASI — TIMELINE ── --}}
        <section id="informasi" class="bg-[var(--park-paper)] py-20 sm:py-28">
            <div class="mx-auto max-w-5xl px-5 sm:px-8">
                <div class="mb-14 text-center">
                    <span class="section-tag" data-id="Rencanakan kunjungan" data-en="Plan your visit">Rencanakan kunjungan</span>
                    <h2 class="mt-3 text-4xl font-semibold tracking-tight" data-id="Informasi yang perlu kamu tahu." data-en="Information to help you plan.">Informasi yang perlu kamu tahu.</h2>
                    <p class="mx-auto mt-4 max-w-xl leading-7 text-slate-600" data-id="Kami hanya menampilkan rincian yang sudah dikonfirmasi. Informasi yang belum tersedia ditandai agar tidak menyesatkan." data-en="We only share details that have been confirmed. Unavailable information is clearly marked.">Kami hanya menampilkan rincian yang sudah dikonfirmasi. Informasi yang belum tersedia ditandai agar tidak menyesatkan.</p>
                </div>

                <div class="timeline-container">
                    {{-- 01 Jam --}}
                    <div class="timeline-item">
                        <span class="timeline-dot" aria-hidden="true"></span>
                        <div class="timeline-card">
                            <p class="timeline-number" data-id="01 · Jam" data-en="01 · Hours">01 · Jam</p>
                            <h3 class="text-xl font-semibold" data-id="Jam operasional" data-en="Opening hours">Jam operasional</h3>
                            <p class="mt-3 text-sm leading-6 text-slate-600"
                               data-id="{{ $settings['operating_hours']->value ?? 'Belum dikonfirmasi pengelola.' }}"
                               data-en="{{ $settings['operating_hours']->value_en ?? 'Not yet provided in English.' }}">{{ $settings['operating_hours']->value ?? 'Belum dikonfirmasi pengelola.' }}</p>
                        </div>
                    </div>

                    {{-- 02 Lokasi --}}
                    <div class="timeline-item">
                        <span class="timeline-dot" aria-hidden="true"></span>
                        <div class="timeline-card">
                            <p class="timeline-number" data-id="02 · Lokasi" data-en="02 · Location">02 · Lokasi</p>
                            <h3 class="text-xl font-semibold" data-id="Alamat taman" data-en="Park address">Alamat taman</h3>
                            <p class="mt-3 text-sm leading-6 text-slate-600"
                               data-id="{{ $settings['location']->value ?? 'Rumpin, Kabupaten Bogor. Alamat lengkap belum dikonfirmasi.' }}"
                               data-en="{{ $settings['location']->value_en ?? 'Rumpin, Bogor Regency. Full address not yet confirmed.' }}">{{ $settings['location']->value ?? 'Rumpin, Kabupaten Bogor. Alamat lengkap belum dikonfirmasi.' }}</p>
                        </div>
                    </div>

                    {{-- 03 Kontak --}}
                    <div class="timeline-item">
                        <span class="timeline-dot" aria-hidden="true"></span>
                        <div class="timeline-card">
                            <p class="timeline-number" data-id="03 · Kontak" data-en="03 · Contact">03 · Kontak</p>
                            <h3 class="text-xl font-semibold" data-id="Hubungi kami" data-en="Contact us">Hubungi kami</h3>
                            <p class="mt-3 text-sm leading-6 text-slate-600"
                               data-id="{{ $settings['contact']->value ?? 'Nomor telepon dan kanal kontak belum dikonfirmasi.' }}"
                               data-en="{{ $settings['contact']->value_en ?? 'Contact details not yet provided in English.' }}">{{ $settings['contact']->value ?? 'Nomor telepon dan kanal kontak belum dikonfirmasi.' }}</p>
                        </div>
                    </div>

                    {{-- 04 Tiket --}}
                    <div class="timeline-item" style="padding-bottom: 0;">
                        <span class="timeline-dot" aria-hidden="true"></span>
                        <div class="timeline-card">
                            <p class="timeline-number" data-id="04 · Tiket" data-en="04 · Tickets">04 · Tiket</p>
                            <h3 class="text-xl font-semibold" data-id="Harga tiket" data-en="Ticket prices">Harga tiket</h3>
                            <p class="mt-3 text-sm leading-6 text-slate-600" data-id="Harga resmi untuk halaman informasi ini belum dikonfirmasi." data-en="Official visitor prices for this page are not yet confirmed.">Harga resmi untuk halaman informasi ini belum dikonfirmasi.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ── FAQ ── --}}
        <section class="bg-white py-16 sm:py-20" aria-labelledby="faq-heading">
            <div class="mx-auto max-w-3xl px-5 sm:px-8">
                <span class="section-tag" data-id="Bantuan" data-en="Help">Bantuan</span>
                <h2 id="faq-heading" class="mt-2 text-3xl font-semibold" data-id="Pertanyaan umum" data-en="Frequently asked questions">Pertanyaan umum</h2>
                <div class="mt-8 space-y-3">
                    @forelse ($faqs as $faq)
                        <details class="faq-item">
                            <summary data-id="{{ $faq->question }}" data-en="{{ $faq->question_en }}">{{ $faq->question }}</summary>
                            <div class="faq-answer">
                                <p class="whitespace-pre-line" data-id="{{ $faq->answer }}" data-en="{{ $faq->answer_en }}">{{ $faq->answer }}</p>
                            </div>
                        </details>
                    @empty
                        <p class="text-sm text-slate-600" data-id="FAQ belum tersedia." data-en="No FAQs yet.">FAQ belum tersedia.</p>
                    @endforelse
                </div>
            </div>
        </section>

    </main>

    <footer class="bg-[#203d2b] px-5 py-10 text-white sm:px-8">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <img src="{{ asset('assets/brand/logo/logo.svg') }}" alt="" class="h-10 w-10 rounded-full bg-white object-contain p-1">
                <p class="text-sm">
                    The Nice Park Rumpin
                    <span class="block text-white/60" data-id="Informasi resmi taman" data-en="Official park information">Informasi resmi taman</span>
                </p>
            </div>
            <p class="text-sm text-white/60">© {{ date('Y') }} The Nice Park Rumpin</p>
        </div>
    </footer>

    @include('partials.lang-toggle-script')
</body>
</html>
