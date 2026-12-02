<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title data-id="Kelola hari libur - {{ config('app.name') }}" data-en="Manage holidays - {{ config('app.name') }}">Kelola hari libur - {{ config('app.name') }}</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-slate-50 px-4 py-8 text-slate-900 sm:px-6 sm:py-12">
    @include('management.partials.sidebar')
        <main class="mx-auto max-w-5xl rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200 sm:p-8">
            <header class="flex flex-wrap items-center justify-between gap-4">
                <h1 class="text-2xl font-semibold" data-id="Hari libur nasional" data-en="National holidays">Hari libur nasional</h1>
                <button type="button" id="language-toggle" aria-label="Ganti bahasa ke English" aria-pressed="false" class="rounded-md border border-sky-700 px-3 py-2 text-sm font-medium text-sky-800 underline focus:outline-none focus:ring-2 focus:ring-sky-600" data-id="ID" data-en="EN">ID</button>
            </header>
            <p class="mt-2 text-sm leading-6 text-slate-600" data-id="Daftar ini menentukan tanggal yang menggunakan tarif akhir pekan atau libur nasional." data-en="This list identifies dates that use the weekend or national holiday rate.">Daftar ini menentukan tanggal yang menggunakan tarif akhir pekan atau libur nasional.</p>

            @if (session('status'))
                <p role="status" class="mt-5 rounded-md bg-green-50 p-3 text-sm text-green-800" data-id="{{ session('status') }}" data-en="{{ match (session('status')) { 'Hari libur nasional berhasil ditambahkan.' => 'National holiday added.', 'Hari libur nasional berhasil diperbarui.' => 'National holiday updated.', default => 'National holiday removed.' } }}">{{ session('status') }}</p>
            @endif

            @if ($errors->any())
                <div role="alert" class="mt-5 rounded-md bg-red-50 p-4 text-sm text-red-800">
                    <p class="font-medium" data-id="Periksa kembali tanggal dan nama hari libur." data-en="Please check the holiday date and name.">Periksa kembali tanggal dan nama hari libur.</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)<li data-id="{{ $error }}" data-en="Enter a valid date and a holiday name of up to 255 characters.">{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <section aria-labelledby="new-holiday-heading" class="mt-8 rounded-lg border border-slate-200 p-4 sm:p-5">
                <h2 id="new-holiday-heading" class="text-lg font-semibold" data-id="Tambah hari libur" data-en="Add a holiday">Tambah hari libur</h2>
                <form method="POST" action="{{ route('management.holidays.store') }}" class="mt-4 grid gap-4 sm:grid-cols-2">
                    @csrf
                    <div>
                        <label for="holiday_date" class="block text-sm font-medium" data-id="Tanggal" data-en="Date">Tanggal</label>
                        <input id="holiday_date" name="holiday_date" type="date" value="{{ old('holiday_date') }}" required @error('holiday_date') aria-invalid="true" @enderror class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-600/20">
                    </div>
                    <div>
                        <label for="name" class="block text-sm font-medium" data-id="Nama hari libur" data-en="Holiday name">Nama hari libur</label>
                        <input id="name" name="name" maxlength="255" value="{{ old('name') }}" required @error('name') aria-invalid="true" @enderror class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-600/20">
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="rounded-md bg-sky-700 px-4 py-2 font-medium text-white hover:bg-sky-800 focus:outline-none focus:ring-2 focus:ring-sky-600 focus:ring-offset-2" data-id="Simpan hari libur" data-en="Save holiday">Simpan hari libur</button>
                    </div>
                </form>
            </section>

            <section aria-labelledby="holidays-heading" class="mt-8">
                <h2 id="holidays-heading" class="text-lg font-semibold" data-id="Daftar hari libur" data-en="Holiday list">Daftar hari libur</h2>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[640px] text-left text-sm">
                        <thead class="border-b border-slate-200 text-slate-600">
                            <tr><th scope="col" class="px-3 py-3 font-medium" data-id="Tanggal" data-en="Date">Tanggal</th><th scope="col" class="px-3 py-3 font-medium" data-id="Nama" data-en="Name">Nama</th><th scope="col" class="px-3 py-3 font-medium" data-id="Tindakan" data-en="Actions">Tindakan</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($holidays as $holiday)
                                <tr>
                                    <td class="px-3 py-4 font-medium">{{ $holiday->holiday_date->format('d/m/Y') }}</td>
                                    <td class="px-3 py-4">{{ $holiday->name }}</td>
                                    <td class="px-3 py-4">
                                        <div class="grid max-w-sm gap-3">
                                            <form method="POST" action="{{ route('management.holidays.update', $holiday) }}" class="grid gap-3 sm:grid-cols-2">
                                                @csrf @method('PUT')
                                                <div>
                                                    <label for="holiday-date-{{ $holiday->id }}" class="block text-xs font-medium text-slate-600" data-id="Tanggal" data-en="Date">Tanggal</label>
                                                    <input id="holiday-date-{{ $holiday->id }}" name="holiday_date" type="date" value="{{ $holiday->holiday_date->format('Y-m-d') }}" required class="mt-1 w-full rounded-md border border-slate-300 px-2 py-1.5 focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-600/20">
                                                </div>
                                                <div>
                                                    <label for="holiday-name-{{ $holiday->id }}" class="block text-xs font-medium text-slate-600" data-id="Nama hari libur" data-en="Holiday name">Nama hari libur</label>
                                                    <input id="holiday-name-{{ $holiday->id }}" name="name" maxlength="255" value="{{ $holiday->name }}" required class="mt-1 w-full rounded-md border border-slate-300 px-2 py-1.5 focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-600/20">
                                                </div>
                                                <button type="submit" class="w-fit rounded-md border border-sky-700 px-3 py-1.5 font-medium text-sky-800 hover:bg-sky-50 focus:outline-none focus:ring-2 focus:ring-sky-600 sm:col-span-2" data-id="Simpan perubahan" data-en="Save changes">Simpan perubahan</button>
                                            </form>
                                            <form method="POST" action="{{ route('management.holidays.destroy', $holiday) }}" onsubmit="return confirm(document.documentElement.lang === 'en' ? 'Remove this holiday?' : 'Hapus hari libur ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="font-medium text-red-700 underline focus:outline-none focus:ring-2 focus:ring-red-600" data-id="Hapus" data-en="Remove">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="px-3 py-8 text-center text-slate-600" data-id="Belum ada hari libur nasional." data-en="No national holidays have been added yet.">Belum ada hari libur nasional.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-5">{{ $holidays->links() }}</div>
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
