@props([
    'buttons' => null,
    'paths' => [],
    'subtitle' => null,
    'title',
])
{{-- @php
    $breadcrumb = Quantum::breadcrumb($title, $paths);
    foreach ($breadcrumb as $i => $item) {
        // link tidak aktif untuk halaman sekarang
        if (!empty($item['route']) && Quantum::isActiveRoute($item['route'], true)) {
            unset($breadcrumb[$i]['route']);
        }
    
        if ($i < count($breadcrumb) - 1 && !empty($item['route'])) {
            $backroute = $item['route'];
        }
    }
@endphp --}}
<header class="header">
    {{-- <div class="header__nav">
        <div>
            @if (!empty($backroute))
                <a class="link" href="{{ url($backroute) }}">
                    <span class="icon icon-chevron-left-mini"></span>
                    <p>Kembali<span class="link__text-desktop"> ke halaman sebelumnya</span></p>
                </a>
            @endif
        </div>
        <x-quantum.breadcrumb :data="$breadcrumb" />
    </div> --}}
    <div class="header__content">
        <div class="wrap-text">
            <h1 class="title">{{ $title }}</h1>
            @if (!empty($subtitle))
                <p class="subtitle">{{ $subtitle }}</p>
            @endif
        </div>
        @if (!empty($buttons))
            <div class="wrap-action">
                {{ $buttons }}
            </div>
        @endif
    </div>
</header>
