<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title data-id="Pantau Pesanan - {{ config('app.name') }}" data-en="Order Monitoring - {{ config('app.name') }}">Pantau Pesanan - {{ config('app.name') }}</title>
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
                @if ($user->role === 'admin')
                    <a href="{{ route('management.staff.index') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)] hover:underline underline-offset-4" data-id="Akun petugas" data-en="Staff accounts">Akun petugas</a>
                    <a href="{{ route('management.tickets.index') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)] hover:underline underline-offset-4" data-id="Tiket" data-en="Tickets">Tiket</a>
                    <a href="{{ route('management.packages.index') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)] hover:underline underline-offset-4" data-id="Paket" data-en="Packages">Paket</a>
                    <a href="{{ route('management.quotas.index') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)] hover:underline underline-offset-4" data-id="Kuota tanggal" data-en="Daily quotas">Kuota tanggal</a>
                    <a href="{{ route('management.holidays.index') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)] hover:underline underline-offset-4" data-id="Hari libur" data-en="Holidays">Hari libur</a>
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
        <a href="{{ route('management.dashboard') }}" class="text-sm font-medium text-[var(--park-green)] underline underline-offset-4" data-id="← Kembali ke dashboard" data-en="← Back to dashboard">← Kembali ke dashboard</a>

        <div class="mt-5 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.15em] text-[var(--park-green)]" data-id="Operasional" data-en="Operations">Operasional</p>
                <h1 class="mt-1.5 text-2xl font-semibold tracking-tight sm:text-3xl" data-id="Pantau Pesanan" data-en="Order Monitoring">Pantau Pesanan</h1>
            </div>
            <p class="text-sm text-slate-600">
                <span data-id="Total hasil:" data-en="Total results:">Total hasil:</span>
                <span class="font-semibold text-slate-900">{{ $orders->total() }}</span>
            </p>
        </div>

        @if ($errors->any())
            <div role="alert" class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <p class="font-semibold" data-id="Filter pencarian tidak valid." data-en="Invalid search filter.">Filter pencarian tidak valid.</p>
                <ul class="mt-1 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section aria-labelledby="filter-heading" class="mt-6 rounded-2xl border border-[var(--park-border)] bg-white p-5 shadow-sm">
            <h2 id="filter-heading" class="sr-only" data-id="Filter dan pencarian pesanan" data-en="Order filters and search">Filter dan pencarian pesanan</h2>
            <form method="GET" action="{{ route('management.orders.index') }}" data-filter-form class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <div class="lg:col-span-2">
                    <label for="search" class="block text-xs font-semibold uppercase tracking-wide text-slate-600" data-id="Cari kode / pemesan / sekolah" data-en="Search code / customer / school">Cari kode / pemesan / sekolah</label>
                    <input id="search" name="search" type="text" value="{{ $filters['search'] ?? '' }}" placeholder="TNP-..., nama, email, sekolah" data-placeholder-id="TNP-..., nama, email, sekolah" data-placeholder-en="TNP-..., name, email, school" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--park-green)] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]/20">
                </div>
                <div>
                    <label for="visit_date" class="block text-xs font-semibold uppercase tracking-wide text-slate-600" data-id="Tanggal kunjungan" data-en="Visit date">Tanggal kunjungan</label>
                    <input id="visit_date" name="visit_date" type="date" value="{{ $filters['visit_date'] ?? '' }}" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--park-green)] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]/20">
                </div>
                <div>
                    <label for="category" class="block text-xs font-semibold uppercase tracking-wide text-slate-600" data-id="Kategori" data-en="Category">Kategori</label>
                    <select id="category" name="category" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--park-green)] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]/20">
                        <option value="" data-id="Semua kategori" data-en="All categories">Semua kategori</option>
                        <option value="tiket_umum" @selected(($filters['category'] ?? '') === 'tiket_umum') data-id="Tiket umum" data-en="General admission">Tiket umum</option>
                        <option value="paket_rombongan" @selected(($filters['category'] ?? '') === 'paket_rombongan') data-id="Paket rombongan" data-en="Group package">Paket rombongan</option>
                        <option value="paket_sekolah" @selected(($filters['category'] ?? '') === 'paket_sekolah') data-id="Paket sekolah" data-en="School package">Paket sekolah</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="w-full rounded-lg bg-[var(--park-green)] px-4 py-2 text-sm font-semibold text-white hover:bg-[#2a5637] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)] focus:ring-offset-2" data-id="Terapkan" data-en="Apply">Terapkan</button>
                    @if (($filters['visit_date'] ?? null) || ($filters['category'] ?? null) || ($filters['status'] ?? null) || ($filters['search'] ?? null))
                        <a href="{{ route('management.orders.index') }}" class="rounded-lg border border-park-border px-3 py-2 text-sm font-medium text-park-ink hover:bg-park-paper" data-id="Reset" data-en="Reset">Reset</a>
                    @endif
                </div>
            </form>
            <div id="orders-loading-indicator" aria-live="polite" class="mt-3 hidden text-xs font-medium text-[var(--park-green)]" data-id="Memuat daftar pesanan..." data-en="Loading orders...">Memuat daftar pesanan...</div>
        </section>

        <section aria-labelledby="orders-list-heading" class="mt-6 rounded-2xl border border-[var(--park-border)] bg-white p-5 shadow-sm sm:p-6">
            <h2 id="orders-list-heading" class="sr-only" data-id="Daftar pesanan" data-en="Orders list">Daftar pesanan</h2>

            @if ($orders->isEmpty())
                <div class="rounded-xl border border-dashed border-[var(--park-border)] bg-[#faf9f5] p-8 text-center">
                    @if (($filters['visit_date'] ?? null) || ($filters['category'] ?? null) || ($filters['status'] ?? null) || ($filters['search'] ?? null))
                        <p class="text-base font-semibold text-slate-800" data-id="Tidak ada pesanan yang sesuai dengan filter." data-en="No orders match the current filters.">Tidak ada pesanan yang sesuai dengan filter.</p>
                        <a href="{{ route('management.orders.index') }}" class="mt-3 inline-flex font-semibold text-[var(--park-green)] underline underline-offset-4" data-id="Tampilkan semua pesanan" data-en="Show all orders">Tampilkan semua pesanan</a>
                    @else
                        <p class="text-base font-semibold text-slate-800" data-id="Belum ada pesanan yang tercatat." data-en="No orders recorded yet.">Belum ada pesanan yang tercatat.</p>
                    @endif
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead>
                            <tr class="text-xs font-semibold uppercase tracking-wide text-slate-600">
                                <th scope="col" class="py-2.5 pr-4" data-id="Kode booking" data-en="Booking code">Kode booking</th>
                                <th scope="col" class="py-2.5 pr-4" data-id="Pemesan" data-en="Customer">Pemesan</th>
                                <th scope="col" class="py-2.5 pr-4" data-id="Kategori & produk" data-en="Category & product">Kategori &amp; produk</th>
                                <th scope="col" class="py-2.5 pr-4" data-id="Tanggal kunjungan" data-en="Visit date">Tanggal kunjungan</th>
                                <th scope="col" class="py-2.5 pr-4" data-id="Peserta" data-en="Qty">Peserta</th>
                                <th scope="col" class="py-2.5 pr-4" data-id="Total" data-en="Total">Total</th>
                                <th scope="col" class="py-2.5 pr-4" data-id="Status" data-en="Status">Status</th>
                                <th scope="col" class="py-2.5" data-id="Aksi" data-en="Action">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($orders as $order)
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
                                <tr>
                                    <td class="whitespace-nowrap py-3 pr-4 font-mono text-xs font-semibold text-slate-900">{{ $order->booking_code }}</td>
                                    <td class="py-3 pr-4">
                                        <p class="font-medium text-slate-900">{{ $order->user->name }}</p>
                                        @if ($order->schoolRequest)
                                            <p class="text-xs text-slate-600">{{ $order->schoolRequest->school_name }}</p>
                                        @endif
                                    </td>
                                    <td class="py-3 pr-4">
                                        <p class="font-medium text-slate-800">{{ $order->product->name }}</p>
                                        <p class="text-xs text-slate-600" data-id="{{ $catId }}" data-en="{{ $catEn }}">{{ $catId }}</p>
                                    </td>
                                    <td class="whitespace-nowrap py-3 pr-4 text-slate-700">{{ $order->dailyQuota->visit_date->format('d/m/Y') }}</td>
                                    <td class="whitespace-nowrap py-3 pr-4 text-slate-700">{{ $order->quantity }}</td>
                                    <td class="whitespace-nowrap py-3 pr-4 font-medium text-slate-900">Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap py-3 pr-4">
                                        <span class="rounded-full bg-[#eaf2e8] px-2.5 py-1 text-xs font-semibold text-[var(--park-green)]" data-id="{{ $statusId }}" data-en="{{ $statusEn }}">{{ $statusId }}</span>
                                    </td>
                                    <td class="whitespace-nowrap py-3">
                                        <a href="{{ route('management.orders.show', $order) }}" class="font-semibold text-[var(--park-green)] underline underline-offset-4" data-id="Detail" data-en="Details">Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($orders->hasPages())
                    <nav class="mt-6 flex items-center justify-between gap-4 border-t border-slate-100 pt-4" aria-label="Halaman pesanan" data-aria-id="Halaman pesanan" data-aria-en="Order pages">
                        @if ($orders->previousPageUrl())
                            <a href="{{ $orders->previousPageUrl() }}" class="rounded-lg border border-[var(--park-green)] px-4 py-2 text-sm font-medium text-[var(--park-green)] underline underline-offset-4" data-id="Sebelumnya" data-en="Previous">Sebelumnya</a>
                        @else
                            <span aria-disabled="true" class="rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-500" data-id="Sebelumnya" data-en="Previous">Sebelumnya</span>
                        @endif
                        <span class="text-sm text-slate-600">
                            <span data-id="Halaman" data-en="Page">Halaman</span> {{ $orders->currentPage() }} <span data-id="dari" data-en="of">dari</span> {{ $orders->lastPage() }}
                        </span>
                        @if ($orders->nextPageUrl())
                            <a href="{{ $orders->nextPageUrl() }}" class="rounded-lg border border-[var(--park-green)] px-4 py-2 text-sm font-medium text-[var(--park-green)] underline underline-offset-4" data-id="Selanjutnya" data-en="Next">Selanjutnya</a>
                        @else
                            <span aria-disabled="true" class="rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-500" data-id="Selanjutnya" data-en="Next">Selanjutnya</span>
                        @endif
                    </nav>
                @endif
            @endif
        </section>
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
                document.querySelectorAll('[data-placeholder-id][data-placeholder-en]').forEach((element) => {
                    element.setAttribute('placeholder', isEnglish ? element.dataset.placeholderEn : element.dataset.placeholderId);
                });
            });
        }

        const filterForm = document.querySelector('[data-filter-form]');
        const loadingIndicator = document.getElementById('orders-loading-indicator');
        if (filterForm && loadingIndicator) {
            filterForm.addEventListener('submit', () => {
                loadingIndicator.classList.remove('hidden');
            });
        }
    </script>
</body>
</html>
