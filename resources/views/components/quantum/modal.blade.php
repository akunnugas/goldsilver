@props([
    'color' => null,
    'footer' => null,
    'formAction' => null,
    'formMethod' => null,
    'static' => false,
    'staticBackdrop' => false,
    'subtitle' => null,
    'title' => null,
])
@php
    if (!empty($formMethod)) {
        $formMethod = strtoupper($formMethod);
    }
@endphp
<div {{ $attributes->class(['modal', 'modal_confirmation-' . $color => $color, 'is-visible' => $static]) }}
    @if ($static) style="justify-content:flex-start;position:static;height:auto;width:auto;padding:unset" @endif>
    @empty($static)
        <div class="modal__overlay" @if (empty($staticBackdrop)) data-dismiss="modal" @endif></div>
    @endempty
    <div class="modal__wrapper" @if ($static) style="border:1px solid #e0e3e7" @endif>
        <div class="modal__header">
            @if (empty($color))
                <div class="modal__header-wrapper">
                    @if (!empty($title))
                        <h3 class="modal__title">{{ $title }}</h3>
                    @endif
                </div>
                <span class="icon icon-x-mark-mini" data-dismiss="modal"></span>
            @else
                <div class="modal-header_content">
                    @if (!empty($title))
                        <h3 class="title">{{ $title }}</h3>
                    @endif
                    @if (!empty($subtitle))
                        <p class="subtitle">{{ $subtitle }}</p>
                    @endif
                </div>
            @endif
        </div>
        <form @if (!empty($formAction)) action="{{ $formAction }}" @endif
            @if (!empty($formMethod)) method="POST" @endif>
            @if (!empty($formMethod))
                @csrf
                @if ($formMethod != 'POST')
                    @method($formMethod)
                @endif
            @endif
            <div class="modal__body{{ $color ? '-confirmation' : '' }}">
                {{ $slot }}
            </div>
            @if (!empty($footer))
                <div class="modal__footer">
                    {{ $footer }}
                </div>
            @endif
        </form>
    </div>
</div>
