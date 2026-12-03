<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title data-id="Pantau Pembayaran - {{ config('app.name') }}" data-en="Payment Monitoring - {{ config('app.name') }}">Pantau Pembayaran - {{ config('app.name') }}</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        :root { --park-green: #356B45; --park-paper: #F7F5ED; --park-ink: #1d2b21; --park-border: #dfe7db; }
        body { background: var(--park-paper); color: var(--park-ink); font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif; }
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
                <a href="{{ route('management.dashboard') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)]" data-id="Dashboard" data-en="Dashboard">Dashboard</a>
                <a href="{{ route('management.orders.index') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)]" data-id="Pesanan" data-en="Orders">Pesanan</a>
                <a href="{{ route('management.payments.index') }}" aria-current="page" class="text-sm font-semibold text-[var(--park-green)] underline underline-offset-4" data-id="Pembayaran" data-en="Payments">Pembayaran</a>
                <a href="{{ route('management.tickets.validation') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)]" data-id="Validasi tiket" data-en="Validate tickets">Validasi tiket</a>
                <a href="{{ route('management.school-requests.index') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)]" data-id="Permintaan sekolah" data-en="School requests">Permintaan sekolah</a>
                @if ($user->role === 'admin')
                    <a href="{{ route('management.staff.index') }}" class="text-sm font-medium text-slate-700 hover:text-[var(--park-green)]" data-id="Akun petugas" data-en="Staff accounts">Akun petugas</a>
                @endif
                <button type="button" id="language-toggle" aria-label="Ganti bahasa ke English" aria-pressed="false" class="rounded-md border border-[var(--park-border)] px-2.5 py-1 text-sm font-semibold text-[var(--park-green)] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="ID" data-en="EN">ID</button>
                <form method="POST" action="{{ route('logout') }}" class="inline">@csrf<button type="submit" class="rounded-lg bg-[var(--park-green)] px-3.5 py-1.5 text-sm font-semibold text-white" data-id="Keluar" data-en="Log out">Keluar</button></form>
            </nav>
        </div>
    </header>
    <main class="mx-auto max-w-6xl px-5 py-8 sm:px-8 sm:py-10">
        <a href="{{ route('management.dashboard') }}" class="text-sm font-medium text-[var(--park-green)] underline underline-offset-4" data-id="← Kembali ke dashboard" data-en="← Back to dashboard">← Kembali ke dashboard</a>
        <div class="mt-5 flex flex-wrap items-end justify-between gap-4">
            <div><p class="text-xs font-semibold uppercase tracking-[0.15em] text-[var(--park-green)]" data-id="Operasional" data-en="Operations">Operasional</p><h1 class="mt-1.5 text-2xl font-semibold tracking-tight sm:text-3xl" data-id="Pantau Pembayaran" data-en="Payment Monitoring">Pantau Pembayaran</h1></div>
            <p class="text-sm text-slate-600"><span data-id="Total hasil:" data-en="Total results:">Total hasil:</span> <span class="font-semibold text-slate-900">{{ $payments->total() }}</span></p>
        </div>
        @if (session('payment_verification'))
            @php($message = match (session('payment_verification')) {
                'verified' => ['Status dari Midtrans sudah diperiksa dan dicatat.', 'Midtrans status was checked and recorded.'],
                'unavailable' => ['Midtrans tidak dapat dihubungi. Status tidak diubah.', 'Midtrans could not be reached. Status was not changed.'],
                'mismatch' => ['Data Midtrans tidak cocok atau belum dapat diterapkan.', 'Midtrans data did not match or could not be applied.'],
                default => ['Pembayaran ini sudah tidak menunggu verifikasi.', 'This payment is no longer awaiting verification.'],
            })
            <p role="status" class="mt-4 rounded-lg border border-[var(--park-border)] bg-white px-4 py-3 text-sm" data-id="{{ $message[0] }}" data-en="{{ $message[1] }}">{{ $message[0] }}</p>
        @endif
        @if ($errors->any())
            <div role="alert" class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" data-id="Filter pembayaran tidak valid." data-en="Invalid payment filter.">Filter pembayaran tidak valid.</div>
        @endif
        <form method="GET" action="{{ route('management.payments.index') }}" class="mt-6 grid gap-4 rounded-2xl border border-[var(--park-border)] bg-white p-5 sm:grid-cols-2 lg:grid-cols-4">
            <div><label for="search" class="block text-xs font-semibold uppercase tracking-wide text-slate-600" data-id="Cari transaksi / booking / pemesan" data-en="Search transaction / booking / customer">Cari transaksi / booking / pemesan</label><input id="search" name="search" value="{{ $filters['search'] ?? '' }}" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--park-green)] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]/20"></div>
            <div><label for="visit_date" class="block text-xs font-semibold uppercase tracking-wide text-slate-600" data-id="Tanggal kunjungan" data-en="Visit date">Tanggal kunjungan</label><input id="visit_date" name="visit_date" type="date" value="{{ $filters['visit_date'] ?? '' }}" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label for="status" class="block text-xs font-semibold uppercase tracking-wide text-slate-600" data-id="Status pembayaran" data-en="Payment status">Status pembayaran</label><select id="status" name="status" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="" data-id="Semua status" data-en="All statuses">Semua status</option>@foreach (['pending' => ['Menunggu', 'Pending'], 'berhasil' => ['Berhasil', 'Successful'], 'gagal' => ['Gagal', 'Failed'], 'kedaluwarsa' => ['Kedaluwarsa', 'Expired']] as $status => [$id, $en])<option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status) data-id="{{ $id }}" data-en="{{ $en }}">{{ $id }}</option>@endforeach</select></div>
            <div class="flex items-end gap-2"><button type="submit" class="flex-1 rounded-lg bg-[var(--park-green)] px-4 py-2 text-sm font-semibold text-white" data-id="Terapkan" data-en="Apply">Terapkan</button><a href="{{ route('management.payments.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700" data-id="Reset" data-en="Reset">Reset</a></div>
        </form>
        <section aria-label="Daftar pembayaran" data-aria-id="Daftar pembayaran" data-aria-en="Payment list" class="mt-6 rounded-2xl border border-[var(--park-border)] bg-white p-5 shadow-sm sm:p-6">
            @if ($payments->isEmpty())
                <div class="rounded-xl border border-dashed border-[var(--park-border)] bg-[#faf9f5] p-8 text-center text-sm text-slate-600" data-id="Tidak ada pembayaran yang sesuai dengan filter." data-en="No payments match these filters.">Tidak ada pembayaran yang sesuai dengan filter.</div>
            @else
                <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead><tr class="text-xs font-semibold uppercase tracking-wide text-slate-600"><th scope="col" class="py-2.5 pr-4" data-id="ID transaksi" data-en="Transaction ID">ID transaksi</th><th scope="col" class="py-2.5 pr-4" data-id="Pesanan / pemesan" data-en="Order / customer">Pesanan / pemesan</th><th scope="col" class="py-2.5 pr-4" data-id="Tanggal kunjungan" data-en="Visit date">Tanggal kunjungan</th><th scope="col" class="py-2.5 pr-4" data-id="Jumlah" data-en="Amount">Jumlah</th><th scope="col" class="py-2.5 pr-4" data-id="Metode" data-en="Method">Metode</th><th scope="col" class="py-2.5 pr-4" data-id="Status pembayaran" data-en="Payment status">Status pembayaran</th><th scope="col" class="py-2.5" data-id="Verifikasi" data-en="Verification">Verifikasi</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">@foreach ($payments as $payment)<tr>
                        <td class="whitespace-nowrap py-3 pr-4 font-mono text-xs font-semibold">{{ $payment->midtrans_order_id }}</td>
                        <td class="py-3 pr-4"><a href="{{ route('management.orders.show', $payment->order) }}" class="font-semibold text-[var(--park-green)] underline underline-offset-4">{{ $payment->order->booking_code }}</a><p class="mt-1 text-xs text-slate-600">{{ $payment->order->user->name }} · {{ $payment->order->product->name }}</p></td>
                        <td class="whitespace-nowrap py-3 pr-4">{{ $payment->order->dailyQuota->visit_date->format('d/m/Y') }}</td>
                        <td class="whitespace-nowrap py-3 pr-4 font-semibold">Rp{{ number_format((float) $payment->gross_amount, 0, ',', '.') }}</td>
                        <td class="py-3 pr-4">{{ $payment->payment_method ?? '—' }}</td>
                        <td class="py-3 pr-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $payment->status === 'pending' ? 'bg-amber-50 text-amber-800' : ($payment->status === 'berhasil' ? 'bg-[#eaf2e8] text-[var(--park-green)]' : 'bg-slate-100 text-slate-700') }}" data-id="{{ ['pending' => 'Menunggu', 'berhasil' => 'Berhasil', 'gagal' => 'Gagal', 'kedaluwarsa' => 'Kedaluwarsa'][$payment->status] }}" data-en="{{ ['pending' => 'Pending', 'berhasil' => 'Successful', 'gagal' => 'Failed', 'kedaluwarsa' => 'Expired'][$payment->status] }}">{{ ['pending' => 'Menunggu', 'berhasil' => 'Berhasil', 'gagal' => 'Gagal', 'kedaluwarsa' => 'Kedaluwarsa'][$payment->status] }}</span></td>
                        <td class="py-3 text-xs text-slate-700">{{ $payment->verifiedBy?->name ?? ($payment->verification_type === 'otomatis' ? 'Otomatis' : '—') }}
                            @if ($payment->status === 'pending')
                                <form method="POST" action="{{ route('management.payments.verify', $payment) }}" class="mt-2">@csrf<button type="submit" class="rounded-md border border-[var(--park-green)] px-2 py-1 font-semibold text-[var(--park-green)]" data-id="Periksa Midtrans" data-en="Check Midtrans">Periksa Midtrans</button></form>
                            @endif
                        </td>
                    </tr>@endforeach</tbody>
                </table></div>
                <div class="mt-5">{{ $payments->onEachSide(1)->links() }}</div>
            @endif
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
            document.querySelectorAll('[data-id][data-en]').forEach((element) => { element.textContent = isEnglish ? element.dataset.en : element.dataset.id; });
            document.querySelectorAll('[data-aria-id][data-aria-en]').forEach((element) => { element.setAttribute('aria-label', isEnglish ? element.dataset.ariaEn : element.dataset.ariaId); });
        });
    </script>
</body>
</html>
