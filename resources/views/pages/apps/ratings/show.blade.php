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

    $feedbackMap = $data->getCollection()->keyBy('id')->map(fn ($item) => $item->feedback ?? '—');

    $action = function ($row) {
        $id = $row['id'] ?? $row->id ?? null;
        $hasFeedback = ! empty($row['feedback'] ?? $row->feedback ?? null);
        return '
            <div class="dropdown-action__list">
                <div class="dropdown-action__item">
                    <button type="button" class="btn-show-feedback btn btn_link" data-id="' . e($id) . '" data-toggle="modal" data-target="#feedback-modal">
                        <span class="icon icon-chat-bubble-left-ellipsis"></span>
                        ' . ($hasFeedback ? 'Lihat Feedback' : 'Feedback') . '
                    </button>
                </div>
            </div>
        ';
    };
@endphp

<x-layout.admin>
    <x-slot:title>
        Pengaturan Rating – {{ $client->name }}
    </x-slot:title>
    <x-slot:subtitle>
        Kelola pengaturan rating modul dan lihat pengguna yang sudah memberi rating
    </x-slot:subtitle>
    @push('head')
        <style>
            .table-search {
                min-width: 20%
            }
            .rating-modules-table {
                min-width: 400px;
            }
            .rating-modules-table th,
            .rating-modules-table td {
                padding: 10px 12px;
                vertical-align: middle;
            }
            .rating-modules-table tbody tr:hover {
                background: #f8fafc;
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
            </div>
        </div>
    </div>

    {{-- Pengaturan Rating Modul (tabel ringkas) --}}
    @if(isset($modules) && $modules->count() > 0)
        <div class="card card-details" style="margin-top: 24px; margin-bottom: 24px">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Pengaturan Rating Modul</h2>
                    <p class="card-subtitle" style="font-size: 14px; margin-top: 4px;">
                        Aktifkan atau nonaktifkan fitur rating per modul
                    </p>
                </div>
            </div>
            <div class="card-body">
                <div style="overflow-x: auto;">
                    <table class="table rating-modules-table">
                        <thead>
                            <tr>
                                <th style="width: 48px;">No</th>
                                <th>Modul</th>
                                <th style="width: 140px; text-align: center;">Status</th>
                                <th style="width: 140px; text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($modules as $index => $module)
                                @php
                                    $moduleCode = $module->module_code;
                                    $isEnabled = isset($ratingSettings[$moduleCode])
                                        ? $ratingSettings[$moduleCode]['is_rating_enabled']
                                        : false;
                                @endphp
                                <tr>
                                    <td style="color: #6C737F;">{{ $index + 1 }}</td>
                                    <td>
                                        <div style="font-weight: 600;">{{ $module->name }}</div>
                                        <div style="font-size: 12px; color: #6C737F;">{{ $moduleCode }}</div>
                                    </td>
                                    <td style="text-align: center;">
                                        <span class="badge badge_outline-{{ $isEnabled ? 'success' : 'danger' }}">
                                            <span class="icon icon-{{ $isEnabled ? 'check' : 'x-mark' }}"></span>
                                            {{ $isEnabled ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td style="text-align: center;">
                                        <x-quantum.button
                                            size="small"
                                            color="{{ $isEnabled ? 'danger' : 'success' }}"
                                            data-toggle="modal"
                                            data-target="#rating-confirmation-{{ $module->id }}"
                                        >
                                            <span class="icon icon-{{ $isEnabled ? 'x-mark' : 'check' }}"></span>
                                            {{ $isEnabled ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </x-quantum.button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @foreach($modules as $module)
                    @php
                        $moduleCode = $module->module_code;
                        $isEnabled = isset($ratingSettings[$moduleCode])
                            ? $ratingSettings[$moduleCode]['is_rating_enabled']
                            : false;
                    @endphp
                    <x-quantum.modal
                        id="rating-confirmation-{{ $module->id }}"
                        color="warning"
                        title="{{ $isEnabled ? 'Nonaktifkan' : 'Aktifkan' }} Rating Modul"
                        form-action="{{ route($isEnabled ? 'apps.clients.rating.disable' : 'apps.clients.rating.enable', [$client->id]) }}"
                        form-method="PUT"
                        subtitle="Apakah anda yakin ingin {{ $isEnabled ? 'menonaktifkan' : 'mengaktifkan' }} rating untuk modul {{ $module->name }}?"
                    >
                        <p>
                            Jika anda {{ $isEnabled ? 'menonaktifkan' : 'mengaktifkan' }} rating, maka
                            pengguna {{ $isEnabled ? 'tidak akan bisa' : 'akan bisa' }} memberikan rating
                            untuk modul {{ $module->name }}.
                        </p>
                        <input type="hidden" name="module_code" value="{{ $moduleCode }}">
                        <x-slot:footer>
                            <x-quantum.button color="default" outline data-dismiss="modal">
                                Batal
                            </x-quantum.button>
                            <x-quantum.button type="submit" color="danger">
                                Yakin
                            </x-quantum.button>
                        </x-slot:footer>
                    </x-quantum.modal>
                @endforeach
            </div>
        </div>
    @endif

    {{-- List pengguna yang sudah memberi rating --}}
    <div class="card card-details" style="margin-bottom: 42px">
        <div class="card-header">
            <div>
                <h2 class="card-title">Pengguna yang Sudah Memberi Rating</h2>
                <p class="card-subtitle" style="font-size: 14px; margin-top: 4px;">
                    Daftar pengguna yang telah memberikan rating untuk modul
                </p>
            </div>
            <div class="table-search">
                <form method="GET" action="{{ url('apps/ratings/' . $client->id) }}" class="d-flex" style="gap: 8px">
                    <div class="form-control form-control_search form-control_expand-md">
                        <input type="text" name="search" placeholder="Cari nama, email, atau modul"
                            value="{{ trim($list['search'] ?? '') }}" />
                        <span data-clear="input"></span>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-body">
            <x-quantum.pagination :$data :$header :$lastPage :$page :$sortDirection :$sortIndex :$total :$action noHeader>
            </x-quantum.pagination>
        </div>
    </div>

    <x-quantum.modal id="feedback-modal" title="Feedback" size="md">
        <div class="feedback-modal-body" style="white-space: pre-wrap; min-height: 60px;">—</div>
    </x-quantum.modal>

    <div class="form-navigation">
        <div class="form-buttons">
            <x-quantum.button color="default" :href="url('apps/ratings')" outline>Kembali</x-quantum.button>
        </div>
    </div>

    @push('scripts')
        <script>
            window.ratingFeedbacks = @json($feedbackMap);
            $(document).ready(function() {
                $('span[data-clear="input"]').click(function() {
                    $(this).parents('.table-search').find('form').submit();
                });
                $(document).on('click', '.btn-show-feedback', function() {
                    var id = $(this).data('id');
                    var feedback = (window.ratingFeedbacks && window.ratingFeedbacks[id] !== undefined)
                        ? window.ratingFeedbacks[id]
                        : '—';
                    $('#feedback-modal .feedback-modal-body').text(feedback);
                });
            });
        </script>
    @endpush
</x-layout.admin>
