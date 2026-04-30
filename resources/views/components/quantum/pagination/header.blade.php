@props([
    'buttons' => null,
    'filter' => null,
    'filterModal' => null,
    'search' => null,
])
<div class="grid">
    @if (!empty($filter))
        <div class="col-12 col-sm-4 col-md-3">
            <div class="form-control">
                {{ $filter }}
            </div>
        </div>
    @endif
    <div @class(['col-12', 'col-sm-8 col-md-9' => !empty($filter)])>
        <div class="card-table__wrapper">
            <div class="card-table__header-left">
                @if (!empty($filterModal))
                    <button class="btn btn_outline-default" data-toggle="modal" data-target="#filter-lain">
                        <span class="icon icon-adjustments-horizontal-solid"></span>
                        Filter Lain
                    </button>
                @endif
            </div>
            <div class="card-table__header-right">
                @if (!empty($search))
                    {{ $search }}
                @else
                    <div class="form-control form-control_search form-control_expand-md">
                        <input type="text" placeholder="Cari data..." />
                        <span data-clear="input"></span>
                    </div>
                @endif
                @if (!empty($buttons))
                    {{ $buttons }}
                @endif
            </div>
        </div>
    </div>
</div>
@if (!empty($filterModal))
    <x-quantum.managerial.filter-modal>
        {{ $filterModal }}
    </x-quantum.managerial.filter-modal>
@endif

@push('scripts')
    <script>
        $(document).ready(function() {
            $('span[data-clear="input"]').click(function() {
                $(this).parents('.card-table__header-right').find('form').submit();
            });
        });
    </script>
@endpush
