<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Kelola Paket - {{ config('app.name') }}</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="management-shell min-h-screen antialiased">
    @include('management.partials.sidebar')
        <main class="mx-auto max-w-6xl rounded-2xl border border-park-border bg-white p-5 shadow-sm sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-4"><h1 class="text-2xl font-semibold sm:text-3xl">Paket rombongan dan sekolah</h1><a href="{{ route('management.packages.create') }}" class="rounded-lg bg-park-green px-4 py-2.5 font-semibold text-white transition-colors hover:bg-park-green-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-park-green focus-visible:ring-offset-2">Tambah paket</a></div>
            @if (session('status')) <p role="status" class="mt-4 text-sm text-green-700">{{ session('status') }}</p> @endif
            <div class="mt-6 overflow-x-auto"><table class="w-full min-w-[760px] text-left text-sm">
                <thead><tr class="border-b border-slate-200"><th class="px-3 py-3">Kategori</th><th class="px-3 py-3">Nama</th><th class="px-3 py-3">Harga / peserta</th><th class="px-3 py-3">Minimum</th><th class="px-3 py-3">Status</th><th class="px-3 py-3">Aksi</th></tr></thead>
                <tbody>@forelse ($packages as $package)
                    <tr class="border-b border-park-border"><td class="px-3 py-3">{{ $package->category === 'paket_rombongan' ? 'Rombongan' : 'Sekolah' }}</td><td class="px-3 py-3">{{ $package->name }}</td><td class="px-3 py-3">Rp{{ number_format((float) $package->price_weekday, 0, ',', '.') }} / Rp{{ number_format((float) $package->price_holiday, 0, ',', '.') }}</td><td class="px-3 py-3">{{ $package->min_quantity }} orang</td><td class="px-3 py-3"><span class="rounded-full {{ $package->is_active ? 'bg-park-soft text-park-green-dark' : 'bg-slate-100 text-slate-700' }} px-3 py-1 text-xs font-semibold">{{ $package->is_active ? 'Aktif' : 'Nonaktif' }}</span></td><td class="px-3 py-3"><div class="flex gap-3"><a class="text-park-green-dark underline underline-offset-4" href="{{ route('management.packages.edit', $package) }}">Ubah</a><form method="POST" action="{{ route('management.packages.destroy', $package) }}" onsubmit="return confirm('Hapus atau nonaktifkan paket ini?')">@csrf @method('DELETE')<button class="text-red-700 underline underline-offset-4">Hapus</button></form></div></td></tr>
                @empty <tr><td colspan="6" class="px-3 py-8 text-center text-slate-600">Belum ada paket.</td></tr>@endforelse</tbody>
            </table></div>
            <div class="mt-5">{{ $packages->links() }}</div><p class="mt-5"><a href="{{ route('management.dashboard') }}" class="font-medium text-park-green-dark underline underline-offset-4">Kembali ke area pengelola</a></p>
        </main>
    </body>
</html>
