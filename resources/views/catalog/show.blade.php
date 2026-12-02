@php($copy = $product->localizedCopy())
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title data-id="{{ $copy['name_id'] }} - The Nice Park Rumpin" data-en="{{ $copy['name_en'] }} - The Nice Park Rumpin">{{ $copy['name_id'] }} - The Nice Park Rumpin</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>:root { --park-green:#356B45; --park-paper:#F7F5ED; } body { background:var(--park-paper); color:#1d2b21; font-family:'Instrument Sans',ui-sans-serif,system-ui,sans-serif; }</style>
</head>
<body class="antialiased">
    <header class="border-b border-[#dfe7db] bg-white"><nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8" aria-label="Navigasi utama" data-aria-id="Navigasi utama" data-aria-en="Main navigation">
        <a href="{{ route('home') }}" class="flex items-center gap-3"><img src="{{ asset('assets/brand/logo/logo.svg') }}" alt="Logo The Nice Park Rumpin" class="h-11 w-11 rounded-full object-contain"><span class="text-sm font-semibold">The Nice Park<br>Rumpin</span></a>
        <div class="flex items-center gap-4 text-sm font-medium"><button type="button" id="language-toggle" aria-label="Switch to English" aria-pressed="false" class="rounded px-1 py-1 underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]">ID</button><a href="{{ route('login') }}" data-id="Masuk" data-en="Sign in">Masuk</a></div>
    </nav></header>
    <main class="mx-auto max-w-4xl px-5 py-12 sm:px-8 sm:py-16">
        <a href="{{ route('catalog.index') }}" class="font-medium text-[var(--park-green)] underline underline-offset-4" data-id="← Kembali ke katalog" data-en="← Back to catalog">← Kembali ke katalog</a>
        <article class="mt-8 rounded-2xl border border-[#dfe7db] bg-white p-6 shadow-sm sm:p-10">
            <p class="text-sm font-semibold uppercase tracking-[.15em] text-[var(--park-green)]" data-id="{{ $product->category === 'tiket_umum' ? 'Tiket umum' : ($product->category === 'paket_rombongan' ? 'Paket rombongan' : 'Paket sekolah') }}" data-en="{{ $product->category === 'tiket_umum' ? 'General admission' : ($product->category === 'paket_rombongan' ? 'Group package' : 'School package') }}">{{ $product->category === 'tiket_umum' ? 'Tiket umum' : ($product->category === 'paket_rombongan' ? 'Paket rombongan' : 'Paket sekolah') }}</p>
            <h1 class="mt-3 text-4xl font-semibold tracking-tight" data-id="{{ $copy['name_id'] }}" data-en="{{ $copy['name_en'] }}">{{ $copy['name_id'] }}</h1>
            <p class="mt-5 text-lg leading-8 text-slate-700" data-id="{{ $copy['description_id'] }}" data-en="{{ $copy['description_en'] }}">{{ $copy['description_id'] }}</p>
            <section class="mt-8 border-t border-slate-100 pt-7"><h2 class="text-xl font-semibold" data-id="Harga per peserta" data-en="Price per participant">Harga per peserta</h2>
                <dl class="mt-4 space-y-4"><div class="flex justify-between gap-4"><dt data-id="Hari biasa" data-en="Weekday">Hari biasa</dt><dd class="font-semibold">Rp{{ number_format((float) $product->price_weekday, 0, ',', '.') }}</dd></div><div class="flex justify-between gap-4"><dt data-id="Akhir pekan / libur nasional" data-en="Weekend / national holiday">Akhir pekan / libur nasional</dt><dd class="font-semibold">Rp{{ number_format((float) $product->price_holiday, 0, ',', '.') }}</dd></div>@if ($product->min_quantity)<div class="flex justify-between gap-4"><dt data-id="Minimum peserta" data-en="Minimum participants">Minimum peserta</dt><dd class="font-semibold">{{ $product->min_quantity }} <span data-id="orang" data-en="people">orang</span></dd></div>@endif</dl>
                <p class="mt-4 text-sm leading-6 text-slate-600" data-id="Harga mengikuti tanggal kunjungan. Semua kategori mengikuti kebijakan akses fasilitas tiket masuk umum." data-en="Price follows the visit date. All categories follow the general admission facility access policy.">Harga mengikuti tanggal kunjungan. Semua kategori mengikuti kebijakan akses fasilitas tiket masuk umum.</p>
            </section>
            @if ($copy['terms_id'])<section class="mt-8 border-t border-slate-100 pt-7"><h2 class="text-xl font-semibold" data-id="Syarat dan ketentuan" data-en="Terms and conditions">Syarat dan ketentuan</h2><p class="mt-3 whitespace-pre-line leading-7 text-slate-700" data-id="{{ $copy['terms_id'] }}" data-en="{{ $copy['terms_en'] }}">{{ $copy['terms_id'] }}</p></section>@endif
            @if (in_array($product->category, ['tiket_umum', 'paket_rombongan'], true))
                <a href="{{ route('calendar.index', ['product_id' => $product->id]) }}" class="mt-8 inline-flex rounded-lg bg-[var(--park-green)] px-5 py-3 font-semibold text-white hover:bg-[#285539] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)] focus:ring-offset-2" data-id="Pilih tanggal kunjungan" data-en="Choose a visit date">Pilih tanggal kunjungan</a>
            @elseif ($product->category === 'paket_sekolah')
                <a href="{{ route('school-requests.create', ['product_id' => $product->id]) }}" class="mt-8 inline-flex rounded-lg bg-[var(--park-green)] px-5 py-3 font-semibold text-white hover:bg-[#285539] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)] focus:ring-offset-2" data-id="Ajukan paket sekolah" data-en="Request school package">Ajukan paket sekolah</a>
            @endif
        </article>
    </main>
    <script>
        document.getElementById('language-toggle').addEventListener('click', (event) => {
            const button = event.currentTarget;
            const isEnglish = document.documentElement.lang !== 'en';
            document.documentElement.lang = isEnglish ? 'en' : 'id';
            button.textContent = isEnglish ? 'EN' : 'ID';
            button.setAttribute('aria-label', isEnglish ? 'Switch to Bahasa Indonesia' : 'Switch to English');
            button.setAttribute('aria-pressed', String(isEnglish));
            document.querySelectorAll('[data-id][data-en]').forEach((element) => {
                element.textContent = isEnglish ? element.dataset.en : element.dataset.id;
            });
            document.querySelectorAll('[data-aria-id][data-aria-en]').forEach((element) => {
                element.setAttribute('aria-label', isEnglish ? element.dataset.ariaEn : element.dataset.ariaId);
            });
        });
    </script>
</body>
</html>
