<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title data-id="Panduan pemesanan - {{ config('app.name') }}" data-en="Booking guide - {{ config('app.name') }}">Panduan pemesanan - {{ config('app.name') }}</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        :root { --park-green:#356B45; --park-leaf:#78A66A; --park-paper:#F7F5ED; --park-border:#DDE4DA; --park-ink:#1F2A1F; }
        body { background: var(--park-paper); color: var(--park-ink); font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="min-h-screen antialiased">

    @php($transparentHero = false)
    @include('partials.public-navigation')

    <main class="mx-auto max-w-4xl px-5 py-12 sm:px-8 sm:py-16">

        <div class="mb-10">
            <p class="text-xs font-semibold uppercase tracking-widest text-[var(--park-green)]" data-id="Bantuan pengunjung" data-en="Visitor help">Bantuan pengunjung</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl" data-id="Panduan pemesanan" data-en="Booking guide">Panduan pemesanan</h1>
            <p class="mt-3 max-w-2xl leading-7 text-slate-600" data-id="Ikuti langkah berikut untuk memesan tiket atau paket kunjungan." data-en="Follow these steps to book a ticket or visit package.">Ikuti langkah berikut untuk memesan tiket atau paket kunjungan.</p>
        </div>

        <ol class="space-y-4">
            @foreach ([
                ['Pilih tiket atau paket', 'Lihat pilihan dan ketentuan di katalog.', 'Choose a ticket or package', 'Browse the catalog options and terms.'],
                ['Pilih tanggal kunjungan', 'Periksa kalender dan ketersediaan tanggal.', 'Choose a visit date', 'Check the calendar and date availability.'],
                ['Masuk atau daftar', 'Akun diperlukan untuk melanjutkan pemesanan.', 'Sign in or register', 'An account is required to place an order.'],
                ['Lengkapi pesanan', 'Isi jumlah peserta dan data yang diminta. Total dihitung oleh sistem.', 'Complete the order', 'Enter participant count and requested details. The system calculates the total.'],
                ['Bayar atau tunggu persetujuan', 'Paket sekolah harus disetujui sebelum pembayaran.', 'Pay or wait for approval', 'School packages require approval before payment.'],
                ['Tunjukkan e-ticket', 'Setelah pembayaran terverifikasi, unduh e-ticket dari detail pesanan.', 'Show your e-ticket', 'After payment is verified, download the ticket from order details.'],
            ] as [$title, $description, $titleEn, $descriptionEn])
                <li class="flex gap-4 rounded-2xl border border-[var(--park-border)] bg-white p-5 shadow-sm">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#eaf2e8] text-sm font-bold text-[var(--park-green)]">{{ $loop->iteration }}</span>
                    <div>
                        <h2 class="font-semibold" data-id="{{ $title }}" data-en="{{ $titleEn }}">{{ $title }}</h2>
                        <p class="mt-1 text-sm leading-6 text-slate-600" data-id="{{ $description }}" data-en="{{ $descriptionEn }}">{{ $description }}</p>
                    </div>
                </li>
            @endforeach
        </ol>

        <section class="mt-14" aria-labelledby="faq-guide-heading">
            <h2 id="faq-guide-heading" class="text-2xl font-semibold" data-id="Pertanyaan umum" data-en="Frequently asked questions">Pertanyaan umum</h2>
            <div class="mt-5 space-y-3">
                @forelse ($faqs as $faq)
                    <details class="rounded-xl border border-[var(--park-border)] bg-white">
                        <summary class="cursor-pointer px-5 py-4 font-semibold focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--park-green)]" data-id="{{ $faq->question }}" data-en="{{ $faq->question_en }}">{{ $faq->question }}</summary>
                        <p class="whitespace-pre-line px-5 pb-5 text-sm leading-6 text-slate-700" data-id="{{ $faq->answer }}" data-en="{{ $faq->answer_en }}">{{ $faq->answer }}</p>
                    </details>
                @empty
                    <p class="rounded-xl border border-dashed border-[var(--park-border)] p-5 text-sm text-slate-600" data-id="FAQ belum tersedia." data-en="No FAQs yet.">FAQ belum tersedia.</p>
                @endforelse
            </div>
        </section>

    </main>

    <footer class="mt-12 bg-[#203d2b] px-5 py-7 text-sm text-white sm:px-8">
        <div class="mx-auto flex max-w-7xl justify-between gap-4">
            <span>The Nice Park Rumpin</span>
            <a href="{{ route('home') }}" class="underline underline-offset-4 hover:text-white/80" data-id="Kembali ke beranda" data-en="Back to home">Kembali ke beranda</a>
        </div>
    </footer>

    @include('partials.lang-toggle-script')
</body>
</html>
