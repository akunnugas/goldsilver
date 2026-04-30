@php
    $data = $list['data'];
@endphp

<x-quantum.managerial.layout>
    <x-slot:title>
        Beranda
    </x-slot:title>
    <x-slot:subtitle>
        Pilih aplikasi untuk membuat data navigasi
    </x-slot:subtitle>
    <x-quantum-alert />
    <div class="grid">
        @foreach ($data as $item)
            <div class="col-12 col-sm-6 col-md-6 col-lg-3">
                <form style="display: inline-block" action="{{ route('session.application.set', [$item->id]) }}"
                    method="POST">
                    @csrf
                    @method('POST')
                    <div class="card">
                        <div class="d-flex" onclick="this.parentElement.parentElement.submit()"
                            style="height: 180px; width: 100%; justify-content: center; align-items: center;
                            padding: 0px 24px; cursor: pointer;">
                            <img src="{{ $item->logo_url ?? asset('assets/images/no-image.png') }}"
                                style="max-width: 100%; max-height: 60%;" />
                        </div>
                        <hr />
                        <div class="card__body">
                            <h2 onclick="this.parentElement.parentElement.parentElement.submit()" class="card__title"
                                style="cursor: pointer">
                                {{ $item->name }}</h2>
                            <p class="card__subtitle">
                                Lihat detail untuk melihat semua data modul dan navigasi yang tersedia di aplikasi ini.
                            </p>
                        </div>
                    </div>
                </form>
            </div>
        @endforeach
    </div>
    <x-slot:buttons>
        <form method="POST" action="{{ route('auth.logout') }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn_danger btn_small">
                <span class="icon icon-arrow-right-on-rectangle-solid"></span>
                Keluar
            </button>
        </form>
    </x-slot:buttons>
</x-quantum.managerial.layout>
