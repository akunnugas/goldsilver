@props([
    'buttons' => null,
    'paths' => [],
    'subtitle' => null,
    'title',
])

@php
    use App\Models\User;
    $guides = session()->get('navigation-guide');
@endphp
<x-quantum.layout :$title>
    @push('head')
        @vite(['resources/js/modules/navigation.ts'])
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

    <nav-side application-id="{{ $guides['_application']?->application_id }}" token="{{ $guides['_token'] }}"></nav-side>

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

    <script>
        $(document).ready(function() {
            window.addEventListener("navigation:load", ({
                detail
            }) => {
                detail?.validateModule('navigation_module');
            })
        });
    </script>
</x-quantum.layout>
