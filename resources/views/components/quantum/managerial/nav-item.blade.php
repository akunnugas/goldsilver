@props([
    'active' => false,
    'badge' => null,
    'icon',
    'items' => [],
    'label',
    'route' => null,
])
<li @class(['nav__item', 'active' => $active])>
    @empty($items)
        <a href="{{ $route ? url($route) : '#' }}" class="nav__item-action">
            <div class="item__titles-wrapper">
                <span class="icon icon_default icon-{{ $icon }}"></span>
                <span class="icon icon_active icon-{{ $icon }}-solid"></span>
                <p class="item__title">{{ $label }}</p>
                @if (!empty($badge))
                    <span class="badge badge_solid danger">
                        {{ $badge }}
                    </span>
                @endif
            </div>
        </a>
    @else
        <div class="dropdown-menu">
            <div class="dropdown-menu__toggle">
                <div class="toggle__titles-wrapper">
                    <span class="icon icon_default icon-{{ $icon }}"></span>
                    <span class="icon icon_active icon-{{ $icon }}-solid"></span>
                    <p>{{ $label }}</p>
                </div>
            </div>
            <div class="dropdown-menu__float-wrapper">
                <ul class="dropdown-menu__items-wrapper">
                    <h4 class="dropdown-menu__title">
                        Menu List
                    </h4>
                    @foreach ($items as $item)
                        <li @class([
                            'dropdown-menu__item',
                            'active' => $item['active'] ?? false,
                        ])>
                            <a href="{{ empty($item['route']) ? '#' : url($item['route']) }}">
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endempty
</li>
