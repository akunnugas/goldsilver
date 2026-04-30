@props([
    'paths' => [],
])
@php($activeApplication = session()->get('active-application'))
<aside class="sidebar">
    <x-quantum.managerial.sidebar-header />
    <nav class="nav">
        <div class="nav__wrapper">
            @foreach (Quantum::menuWithActive($paths[0]['route'] ?? null) as $menu)
                <ul class="nav__items-wrapper">
                    <h4 class="nav__title">{{ $menu['label'] }}</h4>
                    @foreach ($menu['items'] as $item)
                        @php($attributes = new \Illuminate\View\ComponentAttributeBag($item))
                        <x-quantum.managerial.nav-item {{ $attributes }} />
                    @endforeach
                </ul>
            @endforeach
        </div>
    </nav>
    <x-quantum.managerial.sidebar-footer :$activeApplication />
</aside>
