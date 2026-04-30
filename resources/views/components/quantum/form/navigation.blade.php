@props([
    'buttons' => null,
    'maxStep' => null,
    'step' => null,
])
<div class="form-navigation">
    @if ($maxStep)
        @php
            if (empty($step)) {
                $step = 1;
            }
        @endphp
        <div class="form-stepper">
            @for ($i = 0; $i < $maxStep; $i++)
                <span @class(['stepper', 'done' => $i < $step])></span>
            @endfor
        </div>
    @endif
    @if ($buttons)
        <div class="form-buttons">
            {{ $buttons }}
        </div>
    @endif
</div>
