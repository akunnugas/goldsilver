@props([
    'name' => null,
    'icon' => null,
    'profile' => false,
    'size' => 'md',
])
@php($avatar = 'avatar' . ($profile ? '-profile' : ''))
<div class="{{ $avatar }} {{ $avatar }}-profile_{{ $size }}"
    @if (!empty($name)) data-name="{{ $name }}" @endif>
    {{ $slot }}
    @if (!empty($icon))
        <div class="avatar__status-icon">
            {{ $icon }}
        </div>
    @endif
</div>
