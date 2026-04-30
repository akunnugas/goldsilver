@props([
    'active' => false,
    'disabled' => false,
    'page' => null,
    'type' => null,
    'url' => null, // jika tidak diisi asumsi livewire :D
])
@php
    if ($disabled || $active) {
        $attr = [
            'href' => '#',
            'onclick' => 'return false',
        ];
    } elseif ($url) {
        $attr = [
            'href' => str_replace('__page__', $page, $url),
        ];
    } else {
        switch ($type) {
            case 'next':
                $click = 'nextPage';
                break;
            case 'previous':
                $click = 'previousPage';
                break;
            default:
                $click = 'setPage(' . $page . ')';
        }
    
        $attr = [
            'wire:click' => $click,
            'wire:loading.attr' => 'disabled',
        ];
    }
    
    $attr = new \Illuminate\View\ComponentAttributeBag($attr);
@endphp
@switch($type)
    @case('ellipsis')
        <li class="pagination__ellipsis">...</li>
    @break

    @case('next')
        <button class="pagination__button-next" @disabled($disabled)>
            <a {{ $attr }}></a>
        </button>
    @break

    @case('previous')
        <button class="pagination__button-previous" @disabled($disabled)>
            <a {{ $attr }}></a>
        </button>
    @break

    @default
        <li @class(['pagination__item', 'active' => $active])>
            <a {{ $attr }}>{{ $page }}</a>
        </li>
@endswitch
