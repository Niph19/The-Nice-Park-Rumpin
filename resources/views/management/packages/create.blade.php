<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Tambah Paket - {{ config('app.name') }}</title>@if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))) @vite(['resources/css/app.css', 'resources/js/app.js']) @endif</head>
    <body class="management-shell min-h-screen antialiased">
    @include('management.partials.sidebar')<main class="mx-auto max-w-xl rounded-2xl border border-park-border bg-white p-6 shadow-sm sm:p-8">
        <h1 class="text-2xl font-semibold sm:text-3xl">Tambah paket</h1>
        @include('management.packages.form', ['package' => null, 'action' => route('management.packages.store'), 'method' => 'POST'])
        <p class="mt-5"><a href="{{ route('management.packages.index') }}" class="font-medium text-park-green-dark underline underline-offset-4">Kembali ke daftar paket</a></p>
    </main></body>
</html>
