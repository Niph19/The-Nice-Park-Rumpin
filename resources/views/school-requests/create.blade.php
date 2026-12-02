<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title data-id="Ajukan paket sekolah - The Nice Park Rumpin" data-en="Request a school package - The Nice Park Rumpin">Ajukan paket sekolah - The Nice Park Rumpin</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>:root { --park-green:#356B45; --park-paper:#F7F5ED; } body { background:var(--park-paper); color:#1d2b21; font-family:'Instrument Sans',ui-sans-serif,system-ui,sans-serif; }</style>
</head>
<body class="min-h-screen antialiased">
    <header class="border-b border-[#dfe7db] bg-white"><nav class="mx-auto flex max-w-4xl items-center justify-between px-5 py-4 sm:px-8" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" class="flex items-center gap-3"><img src="{{ asset('assets/brand/logo/logo.svg') }}" alt="Logo The Nice Park Rumpin" class="h-11 w-11 rounded-full object-contain"><span class="text-sm font-semibold">The Nice Park<br>Rumpin</span></a>
        <div class="flex items-center gap-4"><a href="{{ route('school-requests.index') }}" class="text-sm font-medium text-[var(--park-green)] underline underline-offset-4" data-id="Permintaan saya" data-en="My requests">Permintaan saya</a><button type="button" id="language-toggle" aria-label="Ganti bahasa ke English" aria-pressed="false" class="rounded px-1 py-1 underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="ID" data-en="EN">ID</button></div>
    </nav></header>
    <main class="mx-auto max-w-3xl px-5 py-10 sm:px-8 sm:py-14">
        <a href="{{ route('catalog.index') }}" class="font-medium text-[var(--park-green)] underline underline-offset-4" data-id="← Kembali ke katalog" data-en="← Back to catalog">← Kembali ke katalog</a>
        <section class="mt-7 rounded-2xl border border-[#dfe7db] bg-white p-6 shadow-sm sm:p-9">
            <p class="text-sm font-semibold uppercase tracking-[.15em] text-[var(--park-green)]" data-id="Paket sekolah" data-en="School package">Paket sekolah</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight" data-id="Ajukan permintaan kunjungan" data-en="Request a school visit">Ajukan permintaan kunjungan</h1>
            <p class="mt-2 text-slate-600" data-id="Permintaan akan ditinjau. Pembayaran belum tersedia sebelum permintaan disetujui." data-en="Your request will be reviewed. Payment is unavailable until it is approved.">Permintaan akan ditinjau. Pembayaran belum tersedia sebelum permintaan disetujui.</p>
            <form method="POST" action="{{ route('school-requests.store') }}" class="mt-7 space-y-5">
                @csrf
                <div><label for="school_name" class="block text-sm font-medium" data-id="Nama sekolah" data-en="School name">Nama sekolah</label><input id="school_name" name="school_name" value="{{ old('school_name') }}" required maxlength="255" autocomplete="organization" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-[var(--park-green)] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" aria-describedby="school-name-error">@error('school_name')<p id="school-name-error" class="mt-1 text-sm font-medium text-red-700" role="alert">{{ $message }}</p>@enderror</div>
                <div><label for="pic_name" class="block text-sm font-medium" data-id="Nama penanggung jawab" data-en="Person in charge">Nama penanggung jawab</label><input id="pic_name" name="pic_name" value="{{ old('pic_name') }}" required maxlength="255" autocomplete="name" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-[var(--park-green)] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" aria-describedby="pic-name-error">@error('pic_name')<p id="pic-name-error" class="mt-1 text-sm font-medium text-red-700" role="alert">{{ $message }}</p>@enderror</div>
                <div><label for="contact_phone" class="block text-sm font-medium" data-id="Nomor kontak" data-en="Contact number">Nomor kontak</label><input id="contact_phone" name="contact_phone" type="tel" value="{{ old('contact_phone') }}" required maxlength="20" autocomplete="tel" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-[var(--park-green)] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" aria-describedby="contact-phone-error">@error('contact_phone')<p id="contact-phone-error" class="mt-1 text-sm font-medium text-red-700" role="alert">{{ $message }}</p>@enderror</div>
                <div><label for="product_id" class="block text-sm font-medium" data-id="Paket sekolah" data-en="School package">Paket sekolah</label><select id="product_id" name="product_id" required class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-[var(--park-green)] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" aria-describedby="product-error"><option value="" data-minimum="1" data-id="Pilih paket" data-en="Choose a package">Pilih paket</option>@foreach ($products as $product)<option value="{{ $product->id }}" data-minimum="{{ $product->min_quantity ?? 1 }}" @selected((string) old('product_id', $selectedProductId) === (string) $product->id)>{{ $product->name }} — {{ $product->min_quantity ?? 1 }} peserta minimum</option>@endforeach</select>@error('product_id')<p id="product-error" class="mt-1 text-sm font-medium text-red-700" role="alert">{{ $message }}</p>@enderror</div>
                <div><label for="visit_date" class="block text-sm font-medium" data-id="Tanggal kunjungan" data-en="Visit date">Tanggal kunjungan</label><input id="visit_date" name="visit_date" type="date" min="{{ today()->toDateString() }}" value="{{ old('visit_date') }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-[var(--park-green)] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" aria-describedby="visit-date-error">@error('visit_date')<p id="visit-date-error" class="mt-1 text-sm font-medium text-red-700" role="alert">{{ $message }}</p>@enderror</div>
                <div><label for="participant_count" class="block text-sm font-medium" data-id="Jumlah peserta" data-en="Number of participants">Jumlah peserta</label><input id="participant_count" name="participant_count" type="number" inputmode="numeric" min="1" value="{{ old('participant_count') }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-[var(--park-green)] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)] sm:max-w-48" aria-describedby="participant-help participant-error"><p id="participant-help" class="mt-1 text-sm text-slate-600" data-id="Minimum peserta mengikuti paket yang dipilih." data-en="The minimum participant count depends on the selected package.">Minimum peserta mengikuti paket yang dipilih.</p>@error('participant_count')<p id="participant-error" class="mt-1 text-sm font-medium text-red-700" role="alert">{{ $message }}</p>@enderror</div>
                <button type="submit" class="w-full rounded-lg bg-[var(--park-green)] px-5 py-3 font-semibold text-white hover:bg-[#285539] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)] focus:ring-offset-2 sm:w-auto" data-id="Kirim permintaan" data-en="Submit request">Kirim permintaan</button>
            </form>
        </section>
    </main>
    <script>
        const productSelect = document.getElementById('product_id');
        const participantInput = document.getElementById('participant_count');
        const updateMinimum = () => { participantInput.min = productSelect.selectedOptions[0]?.dataset.minimum ?? '1'; };
        productSelect.addEventListener('change', updateMinimum);
        updateMinimum();
        document.getElementById('language-toggle').addEventListener('click', (event) => {
            const button = event.currentTarget;
            const isEnglish = document.documentElement.lang !== 'en';
            document.documentElement.lang = isEnglish ? 'en' : 'id';
            button.textContent = isEnglish ? 'EN' : 'ID';
            button.setAttribute('aria-label', isEnglish ? 'Switch to Bahasa Indonesia' : 'Ganti bahasa ke English');
            button.setAttribute('aria-pressed', String(isEnglish));
            document.querySelectorAll('[data-id][data-en]').forEach((element) => { element.textContent = isEnglish ? element.dataset.en : element.dataset.id; });
        });
    </script>
</body>
</html>
