<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title data-id="Detail Pesanan {{ $order->booking_code }} - {{ config('app.name') }}" data-en="Order Details {{ $order->booking_code }} - {{ config('app.name') }}">Detail Pesanan {{ $order->booking_code }} - {{ config('app.name') }}</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        :root {
            --park-green: #356B45;
            --park-paper: #F7F5ED;
            --park-ink: #1d2b21;
            --park-border: #dfe7db;
        }
        body {
            background: var(--park-paper);
            color: var(--park-ink);
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
        }
    </style>
</head>
<body class="management-shell min-h-screen antialiased">
    @include('management.partials.sidebar')
    <header class="border-b border-[var(--park-border)] bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-5 py-4 sm:px-8">
            <a href="{{ route('management.dashboard') }}" class="flex items-center gap-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]">
                <img src="{{ asset('assets/brand/logo/logo.svg') }}" alt="Logo The Nice Park Rumpin" class="h-11 w-11 rounded-full object-contain">
                <span class="text-sm font-semibold leading-tight">The Nice Park<br>Rumpin</span>
            </a>
            <nav class="flex flex-wrap items-center gap-3 sm:gap-4" aria-label="Navigasi pengelola" data-aria-id="Navigasi pengelola" data-aria-en="Management navigation">
                <a href="{{ route('management.dashboard') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)] hover:underline underline-offset-4" data-id="Dashboard" data-en="Dashboard">Dashboard</a>
                <a href="{{ route('management.orders.index') }}" aria-current="page" class="text-sm font-semibold text-[var(--park-green)] underline underline-offset-4" data-id="Pesanan" data-en="Orders">Pesanan</a>
                <a href="{{ route('management.payments.index') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)] hover:underline underline-offset-4" data-id="Pembayaran" data-en="Payments">Pembayaran</a>
                <a href="{{ route('management.school-requests.index') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)] hover:underline underline-offset-4" data-id="Permintaan sekolah" data-en="School requests">Permintaan sekolah</a>
                <button type="button" id="language-toggle" aria-label="Ganti bahasa ke English" aria-pressed="false" class="rounded-md border border-[var(--park-border)] px-2.5 py-1 text-sm font-semibold text-[var(--park-green)] hover:bg-[#eaf2e8] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="ID" data-en="EN">ID</button>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="rounded-lg bg-[var(--park-green)] px-3.5 py-1.5 text-sm font-semibold text-white hover:bg-[#2a5637]" data-id="Keluar" data-en="Log out">Keluar</button>
                </form>
            </nav>
        </div>
    </header>

    @php
        [$catId, $catEn] = match ($order->product->category) {
            'tiket_umum' => ['Tiket umum', 'General admission'],
            'paket_rombongan' => ['Paket rombongan', 'Group package'],
            'paket_sekolah' => ['Paket sekolah', 'School package'],
            default => [$order->product->category, $order->product->category],
        };
        [$statusId, $statusEn] = match ($order->status) {
            'menunggu_pembayaran' => ['Menunggu pembayaran', 'Awaiting payment'],
            'dibayar' => ['Dibayar', 'Paid'],
            'selesai' => ['Selesai', 'Completed'],
            'dibatalkan' => ['Dibatalkan', 'Cancelled'],
            'kedaluwarsa' => ['Kedaluwarsa', 'Expired'],
            default => [$order->status, $order->status],
        };
    @endphp

    <main class="mx-auto max-w-5xl px-5 py-8 sm:px-8 sm:py-10">
        <a href="{{ route('management.orders.index') }}" class="text-sm font-medium text-[var(--park-green)] underline underline-offset-4" data-id="← Kembali ke daftar pesanan" data-en="← Back to order list">← Kembali ke daftar pesanan</a>

        <section class="mt-6 rounded-2xl border border-[var(--park-border)] bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.15em] text-[var(--park-green)]" data-id="Detail Pesanan" data-en="Order Details">Detail Pesanan</p>
                    <h1 class="mt-1 break-all font-mono text-2xl font-semibold text-slate-900">{{ $order->booking_code }}</h1>
                    <p class="mt-1 text-sm text-slate-600">{{ $order->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
                </div>
                <span class="rounded-full bg-[#eaf2e8] px-3 py-1.5 text-sm font-semibold text-[var(--park-green)]" data-id="{{ $statusId }}" data-en="{{ $statusEn }}">{{ $statusId }}</span>
            </div>

            <dl class="mt-6 grid gap-5 border-t border-slate-100 pt-5 text-sm sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <dt class="text-slate-600" data-id="Pemesan" data-en="Customer">Pemesan</dt>
                    <dd class="mt-1 font-semibold text-slate-900">{{ $order->user->name }}</dd>
                    <dd class="text-xs text-slate-600">{{ $order->user->email }}</dd>
                </div>
                <div>
                    <dt class="text-slate-600" data-id="Produk & kategori" data-en="Product & category">Produk &amp; kategori</dt>
                    <dd class="mt-1 font-semibold text-slate-900">{{ $order->product->name }}</dd>
                    <dd class="text-xs text-slate-600" data-id="{{ $catId }}" data-en="{{ $catEn }}">{{ $catId }}</dd>
                </div>
                <div>
                    <dt class="text-slate-600" data-id="Tanggal kunjungan" data-en="Visit date">Tanggal kunjungan</dt>
                    <dd class="mt-1 font-semibold text-slate-900">{{ $order->dailyQuota->visit_date->format('d/m/Y') }}</dd>
                </div>
                <div>
                    <dt class="text-slate-600" data-id="Jumlah peserta" data-en="Participants">Jumlah peserta</dt>
                    <dd class="mt-1 font-semibold text-slate-900">{{ $order->quantity }}</dd>
                </div>
                <div>
                    <dt class="text-slate-600" data-id="Harga satuan (snapshot)" data-en="Unit price (snapshot)">Harga satuan (snapshot)</dt>
                    <dd class="mt-1 font-semibold text-slate-900">Rp{{ number_format((float) $order->unit_price, 0, ',', '.') }}</dd>
                </div>
                <div>
                    <dt class="text-slate-600" data-id="Total tagihan" data-en="Total amount">Total tagihan</dt>
                    <dd class="mt-1 text-base font-semibold text-[var(--park-green)]">Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</dd>
                </div>
            </dl>

            @if ($order->schoolRequest)
                <div class="mt-5 border-t border-slate-100 pt-4 text-sm">
                    <span class="text-slate-600" data-id="Permintaan sekolah terkait:" data-en="Linked school request:">Permintaan sekolah terkait:</span>
                    <a href="{{ route('management.school-requests.show', $order->schoolRequest) }}" class="ml-1 font-semibold text-[var(--park-green)] underline underline-offset-4">{{ $order->schoolRequest->school_name }}</a>
                </div>
            @endif
        </section>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <section aria-labelledby="payments-heading" class="rounded-2xl border border-[var(--park-border)] bg-white p-6 shadow-sm">
                <h2 id="payments-heading" class="text-lg font-semibold" data-id="Riwayat Pembayaran" data-en="Payment History">Riwayat Pembayaran</h2>
                @if ($order->payments->isEmpty())
                    <p class="mt-3 text-sm text-slate-600" data-id="Belum ada percobaan pembayaran." data-en="No payment attempts recorded yet.">Belum ada percobaan pembayaran.</p>
                @else
                    <ul class="mt-4 divide-y divide-slate-100 text-sm">
                        @foreach ($order->payments as $payment)
                            @php
                                [$payStatusId, $payStatusEn] = match ($payment->status) {
                                    'pending' => ['Menunggu', 'Pending'],
                                    'berhasil' => ['Berhasil', 'Paid'],
                                    'gagal' => ['Gagal', 'Failed'],
                                    'kedaluwarsa' => ['Kedaluwarsa', 'Expired'],
                                    default => [$payment->status, $payment->status],
                                };
                            @endphp
                            <li class="py-3 first:pt-0 last:pb-0">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="font-mono text-xs font-semibold text-slate-900">{{ $payment->midtrans_order_id }}</span>
                                    <span class="rounded-full bg-[#eaf2e8] px-2.5 py-0.5 text-xs font-semibold text-[var(--park-green)]" data-id="{{ $payStatusId }}" data-en="{{ $payStatusEn }}">{{ $payStatusId }}</span>
                                </div>
                                <p class="mt-1 text-xs text-slate-600">
                                    Rp{{ number_format((float) $payment->gross_amount, 0, ',', '.') }}
                                    @if ($payment->payment_method) · {{ $payment->payment_method }} @endif
                                    @if ($payment->verification_type) · {{ $payment->verification_type }} @endif
                                </p>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <div class="mt-5 border-t border-slate-100 pt-4 text-sm">
                    <p class="font-semibold text-slate-800" data-id="Status E-Ticket" data-en="E-Ticket Status">Status E-Ticket</p>
                    @if ($order->eTicket)
                        <p class="mt-1 text-xs text-[var(--park-green)]">
                            <span data-id="Diterbitkan pada" data-en="Issued at">Diterbitkan pada</span> {{ $order->eTicket->issued_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                            @if ($order->eTicket->used_at)
                                · <span data-id="Sudah digunakan" data-en="Used">Sudah digunakan</span> ({{ $order->eTicket->used_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB)
                            @endif
                        </p>
                    @else
                        <p class="mt-1 text-xs text-slate-600" data-id="Belum diterbitkan." data-en="Not issued yet.">Belum diterbitkan.</p>
                    @endif
                </div>
            </section>

            <section aria-labelledby="timeline-heading" class="rounded-2xl border border-[var(--park-border)] bg-white p-6 shadow-sm">
                <h2 id="timeline-heading" class="text-lg font-semibold" data-id="Linimasa Status" data-en="Status Timeline">Linimasa Status</h2>
                @if ($order->statusLogs->isEmpty())
                    <p class="mt-3 text-sm text-slate-600" data-id="Belum ada riwayat status." data-en="No status history yet.">Belum ada riwayat status.</p>
                @else
                    <ol class="mt-4 space-y-3 text-sm">
                        @foreach ($order->statusLogs as $log)
                            @php
                                [$logId, $logEn] = match ($log->status) {
                                    'menunggu_pembayaran' => ['Menunggu pembayaran', 'Awaiting payment'],
                                    'dibayar' => ['Dibayar', 'Paid'],
                                    'selesai' => ['Selesai', 'Completed'],
                                    'dibatalkan' => ['Dibatalkan', 'Cancelled'],
                                    'kedaluwarsa' => ['Kedaluwarsa', 'Expired'],
                                    default => [$log->status, $log->status],
                                };
                            @endphp
                            <li class="border-l-2 border-[var(--park-green)] pl-3">
                                <p class="font-semibold text-slate-900" data-id="{{ $logId }}" data-en="{{ $logEn }}">{{ $logId }}</p>
                                <p class="text-xs text-slate-600">{{ $log->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
                                @if ($log->note)
                                    <p class="mt-0.5 text-xs text-slate-700">{{ $log->note }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                @endif
            </section>
        </div>
    </main>

    <script>
        const languageToggle = document.getElementById('language-toggle');
        if (languageToggle) {
            languageToggle.addEventListener('click', (event) => {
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
        }
    </script>
</body>
</html>
