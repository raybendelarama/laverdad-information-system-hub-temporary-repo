@props([
    'systems',
    'search' => request('search', ''),
    'category' => request('category', 'all'),
    'status' => request('status', 'all'),
    'sort' => request('sort', 'asc'),
    'perPage' => request('per_page', 6),
    'perPageOptions' => [],
])

@once
    <style>
        .hub-pagination {
            border: 1px solid #cfe2ff;
            border-radius: 1rem;
        }

        .hub-pagination .pagination {
            gap: .25rem;
        }

        .hub-pagination .pagination .page-item + .page-item .page-link {
            margin-left: 0;
        }

        .hub-pagination .pagination .page-link {
            display: flex;
            min-width: 2.375rem;
            min-height: 2.375rem;
            align-items: center;
            justify-content: center;
            padding: .375rem .75rem;
            border: 1px solid #cfe2ff;
            border-radius: .3rem;
            background-color: #fff;
            color: #17477f;
            font-size: 1rem;
            line-height: 1.5;
            white-space: nowrap;
        }

        .hub-pagination .pagination .page-item.active .page-link {
            border-color: #0050b8;
            background-color: #0050b8;
            color: #fff;
        }

        .hub-pagination .pagination .page-item.disabled .page-link {
            border-color: #e6eef7;
            color: #adb5bd;
        }

        .hub-pagination .pagination .page-link:hover {
            background-color: #f3f8ff;
            color: #17477f;
        }

        .hub-pagination .pagination .page-item.active .page-link:hover {
            background-color: #0050b8;
            color: #fff;
        }

        .hub-pagination .pagination .page-item.disabled .page-link:hover {
            background-color: #fff;
            color: #adb5bd;
        }
    </style>
@endonce

@php
    $startPage = max(1, min($systems->currentPage() - 2, $systems->lastPage() - 4));
    $endPage = min($systems->lastPage(), $startPage + 4);
@endphp

<section class="hub-pagination mt-4 p-3" aria-label="System pagination">
    <div class="d-flex flex-column flex-lg-row align-items-center justify-content-between gap-3">
        <form action="{{ route('hub') }}#system-portals" method="GET" class="d-flex align-items-center gap-3">
            @if ($search !== '')
                <input type="hidden" name="search" value="{{ $search }}">
            @endif
            @if ($category !== 'all')
                <input type="hidden" name="category" value="{{ $category }}">
            @endif
            @if ($status !== 'all')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <input type="hidden" name="sort" value="{{ $sort }}">
            <label for="systems-per-page" class="small text-nowrap">Items per page</label>
            <select id="systems-per-page" class="form-select form-select-sm w-auto" name="per_page"
                onchange="this.form.submit()" aria-label="Systems per page">
                @foreach ($perPageOptions as $option)
                    <option value="{{ $option }}" @selected($perPage === $option)>{{ $option }}</option>
                @endforeach
            </select>
        </form>

        <nav aria-label="System pages">
            <ul class="pagination flex-wrap justify-content-center mb-0">
                <li class="page-item {{ $systems->onFirstPage() ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $systems->previousPageUrl() ?? '#' }}" aria-label="Previous page"
                        @if ($systems->onFirstPage()) aria-disabled="true" tabindex="-1" @endif>
                        Previous
                    </a>
                </li>
                @foreach ($systems->getUrlRange($startPage, $endPage) as $pageNumber => $url)
                    <li class="page-item {{ $pageNumber === $systems->currentPage() ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}"
                            @if ($pageNumber === $systems->currentPage()) aria-current="page" @endif>
                            {{ $pageNumber }}
                        </a>
                    </li>
                @endforeach
                <li class="page-item {{ $systems->hasMorePages() ? '' : 'disabled' }}">
                    <a class="page-link" href="{{ $systems->nextPageUrl() ?? '#' }}" aria-label="Next page"
                        @unless ($systems->hasMorePages()) aria-disabled="true" tabindex="-1" @endunless>
                        Next
                    </a>
                </li>
            </ul>
        </nav>

        <span class="small text-muted text-nowrap">
            Page {{ $systems->currentPage() }} of {{ $systems->lastPage() }}
        </span>
    </div>
</section>
