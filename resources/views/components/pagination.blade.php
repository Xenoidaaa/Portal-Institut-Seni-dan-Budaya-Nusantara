@if ($paginator->hasPages())
    <nav class="pagination" role="navigation" aria-label="Navigasi halaman">
        @if ($paginator->onFirstPage())
            <span class="page-btn" aria-disabled="true" aria-label="Halaman sebelumnya">
                <span aria-hidden="true">&lsaquo;</span>
            </span>
        @else
            <a class="page-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya">
                <span aria-hidden="true">&lsaquo;</span>
            </a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="page-btn" aria-disabled="true" aria-hidden="true">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="page-btn is-active" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="page-btn" href="{{ $url }}" aria-label="Ke halaman {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="page-btn" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya">
                <span aria-hidden="true">&rsaquo;</span>
            </a>
        @else
            <span class="page-btn" aria-disabled="true" aria-label="Halaman berikutnya">
                <span aria-hidden="true">&rsaquo;</span>
            </span>
        @endif
    </nav>
    <p class="pagination-info">
        Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
    </p>
@endif
