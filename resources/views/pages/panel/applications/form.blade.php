@php
    // jika edit
    if (isset($data)) {
        foreach ($rules as $k => $v) {
            $rules[$k]['value'] = $data[$k] ?? null;
        }
    }
@endphp
<x-quantum.managerial.layout>
    @if (!isset($data))
        <x-slot:title>
            Tambah Data Aplikasi
        </x-slot:title>
        <x-slot:subtitle>
            Form untuk menambahkan aplikasi baru
        </x-slot:subtitle>
    @else
        <x-slot:title>
            Edit Data Aplikasi
        </x-slot:title>
        <x-slot:subtitle>
            {{ $data->name }} - {{ $data->application_id }}
        </x-slot:subtitle>
    @endif
    <x-quantum-alert />
    <x-quantum.form.card :id="isset($data) ? $data->id : null"
        action="{{ isset($data) ? url('panel/applications/' . $data->id) : url('panel/applications') }}"
        enctype='multipart/form-data'>
        <x-quantum.form.section>
            @php
                $layout = [Arr::only($rules, ['name', 'application_secret']), Arr::only($rules, ['cms_sync_service'])];
            @endphp
            <x-quantum.form.group :data="$layout">
                <div class="col-12">
                    <div class="form-control">
                        <label for="" class="form-control__label">Upload Logo
                        </label>
                        @if (isset($data->logo_url))
                            <img src="{{ $data->logo_url }}" width="200px" style="padding-bottom: 12px" alt="logo" />
                        @endif
                        <div class="upload-draggable">
                            <div class="upload-draggable__box">
                                <input type="file" class="upload-draggable__file-input" name="logo" id=""
                                    accept=".png, .jpg, .jpeg" onchange="fileValidation(this)" />
                                <label class="upload-draggable__icon"><span
                                        class="icon icon-cloud-arrow-up"></span></label>
                                <h2 class="upload-draggable__title">Klik untuk pilih file</h2>
                                <p class="upload-draggable__sub-title">atau seret file ke sini</p>
                                <p class="upload-draggable__support">PNG, JPG atau JPEG (max. 1000x1000px dan 2MB)</p>
                            </div>
                            <div class="upload-draggable__uploading">
                                <span class="loader"></span> sedang memuat...
                            </div>
                            <div class="upload-draggable__success">
                                Berhasil
                            </div>
                            <div class="upload-draggable__error">
                                Gagal
                            </div>
                        </div>
                        <div class="custom-error-logo" style="display: none;">
                            <p class="form-control__helper error"></p>
                        </div>
                    </div>
                </div>
            </x-quantum.form.group>
        </x-quantum.form.section>
        <x-slot:buttons>
            <x-quantum.button color="default" :href="url('panel/applications')" outline>Kembali</x-quantum.button>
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
                    customErrorLogo.querySelector('.error').innerHTML = 'Logo maksimal berukuran 2048 kb';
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
