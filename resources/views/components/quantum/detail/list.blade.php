@props([
    'badge' => [],
    'buttons' => null,
    'detail' => [],
    'title' => null,
])
<li class="list-item">
    <div class="list-item__info">
        <h3 class="list-item__label">
            {{ $title }}
            @if (!empty($badge))
                <x-quantum.badge :color="$badge['color']" secondary>
                    {{ $badge['text'] }}
                </x-quantum.badge>
            @endif
        </h3>
        @if (!empty($detail))
            <p class="list-item__value">{{ implode(' • ', $detail) }}</p>
        @endif
    </div>
    @if (!empty($buttons))
        <div class="list-item__action">
            {{ $buttons }}
        </div>
    @endif
</li>
