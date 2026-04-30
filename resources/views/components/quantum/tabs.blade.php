@props([
    'data' => [],
    'pills' => false,
])
@php
    $url = url()->current();
    
    // cek sub
    $base = $url;
    foreach ($data as $i => $tab) {
        if (!empty($tab['sub']) && ($sub = '/' . $tab['sub']) && Str::endsWith($url, $sub)) {
            $base = Str::before($base, $sub);
            break;
        }
    }
    
    // cek aktif
    foreach ($data as $i => $tab) {
        if (!empty($tab['disabled'])) {
            continue;
        }
    
        // set to dari sub
        if (!empty($tab['sub'])) {
            $tab['to'] = $base . ($tab['sub'] === true ? '' : '/' . $tab['sub']);
            $data[$i] = $tab;
        }
    
        if (isset($active)) {
            continue;
        }
    
        // set active
        $to = $tab['to'] ?? null;
        if (!empty($to) && $to == $url) {
            $active = $i;
            $activeSlot = true;
        } elseif (empty($default) && !empty($tab['active'])) {
            $default = $i;
        }
    }
    
    $active ??= $default ?? 0;
@endphp
<nav>
    <ul @class(['nav-tabs', 'nav-tabs_pills' => $pills])>
        @foreach ($data as $i => $tab)
            @php
                $to = $tab['to'] ?? null;
            @endphp
            @if (!empty($to))
                <a href="{{ $to }}">
            @endif
            <li @class([
                'tab__item',
                'active' => $active === $i,
                'disabled' => !empty($tab['disabled']),
            ]) @if (empty($to))
                data-toggle="tab" data-target="#{{ $tab['id'] }}"
        @endif>
        {{ $tab['label'] }}
        </li>
        @if (!empty($to))
            </a>
        @endif
        @endforeach
    </ul>
</nav>
<div class="tab-content">
    @foreach ($data as $i => $tab)
        @php
            $id = $tab['id'];
            $content = $$id ?? null;
        @endphp
        @if (!empty($content))
            <div class="tab-pane" id="{{ $id }}">
                {{ $content }}
            </div>
        @endif
    @endforeach
    @if (!empty($slot) && $slot->isNotEmpty())
        <div class="tab-pane active">
            {{ $slot }}
        </div>
    @endif
</div>
