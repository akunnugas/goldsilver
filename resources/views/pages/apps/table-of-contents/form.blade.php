@php
    // jika edit
    if (isset($data)) {
        foreach ($rules as $k => $v) {
            $rules[$k]['value'] = $data[$k] ?? null;
        }
    }
@endphp
<x-layout.admin>
    @if (!isset($data))
        <x-slot:title>
            Tambah Data Daftar Isi
        </x-slot:title>
        <x-slot:subtitle>
            Form untuk menambahkan daftar isi baru
        </x-slot:subtitle>
    @else
        <x-slot:title>
            Edit Daftar Isi
        </x-slot:title>
        <x-slot:subtitle>
            {{ $data->title }}
        </x-slot:subtitle>
    @endif
    <x-slot:buttons>
        <x-quantum.button id="submit-form-data" color="primary" size="small">
            <span class="icon icon-cloud-arrow-up"></span> Simpan
        </x-quantum.button>
    </x-slot:buttons>
    @push('head')
        @vite(['resources/css/app/table-of-content.scss'])
    @endpush
    <x-quantum-alert />
    <x-quantum.form.card class="form-table-of-content" :id="isset($data) ? $data->id : null"
        action="{{ isset($data) ? url('apps/table-of-contents/' . $data->id) : url('apps/table-of-contents') }}">
        <x-quantum.form.section>
            @php
                $layout = [Arr::only($rules, ['title']), Arr::only($rules, ['description'])];
            @endphp
            <x-quantum.form.group :data="$layout"></x-quantum.form.group>
        </x-quantum.form.section>
        <x-slot:outer>
            {{-- Tambahkan child --}}
            <div class="container" style="margin-top: 18px">
                <div class="card card-details">
                    <div class="card-header">
                        <div>
                            <h3>Artikel dan sub-daftar isi</h3>
                            <p style="font-size: 0.875rem; margin-top: 4px" class="card-subtitle">
                                Buat sub-daftar isi untuk mengurutkan artikel
                            </p>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="content-wrapper">
                            <div class="hierarchy-box">
                                <div class="hierarchy-box_tool">
                                    <div style="display: flex; gap: 12px;">
                                        <x-quantum.button id="sort-tool" color="success" size="small"
                                            data-active="true" data-tooltip="Tampilkan atau sembunyikan sorting"
                                            data-placement="right" outline>
                                            <span class="icon icon-bars-3-bottom-right"></span>
                                        </x-quantum.button>
                                        <x-quantum.button id="editable-tool" color="success" size="small"
                                            data-active="true" data-tooltip="Tampilkan atau sembunyikan aksi"
                                            data-placement="right" outline>
                                            <span class="icon icon-pencil-square"></span>
                                        </x-quantum.button>
                                    </div>
                                    <x-quantum.button id="create-child" color="default" size="small" outline>
                                        <span class="icon icon-plus"></span>
                                    </x-quantum.button>
                                </div>
                                <div class="hierarchy-box_tree__root">
                                    <div class="section-left">
                                        <p class="item__title" style="top: 250px;">Daftar Isi Utama</p>
                                    </div>
                                </div>
                                <ul id="tree" class="hierarchy-box_tree">
                                    @if (isset($data))
                                        @foreach ($data->descendants as $i => $item)
                                            @php
                                                $item->level = $item->level - 1;
                                                $explodeOrder = explode('.', $item->descendant);
                                                if ($item->level == 1) {
                                                    unset($explodeOrder[0]);
                                                    $explodeOrder = array_values($explodeOrder);
                                                    $item->parent_id = '';
                                                } else {
                                                    $explodeOrder = explode('.', $item->descendant);
                                                    $explodeOrder = array_slice($explodeOrder, 1, $item->level);
                                                }
                                                
                                                $mappedOrderToName = array_map(
                                                    function ($order, $i) {
                                                        if ($i == 0) {
                                                            return 'children' . '[' . ((int) $order) - 1 . ']';
                                                        }
                                                        return '[children]' . '[' . ((int) $order) - 1 . ']';
                                                    },
                                                    $explodeOrder,
                                                    array_keys($explodeOrder),
                                                );
                                                $nameProperty = implode('', $mappedOrderToName);
                                            @endphp
                                            <li id="{{ $item->id }}" class="hierarchy-box_tree__items"
                                                style="padding-left: {{ $item->level === 1 ? 0 : ($item->level - 1) * 20 }}px"
                                                data-name="{{ $nameProperty }}" data-index="{{ $i }}"
                                                data-level="{{ $item->level }}" data-parent="{{ $item->parent_id }}"
                                                data-expanded="false">
                                                <div class="section-left">

                                                    <div class="sortable"
                                                        data-tooltip="Tahan dan lepas untuk memindahkan"
                                                        data-placement="right">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                            width="18" height="18">
                                                            <path
                                                                d="M8.5 7C9.32843 7 10 6.32843 10 5.5C10 4.67157 9.32843 4 8.5 4C7.67157 4 7 4.67157 7 5.5C7 6.32843 7.67157 7 8.5 7ZM8.5 13.5C9.32843 13.5 10 12.8284 10 12C10 11.1716 9.32843 10.5 8.5 10.5C7.67157 10.5 7 11.1716 7 12C7 12.8284 7.67157 13.5 8.5 13.5ZM10 18.5C10 19.3284 9.32843 20 8.5 20C7.67157 20 7 19.3284 7 18.5C7 17.6716 7.67157 17 8.5 17C9.32843 17 10 17.6716 10 18.5ZM15.5 7C16.3284 7 17 6.32843 17 5.5C17 4.67157 16.3284 4 15.5 4C14.6716 4 14 4.67157 14 5.5C14 6.32843 14.6716 7 15.5 7ZM17 12C17 12.8284 16.3284 13.5 15.5 13.5C14.6716 13.5 14 12.8284 14 12C14 11.1716 14.6716 10.5 15.5 10.5C16.3284 10.5 17 11.1716 17 12ZM15.5 20C16.3284 20 17 19.3284 17 18.5C17 17.6716 16.3284 17 15.5 17C14.6716 17 14 17.6716 14 18.5C14 19.3284 14.6716 20 15.5 20Z">
                                                            </path>
                                                        </svg>
                                                    </div>

                                                    <p class="item__title" style="top: 250px;">{{ $item->title }}</p>
                                                    <input type="hidden" class="id" name="{{ $nameProperty }}[id]"
                                                        value="{{ $item->id }}">
                                                    <input type="hidden" class="title"
                                                        name="{{ $nameProperty }}[title]" value="{{ $item->title }}">
                                                    <input type="hidden" class="level"
                                                        name="{{ $nameProperty }}[level]" value="{{ $item->level }}">
                                                </div>
                                                <div class="section-right">
                                                    <button type="button" class="create-nested-child btn-child">
                                                        <span class="icon icon_default icon-plus-circle"></span>
                                                    </button>
                                                    <button type="button" class="delete-elem btn-child">
                                                        <span class="icon icon_default icon-trash"></span>
                                                    </button>
                                                    <button type="button" class="expand-child btn-child">
                                                        <span class="icon icon_default icon-chevron-right"></span>
                                                    </button>
                                                </div>
                                            </li>
                                        @endforeach
                                    @endif
                                </ul>
                            </div>
                            <div class="content-box">
                                <div class="content-box_tool">
                                    <div style="display: flex; gap: 12px; align-items: center">
                                        <div style="display: flex; align-items: center; gap: 8px">
                                            <span class="icon icon-list-bullet" style="font-size: 20px"></span>
                                            <p class="table-of-content-title" style="font-weight: bold">Daftar Isi Utama
                                            </p>
                                        </div>
                                    </div>
                                    <x-quantum.button id="add-article" size="small" color="primary"
                                        data-toggle="modal" data-target="#create-article" outline>
                                        <span class="icon icon-plus-circle"></span> Tambahkan Artikel
                                    </x-quantum.button>
                                </div>
                                <div class="content-box_list">

                                </div>
                                <x-quantum.not-found list />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </x-slot:outer>
    </x-quantum.form.card>

    {{-- Modal tambah artikel --}}

    <x-quantum.modal id="create-article" title="Tambahkan artikel">
        <x-quantum.card>
            <div class="grid">
                <div class="col-12">
                    <div class="form-control">
                        <label for="role_navigation" class="form-control__label">Pilih artikel </label>
                        <x-quantum.form.dropdown type="select" name="choose-article" placeholder="Cari artikel"
                            :options="$data->articles ?? []" />
                    </div>
                </div>
            </div>
        </x-quantum.card>
        <x-slot:footer>
            <x-quantum.button color="default" outline data-dismiss="modal">
                Batal
            </x-quantum.button>
            <x-quantum.button id="submit-create-article" type="button" color="primary">
                Tambah
            </x-quantum.button>
        </x-slot:footer>
    </x-quantum.modal>

    @push('scripts')
        <script src="{{ asset('js/table-of-content-tree.js') }}"></script>
        <script src="{{ asset('js/table-of-content-article.js') }}"></script>
        <script>
            // submit
            $("#submit-form-data").on("click", async function() {
                // Save artikel
                let y = 0;
                let x = 0
                for await (const tableOfContentArticle of window.articles) {
                    const {
                        tableOfContentId,
                    } = tableOfContentArticle;
                    for await (const item of tableOfContentArticle.articles) {
                        const {
                            articleId,
                            id
                        } = item
                        // Append artikel ke dalam form sebelum submit
                        $(".form-table-of-content").append($(
                            `<input type="hidden" name="articles[${x}][tableOfContentId]" value="${tableOfContentId}" />`
                        ));
                        $(".form-table-of-content").append($(
                            `<input type="hidden" name="articles[${x}][articleId]" value="${articleId}" />`
                        ));
                        x++;
                    }
                    y++;
                }

                $(".form-table-of-content").submit();
            });
        </script>
    @endpush
</x-layout.admin>
