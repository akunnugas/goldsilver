@props([
    'static' => false,
    'formAction' => null,
])
<x-quantum.modal :$formAction title="Filter Lain" :$static {{ $attributes->merge(['id' => 'filter-lain']) }}>
    {{ $slot }}
    <x-slot:footer>
        <x-quantum.button color="default" size="small" outline data-dismiss="modal">
            Batal
        </x-quantum.button>
        <x-quantum.button type="submit" color="primary" size="small">
            Filter
        </x-quantum.button>
    </x-slot:footer>
</x-quantum.modal>
