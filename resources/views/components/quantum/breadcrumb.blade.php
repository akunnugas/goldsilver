@props([
    'data' => null,
])
<ul class="breadcrumb">
    @foreach ($data as $item)
        @if ($item['route'] ?? null)
            <li class="breadcrumb__item">
                <a href="{{ url($item['route']) }}">{{ $item['label'] }}</a>
            </li>
        @else
            <li class="breadcrumb__item active">
                {{ $item['label'] }}
            </li>
        @endif
    @endforeach
</ul>
