@props([
    'buttons' => null,
    'paths' => [],
    'subtitle' => null,
    'title',
])

@php
    use App\Models\User;
@endphp
<x-quantum.layout :$title>
    @push('head')
        @quantum('jquery/jquery-3.6.1.min.js')
    @endpush
    <div class="layout-managerial">
        <x-quantum.managerial.sidebar :$paths />
        <div class="layout-managerial__wrapper">
            <x-quantum.managerial.header :$title :$subtitle :$buttons :$paths />
            <main>
                <div class="container">
                    @if (!auth()->user()->hasRole(User::ROLE_SUPERADMIN))
                        <x-quantum.managerial.applications />
                    @endif
                    {{ $slot }}
                </div>
            </main>
            <x-quantum.managerial.footer />
        </div>
    </div>

    @quantum('js/core/app.js')
    @quantum('js/alert.js')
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
    @quantum('js/forms.js')
    @quantum('js/slider.js')
    @quantum('js/table.js')
    @quantum('js/tabs.js')
</x-quantum.layout>
