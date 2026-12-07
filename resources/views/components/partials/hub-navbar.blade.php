@once
    <style>
        .hub-navbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            height: 6.5rem;
            margin-bottom: -6.5rem;
            background-color: transparent;
            transition: background-color .25s ease, box-shadow .25s ease;
        }

        .hub-navbar.is-scrolled {
            background-color: #004AAD;
            box-shadow: 0 .25rem .75rem rgba(0, 0, 0, .15);
        }

        @media (prefers-reduced-motion: reduce) {
            .hub-navbar {
                transition: none;
            }
        }
    </style>

@endonce

<nav class="hub-navbar d-flex justify-content-between align-items-center px-3 px-lg-4">
    <x-hub-brand />
    <div class="d-flex justify-content-end align-items-center mb-3 mb-md-0">
        <x-hub-home-link />
    </div>
</nav>

@once
    <script>
        (() => {
            const navbar = document.querySelector('.hub-navbar');
            const updateNavbar = () => {
                navbar.classList.toggle('is-scrolled', window.scrollY > 8);
            };

            window.addEventListener('scroll', updateNavbar, { passive: true });
            updateNavbar();
        })();
    </script>
@endonce