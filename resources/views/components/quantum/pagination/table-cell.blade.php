@props([
    'col' => [],
    'row' => [],
    'th' => false,
])
@php
    // check jika ada relasi
    if (isset($col['relation'])) {
        $val = $row[$col['relation']];
        if (isset($val)) {
            $val = $val[$col['field']];
        }
    } else {
        $val = $row[$col['field']];
    }
    $tag = $th ? 'th' : 'td';
@endphp

<{{ $tag }} {{ $attributes->merge($col[$tag] ?? []) }}>
    @if (empty($col['component']))
        {{ $val }}
    @else
        <x-dynamic-component :component="$col['component']" :field="$col['field']" :$row :$val />
    @endif
    </{{ $tag }}>
