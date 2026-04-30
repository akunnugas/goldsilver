@props([
    'buttons' => null,
    'id' => null,
    'maxStep' => null,
    'step' => null,
    'action' => null,
    'enctype' => null,
    'disableNav' => false,
    'class' => null
])
@php($method = $id ? 'PATCH' : 'POST')
<x-quantum.form :$method :$action :$enctype :$class>
    <div class="card">
        <div class="card__body">
            {{ $slot }}
        </div>
    </div>
    {{ $outer ?? null }}
    @if (!$disableNav)
        <x-quantum.form.navigation :$buttons :$maxStep :$step />
    @endif
</x-quantum.form>
