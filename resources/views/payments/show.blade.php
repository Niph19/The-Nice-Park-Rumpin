<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title data-id="Pembayaran - The Nice Park Rumpin" data-en="Payment - The Nice Park Rumpin">Pembayaran - The Nice Park Rumpin</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>:root { --park-green:#356B45; --park-paper:#F7F5ED; } body { background:var(--park-paper); color:#1d2b21; font-family:'Instrument Sans',ui-sans-serif,system-ui,sans-serif; }</style>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ $clientKey }}"></script>
</head>
<body class="account-shell min-h-screen antialiased">
    @include('partials.customer-navigation')
    <header class="border-b border-[#dfe7db] bg-white"><nav class="mx-auto flex max-w-4xl items-center justify-between px-5 py-4 sm:px-8" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" class="flex items-center gap-3"><img src="{{ asset('assets/brand/logo/logo.svg') }}" alt="Logo The Nice Park Rumpin" class="h-11 w-11 rounded-full object-contain"><span class="text-sm font-semibold">The Nice Park<br>Rumpin</span></a>
        <button type="button" id="language-toggle" aria-label="Ganti bahasa ke English" aria-pressed="false" class="rounded px-1 py-1 underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="ID" data-en="EN">ID</button>
    </nav></header>
    <main class="mx-auto max-w-2xl px-5 py-10 sm:px-8 sm:py-14">
        <section class="rounded-2xl border border-[#dfe7db] bg-white p-6 shadow-sm sm:p-9">
            <p class="text-sm font-semibold text-[var(--park-green)]" data-id="Pembayaran aman melalui Midtrans Sandbox" data-en="Secure payment through Midtrans Sandbox">Pembayaran aman melalui Midtrans Sandbox</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight" data-id="Selesaikan pembayaran" data-en="Complete your payment">Selesaikan pembayaran</h1>
            <p class="mt-2 text-slate-700" data-id="Kode pesanan: {{ $payment->order->booking_code }}" data-en="Booking code: {{ $payment->order->booking_code }}">Kode pesanan: {{ $payment->order->booking_code }}</p>
            <dl class="mt-6 divide-y divide-slate-200 rounded-xl border border-slate-200 px-4">
                <div class="flex flex-wrap justify-between gap-2 py-3"><dt data-id="Produk" data-en="Product">Produk</dt><dd class="font-medium">{{ $payment->order->product->name }}</dd></div>
                <div class="flex flex-wrap justify-between gap-2 py-3"><dt data-id="Tanggal kunjungan" data-en="Visit date">Tanggal kunjungan</dt><dd class="font-medium">{{ $payment->order->dailyQuota->visit_date->format('d/m/Y') }}</dd></div>
                <div class="flex flex-wrap justify-between gap-2 py-3 text-lg font-semibold"><dt data-id="Total pembayaran" data-en="Payment total">Total pembayaran</dt><dd>Rp{{ number_format((float) $payment->gross_amount, 0, ',', '.') }}</dd></div>
            </dl>
            @if ($payment->order->expires_at)
                <p class="mt-4 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-950">
                    <span data-id="Batas waktu pembayaran:" data-en="Payment deadline:">Batas waktu pembayaran:</span>
                    <time datetime="{{ $payment->order->expires_at->toIso8601String() }}" class="font-semibold">{{ $payment->order->expires_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</time>
                </p>
            @endif
            <p class="mt-5 rounded-lg bg-amber-50 p-4 text-sm leading-6 text-amber-950" role="status" aria-live="polite" id="payment-message" data-pending-id="Status pembayaran akan diperiksa oleh server setelah kamu menyelesaikan pembayaran." data-pending-en="The server will verify your payment after you complete it." data-success-id="Midtrans melaporkan pembayaran berhasil. Status pesanan akan berubah setelah verifikasi server." data-success-en="Midtrans reported a successful payment. The order status will change after server verification." data-waiting-id="Midtrans melaporkan pembayaran masih menunggu. Status pesanan belum berubah." data-waiting-en="Midtrans reported that payment is still pending. The order status has not changed." data-failed-id="Midtrans melaporkan pembayaran belum berhasil. Status pesanan tetap menunggu sampai server memverifikasinya." data-failed-en="Midtrans reported that payment was not successful. The order remains pending until the server verifies it." data-closed-id="Halaman pembayaran ditutup. Pesanan tetap menunggu pembayaran sampai diverifikasi atau kedaluwarsa." data-closed-en="The payment page was closed. The order remains awaiting payment until verified or expired.">Status pembayaran akan diperiksa oleh server setelah kamu menyelesaikan pembayaran.</p>
            <button type="button" id="pay-button" class="mt-5 inline-flex rounded-lg bg-[var(--park-green)] px-5 py-3 font-semibold text-white focus:outline-none focus:ring-2 focus:ring-[var(--park-green)] focus:ring-offset-2" data-id="Pilih metode pembayaran" data-en="Choose a payment method">Pilih metode pembayaran</button>
            <a href="{{ route('orders.show', $payment->order) }}" class="ml-3 inline-flex rounded-lg border border-[var(--park-green)] px-4 py-3 font-medium text-[var(--park-green)] underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="Kembali ke pesanan" data-en="Back to order">Kembali ke pesanan</a>
        </section>
    </main>
    <script>
        const languageToggle = document.getElementById('language-toggle');
        const paymentMessage = document.getElementById('payment-message');
        let messageState = 'pending';
        const updateMessage = () => {
            const language = document.documentElement.lang === 'en' ? 'en' : 'id';
            paymentMessage.textContent = paymentMessage.dataset[`${messageState}${language[0].toUpperCase()}${language.slice(1)}`];
        };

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
            updateMessage();
        });

        document.getElementById('pay-button').addEventListener('click', () => {
            window.snap.pay({{ Illuminate\Support\Js::from($payment->snap_token) }}, {
                onSuccess: () => { messageState = 'success'; updateMessage(); },
                onPending: () => { messageState = 'waiting'; updateMessage(); },
                onError: () => { messageState = 'failed'; updateMessage(); },
                onClose: () => { messageState = 'closed'; updateMessage(); }
            });
        });
    </script>
</body>
</html>
