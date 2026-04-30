@props(['row', 'val'])
{{-- Check if row value instance of date --}}
@if (!$val)
    <span class="badge badge_secondary-danger">
        <span class="icon icon-x-mark"></span>Belum Dipublish
    </span>
@else
    <span class="badge badge_secondary-success">
        <span class="icon icon-check"></span>Sudah Dipublish
    </span>
@endif
