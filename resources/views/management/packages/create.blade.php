<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Tambah Paket - {{ config('app.name') }}</title>@if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))) @vite(['resources/css/app.css', 'resources/js/app.js']) @endif</head>
    <body class="min-h-screen bg-slate-50 px-6 py-12 text-slate-900">
    @include('management.partials.sidebar')<main class="mx-auto max-w-xl rounded-xl bg-white p-8 shadow-sm ring-1 ring-slate-200">
        <h1 class="text-2xl font-semibold">Tambah paket</h1>
        @include('management.packages.form', ['package' => null, 'action' => route('management.packages.store'), 'method' => 'POST'])
        <p class="mt-5"><a href="{{ route('management.packages.index') }}" class="font-medium text-sky-700 underline">Kembali ke daftar paket</a></p>
    </main></body>
</html>
