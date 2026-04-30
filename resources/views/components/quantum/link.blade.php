@props([
    'disabled' => false,
])
<a {{ $attributes->class(['link', 'disabled' => $disabled]) }}>
    {{ $slot }}
</a>
