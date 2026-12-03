<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Akun Petugas - {{ config('app.name') }}</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="management-shell min-h-screen antialiased">
    @include('management.partials.sidebar')
        <main class="mx-auto max-w-6xl rounded-2xl border border-park-border bg-white p-5 shadow-sm sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-semibold sm:text-3xl">Akun petugas</h1>
                    <p class="mt-1 text-sm text-park-muted">Buat, ubah, atau nonaktifkan akun petugas.</p>
                </div>
                <a href="{{ route('management.staff.create') }}" class="rounded-lg bg-park-green px-4 py-2.5 font-semibold text-white transition-colors hover:bg-park-green-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-park-green focus-visible:ring-offset-2">Tambah petugas</a>
            </div>

            @if (session('status'))
                <p role="status" class="mt-5 rounded-md bg-green-50 p-3 text-sm text-green-800">{{ session('status') }}</p>
            @endif

            <div class="mt-6 overflow-x-auto">
                <table class="w-full min-w-[620px] text-left text-sm">
                    <thead class="border-b border-slate-200 text-slate-600">
                        <tr><th scope="col" class="px-3 py-3 font-medium">Nama</th><th scope="col" class="px-3 py-3 font-medium">Email</th><th scope="col" class="px-3 py-3 font-medium">Telepon</th><th scope="col" class="px-3 py-3 font-medium">Status</th><th scope="col" class="px-3 py-3 font-medium">Tindakan</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($staff as $member)
                            <tr>
                                <td class="px-3 py-4">{{ $member->name }}</td>
                                <td class="px-3 py-4">{{ $member->email }}</td>
                                <td class="px-3 py-4">{{ $member->phone }}</td>
                                <td class="px-3 py-4"><span class="rounded-full {{ $member->is_active ? 'bg-park-soft text-park-green-dark' : 'bg-slate-100 text-slate-700' }} px-3 py-1 text-xs font-semibold">{{ $member->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td class="px-3 py-4">
                                    <div class="flex items-center gap-4">
                                        <a href="{{ route('management.staff.edit', $member) }}" class="font-medium text-park-green-dark underline underline-offset-4">Ubah</a>
                                        @if ($member->is_active)
                                            <form method="POST" action="{{ route('management.staff.update', $member) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="is_active" value="0">
                                                <button type="submit" class="font-medium text-red-700 underline focus:outline-none focus:ring-2 focus:ring-red-600">Nonaktifkan</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-3 py-8 text-center text-slate-600">Belum ada akun petugas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-5">{{ $staff->links() }}</div>
            <p class="mt-5"><a href="{{ route('management.dashboard') }}" class="font-medium text-park-green-dark underline underline-offset-4">Kembali ke area pengelola</a></p>
        </main>
    </body>
</html>
