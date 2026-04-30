@props([
    'action' => null,
    'data' => [],
    'header' => [],
    'sortDirection' => null,
    'sortIndex' => null,
    'basepath' => null,
    'noData' => null,
])
@php
    $dir = $sortDirection ? 'desc' : 'asc';
    $query = '';
    if (isset($_GET)) {
        $query = '?' . http_build_query($_GET);
    }

    // pengecekan jika ada header is_draggable maka push index nomor ke header diurutan ke 2
    $indexNum = isset($header[0]['is_draggable']) ? 1 : 0;
    array_splice($header, $indexNum, 0, [[
        'label' => 'No',
        'field' => 'number',
        'sortable' => false,
    ]]);
@endphp
<div class="table-max">
    <table>
        <thead>
            <tr>
                @foreach ($header as $i => $col)
                    <th @class([
                        'cell-sorting' => $col['sortable'],
                        'cell-sorting_active-' . $dir =>
                            $col['sortable'] && isset($sortIndex) && (int) $sortIndex == $i,
                    ])>{{ $col['label'] }}</th>
                @endforeach
                @if (isset($basepath) || isset($action))
                    <th class="cell-action">Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @if (count($data))
                @foreach ($data as $k => $row)
                    @php
                        // add index in row
                        $row['index'] = $k;
                        $row['number'] = ($data->currentPage() - 1) * $data->perPage() + $loop->iteration;;
                    @endphp
                    <tr>
                        @foreach ($header as $i => $col)
                            <x-quantum.pagination.table-cell :$col :$row />
                        @endforeach
                        @if (isset($basepath) || isset($action))
                            <td class="cell-action">
                                <div class="dropdown-action dropdown-action__end">
                                    <button type="button" class="btn btn_outline-default btn_small-icon-only"
                                        data-toggle="dropdown" aria-expanded="false">
                                        <span class="icon icon-ellipsis-horizontal-solid"></span>
                                    </button>
                                    @if (isset($action) && !is_callable($action))
                                        {{ $action }}
                                    @elseif (isset($action) && is_callable($action))
                                        {!! $action($row) !!}
                                    @else
                                        <div class="dropdown-action__list">
                                            <div class="dropdown-action__item">
                                                <a href="{{ $basepath . '/' . $row['id'] . '/edit' . $query }}">
                                                    <span class="icon icon-pencil-square-mini"></span>
                                                    Edit
                                                </a>
                                            </div>
                                            <hr />
                                            <div class="dropdown-action__item">
                                                <button class="delete-action" data-id="{{ $row['id'] }}"
                                                    data-toggle="modal" data-target="#delete-confirmation">
                                                    <span class="icon icon-trash-mini"></span>
                                                    Hapus
                                                </button>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </td>
                        @endif
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="100">
                        @if (empty($noData))
                            <x-quantum.not-found list />
                        @else
                            {{ $noData }}
                        @endif
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

@push('scripts')
    <x-quantum.modal id="delete-confirmation" color="warning" title="Hapus data"
        subtitle="Apakah anda yakin ingin menghapus data ini?" formMethod="DELETE">
        <p>
            Jika data telah terhapus, tidak dapat dipulihkan atau dikembalikan.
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

    <script>
        $(document).ready(function() {
            $("body").on("click", ".delete-action", function() {
                let queryParams = window.location.href.split('?')[1];
                queryParams = queryParams != undefined ? `?${queryParams}` : '';
                $("#delete-confirmation").find('form')
                    .attr("action",
                        "{{ $basepath }}/" + $(this).attr("data-id") + queryParams
                    )
            })
        })
    </script>
@endpush
