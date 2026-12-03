<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title data-id="Detail pesanan - The Nice Park Rumpin" data-en="Order details - The Nice Park Rumpin">Detail pesanan - The Nice Park Rumpin</title>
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
        <section class="rounded-2xl border border-[#dfe7db] bg-white p-6 shadow-sm sm:p-9">
            @if (session('status'))<p role="status" class="mb-5 rounded-lg bg-emerald-50 p-4 text-sm text-emerald-900">{{ session('status') }}</p>@endif
            @php
                $orderLabels = [
                    'menunggu_pembayaran' => ['Menunggu pembayaran', 'Awaiting payment'],
                    'dibayar' => ['Dibayar', 'Paid'],
                    'selesai' => ['Selesai', 'Completed'],
                    'dibatalkan' => ['Dibatalkan', 'Cancelled'],
                    'kedaluwarsa' => ['Kedaluwarsa', 'Expired'],
                ];
                $paymentLabels = [
                    'pending' => ['Menunggu', 'Pending'],
                    'berhasil' => ['Berhasil', 'Successful'],
                    'gagal' => ['Gagal', 'Failed'],
                    'kedaluwarsa' => ['Kedaluwarsa', 'Expired'],
                ];
                [$orderStatusId, $orderStatusEn] = $orderLabels[$order->status] ?? [$order->status, $order->status];
                [$paymentStatusId, $paymentStatusEn] = $paymentLabels[$order->latestPayment?->status] ?? ['Belum ada pembayaran', 'No payment yet'];
            @endphp
            <p class="text-sm font-semibold text-[var(--park-green)]" data-id="Pesanan pengunjung" data-en="Visitor order">Pesanan pengunjung</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight" data-id="Detail pesanan" data-en="Order details">Detail pesanan</h1>
            <p class="mt-2 text-slate-700" data-id="Kode pesanan: {{ $order->booking_code }}" data-en="Booking code: {{ $order->booking_code }}">Kode pesanan: {{ $order->booking_code }}</p>
            <h2 class="mt-6 text-lg font-semibold" data-id="Rincian biaya" data-en="Cost breakdown">Rincian biaya</h2>
            <dl class="mt-6 divide-y divide-slate-200 rounded-xl border border-slate-200 px-4">
                <div class="flex flex-wrap justify-between gap-2 py-3"><dt data-id="Produk" data-en="Product">Produk</dt><dd class="font-medium">{{ $order->product->name }}</dd></div>
                <div class="flex flex-wrap justify-between gap-2 py-3"><dt data-id="Tanggal kunjungan" data-en="Visit date">Tanggal kunjungan</dt><dd class="font-medium">{{ $order->dailyQuota->visit_date->format('d/m/Y') }}</dd></div>
                <div class="flex flex-wrap justify-between gap-2 py-3"><dt data-id="{{ $order->product->category === 'tiket_umum' ? 'Jumlah tiket' : 'Jumlah peserta' }}" data-en="{{ $order->product->category === 'tiket_umum' ? 'Ticket quantity' : 'Participants' }}">{{ $order->product->category === 'tiket_umum' ? 'Jumlah tiket' : 'Jumlah peserta' }}</dt><dd class="font-medium">{{ $order->quantity }}</dd></div>
                <div class="flex flex-wrap justify-between gap-2 py-3"><dt data-id="{{ $order->product->category === 'tiket_umum' ? 'Harga per tiket' : 'Harga per peserta' }}" data-en="{{ $order->product->category === 'tiket_umum' ? 'Price per ticket' : 'Price per participant' }}">{{ $order->product->category === 'tiket_umum' ? 'Harga per tiket' : 'Harga per peserta' }}</dt><dd class="font-medium">Rp{{ number_format((float) $order->unit_price, 0, ',', '.') }}</dd></div>
                <div class="flex flex-wrap justify-between gap-2 py-3"><dt data-id="Perhitungan" data-en="Calculation">Perhitungan</dt><dd class="font-medium">{{ $order->quantity }} × Rp{{ number_format((float) $order->unit_price, 0, ',', '.') }}</dd></div>
                <div class="flex flex-wrap justify-between gap-2 py-3 text-lg font-semibold"><dt data-id="Total" data-en="Total">Total</dt><dd>Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</dd></div>
                <div class="flex flex-wrap justify-between gap-2 py-3"><dt data-id="Status pesanan" data-en="Order status">Status pesanan</dt><dd class="font-semibold" data-id="{{ $orderStatusId }}" data-en="{{ $orderStatusEn }}">{{ $orderStatusId }}</dd></div>
                <div class="flex flex-wrap justify-between gap-2 py-3"><dt data-id="Status pembayaran" data-en="Payment status">Status pembayaran</dt><dd class="font-medium" data-id="{{ $paymentStatusId }}" data-en="{{ $paymentStatusEn }}">{{ $paymentStatusId }}</dd></div>
            </dl>
            @if ($order->status === 'menunggu_pembayaran' && $order->expires_at)
                <p class="mt-4 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-950"><span data-id="Batas pembayaran:" data-en="Payment deadline:">Batas pembayaran:</span> <time datetime="{{ $order->expires_at->toIso8601String() }}">{{ $order->expires_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</time></p>
            @endif
            @if ($order->eTicket && in_array($order->status, ['dibayar', 'selesai'], true))
                <div class="mt-5 flex flex-wrap items-center justify-between gap-4 rounded-xl border border-green-200 bg-green-50 p-4">
                    <div><h2 class="font-semibold text-green-950" data-id="E-ticket siap" data-en="E-ticket ready">E-ticket siap</h2><p class="mt-1 text-sm text-green-900" data-id="Unduh PNG berisi QR dan rincian kunjungan." data-en="Download the PNG with your QR code and visit details.">Unduh PNG berisi QR dan rincian kunjungan.</p></div>
                    <a href="{{ route('tickets.download', $order->eTicket) }}" class="inline-flex rounded-lg bg-[var(--park-green)] px-4 py-2.5 font-semibold text-white hover:bg-[#285539] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)] focus:ring-offset-2" data-id="Unduh e-ticket PNG" data-en="Download e-ticket PNG">Unduh e-ticket PNG</a>
                </div>
            @endif
            <section class="mt-8 border-t border-slate-200 pt-6" aria-labelledby="timeline-title">
                <h2 id="timeline-title" class="text-xl font-semibold" data-id="Riwayat status" data-en="Status timeline">Riwayat status</h2>
                <ol class="mt-4 space-y-4">
                    @foreach ($order->statusLogs as $log)
                        @php([$logStatusId, $logStatusEn] = $orderLabels[$log->status] ?? [$log->status, $log->status])
                        <li class="flex gap-3"><span class="mt-1.5 h-3 w-3 shrink-0 rounded-full bg-[var(--park-green)] ring-4 ring-green-50" aria-hidden="true"></span><div><p class="font-medium" data-id="{{ $logStatusId }}" data-en="{{ $logStatusEn }}">{{ $logStatusId }}</p><time class="mt-1 block text-sm text-slate-600" datetime="{{ $log->created_at->toIso8601String() }}">{{ $log->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</time></div></li>
                    @endforeach
                </ol>
            </section>
            @if ($order->status === 'menunggu_pembayaran' && ! $order->expires_at?->isPast() && $canContinueToPayment)
                @if (session('payment_status_message'))
                    @php($paymentStatusMessage = session('payment_status_message'))
                    <p class="mt-5 rounded-lg bg-amber-50 p-4 text-sm leading-6 text-amber-950" role="status" data-id="{{ $paymentStatusMessage['id'] }}" data-en="{{ $paymentStatusMessage['en'] }}">{{ $paymentStatusMessage['id'] }}</p>
                @endif
                @error('payment')<p class="mt-5 rounded-lg bg-amber-50 p-4 text-sm leading-6 text-amber-950" role="alert">{{ $message }}</p>@enderror
                <form method="POST" action="{{ route('orders.payments.store', $order) }}" class="mt-5">
                    @csrf
                    <button type="submit" class="inline-flex rounded-lg bg-[var(--park-green)] px-5 py-3 font-semibold text-white focus:outline-none focus:ring-2 focus:ring-[var(--park-green)] focus:ring-offset-2" data-id="Lanjutkan pembayaran" data-en="Continue to payment">Lanjutkan pembayaran</button>
                </form>
                @if ($order->latestPayment?->status !== 'pending')
                    <form method="POST" action="{{ route('orders.cancel', $order) }}" class="mt-3">
                        @csrf
                        <button type="submit" class="inline-flex rounded-lg border border-red-700 px-5 py-3 font-semibold text-red-800 underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-red-700 focus:ring-offset-2" data-id="Batalkan pesanan" data-en="Cancel order">Batalkan pesanan</button>
                    </form>
                @endif
                @if ($order->latestPayment)
                    <form method="POST" action="{{ route('orders.payments.status', $order) }}" class="mt-3">
                        @csrf
                        <button type="submit" class="inline-flex rounded-lg border border-[var(--park-green)] px-5 py-3 font-semibold text-[var(--park-green)] underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-[var(--park-green)] focus:ring-offset-2" data-id="Periksa status pembayaran" data-en="Check payment status">Periksa status pembayaran</button>
                    </form>
                @endif
            @elseif (! in_array($order->status, ['dibayar', 'selesai'], true))
                <p class="mt-5 rounded-lg bg-amber-50 p-4 text-sm leading-6 text-amber-950" role="status" data-id="Pesanan ini tidak dapat dibayar saat ini." data-en="This order cannot be paid right now.">Pesanan ini tidak dapat dibayar saat ini.</p>
                @if ($order->status === 'menunggu_pembayaran' && $order->latestPayment?->status !== 'pending')
                    <form method="POST" action="{{ route('orders.cancel', $order) }}" class="mt-3">
                        @csrf
                        <button type="submit" class="inline-flex rounded-lg border border-red-700 px-5 py-3 font-semibold text-red-800 underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-red-700 focus:ring-offset-2" data-id="Batalkan pesanan" data-en="Cancel order">Batalkan pesanan</button>
                    </form>
                @endif
            @endif
            <div class="mt-5 flex flex-wrap gap-5"><a href="{{ route('orders.index') }}" class="inline-flex font-medium text-[var(--park-green)] underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="Kembali ke riwayat pesanan" data-en="Back to order history">Kembali ke riwayat pesanan</a><a href="{{ route('catalog.index') }}" class="inline-flex font-medium text-[var(--park-green)] underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="Kembali ke katalog" data-en="Back to catalog">Kembali ke katalog</a></div>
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
