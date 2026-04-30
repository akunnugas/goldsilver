@props([
    'disabled' => false,
    'name' => null,
    'options' => null,
    'placeholder' => null,
    'readonly' => false,
    'required' => false,
    'type' => 'text',
    'value' => null,
    'id' => null,
])
@if ($type == 'dropdown')
    <x-quantum.form.dropdown :$name :$placeholder :$options :$value />
@elseif ($type == 'radio')
    @foreach ($options ?? [] as $i => $option)
        <x-quantum.form.radio label="{{ $option['label'] }}" value="{{ $option['value'] }}"
            checked="{{ $option['value'] == $value }}" inline :$name />
    @endforeach
@elseif ($type == 'select')
    @if ($readonly && $type != 'hidden')
        <p class="form-control__label" style="font-weight: 400">{{ $value ?? '---' }}</p>
    @else
        <x-quantum.form.dropdown type="select" :id="$id ?? $name" :$name :$placeholder :$options :$value />
    @endif
@elseif ($type == 'select-default')
    @if ($readonly && $type != 'hidden')
        <p class="form-control__label" style="font-weight: 400">{{ $value ?? '---' }}</p>
    @else
        <x-quantum.form.dropdown type="select" :$name :$placeholder :$options :$value :$required />
    @endif
@elseif ($type == 'select2')
    @if ($readonly)
        <div class="d-flex" style="flex-direction: row; flex-wrap: wrap; gap: 8px">
            @php
                $values = [];
            @endphp
            @foreach ($options ?? [] as $i => $option)
                @php
                    if (is_string($option)) {
                        $option = [
                            'value' => $i,
                            'label' => $option,
                            'selected' => isset($value[$i]) ? 'selected' : '',
                        ];
                    }
                    
                    if (is_array($value)) {
                        $option['selected'] = in_array($option['value'], $value) ? 'selected' : '';
                        $values[] = $option['label'];
                    }
                @endphp

                @if (isset($option['selected']) && $option['selected'] == 'selected')
                    <span class="badge badge_helper"
                        style="background: #fff; color: #47586c; border: 0.063rem solid #c8cbd0;">
                        {{ $option['label'] }}
                    </span>
                @endif
            @endforeach

            @if (count($values) === 0)
                <p class="form-control__label" style="font-weight: 400">---</p>
            @endif
        </div>
    @else
        <select class="select2-default" name="{{ $name }}[]" multiple="multiple" style="width: 100%">
            @foreach ($options ?? [] as $i => $option)
                @php
                    if (is_string($option)) {
                        $option = [
                            'value' => $i,
                            'label' => $option,
                            'selected' => isset($value[$i]) ? 'selected' : '',
                        ];
                    }
                    
                    if (is_array($value)) {
                        $option['selected'] = in_array($option['value'], $value) ? 'selected' : '';
                    }
                @endphp
                <option value="{{ $option['value'] ?? $i }}" @selected($option['selected'] ?? $value == $option['value']) @disabled($option['disabled'] ?? false)>
                    {{ $option['label'] ?? $option }}
                </option>
            @endforeach
        </select>
        <script>
            $(".select2-default").select2({
                width: 'resolve'
            });
        </script>
    @endif
@elseif ($type == 'select2-tag')
    @if (empty($options))
        @php
            $optionValues = $value;
            if (!empty($value)) {
                foreach ($optionValues as $i => $value) {
                    $options[] = [
                        'value' => $value,
                        'label' => $value,
                        'selected' => isset($value) ? 'selected' : '',
                    ];
                }
            }
        @endphp
    @endif
    @if ($readonly)
        <div class="d-flex" style="flex-direction: row; flex-wrap: wrap; gap: 8px">
            @php
                $values = [];
            @endphp
            @foreach ($options ?? [] as $i => $option)
                @php
                    if (is_string($option)) {
                        $option = [
                            'value' => $i,
                            'label' => $option,
                            'selected' => isset($value[$i]) ? 'selected' : '',
                        ];
                    }
                    
                    if (is_array($value)) {
                        $option['selected'] = in_array($option['value'], $value) ? 'selected' : '';
                    }
                @endphp

                @if (isset($option['selected']) && $option['selected'] == 'selected')
                    @php
                        $values[] = $option['label'];
                    @endphp
                    <span class="badge badge_helper"
                        style="background: #fff; color: #47586c; border: 0.063rem solid #c8cbd0;">
                        {{ $option['label'] }}
                    </span>
                @endif
            @endforeach

            @if (count($values) === 0)
                <p class="form-control__label" style="font-weight: 400">---</p>
            @endif
        </div>
    @else
        <select class="select2-tag-{{ $name }}" name="{{ $name }}[]" multiple="multiple"
            style="width: 100%">
            @foreach ($options ?? [] as $i => $option)
                @php
                    if (is_string($option)) {
                        $option = [
                            'value' => $i,
                            'label' => $option,
                            'selected' => isset($value[$i]) ? 'selected' : '',
                        ];
                    }
                    
                    if (is_array($value)) {
                        $option['selected'] = in_array($option['value'], $value) ? 'selected' : '';
                    }
                @endphp
                <option value="{{ $option['value'] ?? $i }}" @selected($option['selected'] ?? $value == $option['value']) @disabled($option['disabled'] ?? false)>
                    {{ $option['label'] ?? $option }}
                </option>
            @endforeach
        </select>
        <script>
            $(".select2-tag-{{ $name }}").select2({
                width: 'resolve',
                tags: true,
                tokenSeparators: [',', ' '] // allow comma-separated values
            });
        </script>
    @endif
@elseif ($type == 'textarea')
    @if ($readonly && $type != 'hidden')
        <p class="form-control__label" style="font-weight: 400">{{ $value ?? '---' }}</p>
    @else
        <textarea id="{{ $id ?? $name }}" name="{{ $name }}"
            @if ($placeholder) placeholder="{{ $placeholder }}" @endif
            @if ($disabled) disabled @endif @if ($readonly) readonly @endif
            @if ($required) required @endif {{ $attributes->whereStartsWith('on') }}>{{ $value }}</textarea>
    @endif
@elseif ($type == 'tinymce')
    <textarea class="tinymce-detail-description" id="{{ $id ?? $name }}" name="{{ $name }}"
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
        @if ($disabled) disabled @endif @if ($readonly) readonly @endif
        @if ($required) required @endif {{ $attributes->whereStartsWith('on') }}>{{ $value }}</textarea>
@else
    @if ($readonly && $type != 'hidden')
        <p class="form-control__label" style="font-weight: 400">{{ $value ?? '---' }}</p>
    @else
        <input type="{{ $type }}" id="{{ $id ?? $name }}" name="{{ $name }}"
            @if ($placeholder) placeholder="{{ $placeholder }}" @endif
            @if ($disabled) disabled @endif @if ($readonly) readonly @endif
            @if ($required) required @endif
            @if ($value) value="{{ $value }}" @endif
            {{ $attributes->whereStartsWith('on') }} />
    @endif
@endif
