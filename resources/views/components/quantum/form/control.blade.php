@props([
    'clear' => false,
    'disabled' => false,
    'error' => null,
    'errorComponent' => null,
    'information' => null,
    'label' => null,
    'loading' => false,
    'name' => null,
    'options' => null,
    'placeholder' => null,
    'readonly' => false,
    'required' => false,
    'tooltip' => null,
    'type' => null,
    'value' => null,
    'id' => null
])
@php
    if (empty($error) && $name && $errors->has($name)) {
        $error = $errors->first($name);
    }
    if (empty($value) && $name) {
        $value = old($name);
    }
@endphp
<div class="form-control">
    @if ($label)
        <label for="{{ $name }}" class="form-control__label">
            {{ $label }}
            @if ($required)
                <span class="important">*</span>
            @endif
            @if ($tooltip)
                <span data-tooltip="{{ $tooltip }}">
                    <span class="icon icon-information-circle"></span>
                </span>
            @endif
        </label>
    @endif
    @if ($slot->isNotEmpty())
        {{ $slot }}
    @else
        <div @class([
            'form-control__group',
            'error' => $error,
            'loading' => $loading,
        ]) class="form-control__group">
            <x-quantum.form.input :$disabled :$name :$options :$placeholder :$readonly :$required :$type :$value :$id
                {{ $attributes->whereStartsWith('on') }} />
            @if ($type == 'password')
                <span data-visibility="input" data-type="password"></span>
            @elseif ($clear)
                <span data-clear="input"></span>
            @endif
        </div>
    @endif
    @if (isset($information) && !(isset($readonly) && $readonly))
        <p class="form-control__helper">{{ $information }}</p>
    @endif
    @if (!empty($errorComponent))
        <x-dynamic-component :component="$errorComponent" :error="$error" />
    @elseif ($error)
        <p class="form-control__helper error">{{ $error }}</p>
    @endif
</div>
