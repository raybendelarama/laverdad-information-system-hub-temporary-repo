<x-layouts.main>
    @once
        <style>
            .portal-management {
                --portal-border: #cfe2ff;
                --portal-blue: #004aad;
                font-family: Inter, sans-serif;
            }

            .portal-management .management-panel,
            .portal-management .management-modal {
                border: 1px solid var(--portal-border);
                border-radius: 1.25rem;
            }

            .portal-management .form-control,
            .portal-management .form-select {
                min-height: 2.75rem;
                border-color: var(--portal-border);
                background-color: #f8fbff;
                font-size: .875rem;
            }

            .portal-management textarea.form-control {
                min-height: 6rem;
            }

            .portal-management .form-control:focus,
            .portal-management .form-select:focus {
                border-color: #86b7fe;
                background-color: #fff;
                box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .12);
            }

            .portal-management .management-table thead th {
                background-color: #f3f8ff;
                color: #17477f;
                font-size: .75rem;
                letter-spacing: .04em;
                text-transform: uppercase;
            }

            .portal-management .management-table > :not(caption) > * > * {
                border-color: #e6eef7;
            }

            .portal-management .btn-primary {
                --bs-btn-bg: var(--portal-blue);
                --bs-btn-border-color: var(--portal-blue);
                --bs-btn-hover-bg: #003b8a;
                --bs-btn-hover-border-color: #003b8a;
            }

            .portal-management .btn-primary,
            .portal-management .btn-outline-primary,
            .portal-management .btn-outline-secondary,
            .portal-management .btn-outline-danger,
            .portal-management .btn-danger {
                border-radius: 999px;
            }
        </style>
    @endonce

    <div class="portal-management container-fluid min-vh-100 bg-light py-4 py-lg-5">
        <main class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <a class="small text-decoration-none" href="{{ route('hub') }}">&larr; Back to system portals</a>
                    <h1 class="h2 mt-2 mb-1">System Portal Management</h1>
                    <p class="text-muted mb-0">Create, update, and manage system portal listings.</p>
                </div>
                <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#createPortalModal">
                    <i class="ri-add-line me-1" aria-hidden="true"></i> Add system portal
                </button>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="status">
                    {{ session('success') }}
                    <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <p class="fw-semibold mb-1">Please correct the following errors:</p>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="card management-panel shadow-sm">
                <div class="card-body">
                    <form action="{{ route('portals-management.index') }}" method="GET" role="search"
                        class="row g-2 align-items-end mb-4">
                        <div class="col-12 col-lg">
                            <label class="form-label" for="portal-search">Search portals</label>
                            <input class="form-control" id="portal-search" name="search" type="search"
                                value="{{ $search }}" placeholder="Search title, department, or URL">
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label" for="portal-category">Category</label>
                            <select class="form-select" id="portal-category" name="category">
                                <option value="all" @selected($category === 'all')>All categories</option>
                                @foreach ($departments as $department)
                                    <option value="{{ $department }}" @selected($category === $department)>
                                        {{ $department }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-2">
                            <label class="form-label" for="portal-status">Status</label>
                            <select class="form-select" id="portal-status" name="status">
                                <option value="all" @selected($status === 'all')>All statuses</option>
                                <option value="pending" @selected($status === 'pending')>Pending</option>
                                <option value="published" @selected($status === 'published')>Published</option>
                            </select>
                        </div>
                        <div class="col-12 col-lg-auto d-flex gap-2">
                            <button class="btn btn-outline-primary" type="submit">Apply filters</button>
                            <a class="btn btn-outline-secondary" href="{{ route('portals-management.index') }}">Clear</a>
                        </div>
                        <input type="hidden" name="sort" value="{{ $sort }}">
                        <input type="hidden" name="direction" value="{{ $direction }}">
                    </form>

                    @php
                        $sortUrl = function (string $column) use ($sort, $direction) {
                            $nextDirection = $sort === $column && $direction === 'asc' ? 'desc' : 'asc';

                            return route('portals-management.index', array_merge(request()->except('page'), [
                                'sort' => $column,
                                'direction' => $nextDirection,
                            ]));
                        };
                    @endphp

                    <div class="table-responsive">
                        <table class="table table-hover management-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">
                                        <a class="text-decoration-none text-dark" href="{{ $sortUrl('title') }}">
                                            Portal title
                                            @if ($sort === 'title')
                                                <span aria-hidden="true">{{ $direction === 'asc' ? '↑' : '↓' }}</span>
                                            @endif
                                        </a>
                                    </th>
                                    <th scope="col">
                                        <a class="text-decoration-none text-dark" href="{{ $sortUrl('department') }}">
                                            Department
                                            @if ($sort === 'department')
                                                <span aria-hidden="true">{{ $direction === 'asc' ? '↑' : '↓' }}</span>
                                            @endif
                                        </a>
                                    </th>
                                    <th scope="col">Description</th>
                                    <th scope="col">URL</th>
                                    <th scope="col">
                                        <a class="text-decoration-none text-dark" href="{{ $sortUrl('status') }}">
                                            Status
                                            @if ($sort === 'status')
                                                <span aria-hidden="true">{{ $direction === 'asc' ? '↑' : '↓' }}</span>
                                            @endif
                                        </a>
                                    </th>
                                    <th scope="col">Hub card</th>
                                    <th scope="col" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($portals as $portal)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                @if ($portal->image_url)
                                                    <img src="{{ $portal->image_url }}" alt=""
                                                        class="rounded object-fit-cover" width="56" height="40">
                                                @else
                                                    <span class="rounded bg-body-secondary d-inline-flex align-items-center justify-content-center"
                                                        style="width: 56px; height: 40px" aria-hidden="true">
                                                        <i class="ri-image-line text-muted"></i>
                                                    </span>
                                                @endif
                                                <span class="fw-semibold">{{ $portal->title }}</span>
                                            </div>
                                        </td>
                                        <td>{{ $portal->department }}</td>
                                        <td>
                                            <span class="text-muted d-inline-block text-truncate" style="max-width: 18rem">
                                                {{ $portal->description ?: '—' }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($portal->url)
                                                <a href="{{ $portal->url }}" target="_blank" rel="noopener noreferrer"
                                                    class="text-truncate d-inline-block" style="max-width: 16rem">
                                                    {{ $portal->url }}
                                                </a>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill {{ $portal->status === 'published' ? 'text-bg-success' : 'text-bg-warning' }}">
                                                {{ ucfirst($portal->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill {{ $portal->show_on_hub ? 'text-bg-primary' : 'text-bg-secondary' }}">
                                                {{ $portal->show_on_hub ? 'Visible' : 'Hidden' }}
                                            </span>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <button class="btn btn-sm btn-outline-primary" type="button"
                                                data-bs-toggle="modal" data-bs-target="#editPortalModal-{{ $portal->id }}">
                                                Edit
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" type="button"
                                                data-bs-toggle="modal" data-bs-target="#deletePortalModal"
                                                data-delete-url="{{ route('portals-management.destroy', $portal) }}"
                                                data-portal-title="{{ $portal->title }}">
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-5 text-center text-muted">
                                            No system portals match these filters.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mt-3">
                        <span class="small text-muted">
                            Showing {{ $portals->firstItem() ?? 0 }}–{{ $portals->lastItem() ?? 0 }} of
                            {{ $portals->total() }} portals
                        </span>
                        {{ $portals->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </section>
        </main>
    </div>

    <div class="modal fade" id="createPortalModal" tabindex="-1" aria-labelledby="createPortalModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content management-modal" action="{{ route('portals-management.store') }}"
                method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="createPortalModalLabel">Add system portal</h2>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="create-title">Title</label>
                        <input class="form-control" id="create-title" name="title" value="{{ old('title') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="create-description">Description
                            <span class="text-muted">(optional)</span></label>
                        <textarea class="form-control" id="create-description" name="description" rows="3"
                            maxlength="255">{{ old('description') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="create-department">Department</label>
                        <input class="form-control" id="create-department" name="department"
                            value="{{ old('department') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="create-url">URL <span class="text-muted">(optional)</span></label>
                        <input class="form-control" id="create-url" name="url" type="url" value="{{ old('url') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="create-image">Image <span class="text-muted">(optional)</span></label>
                        <input class="form-control" id="create-image" name="image" type="file" accept="image/*">
                    </div>
                    <div>
                        <label class="form-label" for="create-status">Status</label>
                        <select class="form-select" id="create-status" name="status" required>
                            <option value="pending" @selected(old('status', 'pending') === 'pending')>Pending</option>
                            <option value="published" @selected(old('status') === 'published')>Published</option>
                        </select>
                    </div>
                    <div class="form-check form-switch mt-3">
                        <input type="hidden" name="show_on_hub" value="0">
                        <input class="form-check-input" id="create-show-on-hub" name="show_on_hub" type="checkbox"
                            value="1" @checked((bool) old('show_on_hub', true))>
                        <label class="form-check-label" for="create-show-on-hub">Show portal card on the public hub</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary" type="submit">Create portal</button>
                </div>
            </form>
        </div>
    </div>

    @foreach ($portals as $portal)
        <div class="modal fade" id="editPortalModal-{{ $portal->id }}" tabindex="-1"
            aria-labelledby="editPortalModalLabel-{{ $portal->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form class="modal-content management-modal" action="{{ route('portals-management.update', $portal) }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="portal_id" value="{{ $portal->id }}">
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="editPortalModalLabel-{{ $portal->id }}">Edit system portal</h2>
                        <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label" for="edit-title-{{ $portal->id }}">Title</label>
                            <input class="form-control" id="edit-title-{{ $portal->id }}" name="title"
                                value="{{ old('portal_id') == $portal->id ? old('title') : $portal->title }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="edit-description-{{ $portal->id }}">Description
                                <span class="text-muted">(optional)</span></label>
                            <textarea class="form-control" id="edit-description-{{ $portal->id }}" name="description"
                                rows="3" maxlength="255">{{ old('portal_id') == $portal->id ? old('description') : $portal->description }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="edit-department-{{ $portal->id }}">Department</label>
                            <input class="form-control" id="edit-department-{{ $portal->id }}" name="department"
                                value="{{ old('portal_id') == $portal->id ? old('department') : $portal->department }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="edit-url-{{ $portal->id }}">URL <span
                                    class="text-muted">(optional)</span></label>
                            <input class="form-control" id="edit-url-{{ $portal->id }}" name="url" type="url"
                                value="{{ old('portal_id') == $portal->id ? old('url') : $portal->url }}">
                        </div>
                        @if ($portal->image_url)
                            <div class="mb-3">
                                <img src="{{ $portal->image_url }}" alt="" class="rounded object-fit-cover"
                                    style="max-height: 8rem">
                                <div class="form-text">Choose a new image to replace the current one.</div>
                            </div>
                        @endif
                        <div class="mb-3">
                            <label class="form-label" for="edit-image-{{ $portal->id }}">Image
                                <span class="text-muted">(optional)</span></label>
                            <input class="form-control" id="edit-image-{{ $portal->id }}" name="image" type="file"
                                accept="image/*">
                        </div>
                        @if ($portal->image_url)
                            <div class="form-check mb-3">
                                <input type="hidden" name="remove_image" value="0">
                                <input class="form-check-input" id="edit-remove-image-{{ $portal->id }}"
                                    name="remove_image" type="checkbox" value="1"
                                    @checked(old('portal_id') == $portal->id && (bool) old('remove_image'))>
                                <label class="form-check-label" for="edit-remove-image-{{ $portal->id }}">
                                    Remove current image
                                </label>
                            </div>
                        @endif
                        <div>
                            <label class="form-label" for="edit-status-{{ $portal->id }}">Status</label>
                            <select class="form-select" id="edit-status-{{ $portal->id }}" name="status" required>
                                <option value="pending" @selected(old('portal_id') == $portal->id
                                    ? old('status') === 'pending'
                                    : $portal->status === 'pending')>Pending</option>
                                <option value="published" @selected(old('portal_id') == $portal->id
                                    ? old('status') === 'published'
                                    : $portal->status === 'published')>Published</option>
                            </select>
                        </div>
                        <div class="form-check form-switch mt-3">
                            <input type="hidden" name="show_on_hub" value="0">
                            <input class="form-check-input" id="edit-show-on-hub-{{ $portal->id }}"
                                name="show_on_hub" type="checkbox" value="1"
                                @checked(old('portal_id') == $portal->id
                                    ? (bool) old('show_on_hub')
                                    : $portal->show_on_hub)>
                            <label class="form-check-label" for="edit-show-on-hub-{{ $portal->id }}">
                                Show portal card on the public hub
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-primary" type="submit">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    <div class="modal fade" id="deletePortalModal" tabindex="-1" aria-labelledby="deletePortalModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" id="deletePortalForm" action="#" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="deletePortalModalLabel">Delete system portal?</h2>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    This will permanently delete <span class="fw-semibold" id="deletePortalTitle"></span>.
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-danger" type="submit">Delete portal</button>
                </div>
            </form>
        </div>
    </div>

    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const portalId = @json(old('portal_id'));
                const modalId = portalId ? `editPortalModal-${portalId}` : 'createPortalModal';
                const modal = document.getElementById(modalId);

                if (modal) {
                    bootstrap.Modal.getOrCreateInstance(modal).show();
                }
            });
        </script>
    @endif
    <script>
        document.getElementById('deletePortalModal').addEventListener('show.bs.modal', (event) => {
            const button = event.relatedTarget;
            document.getElementById('deletePortalForm').action = button.dataset.deleteUrl;
            document.getElementById('deletePortalTitle').textContent = button.dataset.portalTitle;
        });
    </script>
</x-layouts.main>
