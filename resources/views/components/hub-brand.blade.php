@once
    <style>
        .hub-brand-logo {
            width: 7.5rem;
            transition: width .25s ease, transform .50s ease;
            transform: translateY(.8rem);
        }

        .hub-brand-logo-mobile {
            width: 18rem;
            transition: width .50s ease;
        }

        .hub-navbar.is-scrolled .hub-brand-logo {
            width: 5rem;
            transform: translateY(0);
        }

        .hub-navbar.is-scrolled .hub-brand-logo-mobile {
            width: 16rem;
        }

        @media (prefers-reduced-motion: reduce) {
            .hub-brand-logo {
                transition: none;
            }

            .hub-brand-logo-mobile {
                transition: none;
            }
        }
    </style>
@endonce

<div class="d-flex align-items-center">
    <img src="{{ asset('images/logo.png') }}" alt="La Verdad Logo" width="120"
        class="hub-brand-logo img-fluid d-none d-md-block">
    <img src="{{ asset('images/lvcc-new-logo-mobile.png') }}" alt="La Verdad Logo and Title"
        class="hub-brand-logo-mobile img-fluid d-md-none">
    <div class="text-start ps-1">
        <img src="{{ asset('images/tolkien-lvcc-title.png') }}" alt="La Verdad Christian College" width="320"
            class="img-fluid mb-1 d-none d-md-block">
        <p class="mb-0 text-light fst-italic fw-bold fst-inter d-none d-md-block"
            style="font-size: .8rem;margin-top: -10px;">
            "STUDY NOW, PAY <span class="text-warning">NEVER</span>"
        </p>
    </div>
</div>