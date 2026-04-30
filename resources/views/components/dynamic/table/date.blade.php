@props(['row', 'val'])
{{-- Check if row value instance of date --}}
@if ($val instanceof \Carbon\Carbon)
    {{ $val->translatedFormat('d M Y H:m') }}
@endif
