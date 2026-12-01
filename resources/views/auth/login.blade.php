<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Masuk - {{ config('app.name') }}</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-slate-50 px-6 py-12 text-slate-900">
        <main class="mx-auto max-w-md rounded-xl bg-white p-8 shadow-sm ring-1 ring-slate-200">
            <h1 class="text-2xl font-semibold">Masuk ke akun</h1>
            @if (session('status')) <p role="status" class="mt-4 text-sm text-green-700">{{ session('status') }}</p> @endif

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-600/20">
                    @error('email') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium">Kata sandi</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-600/20">
                    @error('password') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <p class="text-sm"><a href="{{ route('password.request') }}" class="font-medium text-sky-700 underline">Lupa kata sandi?</a></p>

                <button type="submit" class="w-full rounded-md bg-sky-700 px-4 py-2 font-medium text-white hover:bg-sky-800 focus:outline-none focus:ring-2 focus:ring-sky-600 focus:ring-offset-2">Masuk</button>
            </form>

            <p class="mt-5 text-sm text-slate-600">Belum punya akun? <a href="{{ route('register') }}" class="font-medium text-sky-700 underline">Daftar</a></p>
            <p class="mt-3 text-sm text-slate-600">Admin atau petugas? <a href="{{ route('management.login') }}" class="font-medium text-sky-700 underline">Masuk ke area pengelola</a></p>
        </main>
    </body>
</html>
