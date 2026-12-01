<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title data-id="Ringkasan pesanan - The Nice Park Rumpin" data-en="Order summary - The Nice Park Rumpin">Ringkasan pesanan - The Nice Park Rumpin</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>:root { --park-green:#356B45; --park-paper:#F7F5ED; } body { background:var(--park-paper); color:#1d2b21; font-family:'Instrument Sans',ui-sans-serif,system-ui,sans-serif; }</style>
</head>
<body class="min-h-screen antialiased">
    <header class="border-b border-[#dfe7db] bg-white"><nav class="mx-auto flex max-w-4xl items-center justify-between px-5 py-4 sm:px-8" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" class="flex items-center gap-3"><img src="{{ asset('assets/brand/logo/logo.svg') }}" alt="Logo The Nice Park Rumpin" class="h-11 w-11 rounded-full object-contain"><span class="text-sm font-semibold">The Nice Park<br>Rumpin</span></a>
        <button type="button" id="language-toggle" aria-label="Ganti bahasa ke English" aria-pressed="false" class="rounded px-1 py-1 underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="ID" data-en="EN">ID</button>
    </nav></header>
    <main class="mx-auto max-w-4xl px-5 py-10 sm:px-8 sm:py-14">
        <section class="rounded-2xl border border-[#dfe7db] bg-white p-6 shadow-sm sm:p-9">
            <p class="text-sm font-semibold text-[var(--park-green)]" data-id="Pesanan dibuat" data-en="Order created">Pesanan dibuat</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight" data-id="Ringkasan pesanan" data-en="Order summary">Ringkasan pesanan</h1>
            <p class="mt-2 text-slate-700" data-id="Kode pesanan: {{ $order->booking_code }}" data-en="Booking code: {{ $order->booking_code }}">Kode pesanan: {{ $order->booking_code }}</p>
            <dl class="mt-6 divide-y divide-slate-200 rounded-xl border border-slate-200 px-4">
                <div class="flex flex-wrap justify-between gap-2 py-3"><dt data-id="Produk" data-en="Product">Produk</dt><dd class="font-medium">{{ $order->product->name }}</dd></div>
                <div class="flex flex-wrap justify-between gap-2 py-3"><dt data-id="Tanggal kunjungan" data-en="Visit date">Tanggal kunjungan</dt><dd class="font-medium">{{ $order->dailyQuota->visit_date->format('d/m/Y') }}</dd></div>
                <div class="flex flex-wrap justify-between gap-2 py-3"><dt data-id="Jumlah tiket" data-en="Ticket quantity">Jumlah tiket</dt><dd class="font-medium">{{ $order->quantity }}</dd></div>
                <div class="flex flex-wrap justify-between gap-2 py-3"><dt data-id="Harga per tiket" data-en="Price per ticket">Harga per tiket</dt><dd class="font-medium">Rp{{ number_format((float) $order->unit_price, 0, ',', '.') }}</dd></div>
                <div class="flex flex-wrap justify-between gap-2 py-3 text-lg font-semibold"><dt data-id="Total" data-en="Total">Total</dt><dd>Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</dd></div>
                <div class="flex flex-wrap justify-between gap-2 py-3"><dt data-id="Status" data-en="Status">Status</dt><dd class="font-medium" data-id="Menunggu pembayaran" data-en="Awaiting payment">Menunggu pembayaran</dd></div>
            </dl>
            @if ($order->status === 'menunggu_pembayaran' && ! $order->expires_at?->isPast())
                @error('payment')<p class="mt-5 rounded-lg bg-amber-50 p-4 text-sm leading-6 text-amber-950" role="alert">{{ $message }}</p>@enderror
                <form method="POST" action="{{ route('orders.payments.store', $order) }}" class="mt-5">
                    @csrf
                    <button type="submit" class="inline-flex rounded-lg bg-[var(--park-green)] px-5 py-3 font-semibold text-white focus:outline-none focus:ring-2 focus:ring-[var(--park-green)] focus:ring-offset-2" data-id="Bayar sekarang" data-en="Pay now">Bayar sekarang</button>
                </form>
            @else
                <p class="mt-5 rounded-lg bg-amber-50 p-4 text-sm leading-6 text-amber-950" role="status" data-id="Pesanan ini tidak dapat dibayar saat ini." data-en="This order cannot be paid right now.">Pesanan ini tidak dapat dibayar saat ini.</p>
            @endif
            <a href="{{ route('catalog.index') }}" class="mt-5 inline-flex rounded-lg border border-[var(--park-green)] px-4 py-2 font-medium text-[var(--park-green)] underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="Kembali ke katalog" data-en="Back to catalog">Kembali ke katalog</a>
        </section>
    </main>
    <script>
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
        });
    </script>
</body>
</html>
