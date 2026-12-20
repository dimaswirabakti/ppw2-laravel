@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        // Show a window of pages around the current one, plus the first and last page.
        $pages = collect([1, $last])
            ->merge(range(max(1, $current - 1), min($last, $current + 1)))
            ->unique()
            ->sort()
            ->values();
        $link = 'flex size-11 items-center justify-center rounded-md border text-sm font-medium';
    @endphp

    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-muted">
            Menampilkan {{ $paginator->firstItem() }} sampai {{ $paginator->lastItem() }} dari {{ $paginator->total() }}
        </p>

        <ul class="flex items-center gap-1">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="{{ $link }} border-line bg-canvas text-line-strong" aria-disabled="true" aria-label="@lang('pagination.previous')">
                        <x-ui.icon name="chevron-left" class="size-4" />
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $link }} border-line-strong bg-surface text-ink hover:bg-canvas" aria-label="@lang('pagination.previous')">
                        <x-ui.icon name="chevron-left" class="size-4" />
                    </a>
                @endif
            </li>

            @foreach ($pages as $page)
                @if (! $loop->first && $page - $pages[$loop->index - 1] > 1)
                    <li><span class="flex size-11 items-center justify-center text-sm text-subtle" aria-hidden="true">...</span></li>
                @endif
                <li>
                    @if ($page === $current)
                        <span class="{{ $link }} border-accent bg-accent text-white" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $paginator->url($page) }}" class="{{ $link }} border-line-strong bg-surface text-ink hover:bg-canvas" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                    @endif
                </li>
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $link }} border-line-strong bg-surface text-ink hover:bg-canvas" aria-label="@lang('pagination.next')">
                        <x-ui.icon name="chevron-right" class="size-4" />
                    </a>
                @else
                    <span class="{{ $link }} border-line bg-canvas text-line-strong" aria-disabled="true" aria-label="@lang('pagination.next')">
                        <x-ui.icon name="chevron-right" class="size-4" />
                    </span>
                @endif
            </li>
        </ul>
    </nav>
@endif
