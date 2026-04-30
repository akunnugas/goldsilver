@props([
    'buttons' => null,
    'createUrl' => null,
    'editUrl' => null,
    'footer' => null,
    'subtitle' => null,
    'title' => null,
])
<div class="card card-details">
    <div class="card-header">
        <div>
            <h2 class="card-title">{{ $title }}</h2>
            <p class="card-subtitle">{{ $subtitle }}</p>
        </div>
        @if (!empty($buttons))
            {{ $buttons }}
        @endif
        @if (!empty($createUrl))
            <x-quantum.button color="default" :href="$createUrl" outline>
                <span class="icon icon-plus-circle-solid"></span> Tambah Data
            </x-quantum.button>
        @endif
        @if (!empty($editUrl))
            <x-quantum.button color="default" :href="$editUrl" outline>
                <span class="icon icon-pencil-solid"></span> Ubah Data
            </x-quantum.button>
        @endif
    </div>
    <div class="card-body">
        {{ $slot }}
    </div>
    @if (!empty($footer))
        <div class="card-footer">
            {{ $footer }}
        </div>
    @endif
</div>
