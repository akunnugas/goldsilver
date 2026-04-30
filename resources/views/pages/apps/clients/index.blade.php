@php
    $data = $list['data'];
    // parameter, bisa diubah
    $limit = $list['limit'];
    $header = $list['header'];
    
    $sortIndex = 0; // index header
    $sortDirection = null; // 0: asc, 1: desc
    
    // proses parameter
    $page = $_GET['page'] ?? null;
    if (empty((int) $page)) {
        $page = 1;
    }
    
    $total = $data->count();
    $lastPage = $data->lastPage();
    
    $sort = null;
    if (isset($sortIndex) && !empty($header[$sortIndex])) {
        $sort = $header[$sortIndex]['field'];
    }

    $activeApplication = session()->get('active-application');
    $syncService = $activeApplication->cms_sync_service;
    
    $basepath = url('apps/clients');

    $action = function ($row) use ($basepath) {
        // parse url dulu
        if (isset($row['url']) && !empty($row['url'])) {
            if (strpos($row['url'], 'http://') !== 0 && strpos($row['url'], 'https://') !== 0) {
                $row['url'] = 'http://' . $row['url'];
            }
        }
        $detailUrl = $basepath . '/' . $row['id'];
        $openAppAct = isset($row['url']) ? "window.open('". $row['url'] ."', '_blank')" : "alert('Tautan aplikasi tidak tersedia')"; 
        return '
            <div class="dropdown-action__list">
                <div class="dropdown-action__item">
                    <a href="'. $detailUrl .'">
                        <span class="icon icon-eye"></span>
                        Detail
                    </a>
                </div>
                <div class="dropdown-action__item">
                    <button onclick="'. $openAppAct .'">
                        <span class="icon icon-building-library"></span>
                        Buka Aplikasi
                    </button>
                </div>
            </div>
        ';
    };
@endphp

<x-layout.admin>
    <x-slot:title>
        Manajemen Klien
    </x-slot:title>
    <x-slot:subtitle>
        List klien untuk mengaktifkan dan menonaktifkan panduan kerja
    </x-slot:subtitle>
    <x-slot:buttons>
        <x-quantum.button color="primary" size="small" data-toggle="modal" data-target="#sync-clients" outline>
            <span class="icon icon-arrow-path"></span> Sinkronisasi Klien
        </x-quantum.button>
    </x-slot:buttons>
    <x-quantum-alert />
    <div class="card card_table">
        <div class="card__body">
            <x-quantum.pagination :$data :$header :$lastPage :$page :$sortDirection :$sortIndex :$total :$basepath :$action>
                <x-slot:search>
                    <form method="GET" action="{{ url('apps/clients') }}" class="d-flex" style="gap: 8px">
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
</x-layout.admin>
