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
        :root { --park-green:#356B45; --park-leaf:#78A66A; --park-accent:#A5C98A; --park-sky:#75B9E7; --park-earth:#8B5E3C; --park-paper:#F7F5ED; }
        html { scroll-behavior:smooth; }
        body { background:var(--park-paper); color:#1d2b21; font-family:'Instrument Sans',ui-sans-serif,system-ui,sans-serif; }
        img { max-width:100%; }
        .park-button { background:var(--park-green); transition:background-color .18s ease, transform .18s ease; }
        .park-button:hover { background:#285338; transform:translateY(-1px); }
        @media (prefers-reduced-motion: reduce) { html { scroll-behavior:auto; } *,*::before,*::after { transition-duration:.01ms !important; animation-duration:.01ms !important; } }
    </style>
</head>
<body class="antialiased">
    <header class="absolute inset-x-0 top-0 z-10 border-b border-white/25 text-white">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8" aria-label="Navigasi utama">
            <a href="#beranda" class="flex items-center gap-3" aria-label="The Nice Park Rumpin, beranda">
                <img src="{{ asset('assets/brand/logo/logo.svg') }}" alt="Logo The Nice Park Rumpin" class="h-12 w-12 rounded-full bg-white object-contain p-1">
                <span class="max-w-36 text-sm font-semibold leading-tight sm:max-w-none sm:text-base">The Nice Park<br class="sm:hidden"> Rumpin</span>
            </a>
            <div class="flex items-center gap-4 text-sm font-medium sm:gap-7">
                <a href="#tentang" class="hidden hover:underline sm:inline" data-id="Tentang" data-en="About">Tentang</a>
                <a href="#informasi" class="hidden hover:underline sm:inline" data-id="Informasi" data-en="Information">Informasi</a>
                <a href="{{ route('guide') }}" class="hover:underline" data-id="Panduan" data-en="Guide">Panduan</a>
                @auth
                    <details class="relative">
                        <summary class="cursor-pointer list-none rounded-full border border-white/70 px-4 py-2 hover:bg-white hover:text-[var(--park-green)] focus:outline-none focus:ring-2 focus:ring-white">{{ auth()->user()->name }}</summary>
                        <div class="absolute right-0 mt-2 w-48 rounded-xl bg-white p-2 text-slate-800 shadow-xl">
                            <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 hover:bg-slate-100" data-id="Cek profil" data-en="View profile">Cek profil</a>
                            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="block w-full rounded-lg px-3 py-2 text-left hover:bg-slate-100" data-id="Keluar" data-en="Log out">Keluar</button></form>
                        </div>
                    </details>
                @else
                    <a href="{{ route('login') }}" class="rounded-full border border-white/70 px-4 py-2 hover:bg-white hover:text-[var(--park-green)]" data-id="Masuk" data-en="Sign in">Masuk</a>
                    <a href="{{ route('register') }}" class="hidden rounded-full bg-white px-4 py-2 text-[var(--park-green)] sm:inline-flex" data-id="Daftar" data-en="Register">Daftar</a>
                @endauth
                <button type="button" id="language-toggle" aria-label="Switch to English" aria-pressed="false" class="rounded px-1 py-1 underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-white" data-id="ID" data-en="EN">ID</button>
            </div>
        </nav>
    </header>

    <main>
        <section id="beranda" class="relative flex min-h-[690px] items-end overflow-hidden bg-[var(--park-green)] sm:min-h-[760px]">
            <img src="{{ asset('assets/brand/gallery/Landingpage.png') }}" alt="Suasana area The Nice Park Rumpin" fetchpriority="high" class="absolute inset-0 h-full w-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-r from-black/65 via-black/25 to-black/5"></div>
            <div class="relative mx-auto w-full max-w-7xl px-5 pb-20 pt-36 text-white sm:px-8 sm:pb-28">
                <p class="mb-5 text-sm font-semibold uppercase tracking-[.22em] text-white/85" data-id="Wisata keluarga · Rumpin" data-en="Family recreation · Rumpin">Wisata keluarga · Rumpin</p>
                <h1 class="max-w-3xl text-5xl font-semibold leading-[1.04] tracking-tight sm:text-7xl" data-id="Ruang untuk bermain, beristirahat, dan menikmati hari." data-en="Room to play, unwind, and enjoy the day.">Ruang untuk bermain, beristirahat, dan menikmati hari.</h1>
                <p class="mt-6 max-w-xl text-base leading-7 text-white/90 sm:text-lg" data-id="Kenali The Nice Park Rumpin melalui informasi resmi taman. Rincian kunjungan akan kami tampilkan setelah dikonfirmasi." data-en="Get to know The Nice Park Rumpin through the park's official information. Visitor details will be shared once confirmed.">Kenali The Nice Park Rumpin melalui informasi resmi taman. Rincian kunjungan akan kami tampilkan setelah dikonfirmasi.</p>
                <a href="{{ route('catalog.index') }}" class="park-button mt-8 inline-flex rounded-full px-6 py-3 font-semibold text-white shadow-lg focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-[var(--park-green)]" data-id="Lihat tiket dan paket" data-en="View tickets and packages">Lihat tiket dan paket</a>
            </div>
            <span class="absolute bottom-5 right-6 text-xs text-white/80" data-id="Foto: aset resmi The Nice Park Rumpin" data-en="Photo: official The Nice Park Rumpin asset">Foto: aset resmi The Nice Park Rumpin</span>
        </section>

        <section id="tiket-paket" class="bg-[#eaf2e8] py-16 sm:py-20" aria-labelledby="tickets-heading">
            <div class="mx-auto max-w-7xl px-5 sm:px-8">
                <div class="flex flex-wrap items-end justify-between gap-5">
                    <div><h2 id="tickets-heading" class="text-3xl font-semibold tracking-tight sm:text-4xl" data-id="Tiket dan paket" data-en="Tickets and packages">Tiket dan paket</h2><p class="mt-3 max-w-xl text-sm leading-6 text-slate-700" data-id="Lihat pilihan yang tersedia dan harga sesuai hari kunjungan." data-en="Explore available options and prices by visit day.">Lihat pilihan yang tersedia dan harga sesuai hari kunjungan.</p></div>
                    <a href="{{ route('catalog.index') }}" class="font-semibold text-[var(--park-green)] underline underline-offset-4" data-id="Lihat semua pilihan" data-en="See all options">Lihat semua pilihan</a>
                </div>
                @if ($products->isEmpty())
                    <p class="mt-8 rounded-xl bg-white p-5 text-sm text-slate-700" data-id="Belum ada tiket atau paket aktif untuk ditampilkan." data-en="There are no active tickets or packages to show yet.">Belum ada tiket atau paket aktif untuk ditampilkan.</p>
                @else
                    <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($products as $product)
                            @php
                                $copy = $product->localizedCopy();
                            @endphp
                            <article class="flex flex-col rounded-2xl bg-white p-6 shadow-sm ring-1 ring-[var(--park-border)]">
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

        <section id="tentang" class="mx-auto grid max-w-7xl gap-12 px-5 py-20 sm:px-8 sm:py-28 lg:grid-cols-[.8fr_1.2fr] lg:items-end">
            <div><p class="text-sm font-semibold uppercase tracking-[.18em] text-[var(--park-green)]" data-id="Tentang taman" data-en="About the park">Tentang taman</p><h2 class="mt-4 text-4xl font-semibold leading-tight tracking-tight sm:text-5xl" data-id="Hari yang terasa lebih dekat dengan alam." data-en="A day that feels closer to nature.">Hari yang terasa lebih dekat dengan alam.</h2></div>
            <div class="max-w-2xl text-lg leading-8 text-slate-700"><p data-id="The Nice Park Rumpin adalah destinasi rekreasi di Rumpin. Situs ini menyiapkan informasi kunjungan dan tiket agar pengunjung dapat merencanakan perjalanan dengan lebih mudah." data-en="The Nice Park Rumpin is a recreation destination in Rumpin. This website brings visitor and ticket information together to help people plan their visit.">The Nice Park Rumpin adalah destinasi rekreasi di Rumpin. Situs ini menyiapkan informasi kunjungan dan tiket agar pengunjung dapat merencanakan perjalanan dengan lebih mudah.</p><p class="mt-4 text-sm text-slate-500" data-id="Deskripsi ringkas ini bersifat informatif. Rincian fasilitas dan layanan perlu mengikuti informasi resmi pengelola." data-en="This short description is for general information. Facility and service details should follow information confirmed by the park management.">Deskripsi ringkas ini bersifat informatif. Rincian fasilitas dan layanan perlu mengikuti informasi resmi pengelola.</p></div>
        </section>

        <section class="bg-white py-16 sm:py-20" aria-labelledby="galeri-title">
            <div class="mx-auto max-w-7xl px-5 sm:px-8">
                <div class="mb-8 flex flex-wrap items-end justify-between gap-4"><div><p class="text-sm font-semibold uppercase tracking-[.18em] text-[var(--park-green)]" data-id="Suasana taman" data-en="Park scenes">Suasana taman</p><h2 id="galeri-title" class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl" data-id="Lihat suasananya." data-en="A look around.">Lihat suasananya.</h2></div><p class="max-w-md text-sm leading-6 text-slate-600" data-id="Foto dari aset taman yang tersedia. Informasi fasilitas spesifik akan ditambahkan setelah dikonfirmasi pengelola." data-en="Photos from the park's available image collection. Specific facility information will be added after confirmation by the park management.">Foto dari aset taman yang tersedia. Informasi fasilitas spesifik akan ditambahkan setelah dikonfirmasi pengelola.</p></div>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <figure class="overflow-hidden rounded-2xl bg-[var(--park-paper)]"><img src="{{ asset('assets/brand/gallery/halaman.jpg') }}" alt="Area halaman taman" data-alt-id="Area halaman taman" data-alt-en="Park grounds" loading="lazy" class="aspect-[4/3] w-full object-cover"><figcaption class="p-4 text-sm font-medium" data-id="Area taman" data-en="Park grounds">Area taman</figcaption></figure>
                    <figure class="overflow-hidden rounded-2xl bg-[var(--park-paper)]"><img src="{{ asset('assets/brand/gallery/taman.jpg') }}" alt="Pemandangan taman yang hijau" data-alt-id="Pemandangan taman yang hijau" data-alt-en="A green park view" loading="lazy" class="aspect-[4/3] w-full object-cover"><figcaption class="p-4 text-sm font-medium" data-id="Suasana hijau" data-en="Green surroundings">Suasana hijau</figcaption></figure>
                    <figure class="overflow-hidden rounded-2xl bg-[var(--park-paper)]"><img src="{{ asset('assets/brand/gallery/kolamrenang1.jpg') }}" alt="Kolam renang taman" data-alt-id="Kolam renang taman" data-alt-en="Park swimming pool" loading="lazy" class="aspect-[4/3] w-full object-cover"><figcaption class="p-4 text-sm font-medium" data-id="Kolam renang" data-en="Swimming pool">Kolam renang</figcaption></figure>
                </div>
            </div>
        </section>

        <section id="informasi" class="mx-auto max-w-7xl px-5 py-20 sm:px-8 sm:py-28">
            <div class="max-w-2xl"><p class="text-sm font-semibold uppercase tracking-[.18em] text-[var(--park-green)]" data-id="Rencanakan kunjungan" data-en="Plan your visit">Rencanakan kunjungan</p><h2 class="mt-3 text-4xl font-semibold tracking-tight" data-id="Informasi yang perlu kamu tahu." data-en="Information to help you plan.">Informasi yang perlu kamu tahu.</h2><p class="mt-4 leading-7 text-slate-600" data-id="Kami hanya menampilkan rincian yang sudah dikonfirmasi. Informasi yang belum tersedia ditandai agar tidak menyesatkan." data-en="We only share details that have been confirmed. Unavailable information is clearly marked.">Kami hanya menampilkan rincian yang sudah dikonfirmasi. Informasi yang belum tersedia ditandai agar tidak menyesatkan.</p></div>
            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <article class="rounded-2xl border border-[#dfe7db] bg-white p-6"><span class="text-sm font-semibold text-[var(--park-green)]" data-id="01 · Jam" data-en="01 · Hours">01 · Jam</span><h3 class="mt-4 text-xl font-semibold" data-id="Jam operasional" data-en="Opening hours">Jam operasional</h3><p class="mt-3 text-sm leading-6 text-slate-600" data-id="{{ $settings['operating_hours']->value ?? 'Belum dikonfirmasi pengelola.' }}" data-en="{{ $settings['operating_hours']->value_en ?? 'Not yet provided in English.' }}">{{ $settings['operating_hours']->value ?? 'Belum dikonfirmasi pengelola.' }}</p></article>
                <article class="rounded-2xl border border-[#dfe7db] bg-white p-6"><span class="text-sm font-semibold text-[var(--park-green)]" data-id="02 · Lokasi" data-en="02 · Location">02 · Lokasi</span><h3 class="mt-4 text-xl font-semibold" data-id="Alamat taman" data-en="Park address">Alamat taman</h3><p class="mt-3 text-sm leading-6 text-slate-600" data-id="{{ $settings['location']->value ?? 'Rumpin, Kabupaten Bogor. Alamat lengkap belum dikonfirmasi.' }}" data-en="{{ $settings['location']->value_en ?? 'Rumpin, Bogor Regency. Full address not yet confirmed.' }}">{{ $settings['location']->value ?? 'Rumpin, Kabupaten Bogor. Alamat lengkap belum dikonfirmasi.' }}</p></article>
                <article class="rounded-2xl border border-[#dfe7db] bg-white p-6"><span class="text-sm font-semibold text-[var(--park-green)]" data-id="03 · Kontak" data-en="03 · Contact">03 · Kontak</span><h3 class="mt-4 text-xl font-semibold" data-id="Hubungi kami" data-en="Contact us">Hubungi kami</h3><p class="mt-3 text-sm leading-6 text-slate-600" data-id="{{ $settings['contact']->value ?? 'Nomor telepon dan kanal kontak belum dikonfirmasi.' }}" data-en="{{ $settings['contact']->value_en ?? 'Contact details not yet provided in English.' }}">{{ $settings['contact']->value ?? 'Nomor telepon dan kanal kontak belum dikonfirmasi.' }}</p></article>
                <article class="rounded-2xl border border-[#dfe7db] bg-white p-6"><span class="text-sm font-semibold text-[var(--park-green)]" data-id="04 · Tiket" data-en="04 · Tickets">04 · Tiket</span><h3 class="mt-4 text-xl font-semibold" data-id="Harga tiket" data-en="Ticket prices">Harga tiket</h3><p class="mt-3 text-sm leading-6 text-slate-600" data-id="Harga resmi untuk halaman informasi ini belum dikonfirmasi." data-en="Official visitor prices for this page are not yet confirmed.">Harga resmi untuk halaman informasi ini belum dikonfirmasi.</p></article>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-5 py-16 sm:px-8" aria-labelledby="faq-heading"><p class="text-xs font-semibold uppercase tracking-widest text-[var(--park-green)]" data-id="Bantuan" data-en="Help">Bantuan</p><h2 id="faq-heading" class="mt-2 text-3xl font-semibold" data-id="Pertanyaan umum" data-en="Frequently asked questions">Pertanyaan umum</h2><div class="mt-6 grid gap-3">@forelse ($faqs as $faq)<details class="rounded-xl border border-[#dfe7db] bg-white p-5"><summary class="cursor-pointer font-semibold" data-id="{{ $faq->question }}" data-en="{{ $faq->question_en }}">{{ $faq->question }}</summary><p class="mt-3 whitespace-pre-line text-sm leading-6 text-slate-600" data-id="{{ $faq->answer }}" data-en="{{ $faq->answer_en }}">{{ $faq->answer }}</p></details>@empty<p class="text-sm text-slate-600" data-id="FAQ belum tersedia." data-en="No FAQs yet.">FAQ belum tersedia.</p>@endforelse</div></section>

    </main>
    <footer class="bg-[#203d2b] px-5 py-8 text-white sm:px-8"><div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4"><div class="flex items-center gap-3"><img src="{{ asset('assets/brand/logo/logo.svg') }}" alt="" class="h-10 w-10 rounded-full bg-white object-contain p-1"><p class="text-sm">The Nice Park Rumpin <span class="block text-white/65" data-id="Informasi resmi taman" data-en="Official park information">Informasi resmi taman</span></p></div><p class="text-sm text-white/70">© {{ date('Y') }} The Nice Park Rumpin</p></div></footer>
</body>
<script>
    const languageToggle = document.getElementById('language-toggle');
    languageToggle.addEventListener('click', () => {
        const isEnglish = document.documentElement.lang !== 'en';
        document.documentElement.lang = isEnglish ? 'en' : 'id';
        languageToggle.textContent = isEnglish ? 'EN' : 'ID';
        languageToggle.setAttribute('aria-label', isEnglish ? 'Switch to Bahasa Indonesia' : 'Switch to English');
        languageToggle.setAttribute('aria-pressed', String(isEnglish));
        document.querySelectorAll('[data-id][data-en]').forEach((element) => {
            element.textContent = isEnglish ? element.dataset.en : element.dataset.id;
        });
        document.querySelectorAll('[data-alt-id][data-alt-en]').forEach((image) => {
            image.alt = isEnglish ? image.dataset.altEn : image.dataset.altId;
        });
    });
</script>
</html>
