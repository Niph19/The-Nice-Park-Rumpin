<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Kelola Paket - {{ config('app.name') }}</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-slate-50 px-6 py-12 text-slate-900">
    @include('management.partials.sidebar')
        <main class="mx-auto max-w-6xl rounded-xl bg-white p-8 shadow-sm ring-1 ring-slate-200">
            <div class="flex flex-wrap items-center justify-between gap-4"><h1 class="text-2xl font-semibold">Paket rombongan dan sekolah</h1><a href="{{ route('management.packages.create') }}" class="rounded-md bg-sky-700 px-4 py-2 font-medium text-white">Tambah paket</a></div>
            @if (session('status')) <p role="status" class="mt-4 text-sm text-green-700">{{ session('status') }}</p> @endif
            <div class="mt-6 overflow-x-auto"><table class="w-full min-w-[760px] text-left text-sm">
                <thead><tr class="border-b border-slate-200"><th class="px-3 py-3">Kategori</th><th class="px-3 py-3">Nama</th><th class="px-3 py-3">Harga / peserta</th><th class="px-3 py-3">Minimum</th><th class="px-3 py-3">Status</th><th class="px-3 py-3">Aksi</th></tr></thead>
                <tbody>@forelse ($packages as $package)
                    <tr class="border-b border-slate-100"><td class="px-3 py-3">{{ $package->category === 'paket_rombongan' ? 'Rombongan' : 'Sekolah' }}</td><td class="px-3 py-3">{{ $package->name }}</td><td class="px-3 py-3">Rp{{ number_format((float) $package->price_weekday, 0, ',', '.') }} / Rp{{ number_format((float) $package->price_holiday, 0, ',', '.') }}</td><td class="px-3 py-3">{{ $package->min_quantity }} orang</td><td class="px-3 py-3">{{ $package->is_active ? 'Aktif' : 'Nonaktif' }}</td><td class="px-3 py-3"><div class="flex gap-3"><a class="text-sky-700 underline" href="{{ route('management.packages.edit', $package) }}">Ubah</a><form method="POST" action="{{ route('management.packages.destroy', $package) }}" onsubmit="return confirm('Hapus atau nonaktifkan paket ini?')">@csrf @method('DELETE')<button class="text-red-700 underline">Hapus</button></form></div></td></tr>
                @empty <tr><td colspan="6" class="px-3 py-8 text-center text-slate-600">Belum ada paket.</td></tr>@endforelse</tbody>
            </table></div>
            <div class="mt-5">{{ $packages->links() }}</div><p class="mt-5"><a href="{{ route('management.dashboard') }}" class="font-medium text-sky-700 underline">Kembali ke area pengelola</a></p>
        </main>
    </body>
</html>
