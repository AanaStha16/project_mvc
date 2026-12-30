@if ($paginator->hasPages())
    <nav aria-label="Pagination navigation" class="pagination">
        @if ($paginator->onFirstPage())<span class="page-link disabled">‹ Prev</span>@else<a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">‹ Prev</a>@endif
        <span class="current-page">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())<a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Next ›</a>@else<span class="page-link disabled">Next ›</span>@endif
    </nav>
@endif
