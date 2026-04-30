@props([
    'active' => true,
])
<div @class(['form-section', 'active' => $active])>
    {{ $slot }}
</div>
