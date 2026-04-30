@props(['row', 'val'])
@if (!$val)
    <span class="badge badge_secondary-danger">
        <span class="icon icon-x-mark"></span>Tidak Aktif
    </span>
@else
    <span class="badge badge_secondary-success">
        <span class="icon icon-check"></span>Aktif
    </span>
@endif
