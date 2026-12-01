<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Lupa Kata Sandi - {{ config('app.name') }}</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-slate-50 px-6 py-12 text-slate-900">
        <main class="mx-auto max-w-md rounded-xl bg-white p-8 shadow-sm ring-1 ring-slate-200">
            <h1 class="text-2xl font-semibold">Lupa kata sandi</h1>
            <p class="mt-2 text-sm text-slate-600">Masukkan email akun pengunjung. Jika terdaftar, tautan reset akan dikirim melalui email.</p>
            @if (session('status')) <p role="status" class="mt-4 text-sm text-green-700">{{ session('status') }}</p> @endif
            @if (session('error')) <p role="alert" class="mt-4 text-sm text-red-700">{{ session('error') }}</p> @endif
            <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-600/20">
                    @error('email') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="w-full rounded-md bg-sky-700 px-4 py-2 font-medium text-white hover:bg-sky-800 focus:outline-none focus:ring-2 focus:ring-sky-600 focus:ring-offset-2">Kirim tautan reset</button>
            </form>
            <p class="mt-5 text-sm"><a href="{{ route('login') }}" class="font-medium text-sky-700 underline">Kembali ke masuk</a></p>
        </main>
    </body>
</html>
