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
    
    $isTree = true;
    
    $basepath = url('apps/table-of-contents');
@endphp

<x-layout.admin>
    <x-slot:title>
        Manajemen Daftar Isi
    </x-slot:title>
    <x-slot:subtitle>
        Tambahkan daftar isi untuk ditampilkan di knowledgebase.
    </x-slot:subtitle>
    <x-slot:buttons>
        <x-quantum.button href="{{ route('apps.table-of-contents.create') }}" color="primary" size="small" outline>
            <span class="icon icon-plus-circle"></span> Tambah Baru
        </x-quantum.button>
    </x-slot:buttons>
    <x-quantum-alert />
    <div class="card card_table">
        <div class="card__body">
            <x-quantum.pagination :$data :$header :$lastPage :$page :$sortDirection :$sortIndex :$total :$basepath
                :$isTree>
                <x-slot:search>
                    <form method="GET" action="{{ url('apps/articles') }}" class="d-flex" style="gap: 8px">
                        <div class="form-control form-control_search form-control_expand-md">
                            <input type="text" name="search" placeholder="Cari data daftar isi"
                                value="{{ trim($list['search'] ?? '') }}" />
                            <span data-clear="input"></span>
                        </div>
                    </form>
                </x-slot:search>
            </x-quantum.pagination>
        </div>
    </div>
</x-layout.admin>
