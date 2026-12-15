@props(['paginator'])

@if ($paginator->hasPages())
<nav class="trms-pagination" role="navigation" aria-label="{{ __('trms.pagination.label') }}">
    <p class="trms-pagination__info">
        {{ __('trms.pagination.showing', [
            'from'  => $paginator->firstItem(),
            'to'    => $paginator->lastItem(),
            'total' => $paginator->total(),
        ]) }}
    </p>
    <ul class="trms-pagination__controls">
        <li>
            @if ($paginator->onFirstPage())
                <span class="trms-pagination__btn is-disabled" aria-disabled="true" aria-label="{{ __('trms.pagination.previous') }}">‹</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="trms-pagination__btn" rel="prev" aria-label="{{ __('trms.pagination.previous') }}">‹</a>
            @endif
        </li>

        @if ($paginator->currentPage() > 3)
            <li><a href="{{ $paginator->url(1) }}" class="trms-pagination__btn">1</a></li>
            @if ($paginator->currentPage() > 4)
                <li><span class="trms-pagination__ellipsis" aria-hidden="true">…</span></li>
            @endif
        @endif

        @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
            <li>
                @if ($page === $paginator->currentPage())
                    <span class="trms-pagination__btn is-active" aria-current="page">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="trms-pagination__btn">{{ $page }}</a>
                @endif
            </li>
        @endforeach

        @if ($paginator->currentPage() < $paginator->lastPage() - 2)
            @if ($paginator->currentPage() < $paginator->lastPage() - 3)
                <li><span class="trms-pagination__ellipsis" aria-hidden="true">…</span></li>
            @endif
            <li><a href="{{ $paginator->url($paginator->lastPage()) }}" class="trms-pagination__btn">{{ $paginator->lastPage() }}</a></li>
        @endif

        <li>
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="trms-pagination__btn" rel="next" aria-label="{{ __('trms.pagination.next') }}">›</a>
            @else
                <span class="trms-pagination__btn is-disabled" aria-disabled="true" aria-label="{{ __('trms.pagination.next') }}">›</span>
            @endif
        </li>
    </ul>
</nav>
@endif