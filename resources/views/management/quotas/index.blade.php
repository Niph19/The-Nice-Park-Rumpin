<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title data-id="Kelola kuota tanggal - {{ config('app.name') }}" data-en="Manage daily quotas - {{ config('app.name') }}">Kelola kuota tanggal - {{ config('app.name') }}</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-slate-50 px-4 py-8 text-slate-900 sm:px-6 sm:py-12">
    @include('management.partials.sidebar')
        <main class="mx-auto max-w-6xl rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200 sm:p-8">
            <header class="flex flex-wrap items-center justify-between gap-4">
                <h1 class="text-2xl font-semibold" data-id="Kuota kunjungan harian" data-en="Daily visit quotas">Kuota kunjungan harian</h1>
                <button type="button" id="language-toggle" aria-label="Ganti bahasa ke English" aria-pressed="false" class="rounded-md border border-sky-700 px-3 py-2 text-sm font-medium text-sky-800 underline focus:outline-none focus:ring-2 focus:ring-sky-600" data-id="ID" data-en="EN">ID</button>
            </header>
            <p class="mt-2 text-sm leading-6 text-slate-600" data-id="Tanggal tanpa konfigurasi kuota tidak tersedia untuk pemesanan. Kuota berlaku untuk semua kategori tiket." data-en="Dates without configured quotas are unavailable for booking. The quota is shared across all ticket categories.">Tanggal tanpa konfigurasi kuota tidak tersedia untuk pemesanan. Kuota berlaku untuk semua kategori tiket.</p>

            @if (session('status'))
                <p role="status" class="mt-5 rounded-md bg-green-50 p-3 text-sm text-green-800" data-id="{{ session('status') }}" data-en="{{ session('status') === 'Kuota tanggal berhasil ditambahkan.' ? 'Daily quota added.' : 'Daily quota updated.' }}">{{ session('status') }}</p>
            @endif

            @if ($errors->any())
                <div role="alert" class="mt-5 rounded-md bg-red-50 p-4 text-sm text-red-800">
                    <p class="font-medium" data-id="Periksa kembali data kuota." data-en="Please review the quota details.">Periksa kembali data kuota.</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)<li data-id="{{ $error }}" data-en="Please check the entered date, capacity, or closure details.">{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <section aria-labelledby="new-quota-heading" class="mt-8 rounded-lg border border-slate-200 p-4 sm:p-5">
                <h2 id="new-quota-heading" class="text-lg font-semibold" data-id="Atur tanggal baru" data-en="Configure a date">Atur tanggal baru</h2>
                <form method="POST" action="{{ route('management.quotas.store') }}" class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @csrf
                    <div>
                        <label for="visit_date" class="block text-sm font-medium" data-id="Tanggal kunjungan" data-en="Visit date">Tanggal kunjungan</label>
                        <input id="visit_date" name="visit_date" type="date" value="{{ old('visit_date') }}" required @error('visit_date') aria-invalid="true" @enderror class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-600/20">
                    </div>
                    <div>
                        <label for="quota" class="block text-sm font-medium" data-id="Kapasitas peserta" data-en="Visitor capacity">Kapasitas peserta</label>
                        <input id="quota" name="quota" type="number" min="0" step="1" value="{{ old('quota') }}" required @error('quota') aria-invalid="true" @enderror class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-600/20">
                    </div>
                    <div>
                        <label for="close_reason" class="block text-sm font-medium" data-id="Alasan penutupan (opsional)" data-en="Closure reason (optional)">Alasan penutupan (opsional)</label>
                        <input id="close_reason" name="close_reason" maxlength="255" value="{{ old('close_reason') }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-600/20">
                    </div>
                    <div class="flex items-end gap-3 pb-2">
                        <input type="hidden" name="is_closed" value="0">
                        <input id="new_is_closed" name="is_closed" type="checkbox" value="1" @checked(old('is_closed')) class="h-4 w-4 rounded border-slate-300 text-sky-700 focus:ring-sky-600">
                        <label for="new_is_closed" class="text-sm font-medium" data-id="Tutup tanggal ini" data-en="Close this date">Tutup tanggal ini</label>
                    </div>
                    <div class="sm:col-span-2 lg:col-span-4">
                        <button type="submit" class="rounded-md bg-sky-700 px-4 py-2 font-medium text-white hover:bg-sky-800 focus:outline-none focus:ring-2 focus:ring-sky-600 focus:ring-offset-2" data-id="Simpan tanggal" data-en="Save date">Simpan tanggal</button>
                    </div>
                </form>
            </section>

            <section aria-labelledby="quotas-heading" class="mt-8">
                <h2 id="quotas-heading" class="text-lg font-semibold" data-id="Tanggal yang dikonfigurasi" data-en="Configured dates">Tanggal yang dikonfigurasi</h2>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[780px] text-left text-sm">
                        <thead class="border-b border-slate-200 text-slate-600">
                            <tr><th scope="col" class="px-3 py-3 font-medium" data-id="Tanggal" data-en="Date">Tanggal</th><th scope="col" class="px-3 py-3 font-medium" data-id="Kapasitas" data-en="Capacity">Kapasitas</th><th scope="col" class="px-3 py-3 font-medium" data-id="Terpakai" data-en="Booked">Terpakai</th><th scope="col" class="px-3 py-3 font-medium" data-id="Status dan alasan" data-en="Status and reason">Status dan alasan</th><th scope="col" class="px-3 py-3 font-medium" data-id="Tindakan" data-en="Actions">Tindakan</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($quotas as $quota)
                                <tr>
                                    <td class="px-3 py-4 font-medium">{{ $quota->visit_date->format('d/m/Y') }}</td>
                                    <td class="px-3 py-4">{{ $quota->quota }}</td>
                                    <td class="px-3 py-4">{{ $quota->booked }}</td>
                                    <td class="px-3 py-4"><span data-id="{{ $quota->is_closed ? 'Ditutup' : 'Dibuka' }}" data-en="{{ $quota->is_closed ? 'Closed' : 'Open' }}">{{ $quota->is_closed ? 'Ditutup' : 'Dibuka' }}</span>@if ($quota->close_reason)<span class="mt-1 block text-slate-600">{{ $quota->close_reason }}</span>@endif</td>
                                    <td class="px-3 py-4">
                                        <form method="POST" action="{{ route('management.quotas.update', $quota) }}" class="grid max-w-sm gap-3">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="visit_date" value="{{ $quota->visit_date->format('Y-m-d') }}">
                                            <div>
                                                <label for="quota-{{ $quota->id }}" class="block text-xs font-medium text-slate-600" data-id="Kapasitas" data-en="Capacity">Kapasitas</label>
                                                <input id="quota-{{ $quota->id }}" name="quota" type="number" min="{{ $quota->booked }}" step="1" value="{{ $quota->quota }}" required class="mt-1 w-28 rounded-md border border-slate-300 px-2 py-1.5 focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-600/20">
                                            </div>
                                            <div>
                                                <label for="reason-{{ $quota->id }}" class="block text-xs font-medium text-slate-600" data-id="Alasan penutupan" data-en="Closure reason">Alasan penutupan</label>
                                                <input id="reason-{{ $quota->id }}" name="close_reason" maxlength="255" value="{{ $quota->close_reason }}" class="mt-1 w-full rounded-md border border-slate-300 px-2 py-1.5 focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-600/20">
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <input type="hidden" name="is_closed" value="0">
                                                <input id="closed-{{ $quota->id }}" name="is_closed" type="checkbox" value="1" @checked($quota->is_closed) class="h-4 w-4 rounded border-slate-300 text-sky-700 focus:ring-sky-600">
                                                <label for="closed-{{ $quota->id }}" class="text-xs font-medium" data-id="Tutup tanggal" data-en="Close date">Tutup tanggal</label>
                                            </div>
                                            <button type="submit" class="w-fit rounded-md border border-sky-700 px-3 py-1.5 font-medium text-sky-800 hover:bg-sky-50 focus:outline-none focus:ring-2 focus:ring-sky-600" data-id="Simpan perubahan" data-en="Save changes">Simpan perubahan</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-3 py-8 text-center text-slate-600" data-id="Belum ada tanggal dengan kuota." data-en="No dates have configured quotas yet.">Belum ada tanggal dengan kuota.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-5">{{ $quotas->links() }}</div>
            </section>

            <p class="mt-6"><a href="{{ route('management.dashboard') }}" class="font-medium text-sky-700 underline" data-id="Kembali ke area pengelola" data-en="Back to management">Kembali ke area pengelola</a></p>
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
