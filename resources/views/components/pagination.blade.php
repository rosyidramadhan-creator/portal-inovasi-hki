@props(['paginator'])

@php
    $current = $paginator->currentPage();
    $last = $paginator->lastPage();
    $start = max(1, $current - 2);
    $end = min($last, $current + 2);

    if ($end - $start < 4) {
        $start = max(1, $end - 4);
        $end = min($last, $start + 4);
    }

    $pages = range($start, $end);
@endphp

<nav aria-label="Navigasi halaman katalog" class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-light-outline-variant">
    <span class="text-body-sm text-light-on-surface-variant tabular-nums">
        <span class="lg:hidden">{{ $current }} / {{ $last }}</span>
        <span class="hidden lg:inline">Halaman {{ $current }} dari {{ $last }} · {{ $paginator->total() }} inovasi</span>
    </span>

    <div class="flex flex-wrap items-center gap-2">
        @if ($paginator->onFirstPage())
            <span aria-disabled="true" class="px-3 py-2 rounded border border-light-outline-variant bg-light-surface text-label-md font-label text-light-outline cursor-not-allowed">Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="px-3 py-2 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low text-label-md font-label">Sebelumnya</a>
        @endif

        <div class="hidden lg:flex items-center gap-2">
            @foreach ($pages as $page)
                @if ($page === $current)
                    <span aria-current="page" class="w-9 h-9 inline-flex items-center justify-center rounded bg-light-primary text-light-on-primary text-label-md font-label tabular-nums">{{ $page }}</span>
                @else
                    <a href="{{ $paginator->url($page) }}" class="w-9 h-9 inline-flex items-center justify-center rounded border border-light-outline-variant bg-light-surface text-light-on-surface hover:bg-light-surface-container-low text-label-md font-label tabular-nums">{{ $page }}</a>
                @endif
            @endforeach
        </div>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="px-3 py-2 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low text-label-md font-label">Berikutnya</a>
        @else
            <span aria-disabled="true" class="px-3 py-2 rounded border border-light-outline-variant bg-light-surface text-label-md font-label text-light-outline cursor-not-allowed">Berikutnya</span>
        @endif
    </div>
</nav>
