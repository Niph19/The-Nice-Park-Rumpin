<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title data-id="Profil - {{ config('app.name') }}" data-en="Profile - {{ config('app.name') }}">Profil - {{ config('app.name') }}</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="pengunjung-shell min-h-screen antialiased">
    @include('partials.pengunjung-sidebar')
        <main class="pengunjung-main-content mx-auto max-w-md px-5 py-10 sm:px-8 sm:py-14">
            <div class="rounded-2xl border border-park-border bg-white p-6 shadow-sm sm:p-8">
            <a href="{{ url('/') }}" class="text-sm font-medium text-park-green-dark underline underline-offset-4" data-id="Kembali" data-en="Back">Kembali</a>
            <h1 class="mt-4 text-2xl font-semibold sm:text-3xl" data-id="Profil Pengunjung" data-en="Visitor profile">Profil Pengunjung</h1>

            @if (session('status'))
                <p role="status" class="mt-4 rounded-md bg-green-50 p-3 text-sm text-green-800">{{ session('status') }}</p>
            @endif

            <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
                @csrf
                @method('PATCH')

                <div>
                    <label for="name" class="block text-sm font-medium" data-id="Nama" data-en="Name">Nama</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name" class="mt-1 w-full rounded-lg border border-park-border px-3 py-2 focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20">
                    @error('name') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium" data-id="Email" data-en="Email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="email" class="mt-1 w-full rounded-lg border border-park-border px-3 py-2 focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20">
                    @error('email') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium" data-id="Nomor telepon" data-en="Phone number">Nomor telepon</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}" required autocomplete="tel" class="mt-1 w-full rounded-lg border border-park-border px-3 py-2 focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20">
                    @error('phone') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <hr class="border-park-border">
                <h2 class="text-lg font-medium" data-id="Ubah kata sandi" data-en="Change password">Ubah kata sandi</h2>
                <p class="text-sm text-slate-600" data-id="Kosongkan jika tidak ingin mengubah kata sandi." data-en="Leave blank if you do not want to change your password.">Kosongkan jika tidak ingin mengubah kata sandi.</p>

                <div>
                    <label for="current_password" class="block text-sm font-medium" data-id="Kata sandi saat ini" data-en="Current password">Kata sandi saat ini</label>
                    <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="mt-1 w-full rounded-lg border border-park-border px-3 py-2 focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20">
                    @error('current_password') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium" data-id="Kata sandi baru" data-en="New password">Kata sandi baru</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" class="mt-1 w-full rounded-lg border border-park-border px-3 py-2 focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20">
                    @error('password') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium" data-id="Konfirmasi kata sandi baru" data-en="Confirm new password">Konfirmasi kata sandi baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="mt-1 w-full rounded-lg border border-park-border px-3 py-2 focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20">
                </div>

                <button type="submit" class="w-full rounded-lg bg-park-green px-4 py-2.5 font-semibold text-white transition-colors hover:bg-park-green-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-park-green focus-visible:ring-offset-2" data-id="Simpan perubahan" data-en="Save changes">Simpan perubahan</button>
            </form>
        </div>
        </main>
    </body>
</html>
