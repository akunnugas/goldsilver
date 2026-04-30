@props([
    'paginator' => null,
    'page' => null,
    'lastPage' => null,
])
@php
    // cek paginator (untuk livewire)
    if ($paginator) {
        $page = $paginator->currentPage();
        $lastPage = $paginator->lastPage();
        $hasPages = $paginator->hasPages();
        $onFirstPage = $paginator->onFirstPage();
        $hasMorePages = $paginator->hasMorePages();
    
        $url = null;
    } else {
        $hasPages = $lastPage > 1;
        $onFirstPage = $page == 1;
        $hasMorePages = $page < $lastPage;
    
        $url = request()->fullUrlWithQuery(array_merge(request()->query(), ['page' => '__page__']));
    }
    
    $firstNum = $page - 2;
    if ($firstNum < 2) {
        $firstNum = 2;
    }
    $lastNum = $page + 2;
    if ($lastNum > $lastPage - 1) {
        $lastNum = $lastPage - 1;
    }
@endphp
@if ($hasPages)
    <div class="pagination">
        <x-quantum.pagination.navigation-item type="previous" :page="$page - 1" :disabled="$onFirstPage" :$url />
        <ul class="pagination__list">
            <x-quantum.pagination.navigation-item page="1" :active="$page == 1" :$url />
            @if ($firstNum > 2)
                <x-quantum.pagination.navigation-item type="ellipsis" />
            @endif
            @for ($i = $firstNum; $i <= $lastNum; $i++)
                <x-quantum.pagination.navigation-item :page="$i" :active="$page == $i" :$url />
            @endfor
            @if ($lastNum < $lastPage - 1)
                <x-quantum.pagination.navigation-item type="ellipsis" />
            @endif
            <x-quantum.pagination.navigation-item :page="$lastPage" :active="$page == $lastPage" :$url />
        </ul>
        <x-quantum.pagination.navigation-item type="next" :page="$page + 1" :disabled="!$hasMorePages" :$url />
    </div>
@endif
