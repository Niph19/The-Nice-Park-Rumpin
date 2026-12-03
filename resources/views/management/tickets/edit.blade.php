<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Ubah Tiket - {{ config('app.name') }}</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="management-shell min-h-screen antialiased">
    @include('management.partials.sidebar')
        <main class="mx-auto max-w-xl rounded-2xl border border-park-border bg-white p-6 shadow-sm sm:p-8">
            <h1 class="text-2xl font-semibold sm:text-3xl">Ubah tiket umum</h1>
            <form method="POST" action="{{ route('management.tickets.update', $ticket) }}" class="mt-6 space-y-5">
                @csrf
                @method('PUT')
                <div><label for="name" class="block text-sm font-medium">Nama tiket</label><input id="name" name="name" value="{{ old('name', $ticket->name) }}" required @error('name') aria-invalid="true" aria-describedby="name-error" @enderror class="mt-1 w-full rounded-lg border border-park-border px-3 py-2 focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20">@error('name')<p id="name-error" role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                <div><label for="description" class="block text-sm font-medium">Deskripsi</label><textarea id="description" name="description" rows="4" required @error('description') aria-invalid="true" aria-describedby="description-error" @enderror class="mt-1 w-full rounded-lg border border-park-border px-3 py-2 focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20">{{ old('description', $ticket->description) }}</textarea>@error('description')<p id="description-error" role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                <div><label for="price_weekday" class="block text-sm font-medium">Harga hari biasa (Rp)</label><input id="price_weekday" name="price_weekday" type="number" min="0" step="0.01" value="{{ old('price_weekday', $ticket->price_weekday) }}" required @error('price_weekday') aria-invalid="true" aria-describedby="price-weekday-error" @enderror class="mt-1 w-full rounded-lg border border-park-border px-3 py-2 focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20">@error('price_weekday')<p id="price-weekday-error" role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                <div><label for="price_holiday" class="block text-sm font-medium">Harga akhir pekan/libur (Rp)</label><input id="price_holiday" name="price_holiday" type="number" min="0" step="0.01" value="{{ old('price_holiday', $ticket->price_holiday) }}" required @error('price_holiday') aria-invalid="true" aria-describedby="price-holiday-error" @enderror class="mt-1 w-full rounded-lg border border-park-border px-3 py-2 focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20">@error('price_holiday')<p id="price-holiday-error" role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                <div><label for="is_active" class="block text-sm font-medium">Status tiket</label><select id="is_active" name="is_active" required class="mt-1 w-full rounded-lg border border-park-border px-3 py-2 focus:border-park-green focus:outline-none focus:ring-2 focus:ring-park-green/20"><option value="1" @selected(old('is_active', $ticket->is_active ? '1' : '0') == '1')>Aktif</option><option value="0" @selected(old('is_active', $ticket->is_active ? '1' : '0') == '0')>Nonaktif</option></select></div>
                <button type="submit" class="rounded-lg bg-park-green px-4 py-2.5 font-semibold text-white transition-colors hover:bg-park-green-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-park-green focus-visible:ring-offset-2">Simpan perubahan</button>
            </form>
            <p class="mt-5"><a href="{{ route('management.tickets.index') }}" class="font-medium text-park-green-dark underline underline-offset-4">Kembali ke daftar tiket</a></p>
        </main>
    </body>
</html>
