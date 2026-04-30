@props(['row', 'val'])
{{-- Check if row value instance of date --}}
@if (!$val)
    <span class="badge badge_outline-danger">
        <span class="icon icon-x-mark"></span>Tidak
    </span>
@else
    <span class="badge badge_outline-success">
        <span class="icon icon-check"></span>Ya
    </span>
@endif
