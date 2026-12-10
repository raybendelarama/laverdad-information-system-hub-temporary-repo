<x-layouts.main>
    <div class="container-fluid px-0 container-size d-flex flex-column bg-light">
        <x-partials.hub-navbar />
        <x-partials.hub-hero :module-count="$moduleCount" :department-count="$departmentCount" />
        <main class="flex-grow-1 d-flex flex-column container">
            {{-- Section Header --}}
            <div class="d-flex justify-content-between align-items-center py-4 my-4" id="system-portals">
                <div class="d-flex flex-column">
                    <h2>
                        System Portals
                    </h2>
                </div>
            </div>

            <section class="container mb-4" aria-label="Search and filter systems">
                <form action="{{ route('hub') }}#system-portals" method="GET" role="search"
                    class="d-flex flex-column flex-xl-row align-items-stretch gap-2">
                    <x-search-bar :search="$search" />
                    <x-hub-list-filters :department-options="$departmentOptions" :category="$category"
                        :status="$status" :sort="$sort" :per-page="$perPage" />
                </form>
            </section>

            @if($systems->isNotEmpty())
                <div id="system-grid" class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-3 gy-4">
                    @foreach($systems as $system)
                        <div class="col system-item">
                            <x-portal-card :title="$system->title" :department="$system->department"
                                :description="$system->description ?? ''" :href="$system->url"
                                :image="$system->image_url" :status="$system->status" />
                        </div>
                    @endforeach
                </div>
            @elseif($hasSystems)
                <div class="row flex-grow-1 justify-content-center align-items-center text-muted" style="min-height: 50vh;">
                    No systems match your search or selected category.
                </div>
            @else
                <div class="row flex-grow-1 justify-content-center align-items-center text-muted" style="min-height: 50vh;">
                    No systems available at the moment.
                </div>
            @endif

            <x-hub-pagination :systems="$systems" :search="$search" :category="$category" :status="$status"
                :sort="$sort" :per-page="$perPage" :per-page-options="$perPageOptions" />

            <div
                class="hub-results-footer d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mt-4 py-3 small">
                <span class="text-muted">
                    Showing {{ $systems->firstItem() ?? 0 }}-{{ $systems->lastItem() ?? 0 }} of {{ $systems->total() }}
                    systems
                </span>
                <a class="text-decoration-none" href="#top">Back to the top &uarr;</a>
            </div>
        </main>

        <x-back-to-top-button />
        <x-partials.hub-footer />
    </div>
</x-layouts.main>