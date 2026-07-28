@if ($paginator->hasPages())
    <nav class="pagination-nav" role="navigation" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="pagination-disabled">Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}">Sebelumnya</a>
        @endif

        <span class="pagination-info">
            Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}
        </span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}">Berikutnya</a>
        @else
            <span class="pagination-disabled">Berikutnya</span>
        @endif
    </nav>
@endif
