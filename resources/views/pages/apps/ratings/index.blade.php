@php
    $data = $list['data'];
    $limit = $list['limit'];
    $header = $list['header'];

    $sortIndex = 0;
    $sortDirection = null;

    $page = $_GET['page'] ?? 1;
    if (empty((int) $page)) {
        $page = 1;
    }

    $total = $data->count();
    $lastPage = $data->lastPage();

    $activeApplication = session()->get('active-application');
    $syncService = $activeApplication->cms_sync_service ?? null;

    $basepath = url('apps/ratings');

    $action = function ($row) use ($basepath) {
        $detailUrl = $basepath . '/' . $row['id'];
        return '
            <div class="dropdown-action__list">
                <div class="dropdown-action__item">
                    <a href="' . $detailUrl . '">
                        <span class="icon icon-eye"></span>
                        Detail
                    </a>
                </div>
            </div>
        ';
    };
@endphp

<x-layout.admin>
    <x-slot:title>
        Pengaturan Rating Modul
    </x-slot:title>
    <x-slot:subtitle>
        Kelola pengaturan rating untuk setiap modul per klien
    </x-slot:subtitle>
    <x-slot:buttons>
        @if($syncService)
            <x-quantum.button color="primary" size="small" data-toggle="modal" data-target="#sync-clients" outline>
                <span class="icon icon-arrow-path"></span> Sinkronisasi Klien
            </x-quantum.button>
        @endif
    </x-slot:buttons>
    <x-quantum-alert />
    <div class="card card_table">
        <div class="card__body">
            <x-quantum.pagination :$data :$header :$lastPage :$page :$sortDirection :$sortIndex :$total :$basepath :$action>
                <x-slot:search>
                    <form method="GET" action="{{ url('apps/ratings') }}" class="d-flex" style="gap: 8px">
                        <div class="form-control form-control_search form-control_expand-md">
                            <input type="text" name="search" placeholder="Cari data klien"
                                value="{{ trim($list['search'] ?? '') }}" />
                            <span data-clear="input"></span>
                        </div>
                    </form>
                </x-slot:search>
            </x-quantum.pagination>
        </div>
    </div>

    @if($syncService)
        <x-quantum.modal id="sync-clients" color="warning"
            title="Sinkronisasi Klien"
            form-action="{{ route('apps.clients.sync') }}"
            form-method="POST" subtitle="Apakah anda yakin ingin sinkronisasi data klien?">
            <p>
                Jika anda melakukan sinkronisasi, maka data klien yang sudah ada akan diupdate dari cms yang terhubung.
            </p>
            <input type="hidden" name="service" value="{{ $syncService }}">
            <x-slot:footer>
                <x-quantum.button color="default" outline data-dismiss="modal">
                    Batal
                </x-quantum.button>
                <x-quantum.button type="submit" color="danger">
                    Yakin
                </x-quantum.button>
            </x-slot:footer>
        </x-quantum.modal>
    @endif
</x-layout.admin>
