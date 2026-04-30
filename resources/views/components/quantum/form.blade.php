@props([
    'action' => null,
    'method' => 'POST',
    'enctype' => null,
])
@php($method = strtoupper($method))
<form method="{{ $method == 'GET' ? 'GET' : 'POST' }}"
    @if (!empty($action)) action="{{ $action }}" @endif {{ $attributes }}
    @if (isset($enctype)) enctype="{{ $enctype }}" @endif>
    @if ($method != 'GET')
        @csrf
    @endif
    @if (!in_array($method, ['GET', 'POST']))
        @method($method)
    @endif
    {{ $slot }}
</form>
