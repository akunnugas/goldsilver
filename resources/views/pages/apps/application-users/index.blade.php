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
    
    $clients = [
        [
            'value' => '',
            'label' => 'Semua Klien',
        ],
        ...$list['clients'],
    ];
@endphp

<x-layout.admin>
    <x-slot:title>
        Monitoring Pengguna
    </x-slot:title>
    <x-slot:subtitle>
        List pengguna aplikasi yang telah menggunakan panduan kerja
    </x-slot:subtitle>
    <x-quantum-alert />
    <div class="card card_table">
        <div class="card__body">
            <x-quantum.pagination :$data :$header :$lastPage :$page :$sortDirection :$sortIndex :$total>
                <x-slot:filter>
                    <form id="filter-client" method="GET" action="{{ url('apps/users') }}">
                        <x-quantum.form.dropdown type="select" id="select-client" name="client-key"
                            placeholder="Filter Berdasarkan Klien" value="{{ trim($list['client-key'] ?? '') }}"
                            :options="$clients" />
                    </form>
                </x-slot:filter>
                <x-slot:search>
                    <form method="GET" action="{{ url('apps/users') }}" class="d-flex" style="gap: 8px">
                        <div class="form-control form-control_search form-control_expand-md">
                            <input type="text" name="search" placeholder="Cari data pengguna"
                                value="{{ trim($list['search'] ?? '') }}" />
                            <input type="hidden" name="client-key" value="{{ trim($list['client-key'] ?? '') }}" />
                            <span data-clear="input"></span>
                        </div>
                    </form>
                </x-slot:search>
            </x-quantum.pagination>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#filter-client').on('click', '.dropdown__option', function() {
                    $('#filter-client').submit();
                });
            });
        </script>
    @endpush
</x-layout.admin>
