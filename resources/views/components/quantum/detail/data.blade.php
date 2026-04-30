@props([
    'avatar' => [],
    'data' => [],
])
@php
    if ($avatar instanceof \Illuminate\View\ComponentSlot) {
        $avatarSlot = $avatar;
    } else {
        $avatarName = $avatar;
    }
@endphp
<div class="grid row-col-data">
    @if (!empty($avatar))
        <div class="col-sm-12 col-md-12 col-lg-2">
            <x-quantum.avatar :name="$avatarName ?? null" profile>
                @if (!empty($avatarSlot))
                    {{ $avatarSlot }}
                @endif
            </x-quantum.avatar>
        </div>
    @endif
    @php($i = 0)
    @foreach ($data as $k => $v)
        @php($isTop = ($i % 2 == 0))
        @if ($isTop)
            <div class="col-sm-6 col-md-3 col-lg-2">
                <div class="col-data bordered">
        @endif
        <div class="col-data__{{ $isTop ? 'top' : 'bottom' }}">
            <h3 class="col-data__label">{{ $k }}</h3>
            <p class="col-data__value">{{ $v }}</p>
        </div>
        @php($i++)
        @if (empty($isTop) || $i == count($data))
                </div>
            </div>
        @endif
    @endforeach
</div>