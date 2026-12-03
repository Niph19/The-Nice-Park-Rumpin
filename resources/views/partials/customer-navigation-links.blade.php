@foreach ($navigationItems as $item)
    @php
        $active = request()->routeIs($item['active']);
    @endphp
    <a href="{{ route($item['route']) }}" @if ($active) aria-current="page" @endif class="block rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ $active ? 'bg-park-soft text-park-green-dark' : 'text-park-ink hover:bg-park-paper' }}" data-id="{{ $item['id'] }}" data-en="{{ $item['en'] }}">{{ $item['id'] }}</a>
@endforeach
