@if ($paginator->hasPages())
    <nav aria-label="{{ __('Pagination Navigation') }}" class="flex flex-wrap items-center justify-center gap-3 sm:justify-between">
        <p class="hidden text-sm sm:block">
            {{ __('Showing') }}
            @if ($paginator->firstItem())
                <span class="font-medium">{{ $paginator->firstItem() }}</span>
                {{ __('to') }}
                <span class="font-medium">{{ $paginator->lastItem() }}</span>
            @else
                {{ $paginator->count() }}
            @endif
            {{ __('of') }}
            <span class="font-medium">{{ $paginator->total() }}</span>
            {{ __('results') }}
        </p>

        <div class="join">
            @if ($paginator->onFirstPage())
                <span class="btn btn-sm btn-disabled join-item" aria-disabled="true">{!! __('pagination.previous') !!}</span>
            @else
                <a class="btn btn-sm join-item" href="{{ $paginator->previousPageUrl() }}" rel="prev">{!! __('pagination.previous') !!}</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="btn btn-sm btn-disabled join-item hidden sm:inline-flex" aria-hidden="true">{{ $element }}</span>
                @else
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="btn btn-sm btn-active join-item hidden sm:inline-flex" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="btn btn-sm join-item hidden sm:inline-flex" href="{{ $url }}" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="btn btn-sm join-item" href="{{ $paginator->nextPageUrl() }}" rel="next">{!! __('pagination.next') !!}</a>
            @else
                <span class="btn btn-sm btn-disabled join-item" aria-disabled="true">{!! __('pagination.next') !!}</span>
            @endif
        </div>
    </nav>
@endif
