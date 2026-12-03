<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title data-id="Permintaan sekolah - The Nice Park Rumpin" data-en="School requests - The Nice Park Rumpin">Permintaan sekolah - The Nice Park Rumpin</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>:root { --park-green:#356B45; --park-paper:#F7F5ED; } body { background:var(--park-paper); color:#1d2b21; font-family:'Instrument Sans',ui-sans-serif,system-ui,sans-serif; }</style>
</head>
<body class="account-shell min-h-screen antialiased">
    @include('partials.customer-navigation')
    <header class="border-b border-[#dfe7db] bg-white"><nav class="mx-auto flex max-w-5xl items-center justify-between px-5 py-4 sm:px-8" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" class="flex items-center gap-3"><img src="{{ asset('assets/brand/logo/logo.svg') }}" alt="Logo The Nice Park Rumpin" class="h-11 w-11 rounded-full object-contain"><span class="text-sm font-semibold">The Nice Park<br>Rumpin</span></a>
        <div class="flex items-center gap-4"><a href="{{ route('orders.index') }}" class="text-sm font-medium text-[var(--park-green)] underline underline-offset-4" data-id="Pesanan" data-en="Orders">Pesanan</a><button type="button" id="language-toggle" aria-label="Ganti bahasa ke English" aria-pressed="false" class="rounded px-1 py-1 underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="ID" data-en="EN">ID</button></div>
    </nav></header>
    <main class="mx-auto max-w-5xl px-5 py-10 sm:px-8 sm:py-14">
        <div class="flex flex-wrap items-end justify-between gap-4"><div><p class="text-sm font-semibold uppercase tracking-[.15em] text-[var(--park-green)]" data-id="Akun pengunjung" data-en="Visitor account">Akun pengunjung</p><h1 class="mt-2 text-3xl font-semibold tracking-tight" data-id="Permintaan paket sekolah" data-en="School package requests">Permintaan paket sekolah</h1></div><a href="{{ route('school-requests.create') }}" class="inline-flex rounded-lg bg-[var(--park-green)] px-4 py-2.5 font-semibold text-white focus:outline-none focus:ring-2 focus:ring-[var(--park-green)] focus:ring-offset-2" data-id="Ajukan permintaan" data-en="Submit a request">Ajukan permintaan</a></div>
        @if (session('status'))
            @php [$statusId, $statusEn] = match (session('status')) { 'Permintaan berhasil diperbarui dan dikirim ulang.' => ['Permintaan berhasil diperbarui dan dikirim ulang.', 'Your request was updated and resubmitted.'], 'Permintaan paket sekolah berhasil dikirim.' => ['Permintaan paket sekolah berhasil dikirim.', 'Your school package request was submitted.'], 'Permintaan berhasil dibatalkan.' => ['Permintaan berhasil dibatalkan.', 'Your request was cancelled.'], default => [session('status'), session('status')] }; @endphp
            <p role="status" class="mt-5 rounded-lg bg-emerald-50 p-4 text-sm text-emerald-900" data-id="{{ $statusId }}" data-en="{{ $statusEn }}">{{ $statusId }}</p>
        @endif
        @if ($schoolRequests->isEmpty())
            <section class="mt-7 rounded-2xl border border-[#dfe7db] bg-white p-7 text-center"><h2 class="text-lg font-semibold" data-id="Belum ada permintaan" data-en="No requests yet">Belum ada permintaan</h2><p class="mt-2 text-slate-600" data-id="Permintaan paket sekolah yang kamu kirim akan muncul di sini." data-en="School package requests you submit will appear here.">Permintaan paket sekolah yang kamu kirim akan muncul di sini.</p></section>
        @else
            <div class="mt-7 space-y-4">
                @foreach ($schoolRequests as $schoolRequest)
                    @php
                        [$statusId, $statusEn] = match ($schoolRequest->status) {
                            'diajukan' => ['Diajukan', 'Submitted'], 'ditinjau' => ['Ditinjau', 'Under review'], 'perlu_revisi' => ['Perlu revisi', 'Revision requested'], 'disetujui' => ['Disetujui', 'Approved'], 'ditolak' => ['Ditolak', 'Rejected'], 'dibatalkan' => ['Dibatalkan', 'Cancelled'], 'kedaluwarsa' => ['Kedaluwarsa', 'Expired'], default => [$schoolRequest->status, $schoolRequest->status],
                        };
                    @endphp
                    <article class="rounded-2xl border border-[#dfe7db] bg-white p-5 shadow-sm sm:p-7">
                        <div class="flex flex-wrap items-start justify-between gap-3"><div><p class="text-sm text-slate-600">{{ $schoolRequest->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p><h2 class="mt-1 text-xl font-semibold">{{ $schoolRequest->school_name }}</h2></div><span class="rounded-full bg-[#eaf2e8] px-3 py-1 text-sm font-semibold text-[var(--park-green)]" data-id="{{ $statusId }}" data-en="{{ $statusEn }}">{{ $statusId }}</span></div>
                        <dl class="mt-5 grid gap-3 text-sm sm:grid-cols-2"><div><dt class="text-slate-600" data-id="Paket" data-en="Package">Paket</dt><dd class="font-medium">{{ $schoolRequest->product->name }}</dd></div><div><dt class="text-slate-600" data-id="Tanggal kunjungan" data-en="Visit date">Tanggal kunjungan</dt><dd class="font-medium">{{ $schoolRequest->visit_date->format('d/m/Y') }}</dd></div><div><dt class="text-slate-600" data-id="Penanggung jawab" data-en="Person in charge">Penanggung jawab</dt><dd class="font-medium">{{ $schoolRequest->pic_name }}</dd></div><div><dt class="text-slate-600" data-id="Jumlah peserta" data-en="Participants">Jumlah peserta</dt><dd class="font-medium">{{ $schoolRequest->participant_count }}</dd></div></dl>
                        <ol class="mt-5 border-t border-slate-100 pt-4" aria-label="Riwayat status permintaan">
                            @foreach ($schoolRequest->logs as $log)
                                @php [$logId, $logEn] = match ($log->status) { 'diajukan' => ['Diajukan', 'Submitted'], 'ditinjau' => ['Ditinjau', 'Under review'], 'perlu_revisi' => ['Perlu revisi', 'Revision requested'], 'disetujui' => ['Disetujui', 'Approved'], 'ditolak' => ['Ditolak', 'Rejected'], 'dibatalkan' => ['Dibatalkan', 'Cancelled'], 'kedaluwarsa' => ['Kedaluwarsa', 'Expired'], default => [$log->status, $log->status] }; @endphp
                                <li class="py-2 text-sm">
                                    <div class="flex justify-between gap-4"><span data-id="{{ $logId }}" data-en="{{ $logEn }}">{{ $logId }}</span><time class="text-slate-600" datetime="{{ $log->created_at->toIso8601String() }}">{{ $log->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</time></div>
                                    @if ($log->note)<p class="mt-1 whitespace-pre-line text-slate-700">{{ $log->note }}</p>@endif
                                </li>
                            @endforeach
                        </ol>
                        @if ($schoolRequest->status === 'perlu_revisi')<a href="{{ route('school-requests.edit', $schoolRequest) }}" class="mt-4 inline-flex rounded-lg bg-[var(--park-green)] px-4 py-2 font-semibold text-white focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="Perbaiki dan kirim ulang" data-en="Revise and resubmit">Perbaiki dan kirim ulang</a>@endif
                        @if ($schoolRequest->status === 'disetujui' && $schoolRequest->order)<a href="{{ route('orders.show', $schoolRequest->order) }}" class="mt-4 inline-flex rounded-lg bg-[var(--park-green)] px-4 py-2 font-semibold text-white focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="Lihat pesanan" data-en="View order">Lihat pesanan</a>@elseif (in_array($schoolRequest->status, ['diajukan', 'ditinjau', 'perlu_revisi'], true))<form method="POST" action="{{ route('school-requests.cancel', $schoolRequest) }}" class="mt-4">@csrf<button type="submit" class="rounded-lg border border-red-700 px-4 py-2 font-medium text-red-800 underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-red-700" data-id="Batalkan permintaan" data-en="Cancel request">Batalkan permintaan</button></form>@endif
                    </article>
                @endforeach
            </div>
            @if ($schoolRequests->hasPages())
                <nav class="mt-8 flex items-center justify-between gap-4" aria-label="Navigasi halaman permintaan sekolah" data-aria-id="Navigasi halaman permintaan sekolah" data-aria-en="School request pages">
                    @if ($schoolRequests->previousPageUrl())<a href="{{ $schoolRequests->previousPageUrl() }}" class="rounded-lg border border-[var(--park-green)] px-4 py-2 font-medium text-[var(--park-green)] underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="Sebelumnya" data-en="Previous">Sebelumnya</a>@else<span class="rounded-lg border border-slate-300 px-4 py-2 text-slate-500" aria-disabled="true" data-id="Sebelumnya" data-en="Previous">Sebelumnya</span>@endif
                    <span class="text-sm text-slate-600"><span data-id="Halaman" data-en="Page">Halaman</span> {{ $schoolRequests->currentPage() }} <span data-id="dari" data-en="of">dari</span> {{ $schoolRequests->lastPage() }}</span>
                    @if ($schoolRequests->nextPageUrl())<a href="{{ $schoolRequests->nextPageUrl() }}" class="rounded-lg border border-[var(--park-green)] px-4 py-2 font-medium text-[var(--park-green)] underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="Selanjutnya" data-en="Next">Selanjutnya</a>@else<span class="rounded-lg border border-slate-300 px-4 py-2 text-slate-500" aria-disabled="true" data-id="Selanjutnya" data-en="Next">Selanjutnya</span>@endif
                </nav>
            @endif
        @endif
    </main>
    <script>document.getElementById('language-toggle').addEventListener('click', (event) => { const button = event.currentTarget; const isEnglish = document.documentElement.lang !== 'en'; document.documentElement.lang = isEnglish ? 'en' : 'id'; button.textContent = isEnglish ? 'EN' : 'ID'; button.setAttribute('aria-label', isEnglish ? 'Switch to Bahasa Indonesia' : 'Ganti bahasa ke English'); button.setAttribute('aria-pressed', String(isEnglish)); document.querySelectorAll('[data-id][data-en]').forEach((element) => { element.textContent = isEnglish ? element.dataset.en : element.dataset.id; }); document.querySelectorAll('[data-aria-id][data-aria-en]').forEach((element) => { element.setAttribute('aria-label', isEnglish ? element.dataset.ariaEn : element.dataset.ariaId); }); });</script>
</body>
</html>
