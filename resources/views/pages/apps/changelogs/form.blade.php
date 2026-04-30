@php
    // jika edit
    $content = null;
    $isPublishedEdit = isset($data) && $data->is_published;
    if (isset($data)) {
        foreach ($rules as $k => $v) {
            $rules[$k]['value'] = $data[$k] ?? null;
        }
        $content = $data['description'];
    }
@endphp
<x-layout.admin>
    @push('head')
        <style>
            #title {
                font-size: 24px;
                font-weight: bold !important;
            }

            .tox-tinymce {
                border: none !important;
            }

            .tox-notifications-container,
            .tox-statusbar__branding {
                display: none !important;
            }
        </style>
    @endpush

    @if (!isset($data))
        <x-slot:title>
            Tambah Changelog Baru
        </x-slot:title>
        <x-slot:subtitle>
            Form untuk menambahkan changelog baru
        </x-slot:subtitle>
    @else
        <x-slot:title>
            Edit Changelog
        </x-slot:title>
        <x-slot:subtitle>
            {{ $data->version }}
        </x-slot:subtitle>
    @endif

    @push('head')
        <script src="https://cdn.tiny.cloud/1/{{ config('app.tmce_token') }}/tinymce/6/tinymce.min.js" referrerpolicy="origin">
        </script>
    @endpush
    <x-slot:buttons>
        @if (isset($data))
            <x-quantum.button color="{{ $data->is_published ? 'danger' : 'primary' }}" size="small" data-toggle="modal"
                data-target="#publish-confirmation" outline>
                <span class="icon icon-{{ $data->is_published ? 'x-mark' : 'paper-airplane' }}"></span>
                {{ $data->is_published ? 'UnPublish' : 'Publish' }}
            </x-quantum.button>
        @endif
            <x-quantum.button id="submit-form" color="primary" size="small" disabled="{{ $isPublishedEdit }}">
                <span class="icon icon-cloud-arrow-up"></span> Simpan
            </x-quantum.button>
    </x-slot:buttons>

    <x-quantum-alert />
    <x-quantum.form.card class="form-changelog" :id="isset($data) ? $data->id : null"
        action="{{ isset($data) ? url('apps/changelogs/' . $data->id) : url('apps/changelogs') }}" disableNav
        enctype="multipart/form-data">
        <x-quantum.form.section>
            @if (isset($data) && $data->image_overview)
                <div class="form-group grid" style="margin-bottom: 1rem;">
                    <div class="col-12 col-md-4">
                        <div class="form-description">
                            <h3 class="form-description_title">Gambar saat ini</h3>
                        </div>
                    </div>
                    <div class="col-12 col-md-8">
                        @php
                            $imgSrc = str_starts_with($data->image_overview, 'http') ? $data->image_overview : asset('storage/' . $data->image_overview);
                        @endphp
                        <img src="{{ $imgSrc }}" alt="Overview" style="max-width: 200px; max-height: 150px; object-fit: contain; border: 1px solid #e0e0e0; border-radius: 4px;" />
                    </div>
                </div>
            @endif
            @php
                $layout = [Arr::only($rules, ['version']), Arr::only($rules, ['release_date', 'description', 'image_overview', 'platform', 'severity', 'locale'])];
            @endphp
            <x-quantum.form.group :data="$layout" :readonly="$isPublishedEdit"></x-quantum.form.group>
        </x-quantum.form.section>
        <div style="padding-top: 24px">
            <hr />
            <textarea id="editor" name="content" @if($isPublishedEdit) readonly @endif>
                {{ $content }}
            </textarea>
        </div>
        <x-slot:outer>
            <div style="margin-top: 28px;">
                <x-accordion-changelog :data="$detailData ?? []" :rules="$detailRules ?? []" name="details" title="Detail Changelog" :readonly="$isPublishedEdit"></x-accordion-changelog>
            </div>
        </x-slot:outer>
    </x-quantum.form.card>
    @if (isset($data) && !(isset($mode) && $mode === 'copy'))
        <x-quantum.modal id="publish-confirmation" color="warning"
            title="{{ $data->is_published ? 'Unpublish Changelog?' : 'Publish Changelog?' }}"
            form-action="{{ route($data->is_published ? 'apps.changelogs.unpublish' : 'apps.changelogs.publish', ['id' => $data->id]) }}"
            form-method="PUT"
            subtitle="Apakah anda yakin ingin {{ $data->is_published ? 'mengunpublish' : 'mempublish' }} changelog ini?">
            <p>
                Apakah anda yakin ingin {{ $data->is_published ? 'mengunpublish' : 'mempublish' }} changelog ini?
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
    @endif
    @push('scripts')
        <script>
            $(document).ready(function() {
                const editorReadOnly = @json($isPublishedEdit ?? false);
                const settings = {
                    selector: '#editor',
                    plugins: 'autoresize tinycomments advcode mentions anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount checklist mediaembed casechange export formatpainter pageembed permanentpen footnotes advtemplate advtable advcode editimage tableofcontents powerpaste tinymcespellchecker autocorrect a11ychecker typography inlinecss',
                    toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | tinycomments | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
                    tinycomments_mode: 'embedded',
                    tinycomments_author: 'Author name',
                    autoresize_bottom_margin: 0,
                    ui_mode: 'split',
                    toolbar_sticky: false,
                    min_height: 440,
                    read_only: editorReadOnly
                }

                tinymce.init({
                    ...settings
                });

                // TinyMCE untuk deskripsi detail changelog (sama dengan editor content)
                const detailEditorSettings = {
                    ...settings,
                    selector: '.tinymce-detail-description',
                    read_only: editorReadOnly
                };

                if (typeof tinymce !== 'undefined') {
                    tinymce.init(detailEditorSettings);
                }

                // Setelah tambah detail (accordion clone), init TinyMCE pada textarea baru (hanya jika belum readonly)
                $(document).on('click', '#add-details', function() {
                    if (editorReadOnly) return;
                    setTimeout(function() {
                        if (typeof tinymce !== 'undefined') {
                            tinymce.init(detailEditorSettings);
                        }
                    }, 350);
                });

                // Submit form: sync semua editor ke textarea
                $("#submit-form").on('click', function() {
                    if (typeof tinymce !== 'undefined') {
                        tinymce.triggerSave();
                    }
                    $(".form-changelog").submit();
                });
            })
        </script>
    @endpush
</x-layout.admin>
