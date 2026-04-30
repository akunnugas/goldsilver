@props([
    'footer' => null,
    'subtitle' => null,
    'title' => null,
])
<div class="card" {{ $attributes }}>
    @if (!empty($title) || !empty($subtitle))
        <div class="card__body">
            @if (!empty($title))
                <h2 class="card__title">{{ $title }}</h2>
            @endif
            @if (!empty($subtitle))
                <p class="card__subtitle">{{ $subtitle }}</p>
            @endif
        </div>
    @else
        {{ $slot }}
    @endif
    @if (!empty($footer))
        <div class="card__footer">
            {{ $footer }}
        </div>
    @endif
</div>
