<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Tambah Petugas - {{ config('app.name') }}</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="management-shell min-h-screen antialiased">
    @include('management.partials.sidebar')
        <main class="mx-auto max-w-xl rounded-2xl border border-park-border bg-white p-6 shadow-sm sm:p-8">
            <h1 class="text-2xl font-semibold sm:text-3xl">Tambah petugas</h1>
            <form method="POST" action="{{ route('management.staff.store') }}" class="mt-6 space-y-5">
                @csrf
                <div><label for="name" class="block text-sm font-medium">Nama</label><input id="name" name="name" value="{{ old('name') }}" required autocomplete="name" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror class="mt-1 w-full rounded-lg border border-park-border px-3 py-2 focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20">@error('name')<p id="name-error" role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                <div><label for="email" class="block text-sm font-medium">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror class="mt-1 w-full rounded-lg border border-park-border px-3 py-2 focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20">@error('email')<p id="email-error" role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                <div><label for="phone" class="block text-sm font-medium">Nomor telepon</label><input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required autocomplete="tel" @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror class="mt-1 w-full rounded-lg border border-park-border px-3 py-2 focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20">@error('phone')<p id="phone-error" role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                <div><label for="password" class="block text-sm font-medium">Kata sandi</label><input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror class="mt-1 w-full rounded-lg border border-park-border px-3 py-2 focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20">@error('password')<p id="password-error" role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                <div><label for="password_confirmation" class="block text-sm font-medium">Ulangi kata sandi</label><input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" class="mt-1 w-full rounded-lg border border-park-border px-3 py-2 focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20"></div>
                <button type="submit" class="rounded-lg bg-park-green px-4 py-2.5 font-semibold text-white transition-colors hover:bg-park-green-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-park-green focus-visible:ring-offset-2">Simpan petugas</button>
            </form>
            <p class="mt-5"><a href="{{ route('management.staff.index') }}" class="font-medium text-park-green-dark underline underline-offset-4">Kembali ke daftar</a></p>
        </main>
    </body>
</html>
