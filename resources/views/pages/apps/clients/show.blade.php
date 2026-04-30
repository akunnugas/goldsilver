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
    
    // parse url dulu
    if (isset($client->url) && !empty($client->url)) {
        if (strpos($client->url, 'http://') !== 0 && strpos($client->url, 'https://') !== 0) {
            $client->url = 'http://' . $client->url;
        }
    }
@endphp

<x-layout.admin>
    <x-slot:title>
        Detail Klien
    </x-slot:title>
    <x-slot:subtitle>
        Lihat detail klien {{ $client->name }}
    </x-slot:subtitle>
    @push('head')
        <style>
            .table-search {
                min-width: 20%
            }

            @media (max-width: 1280px) {
                .table-search {
                    margin: 8px 0px 0px auto;
                    min-width: unset;
                }

                .card-header {
                    flex-direction: column;
                    align-items: flex-start !important;
                }
            }
        </style>
    @endpush
    <div class="card card-details">
        <div class="card-header">
            <div
                style="display: flex; justify-content: space-between; width: 100%; align-items: center; flex-wrap: wrap; gap: 12px;">
                <p style="font-size: 0.875rem; font-weight: 400; color: #40516B;">
                    <span class="icon icon-arrow-path"></span>
                    <b>Terakhir disinkronkan pada: </b> {{ $client->updated_at->translatedFormat('d M Y H:m') }}
                </p>
                <x-quantum.button size="small" color="{{ $client->is_active ? 'danger' : 'success' }}"
                    data-toggle="modal" data-target="#active-confirmation">
                    <span class="icon icon-{{ $client->is_active ? 'x-mark' : 'check' }}"></span>
                    {{ $client->is_active ? 'Nonaktifkan' : 'Aktifkan' }} Panduan Kerja
                </x-quantum.button>
            </div>
        </div>
        <div class="card-body">
            <div class="grid row-col-data">
                <div class="col-12 col-sm-6 col-md-3 col-lg-4">
                    <div class="col-data">
                        <div class="col-data__top">
                            <h3 class="col-data__label">Kode Klien</h3>
                            <p class="col-data__value">{{ $client->code ?? '---' }}</p>
                        </div>
                        <div class="col-data__bottom">
                            <h3 class="col-data__label">Nama Klien</h3>
                            <p class="col-data__value">{{ $client->name ?? '---' }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3 col-lg-4">
                    <div class="col-data bordered">
                        <div class="col-data__top">
                            <h3 class="col-data__label">URL Aplikasi Klien</h3>
                            @if (isset($client->url) && !empty($client->url))
                                <a href="{{ $client->url }}" class="col-data__value"
                                    style="color: #1e90ff; text-decoration: underline">{{ $client->url }}</a>
                            @else
                                <p class="col-data__value">---</p>
                            @endif
                        </div>
                        <div class="col-data__bottom">
                            <h3 class="col-data__label">Jumlah Pengguna Panduan Kerja</h3>
                            <p class="col-data__value">{{ $client->total_navigation_users ?? '---' }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3 col-lg-4">
                    <div class="col-data bordered">
                        <div class="col-data__top">
                            <h3 class="col-data__label">Status Panduan Kerja</h3>
                            <span class="badge badge_outline-{{ $client->is_active ? 'success' : 'danger' }}">
                                <span
                                    class="icon icon-{{ $client->is_active ? 'check' : 'x-mark' }}"></span>{{ $client->is_active ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-details" style="margin-top: 24px; margin-bottom: 42px">
        <div class="card-header">
            <div>
                <h2 class="card-title">List Pengguna</h2>
                <p class="card-subtitle" style="font-size: 14px; margin-top: 4px;">
                    Anda bisa melihat semua pengguna yang telah memakai panduan kerja
                </p>
            </div>
            <div class="table-search">
                <form method="GET" action="{{ url('apps/clients/' . $client->id) }}" class="d-flex" style="gap: 8px">
                    <div class="form-control form-control_search form-control_expand-md">
                        <input type="text" name="search" placeholder="Cari data pengguna"
                            value="{{ trim($list['search'] ?? '') }}" />
                        <span data-clear="input"></span>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-body">
            <x-quantum.pagination :$data :$header :$lastPage :$page :$sortDirection :$sortIndex :$total noHeader>
            </x-quantum.pagination>
        </div>
    </div>

    <x-quantum.modal id="active-confirmation" color="warning"
        title="{{ $client->is_active ? 'Nonaktifkan' : 'Aktifkan' }} Panduan Kerja Klien"
        form-action="{{ route($client->is_active === true ? 'apps.clients.set-inactive' : 'apps.clients.set-active', [$client->id]) }}"
        form-method="PUT"
        subtitle="Apakah anda yakin ingin {{ $client->is_active ? 'menonaktifkan' : 'mengaktifkan' }} panduan kerja?">
        <p>
            Jika anda {{ $client->is_active ? 'menonaktifkan' : 'mengaktifkan' }} panduan kerja, maka
            panduan kerja akan {{ $client->is_active ? 'tidak bisa diakses' : 'bisa diakses' }} oleh pengguna.
        </p>
        <x-slot:footer>
            <x-quantum.button color="default" outline data-dismiss="modal">
                Batal
            </x-quantum.button>
            <x-quantum.button type="submit" color="danger">
                Yakin
            </x-quantum.button>
        </x-slot:footer>
    </x-quantum.modal>

    <div class="form-navigation">
        <div class="form-buttons">
            <x-quantum.button color="default" :href="url('apps/clients')" outline>Kembali</x-quantum.button>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                $('span[data-clear="input"]').click(function() {
                    $(this).parents('.table-search').find('form').submit();
                });
            });
        </script>
    @endpush
</x-layout.admin>
