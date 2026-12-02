@extends('layouts.auth')

@section('title', 'Masuk')
@section('heading', 'Masuk ke akun')
@section('description', 'Gunakan email dan kata sandi akun Anda. Sistem akan membuka area sesuai peran akun.')

@section('content')
    @if (session('status'))
        <p role="status" class="mt-5 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium text-park-ink">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus class="mt-2 w-full rounded-lg border border-[var(--park-border)] px-3.5 py-3 text-base focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20">
            @error('email') <p role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="block text-sm font-medium text-park-ink">Kata sandi</label>
            <input id="password" name="password" type="password" required autocomplete="current-password" class="mt-2 w-full rounded-lg border border-[var(--park-border)] px-3.5 py-3 text-base focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20">
            @error('password') <p role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>
        <div class="text-right text-sm"><a href="{{ route('password.request') }}" class="font-medium text-park-green underline underline-offset-4">Lupa kata sandi?</a></div>
        <button type="submit" class="w-full rounded-lg bg-park-green px-4 py-3 font-semibold text-white transition-colors hover:bg-[#285539] focus:outline-none focus:ring-2 focus:ring-park-green focus:ring-offset-2">Masuk</button>
    </form>
    <p class="mt-6 text-center text-sm text-slate-600">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-park-green underline underline-offset-4">Daftar</a></p>
@endsection
