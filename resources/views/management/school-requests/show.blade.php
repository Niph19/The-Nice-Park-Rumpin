<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title data-id="Detail permintaan sekolah - The Nice Park Rumpin" data-en="School request details - The Nice Park Rumpin">Detail permintaan sekolah - The Nice Park Rumpin</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>:root { --park-green:#356B45; --park-paper:#F7F5ED; } body { background:var(--park-paper); color:#1d2b21; font-family:'Instrument Sans',ui-sans-serif,system-ui,sans-serif; }</style>
</head>
<body class="management-shell min-h-screen antialiased">
    @include('management.partials.sidebar')
    <header class="border-b border-[#dfe7db] bg-white">
        <nav class="mx-auto flex max-w-5xl items-center justify-between gap-4 px-5 py-4 sm:px-8" aria-label="Navigasi utama" data-aria-id="Navigasi utama" data-aria-en="Main navigation">
            <a href="{{ route('management.dashboard') }}" class="flex items-center gap-3"><img src="{{ asset('assets/brand/logo/logo.svg') }}" alt="Logo The Nice Park Rumpin" class="h-11 w-11 rounded-full object-contain"><span class="text-sm font-semibold">The Nice Park<br>Rumpin</span></a>
            <div class="flex items-center gap-4"><a href="{{ route('management.school-requests.index') }}" class="text-sm font-medium text-[var(--park-green)] underline underline-offset-4" data-id="Permintaan sekolah" data-en="School requests">Permintaan sekolah</a><button type="button" id="language-toggle" aria-label="Ganti bahasa ke English" aria-pressed="false" class="rounded px-1 py-1 underline underline-offset-4 focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" data-id="ID" data-en="EN">ID</button></div>
        </nav>
    </header>
    <main class="mx-auto max-w-5xl px-5 py-9 sm:px-8 sm:py-12">
        <a href="{{ route('management.school-requests.index') }}" class="font-medium text-[var(--park-green)] underline underline-offset-4" data-id="← Daftar permintaan" data-en="← Request list">← Daftar permintaan</a>
        <section class="mt-6 rounded-2xl border border-[#dfe7db] bg-white p-5 shadow-sm sm:p-8">
            @php [$statusId, $statusEn] = match ($schoolRequest->status) { 'diajukan' => ['Diajukan', 'Submitted'], 'ditinjau' => ['Ditinjau', 'Under review'], 'perlu_revisi' => ['Perlu revisi', 'Revision requested'], 'disetujui' => ['Disetujui', 'Approved'], 'ditolak' => ['Ditolak', 'Rejected'], 'dibatalkan' => ['Dibatalkan', 'Cancelled'], 'kedaluwarsa' => ['Kedaluwarsa', 'Expired'], default => [$schoolRequest->status, $schoolRequest->status] }; @endphp
            <div class="flex flex-wrap items-start justify-between gap-4"><div><p class="text-sm font-semibold uppercase tracking-[.15em] text-[var(--park-green)]" data-id="Permintaan paket sekolah" data-en="School package request">Permintaan paket sekolah</p><h1 class="mt-2 text-3xl font-semibold tracking-tight">{{ $schoolRequest->school_name }}</h1></div><span class="rounded-full bg-[#eaf2e8] px-3 py-1.5 text-sm font-semibold text-[var(--park-green)]" data-id="{{ $statusId }}" data-en="{{ $statusEn }}">{{ $statusId }}</span></div>
            @if (session('review_result'))
                @php [$resultId, $resultEn] = match (session('review_result')) { 'ditinjau' => ['Permintaan ditandai sedang ditinjau.', 'Request marked as under review.'], 'perlu_revisi' => ['Catatan revisi dikirim kepada pemohon.', 'Revision note sent to the applicant.'], 'ditolak' => ['Permintaan ditolak dan alasannya dikirim kepada pemohon.', 'Request rejected and reason sent to the applicant.'], 'disetujui' => ['Permintaan disetujui dan order dibuat.', 'Request approved and order created.'], default => ['', ''] }; @endphp
                <p role="status" class="mt-5 rounded-lg bg-emerald-50 p-4 text-sm text-emerald-900" data-id="{{ $resultId }}" data-en="{{ $resultEn }}">{{ $resultId }}</p>
            @endif
            @if ($errors->any())
                <div role="alert" class="mt-5 rounded-lg bg-red-50 p-4 text-sm text-red-900"><p class="font-semibold" data-id="Periksa kembali tindakan dan catatan." data-en="Check the selected action and note.">Periksa kembali tindakan dan catatan.</p><ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li data-id="{{ $error }}" data-en="The note is required for a revision or rejection and may contain up to 2,000 characters.">{{ $error }}</li>@endforeach</ul></div>
            @endif
            <dl class="mt-7 grid gap-x-8 gap-y-5 border-t border-slate-100 pt-6 sm:grid-cols-2">
                <div><dt class="text-sm text-slate-600" data-id="Pemohon" data-en="Applicant">Pemohon</dt><dd class="mt-1 font-medium">{{ $schoolRequest->user->name }} · {{ $schoolRequest->user->email }}</dd></div>
                <div><dt class="text-sm text-slate-600" data-id="Nomor kontak" data-en="Contact number">Nomor kontak</dt><dd class="mt-1 font-medium">{{ $schoolRequest->contact_phone }}</dd></div>
                <div><dt class="text-sm text-slate-600" data-id="Penanggung jawab" data-en="Person in charge">Penanggung jawab</dt><dd class="mt-1 font-medium">{{ $schoolRequest->pic_name }}</dd></div>
                <div><dt class="text-sm text-slate-600" data-id="Paket" data-en="Package">Paket</dt><dd class="mt-1 font-medium">{{ $schoolRequest->product->name }}</dd></div>
                <div><dt class="text-sm text-slate-600" data-id="Tanggal kunjungan" data-en="Visit date">Tanggal kunjungan</dt><dd class="mt-1 font-medium">{{ $schoolRequest->visit_date->format('d/m/Y') }}</dd></div>
                <div><dt class="text-sm text-slate-600" data-id="Jumlah peserta" data-en="Participants">Jumlah peserta</dt><dd class="mt-1 font-medium">{{ $schoolRequest->participant_count }}</dd></div>
            </dl>
            <section class="mt-8 border-t border-slate-100 pt-6" aria-labelledby="history-heading">
                <h2 id="history-heading" class="text-lg font-semibold" data-id="Riwayat permintaan" data-en="Request history">Riwayat permintaan</h2>
                <ol class="mt-4 space-y-3">
                    @foreach ($schoolRequest->logs as $log)
                        @php [$logId, $logEn] = match ($log->status) { 'diajukan' => ['Diajukan', 'Submitted'], 'ditinjau' => ['Ditinjau', 'Under review'], 'perlu_revisi' => ['Perlu revisi', 'Revision requested'], 'disetujui' => ['Disetujui', 'Approved'], 'ditolak' => ['Ditolak', 'Rejected'], 'dibatalkan' => ['Dibatalkan', 'Cancelled'], 'kedaluwarsa' => ['Kedaluwarsa', 'Expired'], default => [$log->status, $log->status] }; @endphp
                        <li class="border-l-2 border-[#78A66A] pl-4"><div class="flex flex-wrap justify-between gap-2"><span class="font-medium" data-id="{{ $logId }}" data-en="{{ $logEn }}">{{ $logId }}</span><time class="text-sm text-slate-600" datetime="{{ $log->created_at->toIso8601String() }}">{{ $log->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</time></div><p class="mt-1 text-sm text-slate-600" data-id="{{ $log->changedBy?->name ?? 'Sistem' }}" data-en="{{ $log->changedBy?->name ?? 'System' }}">{{ $log->changedBy?->name ?? 'Sistem' }}</p>@if ($log->note)<p class="mt-2 whitespace-pre-line text-sm">{{ $log->note }}</p>@endif</li>
                    @endforeach
                </ol>
            </section>
            @if ($schoolRequest->status === 'diajukan')
                <form method="POST" action="{{ route('management.school-requests.review', $schoolRequest) }}" class="mt-8 border-t border-slate-100 pt-6">@csrf<input type="hidden" name="status" value="ditinjau"><button type="submit" class="rounded-lg bg-[var(--park-green)] px-5 py-3 font-semibold text-white focus:outline-none focus:ring-2 focus:ring-[var(--park-green)] focus:ring-offset-2" data-id="Mulai meninjau" data-en="Start review">Mulai meninjau</button></form>
            @elseif ($schoolRequest->status === 'ditinjau')
                <section class="mt-8 border-t border-slate-100 pt-6" aria-labelledby="review-heading">
                    <h2 id="review-heading" class="text-lg font-semibold" data-id="Keputusan petugas" data-en="Staff decision">Keputusan petugas</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600" data-id="Persetujuan akan memeriksa dan memesan kuota serta membuat order secara atomik." data-en="Approval checks and reserves quota and creates the order atomically.">Persetujuan akan memeriksa dan memesan kuota serta membuat order secara atomik.</p>
                    <form method="POST" action="{{ route('management.school-requests.review', $schoolRequest) }}" class="mt-5 space-y-4">@csrf
                        <div><label for="note" class="block text-sm font-medium" data-id="Catatan untuk pemohon" data-en="Note for applicant">Catatan untuk pemohon</label><textarea id="note" name="note" rows="4" maxlength="2000" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-[var(--park-green)] focus:outline-none focus:ring-2 focus:ring-[var(--park-green)]" aria-describedby="note-help note-error">{{ old('note') }}</textarea><p id="note-help" class="mt-1 text-sm text-slate-600" data-id="Wajib untuk permintaan revisi atau penolakan; opsional untuk persetujuan." data-en="Required for revision or rejection; optional for approval.">Wajib untuk permintaan revisi atau penolakan; opsional untuk persetujuan.</p>@error('note')<p id="note-error" class="mt-1 text-sm font-medium text-red-700" role="alert" data-id="{{ $message }}" data-en="Enter a note. It is required for revision or rejection and can contain up to 2,000 characters.">{{ $message }}</p>@enderror</div>
                        <div class="flex flex-wrap gap-3"><button type="submit" name="status" value="disetujui" class="rounded-lg bg-[var(--park-green)] px-4 py-2.5 font-semibold text-white focus:outline-none focus:ring-2 focus:ring-[var(--park-green)] focus:ring-offset-2" data-id="Setujui dan buat order" data-en="Approve and create order">Setujui dan buat order</button><button type="submit" name="status" value="perlu_revisi" class="rounded-lg border border-amber-700 px-4 py-2.5 font-semibold text-amber-900 focus:outline-none focus:ring-2 focus:ring-amber-700 focus:ring-offset-2" data-id="Minta revisi" data-en="Request revision">Minta revisi</button><button type="submit" name="status" value="ditolak" class="rounded-lg border border-red-700 px-4 py-2.5 font-semibold text-red-800 focus:outline-none focus:ring-2 focus:ring-red-700 focus:ring-offset-2" data-id="Tolak permintaan" data-en="Reject request">Tolak permintaan</button></div>
                    </form>
                </section>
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
