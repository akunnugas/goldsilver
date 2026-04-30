@props([
    'color' => null,
    'outline' => false,
    'rounded' => false,
    'secondary' => false,
])
@php
    if ($outline) {
        $style = 'outline';
    } elseif ($secondary) {
        $style = 'secondary';
    }
@endphp
<span @class([
    'badge',
    'badge_rounded' => !empty($rounded),
    'badge_' . (empty($style) ? '' : $style . '-') . $color => !empty($color),
])>
    {{ $slot }}
</span>
