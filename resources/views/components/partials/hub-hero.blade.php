@props([
    'moduleCount' => 0,
    'departmentCount' => 0,
])

@once
    <style>
        .hub-hero {
            min-height: clamp(32rem, 100vh, 40rem);
            background:
                linear-gradient(rgba(0, 21, 46, 0.7),
                    rgba(0, 74, 173, 0.76), rgba(0, 74, 173, 0.76)),
                url('{{ asset('images/hero-lvcc-cover.jpg') }}') center / cover no-repeat;
            background-attachment: fixed;
        }

        .hub-hero-stat {
            min-height: 8.5rem;
            padding: 1.5rem 1rem;
            border: 1px solid rgba(255, 255, 255, .55);
            border-radius: 1rem;
            background: rgba(255, 255, 255, .1);
            text-align: center;
            backdrop-filter: blur(3px);
        }

        .hub-hero-stat-value {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 700;
            line-height: 1;
        }

        .hub-hero-stat-label {
            margin: .75rem 0 0;
            color: rgba(255, 255, 255, .8);
            font-size: .75rem;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        @media (max-width: 767.98px) {
            .hub-hero {
                background-attachment: scroll;
                min-height: clamp(32rem, 100vh, 40rem);
            }
        }
    </style>
@endonce

<section class="hub-hero d-flex align-items-center text-white pt-5 p-md-0">
    <div class="container py-5">
        <div class="row align-items-center g-4 pt-md-5">
            <div class="col-12 col-lg-6 px-3 px-md-0">
                <div class="d-flex flex-column">
                    <h1 class="display-6 fw-bold fst-inter">
                        La Verdad System Portals
                    </h1>
                    <p>
                        The ultimate destination for all systems in one place.
                    </p>
                    <a class="btn btn-warning fw-semibold rounded-pill d-inline-flex align-self-start align-items-center gap-2 px-4"
                        href="#system-portals">
                        <span>Explore portals</span>
                        <i class="ri-arrow-down-line" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
            <div class="col-12 col-lg-5 ms-lg-auto pt-5">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="hub-hero-stat d-flex flex-column justify-content-center">
                            <span class="hub-hero-stat-value">{{ $moduleCount }}</span>
                            <p class="hub-hero-stat-label">Modules</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="hub-hero-stat d-flex flex-column justify-content-center">
                            <span class="hub-hero-stat-value">{{ $departmentCount }}</span>
                            <p class="hub-hero-stat-label">Departments</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>