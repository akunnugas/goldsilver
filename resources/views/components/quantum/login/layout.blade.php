@props([
    'header' => null,
    'subtitle' => null,
    'title' => null,
])
<x-quantum.layout :$title>
    <main>
        <div class="container">
            <div class="form-login">
                @if (empty($header))
                    <x-quantum.login.header />
                @else
                    {{ $header }}
                @endif
                <div class="form-login__content">
                    <div class="content__title">
                        <h2 class="title-page">{{ $title }}</h2>
                        <p class="subtitle-page">{{ $subtitle }}</p>
                    </div>
                    <div class="content__main">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </main>

    @push('head')
        @quantum('jquery/jquery-3.6.1.min.js')
        @quantum('js/forms.js')
        <style>
            body {
                background-color: #fff !important;
            }
        </style>
    @endpush
    @quantum('js/avatar.js')
    @quantum('js/collapse.js')
    @quantum('js/dropdown-action.js')
    @quantum('js/dropdown-menu.js')
    @quantum('js/dropdown.js')
    @quantum('js/modal.js')
    @quantum('js/module.js')
    @quantum('js/offcanvas.js')
    @quantum('js/pagination.js')
    @quantum('js/progress.js')
    @quantum('js/tooltip.js')
    @quantum('js/slider.js')
    @quantum('js/table.js')
    @quantum('js/tabs.js')
</x-quantum.layout>
