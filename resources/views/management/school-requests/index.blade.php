<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title data-id="Tinjau permintaan sekolah - The Nice Park Rumpin" data-en="Review school requests - The Nice Park Rumpin">Tinjau permintaan sekolah - The Nice Park Rumpin</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>:root { --park-green:#356B45; --park-paper:#F7F5ED; } body { background:var(--park-paper); color:#1d2b21; font-family:'Instrument Sans',ui-sans-serif,system-ui,sans-serif; }</style>
</head>
<body class="management-shell min-h-screen antialiased">
    @include('management.partials.sidebar')
    <header class="border-b border-[#dfe7db] bg-white">
        <nav class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-5 py-4 sm:px-8" aria-label="Navigasi utama" data-aria-id="Navigasi utama" data-aria-en="Main navigation">
            <a href="{{ route('management.dashboard') }}" class="flex items-center gap-3"><img src="{{ asset('assets/brand/logo/logo.svg') }}" alt="Logo The Nice Park Rumpin" class="h-11 w-11 rounded-full object-contain"><span class="text-sm font-semibold">The Nice Park<br>Rumpin</span></a>
            <div class="flex items-center gap-4"><a href="{{ route('management.school-requests.index') }}" aria-current="page" class="text-sm font-semibold text-[var(--park-green)] underline underline-offset-4" data-id="Permintaan sekolah" data-en="School requests">Permintaan sekolah</a><button type="button" id="language-toggle" aria-label="Ganti bahasa ke English" aria-pressed="false" class="rounded px-1 py-1 underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="ID" data-en="EN">ID</button></div>
        </nav>
    </header>
    <main class="mx-auto max-w-6xl px-5 py-9 sm:px-8 sm:py-12">
        <a href="{{ route('management.dashboard') }}" class="font-medium text-[var(--park-green)] underline underline-offset-4" data-id="← Area pengelola" data-en="← Management area">← Area pengelola</a>
        <div class="mt-6 flex flex-wrap items-end justify-between gap-4"><div><p class="text-sm font-semibold uppercase tracking-[.15em] text-[var(--park-green)]" data-id="Operasional" data-en="Operations">Operasional</p><h1 class="mt-2 text-3xl font-semibold tracking-tight" data-id="Tinjau permintaan sekolah" data-en="Review school requests">Tinjau permintaan sekolah</h1></div><p class="text-sm text-slate-600"><span data-id="Jumlah" data-en="Requests">Jumlah</span>: {{ $schoolRequests->total() }}</p></div>
        @if ($schoolRequests->isEmpty())
            <section class="mt-7 rounded-2xl border border-[#dfe7db] bg-white p-7 text-center"><h2 class="text-lg font-semibold" data-id="Belum ada permintaan sekolah" data-en="No school requests yet">Belum ada permintaan sekolah</h2><p class="mt-2 text-slate-600" data-id="Permintaan baru akan muncul di halaman ini." data-en="New requests will appear here.">Permintaan baru akan muncul di halaman ini.</p></section>
        @else
            <div class="mt-7 space-y-4">
                @foreach ($schoolRequests as $schoolRequest)
                    @php [$statusId, $statusEn] = match ($schoolRequest->status) { 'diajukan' => ['Diajukan', 'Submitted'], 'ditinjau' => ['Ditinjau', 'Under review'], 'perlu_revisi' => ['Perlu revisi', 'Revision requested'], 'disetujui' => ['Disetujui', 'Approved'], 'ditolak' => ['Ditolak', 'Rejected'], 'dibatalkan' => ['Dibatalkan', 'Cancelled'], 'kedaluwarsa' => ['Kedaluwarsa', 'Expired'], default => [$schoolRequest->status, $schoolRequest->status] }; @endphp
                    <article class="rounded-2xl border border-[#dfe7db] bg-white p-5 shadow-sm sm:p-6">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div><p class="text-sm text-slate-600">{{ $schoolRequest->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p><h2 class="mt-1 text-xl font-semibold">{{ $schoolRequest->school_name }}</h2><p class="mt-1 text-sm text-slate-600">{{ $schoolRequest->user->name }} · {{ $schoolRequest->user->email }}</p></div>
                            <span class="rounded-full bg-[#eaf2e8] px-3 py-1.5 text-sm font-semibold text-[var(--park-green)]" data-id="{{ $statusId }}" data-en="{{ $statusEn }}">{{ $statusId }}</span>
                        </div>
                        <dl class="mt-5 grid gap-x-8 gap-y-3 border-t border-slate-100 pt-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
                            <div><dt class="text-slate-600" data-id="Paket" data-en="Package">Paket</dt><dd class="mt-1 font-medium">{{ $schoolRequest->product->name }}</dd></div>
                            <div><dt class="text-slate-600" data-id="Tanggal kunjungan" data-en="Visit date">Tanggal kunjungan</dt><dd class="mt-1 font-medium">{{ $schoolRequest->visit_date->format('d/m/Y') }}</dd></div>
                            <div><dt class="text-slate-600" data-id="Jumlah peserta" data-en="Participants">Jumlah peserta</dt><dd class="mt-1 font-medium">{{ $schoolRequest->participant_count }}</dd></div>
                            <div><dt class="text-slate-600" data-id="Penanggung jawab" data-en="Person in charge">Penanggung jawab</dt><dd class="mt-1 font-medium">{{ $schoolRequest->pic_name }}</dd></div>
                        </dl>
                        <a href="{{ route('management.school-requests.show', $schoolRequest) }}" class="mt-5 inline-flex font-semibold text-[var(--park-green)] underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="Buka permintaan" data-en="Open request">Buka permintaan</a>
                    </article>
                @endforeach
            </div>
            @if ($schoolRequests->hasPages())
                <nav class="mt-8 flex items-center justify-between gap-4" aria-label="Halaman permintaan sekolah" data-aria-id="Halaman permintaan sekolah" data-aria-en="School request pages">
                    @if ($schoolRequests->previousPageUrl())<a href="{{ $schoolRequests->previousPageUrl() }}" class="rounded-lg border border-[var(--park-green)] px-4 py-2 font-medium text-[var(--park-green)] underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="Sebelumnya" data-en="Previous">Sebelumnya</a>@else<span aria-disabled="true" class="rounded-lg border border-slate-300 px-4 py-2 text-slate-500" data-id="Sebelumnya" data-en="Previous">Sebelumnya</span>@endif
                    <span class="text-sm text-slate-600"><span data-id="Halaman" data-en="Page">Halaman</span> {{ $schoolRequests->currentPage() }} <span data-id="dari" data-en="of">dari</span> {{ $schoolRequests->lastPage() }}</span>
                    @if ($schoolRequests->nextPageUrl())<a href="{{ $schoolRequests->nextPageUrl() }}" class="rounded-lg border border-[var(--park-green)] px-4 py-2 font-medium text-[var(--park-green)] underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="Selanjutnya" data-en="Next">Selanjutnya</a>@else<span aria-disabled="true" class="rounded-lg border border-slate-300 px-4 py-2 text-slate-500" data-id="Selanjutnya" data-en="Next">Selanjutnya</span>@endif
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
            document.querySelectorAll('[data-id][data-en]').forEach((element) => { element.textContent = isEnglish ? element.dataset.en : element.dataset.id; });
            document.querySelectorAll('[data-aria-id][data-aria-en]').forEach((element) => { element.setAttribute('aria-label', isEnglish ? element.dataset.ariaEn : element.dataset.ariaId); });
        });
    </script>
</body>
</html>
