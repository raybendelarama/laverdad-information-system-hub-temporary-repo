@props([
    'departmentOptions' => [],
    'category' => request('category', 'all'),
    'status' => request('status', 'all'),
    'sort' => request('sort', 'asc'),
    'perPage' => request('per_page', 6),
])

@once
    <style>
        .hub-list-filters {
            flex: 0 0 auto;
        }

        .hub-list-filters .form-select {
            flex: 0 0 11rem;
        }

        .hub-list-filters .form-select {
            min-height: 2.75rem;
            border-color: #cfe2ff;
            color: #17477f;
            font-size: .75rem;
        }

        .hub-list-filters .form-select:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .12);
        }

        @media (max-width: 767.98px) {
            .hub-list-filters {
                width: 100%;
            }

            .hub-list-filters .form-select {
                flex-basis: auto;
                width: 100%;
            }
        }
    </style>
@endonce

<div class="hub-list-filters d-flex flex-column flex-md-row gap-2">
    <input type="hidden" name="per_page" value="{{ $perPage }}">

    <label class="visually-hidden" for="category-filter">Filter systems by category</label>
    <select id="category-filter" class="form-select rounded-3 bg-light" name="category"
        aria-label="Filter systems by category" onchange="this.form.submit()">
        @foreach ($departmentOptions as $option)
            <option value="{{ $option['key'] }}" @selected($category === $option['key'])>
                {{ $option['label'] }}
            </option>
        @endforeach
    </select>

    <label class="visually-hidden" for="portal-status-filter">Filter systems by portal status</label>
    <select id="portal-status-filter" class="form-select rounded-3 bg-light" name="status"
        aria-label="Filter systems by portal status" onchange="this.form.submit()">
        <option value="all" @selected($status === 'all')>All Statuses</option>
        <option value="pending" @selected($status === 'pending')>Pending</option>
        <option value="published" @selected($status === 'published')>Published</option>
    </select>

    <label class="visually-hidden" for="title-sort">Sort systems by title</label>
    <select id="title-sort" class="form-select rounded-3 bg-light" name="sort" aria-label="Sort systems by title"
        onchange="this.form.submit()">
        <option value="asc" @selected($sort === 'asc')>Title: A to Z</option>
        <option value="desc" @selected($sort === 'desc')>Title: Z to A</option>
    </select>
</div>