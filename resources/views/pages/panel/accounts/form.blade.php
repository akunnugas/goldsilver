@php
    use App\Models\User;
    // jika edit
    $readonly = false;
    $isSuperAdmin = false;
    if (isset($data)) {
        $isSuperAdmin = $data->role === User::ROLE_SUPERADMIN;
        // jika super admin, maka tidak bisa diedit
        $readonly = $isSuperAdmin;

        // Jika yang login adalah user yang diedit, maka bisa diedit
        if (auth()->user()->id === $data->id) {
            $readonly = false;
        }
        
        foreach ($rules as $k => $v) {
            $rules[$k]['value'] = $data[$k] ?? null;
        }
    }
@endphp
<x-quantum.managerial.layout>
    @if (!isset($data))
        <x-slot:title>
            Tambah Data Pengguna Baru
        </x-slot:title>
        <x-slot:subtitle>
            Form untuk menambahkan pengguna baru
        </x-slot:subtitle>
    @else
        <x-slot:title>
            Edit Data Pengguna
        </x-slot:title>
        <x-slot:subtitle>
            {{ $data->name }} - {{ $data->email }}
        </x-slot:subtitle>
    @endif
    <x-quantum-alert />
    <x-quantum.form.card :id="isset($data) ? $data->id : null"
        action="{{ isset($data) ? url('panel/accounts/' . $data->id) : url('panel/accounts') }}"
        enctype='multipart/form-data'>
        <x-quantum.form.section>
            @php
                $layout = [Arr::only($rules, ['name']), Arr::only($rules, ['email']), Arr::only($rules, ['phone']), Arr::only($rules, ['application_permissions'])];
                if ($isSuperAdmin) {
                    // kalau readonly, maka hapus field application_permissions
                    unset($layout[3]);
                }
            @endphp

            @if (isset($data))
                @if (isset($data->profile_url))
                    <div class="avatar-profile avatar-profile_lg">
                        <img src="{{ $data->profile_url }}" alt="profile" />
                    </div>
                @else
                    <x-quantum.avatar size="lg" name="{{ $data->name }}" />
                @endif
            @endif

            <x-quantum.form.group :data="$layout" :$readonly>
                @if (!$readonly)
                    <div class="col-12">
                        <div class="form-control">
                            <label for="" class="form-control__label">Upload Profile
                            </label>
                            <div class="upload-draggable upload-inline">
                                <div class="upload-draggable__box-inline">
                                    <input type="file" class="upload-draggable__file-input" name="profile"
                                        id="" accept=".png, .jpg, .jpeg" onchange="fileValidation(this)" />
                                    <div class="inline-upload">
                                        <label class="upload-draggable__icon"><span
                                                class="icon icon-cloud-arrow-up"></span></label>
                                        <div>
                                            <h2 class="upload-draggable__title">Klik untuk pilih file <span
                                                    class="upload-draggable__sub-title">atau seret file ke sini</span>
                                            </h2>
                                            <p class="upload-draggable__support">PNG, JPG atau JPEG (max. 1000x1000px
                                                dan
                                                2MB)
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="upload-draggable__success">
                                    Berhasil
                                </div>
                            </div>
                            <div class="custom-error-logo" style="display: none;">
                                <p class="form-control__helper error"></p>
                            </div>
                        </div>
                    </div>
                @endif
            </x-quantum.form.group>
        </x-quantum.form.section>
        <x-slot:buttons>
            <x-quantum.button color="default" :href="url('panel/accounts')" outline>Kembali</x-quantum.button>
            <x-quantum.button type="submit" color="primary">
                @if (!isset($data))
                    Tambah
                @else
                    Simpan
                @endif
            </x-quantum.button>
        </x-slot:buttons>
    </x-quantum.form.card>

    @push('scripts')
        <script>
            function fileValidation(elm) {
                console.log(elm.files.item(0));
                let fileSize = elm.files.item(0).size;
                let file = Math.round((fileSize / 1024));
                let regexFile = new RegExp("(.*?)\.(png|jpg|jpeg)$");

                if (!regexFile.test(elm.value)) {
                    let customErrorLogo = document.querySelector('.custom-error-logo');
                    customErrorLogo.style.display = 'block';
                    customErrorLogo.querySelector('.error').innerHTML = 'Format file tidak didukung';
                    elm.value = null;

                    return;
                }

                if (file >= 2048) { // jika lebih dari 2mb
                    let customErrorLogo = document.querySelector('.custom-error-logo');
                    customErrorLogo.style.display = 'block';
                    customErrorLogo.querySelector('.error').innerHTML = 'Foto profil maksimal berukuran 2048 kb';
                    elm.value = null;

                    return;
                }

                let customErrorLogo = document.querySelector('.custom-error-logo');
                customErrorLogo.style.display = 'none';
                customErrorLogo.querySelector('.error').innerHTML = '';
            }
        </script>
    @endpush
</x-quantum.managerial.layout>
