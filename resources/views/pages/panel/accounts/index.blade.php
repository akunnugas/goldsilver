@php
    use App\Models\User;
    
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
    
    $basepath = url('panel/accounts');

    function deleteUser($row) {
        if (auth()->user()->id === $row['id']) {
            return '';
        } else if ($row['role'] === User::ROLE_SUPERADMIN) {
            return '';
        }

        return '
            <div class="dropdown-action__item">
                <button class="delete-action" data-id="' . $row['id'] . '"
                    data-toggle="modal" data-target="#delete-confirmation">
                    <span class="icon icon-trash-mini"></span>
                    Hapus
                </button>
            </div>
        ';
    };
    
    $action = function ($row) use ($basepath) {
        $applicationPermissions = $row->applicationPermissions->pluck('application_id')->toArray();
        $applicationPermissions = json_encode($applicationPermissions);
        $editUrl = $basepath . '/' . $row['id'] . '/edit/';
        $inviteUrl = $basepath . '/' . $row['id'] . '/invite/';
        $permissionButton = '
            <div class="dropdown-action__item">
                <button class="app-permission-action" data-id="' . $row['id'] . '"
                    data-name="' . $row['name'] . '" data-profile="' . $row['profile_url'] . '"
                    data-role="' . User::getValidRoleName($row['role']) . '"
                    data-toggle="modal" data-target="#app-permission" data-app-permissions="' . $applicationPermissions . '">
                    <span class="icon icon-shield-check"></span>
                    Perizinan Aplikasi
                </button>
            </div>
        ';

        // jika superadmin, tidak perlu perizinan aplikasi
        if ($row['role'] === User::ROLE_SUPERADMIN) {
            $permissionButton = '';
        }

        return '
            <div class="dropdown-action__list">
                '. $permissionButton .'
                <div class="dropdown-action__item">
                    <a href="' . $inviteUrl . '">
                        <span class="icon icon-envelope-open"></span>
                        Undang Pengguna
                    </a>
                </div>
                <div class="dropdown-action__item">
                    <a href="' . $editUrl . '">
                        <span class="icon icon-pencil-square-mini"></span>
                        Edit
                    </a>
                </div>
                ' . deleteUser($row) . '
            </div>
        ';
    };
    
    $user = auth()->user();
@endphp

<x-quantum.managerial.layout>
    <x-slot:title>
        Manajemen Akun
    </x-slot:title>
    <x-slot:subtitle>
        Buat akun untuk pengguna yang akan mengakses servis navigasi
    </x-slot:subtitle>
    <x-slot:buttons>
        <x-quantum.button href="{{ route('panel.accounts.create') }}" color="primary" size="small" outline>
            <span class="icon icon-plus-circle"></span> Tambah Baru
        </x-quantum.button>
    </x-slot:buttons>
    <x-quantum-alert />
    <div class="card card_table">
        <div class="card__body">
            <x-quantum.pagination :$data :$header :$lastPage :$page :$sortDirection :$sortIndex :$total :$basepath
                :$action>
                <x-slot:search>
                    <form method="GET" action="{{ url('panel/accounts') }}" class="d-flex" style="gap: 8px">
                        <div class="form-control form-control_search form-control_expand-md">
                            <input type="text" name="search" placeholder="Cari data akun"
                                value="{{ trim($list['search'] ?? '') }}" />
                            <span data-clear="input"></span>
                        </div>
                    </form>
                </x-slot:search>
            </x-quantum.pagination>
        </div>
    </div>

    {{-- Modal untuk perizinan aplikasi --}}
    <x-quantum.modal id="app-permission" class="modal_module" title="Perizinan Aplikasi" form-method="POST">
        <div class="sidebar__header" style="padding: 0px; margin-bottom: 16px">
            <div class="header__user" data-toggle="modal" data-target="#module">
                <div class="user__title-wrapper">
                    <h4 class="user__title">{{ ucfirst($user->name) }}</h4>
                    <p class="user__desc">{{ User::getValidRoleName($user->role) }}</p>
                </div>
                <div class="avatar avatar-profile_sm">
                </div>
            </div>
        </div>
        <div class="card">
            <div class="module">
                @foreach ($list['applications'] as $k => $application)
                    <div class="module__item">
                        <input type="checkbox" class="app-permission-checkbox form-control__checkbox"
                            id="{{ $k }}" data-id="{{ $application['id'] }}" name="applications[]"
                            value="{{ $application['id'] }}">
                        <div class="module__icon-wrapper"
                            @if (!isset($application['logo_url'])) style="background: #efefef" @endif>
                            @if (isset($application['logo_url']))
                                <img src="{{ $application['logo_url'] }}" alt="logo" />
                            @endif
                        </div>
                        <div class="module__content">
                            <h3>{{ $application['name'] }}</h3>
                            <p>{{ $application['application_id'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <x-slot:footer>
            <button class="btn btn_outlined btn_small neutral" data-dismiss="modal">
                Batal
            </button>
            <button class="btn btn_primary btn_small" type="submit">Konfirmasi</button>
        </x-slot:footer>
    </x-quantum.modal>

    @push('scripts')
        <script>
            $(document).ready(function() {
                // perizinan aplikasi
                $('body').on('click', '.app-permission-action', function() {
                    // set user profile
                    var name = $(this).data('name');
                    var role = $(this).data('role');
                    var profileUrl = $(this).data('profile');
                    $('#app-permission').find('.user__title').text(name);
                    $('#app-permission').find('.user__desc').text(role);

                    if (profileUrl) {
                        $('#app-permission').find('.avatar').html(
                            '<img src="' + profileUrl + '" alt="profile" />');
                    } else {
                        $('#app-permission').find('.avatar').html(
                            '<div class="avatar avatar-profile_sm" data-name="' + acronymName(name) + '"><p>' + acronymName(name)
                            + '</p></div>');
                    }

                    // set form action
                    var id = $(this).data('id');
                    var formAction = "{{ url('panel/accounts') }}/" + id + '/applications';
                    $('#app-permission').find('form').attr('action', formAction);
                    // reset checkbox periizinan aplikasi
                    $('.app-permission-checkbox').prop('checked', false);
                    var permissions = $(this).data('app-permissions');
                    // set checkbox perizinan aplikasi
                    for (const permission of permissions) {
                        $('.app-permission-checkbox[data-id="' + permission + '"]').prop('checked', true);
                    }
                });
            });

            function acronymName(name) {
                var matches = name.match(/\b(\w)/g).slice(0, 2);
                var acronym = matches.join("");
                return acronym;
            }
        </script>
    @endpush
</x-quantum.managerial.layout>
