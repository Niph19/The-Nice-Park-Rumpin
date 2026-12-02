<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Area Pengelola - {{ config('app.name') }}</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-slate-50 px-6 py-12 text-slate-900">
        <main class="mx-auto max-w-3xl rounded-xl bg-white p-8 shadow-sm ring-1 ring-slate-200">
            <h1 class="text-2xl font-semibold">Area pengelola</h1>
            <p class="mt-3 text-slate-700">Halo, {{ $user->name }}. Anda masuk sebagai {{ $user->role }}.</p>
            <p class="mt-5"><a href="{{ route('management.school-requests.index') }}" class="font-medium text-sky-700 underline">Tinjau permintaan sekolah</a></p>
            @if ($user->role === 'admin')
                <p class="mt-5"><a href="{{ route('management.staff.index') }}" class="font-medium text-sky-700 underline">Kelola akun petugas</a></p>
                <p class="mt-3"><a href="{{ route('management.tickets.index') }}" class="font-medium text-sky-700 underline">Kelola tiket</a></p>
                <p class="mt-3"><a href="{{ route('management.packages.index') }}" class="font-medium text-sky-700 underline">Kelola paket</a></p>
                <p class="mt-3"><a href="{{ route('management.quotas.index') }}" class="font-medium text-sky-700 underline">Kelola kuota tanggal</a></p>
                <p class="mt-3"><a href="{{ route('management.holidays.index') }}" class="font-medium text-sky-700 underline">Kelola hari libur</a></p>
            @endif
            <form method="POST" action="{{ route('logout') }}" class="mt-6">
                @csrf
                <button type="submit" class="rounded-md bg-slate-800 px-4 py-2 font-medium text-white hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-600 focus:ring-offset-2">Keluar</button>
            </form>
        </main>
    </body>
</html>
