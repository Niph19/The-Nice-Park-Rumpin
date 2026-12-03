<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title data-id="Buat pesanan - The Nice Park Rumpin" data-en="Create order - The Nice Park Rumpin">Buat pesanan - The Nice Park Rumpin</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>:root { --park-green:#356B45; --park-paper:#F7F5ED; } body { background:var(--park-paper); color:#1d2b21; font-family:'Instrument Sans',ui-sans-serif,system-ui,sans-serif; }</style>
</head>
<body class="account-shell min-h-screen antialiased">
    @include('partials.customer-navigation')
    <header class="border-b border-[#dfe7db] bg-white"><nav class="mx-auto flex max-w-4xl items-center justify-between px-5 py-4 sm:px-8" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" class="flex items-center gap-3"><img src="{{ asset('assets/brand/logo/logo.svg') }}" alt="Logo The Nice Park Rumpin" class="h-11 w-11 rounded-full object-contain"><span class="text-sm font-semibold">The Nice Park<br>Rumpin</span></a>
        <button type="button" id="language-toggle" aria-label="Ganti bahasa ke English" aria-pressed="false" class="rounded px-1 py-1 underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="ID" data-en="EN">ID</button>
    </nav></header>
    <main class="mx-auto max-w-4xl px-5 py-10 sm:px-8 sm:py-14">
        <a href="{{ route('calendar.index', ['month' => substr($visitDate, 0, 7), 'product_id' => $product->id]) }}" class="font-medium text-[var(--park-green)] underline underline-offset-4" data-id="← Kembali ke kalender" data-en="← Back to calendar">← Kembali ke kalender</a>
        <section class="mt-7 rounded-2xl border border-[#dfe7db] bg-white p-6 shadow-sm sm:p-9">
            <h1 class="text-3xl font-semibold tracking-tight" data-id="{{ $isGroupPackage ? 'Pesan paket rombongan' : 'Pesan tiket umum' }}" data-en="{{ $isGroupPackage ? 'Order group package' : 'Order general admission' }}">{{ $isGroupPackage ? 'Pesan paket rombongan' : 'Pesan tiket umum' }}</h1>
            <p class="mt-2 text-slate-600" data-id="Tinjau tanggal dan jumlah sebelum membuat pesanan." data-en="Review the date and quantity before creating your order.">Tinjau tanggal dan jumlah sebelum membuat pesanan.</p>
            <div class="mt-6 rounded-xl bg-[#f7f5ed] p-4 sm:p-5">
                <p class="text-sm font-medium text-[var(--park-green)]" data-id="Produk" data-en="Product">Produk</p>
                <p class="mt-1 text-lg font-semibold">{{ $product->name }}</p>
                <p class="mt-4 text-sm font-medium text-[var(--park-green)]" data-id="Tanggal kunjungan" data-en="Visit date">Tanggal kunjungan</p>
                <p class="mt-1" data-id="{{ \Carbon\CarbonImmutable::createFromFormat('!Y-m-d', $visitDate)->locale('id')->translatedFormat('l, d F Y') }}" data-en="{{ \Carbon\CarbonImmutable::createFromFormat('!Y-m-d', $visitDate)->locale('en')->translatedFormat('l, d F Y') }}">{{ \Carbon\CarbonImmutable::createFromFormat('!Y-m-d', $visitDate)->locale('id')->translatedFormat('l, d F Y') }}</p>
                <p class="mt-1 text-sm text-slate-600" data-id="Sisa kuota: {{ $remaining }}" data-en="Remaining quota: {{ $remaining }}">Sisa kuota: {{ $remaining }}</p>
            </div>

            <form method="POST" action="{{ route('orders.store') }}" class="mt-6 space-y-5">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="visit_date" value="{{ $visitDate }}">
                <div>
                    <label for="quantity" class="block text-sm font-medium" data-id="{{ $isGroupPackage ? 'Jumlah peserta' : 'Jumlah tiket' }}" data-en="{{ $isGroupPackage ? 'Number of participants' : 'Ticket quantity' }}">{{ $isGroupPackage ? 'Jumlah peserta' : 'Jumlah tiket' }}</label>
                    @if ($maximum < $minimum)
                        <p class="mt-2 text-sm font-medium text-amber-900" role="alert" data-id="{{ $isGroupPackage ? 'Kuota untuk tanggal ini tidak mencukupi jumlah minimum peserta.' : 'Batas kuota atau batas 10 tiket per akun untuk tanggal ini sudah tercapai.' }}" data-en="{{ $isGroupPackage ? 'The remaining quota is below the minimum participant count.' : 'The quota or 10-ticket account limit for this date has been reached.' }}">{{ $isGroupPackage ? 'Kuota untuk tanggal ini tidak mencukupi jumlah minimum peserta.' : 'Batas kuota atau batas 10 tiket per akun untuk tanggal ini sudah tercapai.' }}</p>
                    @endif
                    <input id="quantity" name="quantity" type="number" inputmode="numeric" min="{{ $minimum }}" max="{{ $maximum }}" value="{{ old('quantity', $minimum) }}" required @disabled($maximum < $minimum) class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-[var(--park-green)] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)] disabled:cursor-not-allowed disabled:bg-slate-100 sm:max-w-48" aria-describedby="quantity-help quantity-error">
                    <p id="quantity-help" class="mt-1 text-sm text-slate-600" data-id="Minimum {{ $minimum }} {{ $isGroupPackage ? 'peserta' : 'tiket' }}. Maksimum {{ $maximum }} {{ $isGroupPackage ? 'peserta' : 'tiket' }} untuk tanggal ini." data-en="Minimum {{ $minimum }} {{ $isGroupPackage ? 'participants' : 'tickets' }}. Maximum {{ $maximum }} {{ $isGroupPackage ? 'participants' : 'tickets' }} for this date.">Minimum {{ $minimum }} {{ $isGroupPackage ? 'peserta' : 'tiket' }}. Maksimum {{ $maximum }} {{ $isGroupPackage ? 'peserta' : 'tiket' }} untuk tanggal ini.</p>
                    @error('quantity')<p id="quantity-error" class="mt-1 text-sm font-medium text-red-700" role="alert" data-id="{{ $message }}" data-en="Enter a whole number at or above the minimum, within the remaining quota.">{{ $message }}</p>@enderror
                    @error('visit_date')<p class="mt-1 text-sm font-medium text-red-700" role="alert" data-id="{{ $message }}" data-en="Choose a future date with available quota.">{{ $message }}</p>@enderror
                    @error('product_id')<p class="mt-1 text-sm font-medium text-red-700" role="alert" data-id="{{ $message }}" data-en="This product is unavailable.">{{ $message }}</p>@enderror
                </div>

                <div class="rounded-xl border border-[#dfe7db] p-4 sm:p-5" aria-live="polite">
                    <h2 class="font-semibold" data-id="Ringkasan harga" data-en="Price summary">Ringkasan harga</h2>
                    <dl class="mt-3 space-y-2 text-sm">
                        <div class="flex justify-between gap-4"><dt data-id="{{ $isGroupPackage ? 'Harga per peserta' : 'Harga per tiket' }}" data-en="{{ $isGroupPackage ? 'Price per participant' : 'Price per ticket' }}">{{ $isGroupPackage ? 'Harga per peserta' : 'Harga per tiket' }}</dt><dd id="unit-price" data-unit-price="{{ $unitPrice }}">Rp{{ number_format((float) $unitPrice, 0, ',', '.') }}</dd></div>
                        <div class="flex justify-between gap-4"><dt data-id="Jumlah" data-en="Quantity">Jumlah</dt><dd id="summary-quantity">{{ old('quantity', $minimum) }}</dd></div>
                        <div class="flex justify-between gap-4 border-t border-slate-200 pt-2 text-base font-semibold"><dt data-id="Total" data-en="Total">Total</dt><dd id="summary-total">Rp{{ number_format((float) $unitPrice * $minimum, 0, ',', '.') }}</dd></div>
                    </dl>
                    <p class="mt-3 text-xs leading-5 text-slate-600" data-id="Harga dihitung ulang oleh server saat pesanan dibuat." data-en="The server recalculates the price when the order is created.">Harga dihitung ulang oleh server saat pesanan dibuat.</p>
                </div>

                <button type="submit" @disabled($maximum < $minimum) class="w-full rounded-lg bg-[var(--park-green)] px-5 py-3 font-semibold text-white hover:bg-[#285539] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)] focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto" data-id="Buat pesanan" data-en="Create order">Buat pesanan</button>
            </form>
        </section>
    </main>
    <script>
        const unitPrice = Number(document.getElementById('unit-price').dataset.unitPrice);
        const quantityInput = document.getElementById('quantity');
        const quantitySummary = document.getElementById('summary-quantity');
        const totalSummary = document.getElementById('summary-total');
        const formatPrice = (value) => new Intl.NumberFormat(document.documentElement.lang === 'en' ? 'en-US' : 'id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value);
        const updateSummary = () => {
            const quantity = Number(quantityInput.value || 0);
            quantitySummary.textContent = String(quantity);
            totalSummary.textContent = formatPrice(unitPrice * quantity);
        };
        quantityInput.addEventListener('input', updateSummary);
        document.getElementById('language-toggle').addEventListener('click', (event) => {
            const button = event.currentTarget;
            const isEnglish = document.documentElement.lang !== 'en';
            document.documentElement.lang = isEnglish ? 'en' : 'id';
            button.textContent = isEnglish ? 'EN' : 'ID';
            button.setAttribute('aria-label', isEnglish ? 'Switch to Bahasa Indonesia' : 'Ganti bahasa ke English');
            button.setAttribute('aria-pressed', String(isEnglish));
            document.querySelectorAll('[data-id][data-en]').forEach((element) => {
                element.textContent = isEnglish ? element.dataset.en : element.dataset.id;
            });
            updateSummary();
        });
    </script>
</body>
</html>
