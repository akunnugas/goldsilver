@props([
    'action' => null,
    'data' => [],
    'buttons' => null,
    'filter' => null,
    'filterModal' => null,
    'header' => [],
    'lastPage' => null,
    'page' => null,
    'paginator' => null,
    'sortDirection' => null,
    'sortIndex' => null,
    'total' => null,
    'search' => null,
    'basepath' => null,
    'formMethod' => 'POST',
    'formAction' => null,
    'noData' => null,
    'noHeader' => false,
])
@php
    if ($paginator) {
        $page = $paginator->currentPage();
        $lastPage = $paginator->lastPage();
        $hasPages = $paginator->hasPages();
    
        $url = null;
    } else {
        $hasPages = $lastPage > 1;
        if ($page > $lastPage) {
            $page = $lastPage;
        }
    }
@endphp
<div class="card-table">
    @if (!$noHeader)
        <div class="card-table__header">
            <x-quantum.pagination.header :$buttons :$filter :$filterModal :$search />
        </div>
    @endif
    <div class="card-table__content">
        @if (isset($formAction))
            <form id="table-form" action="{{ $formAction }}" method="{{ $formMethod }}">
                @csrf
                @method($formMethod)
        @endif
        <x-quantum.pagination.table :$action :$data :$header :$sortDirection :$sortIndex :$basepath :$noData />
        @if (isset($formAction))
            </form>
        @endif
    </div>
    <div class="card-table__footer">
        <div class="card-table__footer-left">
            <p class="show-result">
                Menampilkan <b>
                    @if (count($data))
                        1-{{ count($data) }}
                    @else
                        0-0
                    @endif
                </b> dari Total {{ $total }} data
            </p>
        </div>
        <div class="card-table__footer-right">
            @if ($hasPages)
                <x-quantum.pagination.navigation :$page :$paginator :$lastPage />
            @endif
        </div>
    </div>
</div>
