@props([
    'color' => null,
    'disabled' => false,
    'href' => null,
    'iconOnly' => false,
    'outline' => false,
    'size' => null,
    'text' => false,
    'type' => 'button',
])
@php
    if ($outline) {
        $style = 'outline';
    } elseif ($text) {
        $style = 'text';
    }
    
    $class = ['btn'];
    if (!empty($color)) {
        $class[] = 'btn_' . (empty($style) ? '' : $style . '-') . $color;
    }
    if (!empty($size)) {
        $class[] = 'btn_' . $size;
    }
    if (!empty($iconOnly)) {
        $class[] = 'btn_icon-only';
    }
    if (!empty($disabled)) {
        $class[] = 'disabled';
    }
@endphp
@empty($href)
    <button type="{{ $type }}" {{ $attributes->class($class) }} {{ $attributes->whereStartsWith('data') }}>
        {{ $slot }}
    </button>
@else
    <a href="{{ $href }}" {{ $attributes->class($class) }}>
        {{ $slot }}
    </a>
@endempty
