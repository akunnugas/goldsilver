@props([
    'checked' => false,
    'disabled' => false,
    'inline' => false,
    'label' => null,
    'name' => null,
    'switch' => false,
    'value' => 1,
])
@php($str = $switch ? 'switch' : 'checkbox')
<div class="{{ $str . ($inline ? '-inline' : '') }}">
    <input type="checkbox" class="form-control__{{ $str }}" id="{{ $name }}" name="{{ $name }}"
        value="{{ $value }}" @checked($checked) @disabled($disabled)>
    <label for="{{ $name }}" @class([
        'form-control__label-' . $str,
        'label-' . $str . '_disabled' => $disabled,
    ])>
        {{ $label }}
    </label>
</div>
