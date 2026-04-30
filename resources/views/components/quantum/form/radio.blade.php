@props([
    'checked' => false,
    'disabled' => false,
    'inline' => false,
    'label' => null,
    'name' => null,
    'value' => null,
])
@php($id = $name . ($value ? '-' . $value : ''))
<div class="radio-button{{ $inline ? '-inline' : '' }}">
    <input type="radio" class="form-control__radio" id="{{ $id }}" name="{{ $name }}"
        value="{{ $value }}" @checked($checked) @disabled($disabled)>
    <label for="{{ $id }}" @class([
        'form-control__label-radio',
        'label-radio_disabled' => $disabled,
    ])>
        {{ $label }}
    </label>
</div>
