@props([
    'name' => null,
    'options' => null,
    'placeholder' => null,
    'type' => null,
    'value' => null,
    'id' => null,
    'required' => false
])

<select id="{{ $id }}" name="{{ $name }}" @if ($required) required @endif>
    @foreach ($options ?? [] as $i => $option)
        @php
            if (is_string($option)) {
                $option = [
                    'value' => $i,
                    'label' => $option,
                    'selected' => $value == true ? 'selected' : '',
                ];
            }
        @endphp
        <option value="{{ $option['value'] ?? $i }}" @selected($option['selected'] ?? $value == $option['value']) @disabled($option['disabled'] ?? false)>
            {{ $option['label'] ?? $option }}
        </option>
    @endforeach
</select>
@if ($type == 'select' && !empty($id))
    @push('scripts')
        <script>
            new Dropdown(
                document.getElementById("{{ $id }}"), {
                    @if (!empty($placeholder))
                        search: {
                            placeholder: "{{ $placeholder }}"
                        },
                    @endif
                }
            )
        </script>
    @endpush
@endif
