@extends('layouts.auth')

@section('title', 'Daftar')
@section('heading', 'Buat akun pengunjung')
@section('description', 'Daftar untuk memesan tiket, melihat pesanan, dan mengakses e-ticket Anda.')

@section('content')
    @if (session('status')) <p role="status" class="mt-5 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</p> @endif
    <form method="POST" action="{{ route('register.store') }}" class="mt-7 space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-sm font-medium text-park-ink">Nama</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" class="mt-2 w-full rounded-lg border border-[var(--park-border)] px-3.5 py-2.5 focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20">
            @error('name') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="email" class="block text-sm font-medium text-park-ink">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="mt-2 w-full rounded-lg border border-[var(--park-border)] px-3.5 py-2.5 focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20">
            @error('email') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="phone" class="block text-sm font-medium text-park-ink">Nomor telepon</label>
            <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required autocomplete="tel" class="mt-2 w-full rounded-lg border border-[var(--park-border)] px-3.5 py-2.5 focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20">
            @error('phone') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="block text-sm font-medium text-park-ink">Kata sandi</label>
            <input id="password" name="password" type="password" required autocomplete="new-password" class="mt-2 w-full rounded-lg border border-[var(--park-border)] px-3.5 py-2.5 focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20">
            @error('password') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="w-full rounded-lg bg-park-green px-4 py-3 font-semibold text-white hover:bg-[#285539] focus:outline-none focus:ring-2 focus:ring-park-green focus:ring-offset-2">Buat akun</button>
    </form>
    <p class="mt-6 text-center text-sm text-slate-600">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-park-green underline underline-offset-4">Masuk</a></p>
@endsection
