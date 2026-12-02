<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title data-id="Area Pengelola - {{ config('app.name') }}" data-en="Management Area - {{ config('app.name') }}">Area Pengelola - {{ config('app.name') }}</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        :root {
            --park-green: #356B45;
            --park-leaf: #78A66A;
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
<body class="min-h-screen antialiased">
    <header class="border-b border-[var(--park-border)] bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-5 py-4 sm:px-8">
            <a href="{{ route('management.dashboard') }}" class="flex items-center gap-3 focus:outline-none focus:ring-2 focus:ring-[var(--park-green)] rounded-lg">
                <img src="{{ asset('assets/brand/logo/logo.svg') }}" alt="Logo The Nice Park Rumpin" class="h-11 w-11 rounded-full object-contain">
                <span class="text-sm font-semibold leading-tight">The Nice Park<br>Rumpin</span>
            </a>
            <nav class="flex flex-wrap items-center gap-3 sm:gap-4" aria-label="Navigasi pengelola" data-aria-id="Navigasi pengelola" data-aria-en="Management navigation">
                <a href="{{ route('management.dashboard') }}" aria-current="page" class="text-sm font-semibold text-[var(--park-green)] underline underline-offset-4" data-id="Dashboard" data-en="Dashboard">Dashboard</a>
                <a href="{{ route('management.orders.index') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)] hover:underline underline-offset-4" data-id="Pesanan" data-en="Orders">Pesanan</a>
                <a href="{{ route('management.payments.index') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)] hover:underline underline-offset-4" data-id="Pembayaran" data-en="Payments">Pembayaran</a>
                <a href="{{ route('management.tickets.validation') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)] hover:underline underline-offset-4" data-id="Validasi tiket" data-en="Validate tickets">Validasi tiket</a>
                <a href="{{ route('management.school-requests.index') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)] hover:underline underline-offset-4" data-id="Permintaan sekolah" data-en="School requests">Permintaan sekolah</a>
                @if ($user->role === 'admin')
                    <a href="{{ route('management.staff.index') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)] hover:underline underline-offset-4" data-id="Akun petugas" data-en="Staff accounts">Akun petugas</a>
                    <a href="{{ route('management.tickets.index') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)] hover:underline underline-offset-4" data-id="Tiket" data-en="Tickets">Tiket</a>
                    <a href="{{ route('management.packages.index') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)] hover:underline underline-offset-4" data-id="Paket" data-en="Packages">Paket</a>
                    <a href="{{ route('management.quotas.index') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)] hover:underline underline-offset-4" data-id="Kuota tanggal" data-en="Daily quotas">Kuota tanggal</a>
                    <a href="{{ route('management.holidays.index') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)] hover:underline underline-offset-4" data-id="Hari libur" data-en="Holidays">Hari libur</a>
                    <a href="{{ route('management.reports.index') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)] hover:underline underline-offset-4" data-id="Laporan" data-en="Reports">Laporan</a>
                    <a href="{{ route('management.content.index') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)] hover:underline underline-offset-4" data-id="Konten situs" data-en="Site content">Konten situs</a>
                @endif
                <button type="button" id="language-toggle" aria-label="Ganti bahasa ke English" aria-pressed="false" class="rounded-md border border-[var(--park-border)] px-2.5 py-1 text-sm font-semibold text-[var(--park-green)] hover:bg-[#eaf2e8] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="ID" data-en="EN">ID</button>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="rounded-lg bg-[var(--park-green)] px-3.5 py-1.5 text-sm font-semibold text-white hover:bg-[#2a5637] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)] focus:ring-offset-2" data-id="Keluar" data-en="Log out">Keluar</button>
                </form>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-5 py-8 sm:px-8 sm:py-10">
        @if (session('status'))
            <p role="status" class="mb-6 rounded-xl border border-[#c5dcc2] bg-[#eaf2e8] px-4 py-3 text-sm font-medium text-[var(--park-green)]">{{ session('status') }}</p>
        @endif

        @if (session('error') || $errors->any())
            <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <p class="font-semibold" data-id="Terjadi kendala saat memuat data dashboard." data-en="An issue occurred while loading dashboard data.">Terjadi kendala saat memuat data dashboard.</p>
                @if (session('error'))
                    <p class="mt-1">{{ session('error') }}</p>
                @endif
            </div>
        @endif

        <section class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.15em] text-[var(--park-green)]" data-id="Area Pengelola" data-en="Management Area">Area Pengelola</p>
                <h1 class="mt-1.5 text-2xl font-semibold tracking-tight sm:text-3xl" data-id="{{ $user->role === 'admin' ? 'Dashboard Admin' : 'Dashboard Petugas' }}" data-en="{{ $user->role === 'admin' ? 'Admin Dashboard' : 'Petugas Dashboard' }}">{{ $user->role === 'admin' ? 'Dashboard Admin' : 'Dashboard Petugas' }}</h1>
                <p class="mt-1.5 text-sm text-slate-600">
                    <span data-id="Halo," data-en="Hello,">Halo,</span>
                    <span class="font-medium text-slate-900">{{ $user->name }}</span>.
                    <span data-id="Anda masuk sebagai" data-en="Signed in as">Anda masuk sebagai</span>
                    <span class="inline-flex items-center rounded-full bg-[#eaf2e8] px-2.5 py-0.5 text-xs font-semibold uppercase tracking-wide text-[var(--park-green)]">{{ $user->role }}</span>.
                </p>
            </div>
            <a href="{{ url()->current() }}" data-dashboard-refresh class="inline-flex items-center rounded-lg border border-[var(--park-green)] bg-white px-4 py-2 text-sm font-semibold text-[var(--park-green)] hover:bg-[#eaf2e8] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="Muat ulang ringkasan" data-en="Refresh summary">Muat ulang ringkasan</a>
        </section>

        <div id="dashboard-loading-indicator" aria-live="polite" class="mt-4 hidden rounded-xl border border-[var(--park-border)] bg-white px-4 py-3 text-sm text-slate-700" data-id="Memuat ulang ringkasan operasional..." data-en="Refreshing operational summary...">Memuat ulang ringkasan operasional...</div>

        @if ($user->role === 'admin' && $adminMetrics !== null)

            <section aria-labelledby="summary-heading" class="mt-7">
                <h2 id="summary-heading" class="sr-only" data-id="Ringkasan operasional admin" data-en="Admin operational summary">Ringkasan operasional admin</h2>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <article class="rounded-2xl border border-[var(--park-border)] bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-slate-600" data-id="Ringkasan pesanan" data-en="Order summary">Ringkasan pesanan</p>
                        <p class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">{{ number_format($adminMetrics['totalOrders'], 0, ',', '.') }}</p>
                        <dl class="mt-4 space-y-1 border-t border-slate-100 pt-3 text-xs text-slate-600">
                            <div class="flex justify-between gap-2">
                                <dt data-id="Dibayar / Selesai" data-en="Paid / Completed">Dibayar / Selesai</dt>
                                <dd class="font-semibold text-[var(--park-green)]">{{ $adminMetrics['paidOrdersCount'] }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt data-id="Menunggu pembayaran" data-en="Awaiting payment">Menunggu pembayaran</dt>
                                <dd class="font-semibold text-amber-700">{{ $adminMetrics['pendingPaymentOrdersCount'] }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt data-id="Dibatalkan / Kedaluwarsa" data-en="Cancelled / Expired">Dibatalkan / Kedaluwarsa</dt>
                                <dd class="font-semibold text-slate-700">{{ $adminMetrics['closedOrdersCount'] }}</dd>
                            </div>
                        </dl>
                    </article>

                    <article class="rounded-2xl border border-[var(--park-border)] bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-slate-600" data-id="Pendapatan terverifikasi" data-en="Verified revenue">Pendapatan terverifikasi</p>
                        <p class="mt-2 text-2xl font-semibold tracking-tight text-[var(--park-green)] sm:text-3xl">Rp{{ number_format($adminMetrics['verifiedRevenue'], 0, ',', '.') }}</p>
                        <p class="mt-4 border-t border-slate-100 pt-3 text-xs text-slate-600">
                            <span data-id="Dari" data-en="From">Dari</span>
                            <span class="font-semibold text-slate-900">{{ $adminMetrics['paidOrdersCount'] }}</span>
                            <span data-id="pesanan berstatus dibayar atau selesai." data-en="paid or completed orders.">pesanan berstatus dibayar atau selesai.</span>
                        </p>
                    </article>

                    <article class="rounded-2xl border border-[var(--park-border)] bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-slate-600" data-id="Permintaan sekolah tertunda" data-en="Pending school requests">Permintaan sekolah tertunda</p>
                        <p class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">{{ $adminMetrics['pendingSchoolRequestsCount'] }}</p>
                        <div class="mt-4 border-t border-slate-100 pt-3 text-xs">
                            <p class="text-slate-600" data-id="Status: diajukan, ditinjau, perlu revisi." data-en="Statuses: submitted, under review, revision requested.">Status: diajukan, ditinjau, perlu revisi.</p>
                            <a href="{{ route('management.school-requests.index') }}" class="mt-1.5 inline-flex font-semibold text-[var(--park-green)] underline underline-offset-4" data-id="Tinjau permintaan" data-en="Review requests">Tinjau permintaan</a>
                        </div>
                    </article>

                    <article class="rounded-2xl border border-[var(--park-border)] bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-slate-600" data-id="Pembayaran bermasalah" data-en="Problem payments">Pembayaran bermasalah</p>
                        <p class="mt-2 text-3xl font-semibold tracking-tight {{ $adminMetrics['problemPaymentsCount'] > 0 ? 'text-amber-700' : 'text-slate-900' }}">{{ $adminMetrics['problemPaymentsCount'] }}</p>
                        <p class="mt-4 border-t border-slate-100 pt-3 text-xs text-slate-600" data-id="Pembayaran gagal, kedaluwarsa, atau terlambat setelah pesanan ditutup." data-en="Failed, expired, or late-settled payments on closed orders.">Pembayaran gagal, kedaluwarsa, atau terlambat setelah pesanan ditutup.</p>
                    </article>
                </div>
            </section>

            <div class="mt-8 grid gap-6 lg:grid-cols-2">
                <section aria-labelledby="pending-requests-heading" class="rounded-2xl border border-[var(--park-border)] bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex items-center justify-between gap-3">
                        <h2 id="pending-requests-heading" class="text-lg font-semibold" data-id="Permintaan sekolah tertunda" data-en="Pending school requests">Permintaan sekolah tertunda</h2>
                        <a href="{{ route('management.school-requests.index') }}" class="text-sm font-semibold text-[var(--park-green)] underline underline-offset-4" data-id="Lihat semua" data-en="View all">Lihat semua</a>
                    </div>

                    @if ($adminMetrics['recentPendingRequests']->isEmpty())
                        <div class="mt-4 rounded-xl border border-dashed border-[var(--park-border)] bg-[#faf9f5] p-5 text-center">
                            <p class="text-sm font-medium text-slate-700" data-id="Tidak ada permintaan sekolah yang menunggu tindakan." data-en="No school requests awaiting action.">Tidak ada permintaan sekolah yang menunggu tindakan.</p>
                        </div>
                    @else
                        <ul class="mt-4 divide-y divide-slate-100">
                            @foreach ($adminMetrics['recentPendingRequests'] as $schoolRequest)
                                @php
                                    [$reqStatusId, $reqStatusEn] = match ($schoolRequest->status) {
                                        'diajukan' => ['Diajukan', 'Submitted'],
                                        'ditinjau' => ['Ditinjau', 'Under review'],
                                        'perlu_revisi' => ['Perlu revisi', 'Revision requested'],
                                        default => [$schoolRequest->status, $schoolRequest->status],
                                    };
                                @endphp
                                <li class="flex flex-wrap items-center justify-between gap-3 py-3.5 first:pt-0 last:pb-0">
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-slate-900">{{ $schoolRequest->school_name }}</p>
                                        <p class="mt-0.5 text-xs text-slate-600">
                                            {{ $schoolRequest->product->name }} · {{ $schoolRequest->visit_date->format('d/m/Y') }} · {{ $schoolRequest->participant_count }} <span data-id="peserta" data-en="participants">peserta</span>
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="rounded-full bg-[#eaf2e8] px-2.5 py-1 text-xs font-semibold text-[var(--park-green)]" data-id="{{ $reqStatusId }}" data-en="{{ $reqStatusEn }}">{{ $reqStatusId }}</span>
                                        <a href="{{ route('management.school-requests.show', $schoolRequest) }}" class="text-xs font-semibold text-[var(--park-green)] underline underline-offset-4" data-id="Tinjau" data-en="Review">Tinjau</a>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                <section aria-labelledby="problem-payments-heading" class="rounded-2xl border border-[var(--park-border)] bg-white p-5 shadow-sm sm:p-6">
                    <h2 id="problem-payments-heading" class="text-lg font-semibold" data-id="Pembayaran bermasalah terbaru" data-en="Recent problem payments">Pembayaran bermasalah terbaru</h2>

                    @if ($adminMetrics['recentProblemPayments']->isEmpty())
                        <div class="mt-4 rounded-xl border border-dashed border-[var(--park-border)] bg-[#faf9f5] p-5 text-center">
                            <p class="text-sm font-medium text-slate-700" data-id="Tidak ada pembayaran bermasalah saat ini." data-en="No problem payments at the moment.">Tidak ada pembayaran bermasalah saat ini.</p>
                        </div>
                    @else
                        <ul class="mt-4 divide-y divide-slate-100">
                            @foreach ($adminMetrics['recentProblemPayments'] as $payment)
                                @php
                                    $isLateOnClosedOrder = $payment->status === 'berhasil' && in_array($payment->order->status, ['kedaluwarsa', 'dibatalkan'], true);
                                    [$payStatusId, $payStatusEn] = $isLateOnClosedOrder
                                        ? ['Terlambat (pesanan tutup)', 'Late (order closed)']
                                        : match ($payment->status) {
                                            'gagal' => ['Gagal', 'Failed'],
                                            'kedaluwarsa' => ['Kedaluwarsa', 'Expired'],
                                            default => [$payment->status, $payment->status],
                                        };
                                @endphp
                                <li class="flex flex-wrap items-center justify-between gap-3 py-3.5 first:pt-0 last:pb-0">
                                    <div class="min-w-0">
                                        <p class="font-mono text-sm font-semibold text-slate-900">{{ $payment->order->booking_code }}</p>
                                        <p class="mt-0.5 truncate text-xs text-slate-600">
                                            {{ $payment->order->user->name }} · {{ $payment->order->product->name }} · Rp{{ number_format((float) $payment->gross_amount, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800 ring-1 ring-amber-200" data-id="{{ $payStatusId }}" data-en="{{ $payStatusEn }}">{{ $payStatusId }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </div>

            <section aria-labelledby="recent-orders-heading" class="mt-6 rounded-2xl border border-[var(--park-border)] bg-white p-5 shadow-sm sm:p-6">
                <h2 id="recent-orders-heading" class="text-lg font-semibold" data-id="Pesanan terbaru" data-en="Recent orders">Pesanan terbaru</h2>

                @if ($adminMetrics['recentOrders']->isEmpty())
                    <div class="mt-4 rounded-xl border border-dashed border-[var(--park-border)] bg-[#faf9f5] p-5 text-center">
                        <p class="text-sm font-medium text-slate-700" data-id="Belum ada pesanan yang tercatat." data-en="No orders recorded yet.">Belum ada pesanan yang tercatat.</p>
                    </div>
                @else
                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                            <thead>
                                <tr class="text-xs font-semibold uppercase tracking-wide text-slate-600">
                                    <th scope="col" class="py-2.5 pr-4" data-id="Kode booking" data-en="Booking code">Kode booking</th>
                                    <th scope="col" class="py-2.5 pr-4" data-id="Pemesan" data-en="Customer">Pemesan</th>
                                    <th scope="col" class="py-2.5 pr-4" data-id="Produk" data-en="Product">Produk</th>
                                    <th scope="col" class="py-2.5 pr-4" data-id="Tanggal kunjungan" data-en="Visit date">Tanggal kunjungan</th>
                                    <th scope="col" class="py-2.5 pr-4" data-id="Total" data-en="Total">Total</th>
                                    <th scope="col" class="py-2.5" data-id="Status" data-en="Status">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($adminMetrics['recentOrders'] as $order)
                                    @php
                                        [$orderStatusId, $orderStatusEn] = match ($order->status) {
                                            'menunggu_pembayaran' => ['Menunggu pembayaran', 'Awaiting payment'],
                                            'dibayar' => ['Dibayar', 'Paid'],
                                            'selesai' => ['Selesai', 'Completed'],
                                            'dibatalkan' => ['Dibatalkan', 'Cancelled'],
                                            'kedaluwarsa' => ['Kedaluwarsa', 'Expired'],
                                            default => [$order->status, $order->status],
                                        };
                                    @endphp
                                    <tr>
                                        <td class="whitespace-nowrap py-3 pr-4 font-mono text-xs font-semibold text-slate-900">{{ $order->booking_code }}</td>
                                        <td class="py-3 pr-4 text-slate-800">{{ $order->user->name }}</td>
                                        <td class="py-3 pr-4 text-slate-700">{{ $order->product->name }}</td>
                                        <td class="whitespace-nowrap py-3 pr-4 text-slate-700">{{ $order->dailyQuota->visit_date->format('d/m/Y') }}</td>
                                        <td class="whitespace-nowrap py-3 pr-4 font-medium text-slate-900">Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</td>
                                        <td class="whitespace-nowrap py-3">
                                            <span class="rounded-full bg-[#eaf2e8] px-2.5 py-1 text-xs font-semibold text-[var(--park-green)]" data-id="{{ $orderStatusId }}" data-en="{{ $orderStatusEn }}">{{ $orderStatusId }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        @elseif ($petugasMetrics !== null)
            <section aria-labelledby="petugas-summary-heading" class="mt-7">
                <h2 id="petugas-summary-heading" class="sr-only" data-id="Ringkasan operasional petugas" data-en="Petugas operational summary">Ringkasan operasional petugas</h2>
                <div class="grid gap-4 sm:grid-cols-3">
                    <article class="rounded-2xl border border-[var(--park-border)] bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-slate-600" data-id="Pesanan hari ini" data-en="Today's orders">Pesanan hari ini</p>
                        <p class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">{{ number_format($petugasMetrics['todaysOrdersCount'], 0, ',', '.') }}</p>
                        <p class="mt-4 border-t border-slate-100 pt-3 text-xs text-slate-600" data-id="Pesanan masuk pada tanggal hari ini." data-en="Orders created today.">Pesanan masuk pada tanggal hari ini.</p>
                    </article>

                    <article class="rounded-2xl border border-[var(--park-border)] bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-slate-600" data-id="Permintaan sekolah tertunda" data-en="Pending school requests">Permintaan sekolah tertunda</p>
                        <p class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">{{ $petugasMetrics['pendingSchoolRequestsCount'] }}</p>
                        <div class="mt-4 border-t border-slate-100 pt-3 text-xs">
                            <p class="text-slate-600" data-id="Status: diajukan, ditinjau, perlu revisi." data-en="Statuses: submitted, under review, revision requested.">Status: diajukan, ditinjau, perlu revisi.</p>
                            <a href="{{ route('management.school-requests.index') }}" class="mt-1.5 inline-flex font-semibold text-[var(--park-green)] underline underline-offset-4" data-id="Tinjau permintaan" data-en="Review requests">Tinjau permintaan</a>
                        </div>
                    </article>

                    <article class="rounded-2xl border border-[var(--park-border)] bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-slate-600" data-id="Pembayaran tertunda" data-en="Pending payments">Pembayaran tertunda</p>
                        <p class="mt-2 text-3xl font-semibold tracking-tight {{ $petugasMetrics['pendingPaymentsCount'] > 0 ? 'text-amber-700' : 'text-slate-900' }}">{{ $petugasMetrics['pendingPaymentsCount'] }}</p>
                        <p class="mt-4 border-t border-slate-100 pt-3 text-xs text-slate-600" data-id="Transaksi pembayaran yang masih berstatus pending." data-en="Payment attempts currently in pending status.">Transaksi pembayaran yang masih berstatus pending.</p>
                    </article>
                </div>
            </section>

            <div class="mt-8 grid gap-6 lg:grid-cols-2">
                <section aria-labelledby="petugas-pending-requests-heading" class="rounded-2xl border border-[var(--park-border)] bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex items-center justify-between gap-3">
                        <h2 id="petugas-pending-requests-heading" class="text-lg font-semibold" data-id="Permintaan sekolah tertunda" data-en="Pending school requests">Permintaan sekolah tertunda</h2>
                        <a href="{{ route('management.school-requests.index') }}" class="text-sm font-semibold text-[var(--park-green)] underline underline-offset-4" data-id="Lihat semua" data-en="View all">Lihat semua</a>
                    </div>

                    @if ($petugasMetrics['recentPendingRequests']->isEmpty())
                        <div class="mt-4 rounded-xl border border-dashed border-[var(--park-border)] bg-[#faf9f5] p-5 text-center">
                            <p class="text-sm font-medium text-slate-700" data-id="Tidak ada permintaan sekolah yang menunggu tindakan." data-en="No school requests awaiting action.">Tidak ada permintaan sekolah yang menunggu tindakan.</p>
                        </div>
                    @else
                        <ul class="mt-4 divide-y divide-slate-100">
                            @foreach ($petugasMetrics['recentPendingRequests'] as $schoolRequest)
                                @php
                                    [$reqStatusId, $reqStatusEn] = match ($schoolRequest->status) {
                                        'diajukan' => ['Diajukan', 'Submitted'],
                                        'ditinjau' => ['Ditinjau', 'Under review'],
                                        'perlu_revisi' => ['Perlu revisi', 'Revision requested'],
                                        default => [$schoolRequest->status, $schoolRequest->status],
                                    };
                                @endphp
                                <li class="flex flex-wrap items-center justify-between gap-3 py-3.5 first:pt-0 last:pb-0">
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-slate-900">{{ $schoolRequest->school_name }}</p>
                                        <p class="mt-0.5 text-xs text-slate-600">
                                            {{ $schoolRequest->product->name }} · {{ $schoolRequest->visit_date->format('d/m/Y') }} · {{ $schoolRequest->participant_count }} <span data-id="peserta" data-en="participants">peserta</span>
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="rounded-full bg-[#eaf2e8] px-2.5 py-1 text-xs font-semibold text-[var(--park-green)]" data-id="{{ $reqStatusId }}" data-en="{{ $reqStatusEn }}">{{ $reqStatusId }}</span>
                                        <a href="{{ route('management.school-requests.show', $schoolRequest) }}" class="text-xs font-semibold text-[var(--park-green)] underline underline-offset-4" data-id="Tinjau" data-en="Review">Tinjau</a>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                <section aria-labelledby="petugas-pending-payments-heading" class="rounded-2xl border border-[var(--park-border)] bg-white p-5 shadow-sm sm:p-6">
                    <h2 id="petugas-pending-payments-heading" class="text-lg font-semibold" data-id="Pembayaran tertunda terbaru" data-en="Recent pending payments">Pembayaran tertunda terbaru</h2>

                    @if ($petugasMetrics['recentPendingPayments']->isEmpty())
                        <div class="mt-4 rounded-xl border border-dashed border-[var(--park-border)] bg-[#faf9f5] p-5 text-center">
                            <p class="text-sm font-medium text-slate-700" data-id="Tidak ada pembayaran tertunda saat ini." data-en="No pending payments at the moment.">Tidak ada pembayaran tertunda saat ini.</p>
                        </div>
                    @else
                        <ul class="mt-4 divide-y divide-slate-100">
                            @foreach ($petugasMetrics['recentPendingPayments'] as $payment)
                                <li class="flex flex-wrap items-center justify-between gap-3 py-3.5 first:pt-0 last:pb-0">
                                    <div class="min-w-0">
                                        <p class="font-mono text-sm font-semibold text-slate-900">{{ $payment->order->booking_code }}</p>
                                        <p class="mt-0.5 truncate text-xs text-slate-600">
                                            {{ $payment->order->user->name }} · {{ $payment->order->product->name }} · Rp{{ number_format((float) $payment->gross_amount, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800 ring-1 ring-amber-200" data-id="Menunggu" data-en="Pending">Menunggu</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </div>

            <section aria-labelledby="petugas-todays-orders-heading" class="mt-6 rounded-2xl border border-[var(--park-border)] bg-white p-5 shadow-sm sm:p-6">
                <h2 id="petugas-todays-orders-heading" class="text-lg font-semibold" data-id="Pesanan hari ini" data-en="Today's orders">Pesanan hari ini</h2>

                @if ($petugasMetrics['todaysOrders']->isEmpty())
                    <div class="mt-4 rounded-xl border border-dashed border-[var(--park-border)] bg-[#faf9f5] p-5 text-center">
                        <p class="text-sm font-medium text-slate-700" data-id="Belum ada pesanan yang masuk hari ini." data-en="No orders received today.">Belum ada pesanan yang masuk hari ini.</p>
                    </div>
                @else
                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                            <thead>
                                <tr class="text-xs font-semibold uppercase tracking-wide text-slate-600">
                                    <th scope="col" class="py-2.5 pr-4" data-id="Kode booking" data-en="Booking code">Kode booking</th>
                                    <th scope="col" class="py-2.5 pr-4" data-id="Pemesan" data-en="Customer">Pemesan</th>
                                    <th scope="col" class="py-2.5 pr-4" data-id="Produk" data-en="Product">Produk</th>
                                    <th scope="col" class="py-2.5 pr-4" data-id="Tanggal kunjungan" data-en="Visit date">Tanggal kunjungan</th>
                                    <th scope="col" class="py-2.5 pr-4" data-id="Total" data-en="Total">Total</th>
                                    <th scope="col" class="py-2.5" data-id="Status" data-en="Status">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($petugasMetrics['todaysOrders'] as $order)
                                    @php
                                        [$orderStatusId, $orderStatusEn] = match ($order->status) {
                                            'menunggu_pembayaran' => ['Menunggu pembayaran', 'Awaiting payment'],
                                            'dibayar' => ['Dibayar', 'Paid'],
                                            'selesai' => ['Selesai', 'Completed'],
                                            'dibatalkan' => ['Dibatalkan', 'Cancelled'],
                                            'kedaluwarsa' => ['Kedaluwarsa', 'Expired'],
                                            default => [$order->status, $order->status],
                                        };
                                    @endphp
                                    <tr>
                                        <td class="whitespace-nowrap py-3 pr-4 font-mono text-xs font-semibold text-slate-900">{{ $order->booking_code }}</td>
                                        <td class="py-3 pr-4 text-slate-800">{{ $order->user->name }}</td>
                                        <td class="py-3 pr-4 text-slate-700">{{ $order->product->name }}</td>
                                        <td class="whitespace-nowrap py-3 pr-4 text-slate-700">{{ $order->dailyQuota->visit_date->format('d/m/Y') }}</td>
                                        <td class="whitespace-nowrap py-3 pr-4 font-medium text-slate-900">Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</td>
                                        <td class="whitespace-nowrap py-3">
                                            <span class="rounded-full bg-[#eaf2e8] px-2.5 py-1 text-xs font-semibold text-[var(--park-green)]" data-id="{{ $orderStatusId }}" data-en="{{ $orderStatusEn }}">{{ $orderStatusId }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        @endif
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

        const refreshLink = document.querySelector('[data-dashboard-refresh]');
        const loadingIndicator = document.getElementById('dashboard-loading-indicator');
        if (refreshLink && loadingIndicator) {
            refreshLink.addEventListener('click', () => {
                loadingIndicator.classList.remove('hidden');
            });
        }
    </script>
</body>
</html>
