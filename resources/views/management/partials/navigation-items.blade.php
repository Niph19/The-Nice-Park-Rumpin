@foreach ($items as $item)
    @php
        $active = request()->routeIs($item['route']);
    @endphp
    <a href="{{ route($item['route']) }}" @if ($active) aria-current="page" @endif class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-park-green {{ $active ? 'bg-park-soft text-park-green-dark' : 'text-park-ink hover:bg-park-paper' }}">
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 shrink-0">{!! $item['icon'] !!}</svg>
        <span data-id="{{ $item['name'] }}" data-en="{{ $item['en'] }}">{{ $item['name'] }}</span>
    </a>
@endforeach
<form method="POST" action="{{ route('logout') }}" class="mt-1 lg:mt-auto">
    @csrf
    <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm font-semibold text-park-ink hover:bg-red-50 hover:text-red-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-600">
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><path d="m10 17 5-5-5-5M15 12H3m9-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
        <span data-id="Keluar" data-en="Log out">Keluar</span>
    </button>
</form>
