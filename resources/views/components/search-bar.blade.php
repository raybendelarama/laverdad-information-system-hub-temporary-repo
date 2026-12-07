@props([
    'search' => '',
    'filter' => 'all',
])

@once
    <style>
        .hub-search {
            position: relative;
        }

        .hub-search-input {
            min-height: 2.75rem;
            padding-left: 2.5rem;
            border-color: #cfe2ff;
            background-color: #f8fbff;
            font-size: .875rem;
        }

        .hub-search-input:focus {
            border-color: #86b7fe;
            background-color: #fff;
            box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .12);
        }

        .hub-search-icon {
            position: absolute;
            z-index: 4;
            top: 50%;
            left: .875rem;
            color: #6c9bd2;
            transform: translateY(-50%);
            pointer-events: none;
        }
    </style>
@endonce

<div class="hub-search flex-grow-1">
    <label class="visually-hidden" for="system-search">Search systems</label>
    <i class="ri-search-line hub-search-icon" aria-hidden="true"></i>
    <form action="{{ route('hub') }}#system-portals" method="GET" role="search">
        <input id="system-search" class="form-control hub-search-input rounded-3" type="search" name="search"
            value="{{ $search }}" placeholder="Search by system title or description" autocomplete="off">
        <button type="submit" class="visually-hidden">Search systems</button>
        @if ($filter !== 'all')
            <input type="hidden" name="filter" value="{{ $filter }}">
        @endif
    </form>
</div>