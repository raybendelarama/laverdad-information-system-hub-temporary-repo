@props([
    'title' => 'System Title',
    'department' => '',
    'description' => 'Description',
    'image' => null,
    'href',
    'status'
])

@once
    <style>
        .portal-card {
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .portal-card:hover,
        .portal-card:focus-visible {
            transform: translateY(-4px);
        }

        .portal-card:focus-visible {
            outline: 3px solid #0d6efd;
            outline-offset: 3px;
        }

        .portal-card-content {
            background: rgba(15, 23, 42, .1);
            -webkit-backdrop-filter: blur(2px);
            backdrop-filter: blur(2px);
            opacity: 0;
            visibility: hidden;
            transition: opacity .25s ease, visibility .25s ease;
        }

        .portal-card:hover .portal-card-content,
        .portal-card:focus-visible .portal-card-content {
            opacity: 1;
            visibility: visible;
        }

        @media (prefers-reduced-motion: reduce) {

            .portal-card,
            .portal-card-content {
                transition: none;
            }

            .portal-card:hover,
            .portal-card:focus-visible {
                transform: none;
            }
        }
    </style>
@endonce

<a class="card portal-card w-100 h-100 rounded-5 overflow-hidden text-decoration-none text-dark shadow"
    href="{{ $status === 'published' && $href ? $href : '#' }}">
    <div class="ratio ratio-16x9">
        <img class="w-100 h-100 object-fit-cover"
            src="{{ $status == 'published' ? $image ?? asset('images/no-image-available-cover.png') : asset('images/coming-soon-cover.png') }}"
            alt="">
        @if($status === 'published')
            <div
                class="portal-card-content position-absolute top-0 start-0 w-100 h-100 d-flex align-items-end justify-content-center p-3 text-white">
                <span class="btn btn-sm btn-primary rounded-pill px-2 py-1">
                    <span class="fw-semibold"><i class="ri-login-box-line fs-6"></i> Go to portal</span>
                </span>
            </div>
        @endif
    </div>
    <div class="card-body px-4 text-dark">
        <div class="d-flex align-items-center justify-content-between gap-2">
            <span class="text-muted fw-semibold text-uppercase" style="font-size: .8rem">{{ $department }}</span>
            {{-- @if ($status === 'pending')
            <span class="badge rounded-pill text-bg-warning flex-shrink-0">Unpublished</span>
            @endif --}}
        </div>
        <h5 class="card-title text-left pt-2">{{ $title }}</h5>
        <p class="card-text text-left">{{ $description }}</p>
    </div>
</a>