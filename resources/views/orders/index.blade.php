<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title data-id="Riwayat pesanan - The Nice Park Rumpin" data-en="Order history - The Nice Park Rumpin">Riwayat pesanan - The Nice Park Rumpin</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>:root { --park-green:#356B45; --park-paper:#F7F5ED; } body { background:var(--park-paper); color:#1d2b21; font-family:'Instrument Sans',ui-sans-serif,system-ui,sans-serif; }</style>
</head>
<body class="account-shell min-h-screen antialiased">
    @include('partials.customer-navigation')
    <header class="border-b border-[#dfe7db] bg-white">
        <nav class="mx-auto flex max-w-4xl items-center justify-between px-5 py-4 sm:px-8" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="flex items-center gap-3"><img src="{{ asset('assets/brand/logo/logo.svg') }}" alt="Logo The Nice Park Rumpin" class="h-11 w-11 rounded-full object-contain"><span class="text-sm font-semibold">The Nice Park<br>Rumpin</span></a>
            <div class="flex items-center gap-5">
                <a href="{{ route('orders.index') }}" aria-current="page" class="text-sm font-semibold text-[var(--park-green)] underline underline-offset-4" data-id="Pesanan" data-en="Orders">Pesanan</a>
                <a href="{{ route('school-requests.index') }}" class="text-sm font-medium text-[var(--park-green)] underline underline-offset-4" data-id="Permintaan sekolah" data-en="School requests">Permintaan sekolah</a>
                <button type="button" id="language-toggle" aria-label="Ganti bahasa ke English" aria-pressed="false" class="rounded px-1 py-1 underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="ID" data-en="EN">ID</button>
            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-4xl px-5 py-10 sm:px-8 sm:py-14">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-[var(--park-green)]" data-id="Akun pengunjung" data-en="Visitor account">Akun pengunjung</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl" data-id="Riwayat pesanan" data-en="Order history">Riwayat pesanan</h1>
                <p class="mt-2 max-w-2xl leading-6 text-slate-600" data-id="Lihat status dan rincian pesanan tiketmu." data-en="Review the status and details of your ticket orders.">Lihat status dan rincian pesanan tiketmu.</p>
            </div>
            <a href="{{ route('catalog.index') }}" class="inline-flex rounded-lg bg-[var(--park-green)] px-4 py-2.5 font-semibold text-white hover:bg-[#285539] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)] focus:ring-offset-2" data-id="Lihat tiket dan paket" data-en="Browse tickets and packages">Lihat tiket dan paket</a>
        </div>

        @if ($orders->isEmpty())
            <section class="mt-8 rounded-2xl border border-[#dfe7db] bg-white p-8 text-center shadow-sm sm:p-12">
                <h2 class="text-xl font-semibold" data-id="Belum ada pesanan" data-en="No orders yet">Belum ada pesanan</h2>
                <p class="mx-auto mt-2 max-w-md leading-6 text-slate-600" data-id="Pesanan yang kamu buat akan muncul di sini." data-en="Orders you place will appear here.">Pesanan yang kamu buat akan muncul di sini.</p>
                <a href="{{ route('catalog.index') }}" class="mt-5 inline-flex font-semibold text-[var(--park-green)] underline underline-offset-4" data-id="Jelajahi tiket" data-en="Browse tickets">Jelajahi tiket</a>
            </section>
        @else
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
            @endphp
            <div class="mt-8 space-y-4">
                @foreach ($orders as $order)
                    @php
                        [$orderStatusId, $orderStatusEn] = $orderLabels[$order->status] ?? [$order->status, $order->status];
                        [$paymentStatusId, $paymentStatusEn] = $paymentLabels[$order->latestPayment?->status] ?? ['Belum ada pembayaran', 'No payment yet'];
                        $statusClass = match ($order->status) {
                            'dibayar', 'selesai' => 'bg-green-50 text-green-900',
                            'menunggu_pembayaran' => 'bg-amber-50 text-amber-950',
                            'dibatalkan', 'kedaluwarsa' => 'bg-slate-100 text-slate-800',
                            default => 'bg-slate-100 text-slate-800',
                        };
                    @endphp
                    <article class="rounded-2xl border border-[#dfe7db] bg-white p-5 shadow-sm sm:p-7">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500" data-id="Kode pesanan" data-en="Booking code">Kode pesanan</p>
                                <h2 class="mt-1 break-all text-lg font-semibold">{{ $order->booking_code }}</h2>
                            </div>
                            <span class="rounded-full px-3 py-1.5 text-sm font-semibold {{ $statusClass }}" data-id="{{ $orderStatusId }}" data-en="{{ $orderStatusEn }}">{{ $orderStatusId }}</span>
                        </div>
                        <dl class="mt-5 grid gap-x-8 gap-y-4 border-t border-slate-100 pt-5 sm:grid-cols-2">
                            <div><dt class="text-sm text-slate-600" data-id="Produk" data-en="Product">Produk</dt><dd class="mt-1 font-medium">{{ $order->product->name }}</dd></div>
                            <div><dt class="text-sm text-slate-600" data-id="Tanggal kunjungan" data-en="Visit date">Tanggal kunjungan</dt><dd class="mt-1 font-medium">{{ $order->dailyQuota->visit_date->format('d/m/Y') }}</dd></div>
                            <div><dt class="text-sm text-slate-600" data-id="{{ $order->product->category === 'paket_rombongan' ? 'Jumlah peserta' : 'Jumlah orang' }}" data-en="{{ $order->product->category === 'paket_rombongan' ? 'Participants' : 'Visitors' }}">{{ $order->product->category === 'paket_rombongan' ? 'Jumlah peserta' : 'Jumlah orang' }}</dt><dd class="mt-1 font-medium">{{ $order->quantity }}</dd></div>
                            <div><dt class="text-sm text-slate-600" data-id="Total pesanan" data-en="Order total">Total pesanan</dt><dd class="mt-1 font-semibold">Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</dd></div>
                        </dl>
                        <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
                            <p class="text-sm text-slate-600"><span data-id="Status pembayaran:" data-en="Payment status:">Status pembayaran:</span> <span class="font-semibold text-slate-900" data-id="{{ $paymentStatusId }}" data-en="{{ $paymentStatusEn }}">{{ $paymentStatusId }}</span></p>
                            <a href="{{ route('orders.show', $order) }}" class="inline-flex items-center font-semibold text-[var(--park-green)] underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="Lihat detail pesanan" data-en="View order details">Lihat detail pesanan</a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($orders->hasPages())
                <nav class="mt-8 flex items-center justify-between gap-4" aria-label="Navigasi halaman riwayat pesanan" data-aria-id="Navigasi halaman riwayat pesanan" data-aria-en="Order history pages">
                    @if ($orders->previousPageUrl())
                        <a href="{{ $orders->previousPageUrl() }}" class="rounded-lg border border-[var(--park-green)] px-4 py-2 font-medium text-[var(--park-green)] underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="Sebelumnya" data-en="Previous">Sebelumnya</a>
                    @else
                        <span class="rounded-lg border border-slate-300 px-4 py-2 text-slate-500" aria-disabled="true" data-id="Sebelumnya" data-en="Previous">Sebelumnya</span>
                    @endif
                    <span class="text-sm text-slate-600"><span data-id="Halaman" data-en="Page">Halaman</span> {{ $orders->currentPage() }} <span data-id="dari" data-en="of">dari</span> {{ $orders->lastPage() }}</span>
                    @if ($orders->nextPageUrl())
                        <a href="{{ $orders->nextPageUrl() }}" class="rounded-lg border border-[var(--park-green)] px-4 py-2 font-medium text-[var(--park-green)] underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="Selanjutnya" data-en="Next">Selanjutnya</a>
                    @else
                        <span class="rounded-lg border border-slate-300 px-4 py-2 text-slate-500" aria-disabled="true" data-id="Selanjutnya" data-en="Next">Selanjutnya</span>
                    @endif
                </nav>
            @endif
        @endif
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
            document.querySelectorAll('[data-aria-id][data-aria-en]').forEach((element) => {
                element.setAttribute('aria-label', isEnglish ? element.dataset.ariaEn : element.dataset.ariaId);
            });
        });
    </script>
</body>
</html>
