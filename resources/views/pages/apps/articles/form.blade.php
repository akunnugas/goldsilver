@php
    // jika edit
    $content = null;
    if (isset($data)) {
        foreach ($rules as $k => $v) {
            $rules[$k]['value'] = $data[$k] ?? null;
        }
        $content = $data['content'];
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
            Tambah Artikel Baru
        </x-slot:title>
        <x-slot:subtitle>
            Form untuk menambahkan artikel baru
        </x-slot:subtitle>
    @else
        <x-slot:title>
            Edit Artikel
        </x-slot:title>
        <x-slot:subtitle>
            {{ $data->title }}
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
        <x-quantum.button id="submit-form" color="primary" size="small">
            <span class="icon icon-cloud-arrow-up"></span> Simpan
        </x-quantum.button>
    </x-slot:buttons>

    <x-quantum-alert />
    <x-quantum.form.card class="form-article" :id="isset($data) ? $data->id : null"
        action="{{ isset($data) ? url('apps/articles/' . $data->id) : url('apps/articles') }}" disableNav>
        <x-quantum.form.section>
            @php
                $layout = [Arr::only($rules, ['title']), Arr::only($rules, ['slug', 'tags'])];
            @endphp
            <x-quantum.form.group :data="$layout"></x-quantum.form.group>
        </x-quantum.form.section>
        <div style="padding-top: 24px">
            <hr />
            <textarea id="editor" name="content">
                {{ $content }}
            </textarea>
        </div>
        <x-slot:outer>
            <div style="margin-top: 28px;">
                <x-accordion :data="$relatedArticleData ?? []" :rules="$relatedArticleRules" name="related_articles"
                    title="Artikel Terkait"></x-accordion>
            </div>
        </x-slot:outer>
    </x-quantum.form.card>
    @if (isset($data) && !(isset($mode) && $mode === 'copy'))
        <x-quantum.modal id="publish-confirmation" color="warning"
            title="{{ $data->is_published ? 'Unpublish Artikel?' : 'Publish Artikel?' }}"
            form-action="{{ route($data->is_published ? 'apps.articles.unpublish' : 'apps.articles.publish', ['id' => $data->id]) }}"
            form-method="PUT"
            subtitle="Apakah anda yakin ingin {{ $data->is_published ? 'mengunpublish' : 'mempublish' }} artikel ini?">
            <p>
                Apakah anda yakin ingin {{ $data->is_published ? 'mengunpublish' : 'mempublish' }} artikel ini?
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
                const settings = {
                    selector: '#editor',
                    plugins: 'autoresize tinycomments advcode mentions anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount checklist mediaembed casechange export formatpainter pageembed permanentpen footnotes advtemplate advtable advcode editimage tableofcontents powerpaste tinymcespellchecker autocorrect a11ychecker typography inlinecss',
                    toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | tinycomments | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
                    tinycomments_mode: 'embedded',
                    tinycomments_author: 'Author name',
                    autoresize_bottom_margin: 0,
                    ui_mode: 'split',
                    toolbar_sticky: true,
                    min_height: 440
                }

                tinymce.init({
                    ...settings
                });

                // Submit form
                $("#submit-form").on('click', function() {
                    $(".form-article").submit()
                })
            })
        </script>
    @endpush
</x-layout.admin>
