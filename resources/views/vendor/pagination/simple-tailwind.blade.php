@if ($paginator->hasPages())
    <nav aria-label="{{ __('Pagination Navigation') }}" class="flex justify-center sm:justify-end">
        <div class="join">
            @if ($paginator->onFirstPage())
                <span class="btn btn-sm btn-disabled join-item" aria-disabled="true">{!! __('pagination.previous') !!}</span>
            @else
                <a class="btn btn-sm join-item" href="{{ $paginator->previousPageUrl() }}" rel="prev">{!! __('pagination.previous') !!}</a>
            @endif

            @if ($paginator->hasMorePages())
                <a class="btn btn-sm join-item" href="{{ $paginator->nextPageUrl() }}" rel="next">{!! __('pagination.next') !!}</a>
            @else
                <span class="btn btn-sm btn-disabled join-item" aria-disabled="true">{!! __('pagination.next') !!}</span>
            @endif
        </div>
    </nav>
@endif
