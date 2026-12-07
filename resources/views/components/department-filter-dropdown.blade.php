@props([
    'filters' => [],
    'search' => '',
])

@once
    <style>
        .hub-department-filter {
            flex: 0 0 12rem;
        }

        .hub-department-filter .form-select {
            min-height: 2.75rem;
            border-color: #cfe2ff;
            /* background-color: #fff; */
            color: #17477f;
            font-size: .75rem;
        }

        .hub-department-filter .form-select:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .12);
        }

        @media (max-width: 767.98px) {
            .hub-department-filter {
                flex-basis: auto;
                width: 100%;
            }
        }
    </style>
@endonce

<form action="{{ route('hub') }}#system-portals" method="GET" class="hub-department-filter">
    @if ($search !== '')
        <input type="hidden" name="search" value="{{ $search }}">
    @endif
    <label class="visually-hidden" for="department">Filter systems by department</label>
    <select id="department-filter" class="form-select rounded-3 bg-light" name="filter"
        aria-label="Filter systems by department" onchange="this.form.submit()">
        @foreach ($filters as $tab)
            <option value="{{ $tab['key'] }}" @selected($tab['active'])>
                {{ $tab['label'] }}
            </option>
        @endforeach
    </select>

    {{-- <input list="department-list" id="deparment" name="filter" placeholder="All Departments"
        class="form-select rounded-3 bg-light" aria-label="Filter systems by department" value="{{ request('filter') }}"
        onchange="this.form.submit()">
    <datalist id="department-list">
        @foreach ($filters as $tab)
        <option value="{{ $tab['key'] }}" @selected($tab['active'])>
            <span class="text-capitalize">{{ $tab['label'] }}</span>
        </option>
        @endforeach
    </datalist> --}}
</form>