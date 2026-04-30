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
    
    $modules = $options['modules'];
    
    $modules = [
        [
            'value' => '',
            'label' => '--- Pilih Modul ---',
            'disabled' => false,
        ],
        ...$modules,
    ];
    
    $roles = $options['application_roles'];
    
    $roles = [
        [
            'value' => '',
            'label' => '--- Semua Role ---',
        ],
        ...$roles,
    ];
    
    $basepath = url('apps/navigations');
    
    $query = '';
    if (isset($_GET)) {
        $query = '?' . http_build_query($_GET);
    }
    
    $action = function ($row) use ($basepath, $query) {
        $editUrl = $basepath . '/' . $row['id'] . '/edit' . $query;
        return '
            <div class="dropdown-action__list">
                <div class="dropdown-action__item">
                    <a href="' . $editUrl . '&mode=copy' . '">
                        <span class="icon icon-document-duplicate"></span>
                        Duplikasi Panduan
                    </a>
                </div>
                <hr />
                <div class="dropdown-action__item">
                    <a href="' . $editUrl . '">
                        <span class="icon icon-pencil-square-mini"></span>
                        Edit
                    </a>
                </div>
                <hr />
                <div class="dropdown-action__item">
                    <button class="delete-action" data-id="' . $row['id'] . '"
                        data-toggle="modal" data-target="#delete-confirmation">
                        <span class="icon icon-trash-mini"></span>
                        Hapus
                    </button>
                </div>
            </div>
        ';
    };
@endphp

<x-layout.admin>
    <x-slot:title>
        Manajemen Panduan Kerja
    </x-slot:title>
    <x-slot:subtitle>
        Tambahkan panduan kerja baru untuk di ditampilkan ke user.
    </x-slot:subtitle>
    <x-slot:buttons>
        <x-quantum.button id="add-navigation" onclick="location = '{{ route('apps.navigations.create', ['module_id' => $list['moduleId']]) }}'"
            color="primary" size="small" outline>
            <span class="icon icon-plus-circle"></span> Tambah Baru
        </x-quantum.button>
    </x-slot:buttons>
    @if (!isset($list['moduleId']))
        <x-quantum.alert color="warning">
            Silahkan pilih modul terlebih dahulu untuk menampilkan daftar panduan kerja.
        </x-quantum.alert>
    @endif
    <x-quantum-alert />
    <div class="card card_table">
        <div class="card__body">
            <x-quantum.pagination :$data :$header :$lastPage :$page :$sortDirection :$sortIndex :$total :$basepath
                :formAction="route('apps.navigation.sort')" :formMethod="'POST'" :$action>
                <x-slot:filter>
                    <form id="filter_module" method="GET" action="{{ url('apps/navigations') }}">
                        <x-quantum.form.dropdown type="select" id="module_navigation" name="module_id"
                            placeholder="Pilih Modul" :options="$modules" />
                    </form>
                </x-slot:filter>
                <x-slot:filterModal>
                    <x-quantum.card>
                        <div class="grid">
                            <div class="col-12">
                                <div class="form-control">
                                    <label for="role_navigation" class="form-control__label">Role Pengguna</label>
                                    <x-quantum.form.dropdown type="select" id="role_navigation" name="role_id"
                                        placeholder="Cari Role" :options="$roles" />
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-control">
                                    <label for="role_navigation" class="form-control__label">Dipublish?</label>
                                    <x-quantum.form.dropdown type="select" id="published_navigation" name="is_published"
                                        placeholder="Cari Role" :options="[
                                            [
                                                'value' => '',
                                                'label' => '--- Semua Status ---',
                                            ],
                                            [
                                                'value' => '1',
                                                'label' => 'Ya',
                                                'selected' => $list['is_published'] === 1 ? true : false,
                                            ],
                                            [
                                                'value' => '0',
                                                'label' => 'Tidak',
                                                'selected' => $list['is_published'] === 0 ? true : false,
                                            ],
                                        ]" />
                                </div>
                            </div>
                        </div>
                    </x-quantum.card>
                </x-slot:filterModal>
                @if (!isset($list['moduleId']))
                    <x-slot:noData>
                        <x-quantum.not-found list title="Pilih Modul Terlebih Dahulu"
                            description="Silahkan pilih modul terlebih dahulu untuk melihat data panduan kerja" />
                    </x-slot:noData>
                @endif
                <x-slot:search>
                    <form method="GET" action="{{ url('apps/navigations') }}" class="d-flex" style="gap: 8px">
                        <input type="hidden" value="{{ $list['moduleId'] ?? null }}" name="module_id" />
                        <input type="hidden" value="{{ $list['roleId'] ?? null }}" name="role_id" />
                        <div class="form-control form-control_search form-control_expand-md">
                            <input type="text" name="search" placeholder="Cari data panduan kerja"
                                value="{{ trim($list['search'] ?? '') }}" />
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
                $('#filter_module').on('click', '.dropdown__option', function() {
                    $('#filter_module').submit();
                })

                // check is form has value
                const moduleVal = $('#module_navigation').val();
                if (moduleVal && moduleVal != '') {
                    $('button[data-target="#filter-lain"]').attr('disabled', false);
                    $('#add-navigation').attr('disabled', false);
                } else {
                    $('button[data-target="#filter-lain"]').attr('disabled', true);
                    $('#add-navigation').attr('disabled', true);
                }

                $('#filter-lain').find('form').attr('action', "{{ url('apps/navigations') }}");

                // filter lain
                const query = new URLSearchParams(window.location.search);
                const moduleId = query.get('module_id');
                if (moduleId) {
                    const moduleFilter = `
                        <input type="hidden" name="module_id" value="${moduleId}" />
                    `;
                    $('#filter-lain').find('form').append(moduleFilter);
                }

                $("table tbody").sortable({
                    handle: '.sortable',
                    stop: function(event, ui) {
                        $(event.target).find('tr').each(function(i) {
                            // update input form order
                            $(this).find(`td:first-child input:nth-child(2)`).val(i + 1);

                            // submit form
                            $('#table-form').submit();
                            showLoader();
                        });
                    }
                });

                @if (count($modules) <= 1)
                    $('.dropdown__list').find('ul').empty();
                    $('.dropdown__search').hide();
                    $(".dropdown__empty").show();
                    $('.dropdown__empty-information').find('h2').text('Tidak ada modul');
                    $('.dropdown__empty-information').find('p').text('Silahkan tambahkan modul terlebih dahulu');
                    // change button to tag a
                    $('.dropdown__empty-action').find('button').replaceWith(function() {
                        return $('<a />', {
                            href: '{{ route('apps.modules.create') }}',
                            class: 'btn btn_secondary',
                            text: 'Tambah Modul'
                        });
                    });
                @endif
            });
        </script>
    @endpush
</x-layout.admin>
