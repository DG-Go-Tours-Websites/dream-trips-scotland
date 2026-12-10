{{-- Page buttons for admin lists. Lives here so the admin stylesheet includes its classes. --}}
@if ($paginator->hasPages())
    <nav class="flex flex-wrap items-center justify-between gap-3" aria-label="Pages">
        <p class="text-sm text-slate-600">Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}</p>
        <ul class="flex flex-wrap items-center gap-1">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="btn btn-small opacity-40" aria-disabled="true">Previous</span>
                @else
                    <a class="btn btn-small" href="{{ $paginator->previousPageUrl() }}" rel="prev">Previous</a>
                @endif
            </li>
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="px-2 text-slate-500">…</span></li>
                @else
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page === $paginator->currentPage())
                                <span class="btn btn-small btn-primary" aria-current="page">{{ $page }}</span>
                            @else
                                <a class="btn btn-small" href="{{ $url }}" aria-label="Page {{ $page }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach
            <li>
                @if ($paginator->hasMorePages())
                    <a class="btn btn-small" href="{{ $paginator->nextPageUrl() }}" rel="next">Next</a>
                @else
                    <span class="btn btn-small opacity-40" aria-disabled="true">Next</span>
                @endif
            </li>
        </ul>
    </nav>
@endif
