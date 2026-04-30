@props([
    'data' => [],
    'subtitle' => null,
    'title' => null,
    'readonly' => false,
])
<div class="form-group grid">
    @if (!empty($title))
        <div class="col-12 col-md-4">
            <div class="form-description">
                @if (!empty($title))
                    <h3 class="form-description_title">{{ $title }}</h3>
                @endif
                @if (!empty($title))
                    <p class="form-description_subtitle">{{ $subtitle }}</p>
                @endif
            </div>
        </div>
    @endif
    <div @class(['col-12', 'col-md-8' => !empty($title)])>
        <div class="grid">
            @foreach ($data as $row)
                @foreach ($row as $control)
                    <div @class(['col-12', 'col-md-6' => count($row) > 1])>
                        @php
                            if ($readonly) {
                                $control['readonly'] = true;
                            }
                            $attributes = new \Illuminate\View\ComponentAttributeBag($control);
                        @endphp
                        <x-quantum.form.control {{ $attributes }} />
                    </div>
                @endforeach
            @endforeach

            @if (isset($slot))
                {{ $slot }}
            @endif
        </div>
    </div>
</div>
