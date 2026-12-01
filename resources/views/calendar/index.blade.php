<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title data-id="Kalender ketersediaan - {{ config('app.name') }}" data-en="Availability calendar - {{ config('app.name') }}">Kalender ketersediaan - {{ config('app.name') }}</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-slate-50 px-4 py-8 text-slate-900 sm:px-6 sm:py-12">
        <main class="mx-auto max-w-6xl rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200 sm:p-8">
            <header class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-semibold" data-id="Kalender ketersediaan kunjungan" data-en="Visit availability calendar">Kalender ketersediaan kunjungan</h1>
                    <p class="mt-2 max-w-3xl text-sm leading-6 text-slate-600" data-id="Tanggal hanya tersedia jika admin sudah mengatur kuota. Tanggal lampau, penuh, atau ditutup tidak dapat dipilih." data-en="A date is available only after an admin configures its quota. Past, full, and closed dates cannot be selected.">Tanggal hanya tersedia jika admin sudah mengatur kuota. Tanggal lampau, penuh, atau ditutup tidak dapat dipilih.</p>
                </div>
                <button type="button" id="language-toggle" aria-label="Ganti bahasa ke English" aria-pressed="false" class="rounded-md border border-sky-700 px-3 py-2 text-sm font-medium text-sky-800 underline focus:outline-none focus:ring-2 focus:ring-sky-600" data-id="ID" data-en="EN">ID</button>
            </header>

            <nav aria-label="Navigasi utama" class="mt-5 flex flex-wrap gap-4 text-sm font-medium">
                <a href="{{ route('home') }}" class="text-sky-800 underline" data-id="Beranda" data-en="Home">Beranda</a>
                <a href="{{ route('catalog.index') }}" class="text-sky-800 underline" data-id="Katalog" data-en="Catalog">Katalog</a>
            </nav>

            <p class="mt-6 rounded-md bg-sky-50 p-3 text-sm leading-6 text-sky-950" data-id="Halaman ini menampilkan ketersediaan tanggal. Pemesanan belum tersedia di halaman ini." data-en="This page shows date availability only. Booking is not available on this page yet.">Halaman ini menampilkan ketersediaan tanggal. Pemesanan belum tersedia di halaman ini.</p>

            <section aria-labelledby="calendar-month" class="mt-8">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <a href="{{ route('calendar.index', ['month' => $previousMonth, 'product_id' => $product?->id]) }}" class="rounded-md border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-sky-600" data-id="← Bulan sebelumnya" data-en="← Previous month">← Bulan sebelumnya</a>
                    <h2 id="calendar-month" class="text-xl font-semibold" data-id="{{ $month->locale('id')->translatedFormat('F Y') }}" data-en="{{ $month->locale('en')->translatedFormat('F Y') }}">{{ $month->locale('id')->translatedFormat('F Y') }}</h2>
                    <a href="{{ route('calendar.index', ['month' => $nextMonth, 'product_id' => $product?->id]) }}" class="rounded-md border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-sky-600" data-id="Bulan berikutnya →" data-en="Next month →">Bulan berikutnya →</a>
                </div>

                <div class="mt-5">
                    <table class="w-full table-fixed border-collapse text-center text-sm" aria-labelledby="calendar-month">
                        <thead>
                            <tr class="text-slate-600">
                                <th scope="col" class="px-1 py-2 text-xs font-medium sm:px-2 sm:py-3 sm:text-sm" data-id="Sen" data-en="Mon">Sen</th>
                                <th scope="col" class="px-1 py-2 text-xs font-medium sm:px-2 sm:py-3 sm:text-sm" data-id="Sel" data-en="Tue">Sel</th>
                                <th scope="col" class="px-1 py-2 text-xs font-medium sm:px-2 sm:py-3 sm:text-sm" data-id="Rab" data-en="Wed">Rab</th>
                                <th scope="col" class="px-1 py-2 text-xs font-medium sm:px-2 sm:py-3 sm:text-sm" data-id="Kam" data-en="Thu">Kam</th>
                                <th scope="col" class="px-1 py-2 text-xs font-medium sm:px-2 sm:py-3 sm:text-sm" data-id="Jum" data-en="Fri">Jum</th>
                                <th scope="col" class="px-1 py-2 text-xs font-medium sm:px-2 sm:py-3 sm:text-sm" data-id="Sab" data-en="Sat">Sab</th>
                                <th scope="col" class="px-1 py-2 text-xs font-medium sm:px-2 sm:py-3 sm:text-sm" data-id="Min" data-en="Sun">Min</th>
                            </tr>
                        </thead>
                        <tbody class="border-t border-slate-200">
                            @foreach ($weeks as $week)
                                <tr>
                                    @foreach ($week as $day)
                                        @if ($day === null)
                                            <td class="border-b border-slate-100 p-1" aria-hidden="true"></td>
                                        @else
                                            @php
                                                $dateKey = $day['date']->format('Y-m-d');
                                                $isSelected = $selectedDate?->format('Y-m-d') === $dateKey;
                                                $statusId = match ($day['status']) {
                                                    'available' => 'Tersedia',
                                                    'closed' => 'Ditutup',
                                                    'full' => 'Penuh',
                                                    'past' => 'Lewat',
                                                    default => 'Belum tersedia',
                                                };
                                                $statusEn = match ($day['status']) {
                                                    'available' => 'Available',
                                                    'closed' => 'Closed',
                                                    'full' => 'Full',
                                                    'past' => 'Past',
                                                    default => 'No quota',
                                                };
                                            @endphp
                                            <td class="border-b border-slate-100 p-0.5 align-top sm:p-1">
                                                @if ($day['status'] === 'available')
                                                    <a href="{{ $product ? route('orders.create', ['product_id' => $product->id, 'visit_date' => $dateKey]) : route('calendar.index', ['month' => $month->format('Y-m'), 'date' => $dateKey]) }}" data-date="{{ $dateKey }}" data-status="available" data-selected="{{ $isSelected ? 'true' : 'false' }}" data-remaining="{{ $day['remaining'] }}" @if ($isSelected) aria-current="date" @endif class="flex min-h-20 flex-col items-center gap-1 rounded-md border p-1 hover:bg-sky-50 focus:outline-none focus:ring-2 focus:ring-sky-600 sm:min-h-24 sm:p-2 {{ $isSelected ? 'border-sky-700 bg-sky-50' : 'border-emerald-200 bg-emerald-50' }}">
                                                        <span class="text-base font-semibold">{{ $day['date']->day }}</span>
                                                        <span class="break-words text-[10px] font-medium leading-tight text-emerald-800 sm:text-xs" data-id="{{ $statusId }}" data-en="{{ $statusEn }}">{{ $statusId }}</span>
                                                        <span class="break-words text-[10px] leading-tight text-slate-700 sm:text-xs" data-id="Sisa {{ $day['remaining'] }}" data-en="{{ $day['remaining'] }} left">Sisa {{ $day['remaining'] }}</span>
                                                        @if ($day['holiday'])<span class="max-w-full break-words text-xs text-slate-600">{{ $day['holiday'] }}</span>@endif
                                                    </a>
                                                @else
                                                    <div data-date="{{ $dateKey }}" data-status="{{ $day['status'] }}" data-selected="false" aria-disabled="true" class="flex min-h-20 flex-col items-center gap-1 rounded-md border border-slate-200 bg-slate-100 p-1 text-slate-500 sm:min-h-24 sm:p-2">
                                                        <span class="text-base font-semibold">{{ $day['date']->day }}</span>
                                                        <span class="break-words text-[10px] font-medium leading-tight sm:text-xs" data-id="{{ $statusId }}" data-en="{{ $statusEn }}">{{ $statusId }}</span>
                                                        @if ($day['holiday'])<span class="max-w-full break-words text-xs">{{ $day['holiday'] }}</span>@endif
                                                    </div>
                                                @endif
                                            </td>
                                        @endif
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            @if ($selectedDate)
                <p role="status" class="mt-5 rounded-md bg-emerald-50 p-4 text-sm text-emerald-900" data-id="Tanggal {{ $selectedDate->format('d/m/Y') }} dipilih. Sisa kapasitas: {{ $selectedRemaining }}." data-en="{{ $selectedDate->format('d/m/Y') }} selected. Remaining capacity: {{ $selectedRemaining }}.">Tanggal {{ $selectedDate->format('d/m/Y') }} dipilih. Sisa kapasitas: {{ $selectedRemaining }}.</p>
            @endif

            <p class="mt-6 text-sm text-slate-600" data-id="Kapasitas diambil dari kuota taman yang dikonfigurasi admin; kuota tidak dibuat otomatis." data-en="Capacity comes from the park quota configured by an admin; quota rows are never created automatically.">Kapasitas diambil dari kuota taman yang dikonfigurasi admin; kuota tidak dibuat otomatis.</p>
        </main>
        <script>
            document.getElementById('language-toggle').addEventListener('click', (event) => {
                const button = event.currentTarget;
                const isEnglish = document.documentElement.lang !== 'en';
                document.documentElement.lang = isEnglish ? 'en' : 'id';
                button.textContent = isEnglish ? 'EN' : 'ID';
                button.setAttribute('aria-label', isEnglish ? 'Switch to Bahasa Indonesia' : 'Switch to English');
                button.setAttribute('aria-pressed', String(isEnglish));
                document.querySelectorAll('[data-id][data-en]').forEach((element) => {
                    element.textContent = isEnglish ? element.dataset.en : element.dataset.id;
                });
            });
        </script>
    </body>
</html>
