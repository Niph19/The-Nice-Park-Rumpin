@extends('layouts.auth')

@section('title', 'Atur ulang kata sandi')
@section('heading', 'Atur ulang kata sandi')
@section('description', 'Buat kata sandi baru untuk akun Anda.')

@section('content')
    <form method="POST" action="{{ route('password.update') }}" class="mt-8 space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div>
            <label for="email" class="block text-sm font-medium text-park-ink">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="email" class="mt-2 w-full rounded-lg border border-[var(--park-border)] px-3.5 py-3 focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20">
            @error('email') <p role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="block text-sm font-medium text-park-ink">Kata sandi baru</label>
            <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" class="mt-2 w-full rounded-lg border border-[var(--park-border)] px-3.5 py-3 focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20">
            @error('password') <p role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-park-ink">Ulangi kata sandi baru</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" class="mt-2 w-full rounded-lg border border-[var(--park-border)] px-3.5 py-3 focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20">
        </div>
        <button type="submit" class="w-full rounded-lg bg-park-green px-4 py-3 font-semibold text-white hover:bg-[#285539] focus:outline-none focus:ring-2 focus:ring-park-green focus:ring-offset-2">Simpan kata sandi</button>
    </form>
@endsection
