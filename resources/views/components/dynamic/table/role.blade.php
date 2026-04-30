@props(['row', 'val'])
@php
    use App\Models\User;
    $val = User::getValidRoleName($val);
@endphp

{{ $val }}
