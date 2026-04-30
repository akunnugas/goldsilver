@props([
    'color' => 'default',
    'title' => null,
])
<div {{ $attributes->class(['alert', 'alert_' . $color => isset($color)]) }}>
    <div class="alert__content">
        @if (!empty($title))
            <h4 class="alert__heading">
                {{ $title }}
            </h4>
        @endif
        <p>
            {{ $slot }}
        </p>
    </div>
</div>
