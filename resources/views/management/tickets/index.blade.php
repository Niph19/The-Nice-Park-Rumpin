<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Kelola Tiket - {{ config('app.name') }}</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="management-shell min-h-screen antialiased">
    @include('management.partials.sidebar')
        <main class="mx-auto max-w-6xl rounded-2xl border border-park-border bg-white p-5 shadow-sm sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div><h1 class="text-2xl font-semibold sm:text-3xl">Tiket umum</h1><p class="mt-1 text-sm text-park-muted">Kelola nama, deskripsi, harga, dan status tiket.</p></div>
                <a href="{{ route('management.tickets.create') }}" class="rounded-lg bg-park-green px-4 py-2.5 font-semibold text-white transition-colors hover:bg-park-green-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-park-green focus-visible:ring-offset-2">Tambah tiket</a>
            </div>

            @if (session('status'))
                <p role="status" class="mt-5 rounded-md bg-green-50 p-3 text-sm text-green-800">{{ session('status') }}</p>
            @endif

            <div class="mt-6 overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="border-b border-slate-200 text-slate-600"><tr><th scope="col" class="px-3 py-3 font-medium">Nama</th><th scope="col" class="px-3 py-3 font-medium">Harga hari biasa</th><th scope="col" class="px-3 py-3 font-medium">Harga akhir pekan/libur</th><th scope="col" class="px-3 py-3 font-medium">Status</th><th scope="col" class="px-3 py-3 font-medium">Tindakan</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($tickets as $ticket)
                            <tr>
                                <td class="px-3 py-4"><span class="font-medium">{{ $ticket->name }}</span><span class="mt-1 block max-w-sm text-slate-600">{{ $ticket->description }}</span></td>
                                <td class="px-3 py-4">Rp{{ number_format((float) $ticket->price_weekday, 2, ',', '.') }}</td>
                                <td class="px-3 py-4">Rp{{ number_format((float) $ticket->price_holiday, 2, ',', '.') }}</td>
                                <td class="px-3 py-4"><span class="rounded-full {{ $ticket->is_active ? 'bg-park-soft text-park-green-dark' : 'bg-slate-100 text-slate-700' }} px-3 py-1 text-xs font-semibold">{{ $ticket->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td class="px-3 py-4"><div class="flex items-center gap-4"><a href="{{ route('management.tickets.edit', $ticket) }}" class="font-medium text-park-green-dark underline underline-offset-4">Ubah</a><form method="POST" action="{{ route('management.tickets.destroy', $ticket) }}" onsubmit="return confirm('Hapus atau nonaktifkan tiket ini?')">@csrf @method('DELETE')<button type="submit" class="font-medium text-red-700 underline underline-offset-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-600">Hapus</button></form></div></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-3 py-8 text-center text-slate-600">Belum ada tiket umum.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-5">{{ $tickets->links() }}</div>
            <p class="mt-5"><a href="{{ route('management.dashboard') }}" class="font-medium text-park-green-dark underline underline-offset-4">Kembali ke area pengelola</a></p>
        </main>
    </body>
</html>
