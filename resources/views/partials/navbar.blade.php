<nav class="navbar navbar-expand-lg navbar-light glass-navbar sticky-top">
    <div class="container py-2">
        <!-- Variable $appName to show dynamic configuration from Controller/Routes -->
        <a class="navbar-brand d-flex align-items-center gap-3 fw-bold text-primary" href="/">
            <div class="bg-primary text-white rounded-3 d-flex align-items-center justify-content-center shadow-sm"
                style="width: 40px; height: 40px;">
                <!-- Modern Box/Inventory Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor"
                    class="bi bi-box-seam" viewBox="0 0 16 16">
                    <path
                        d="M8.186 1.113a.5.5 0 0 0-.372 0L1.846 3.5l2.404.961L10.404 2zm3.564 1.426L5.596 5 8 5.961 14.154 3.5zm3.25 1.7-6.5 2.6v7.922l6.5-2.6V4.24zM7.5 14.762V6.838L1 4.239v7.923zM2.623 3.836l2.404-.961L11.846 5.5l-2.404.961L2.623 3.836z" />
                </svg>
            </div>
            <span class="fs-4 tracking-tight text-dark">{{ $appName ?? 'Inventaris Alat' }}</span>
        </a>

        <button class="navbar-toggler border-0 shadow-none px-0" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto gap-1 gap-lg-3 align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link fw-medium text-dark px-2 mx-1 position-relative custom-nav-link active"
                        aria-current="page" href="/">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium text-secondary px-2 mx-1 position-relative custom-nav-link"
                        href="#tentang">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium text-secondary px-2 mx-1 position-relative custom-nav-link"
                        href="#daftar-alat">Katalog Alat</a>
                </li>
                <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                    <a class="btn btn-primary rounded-pill px-4 shadow-sm" href="#daftar-alat">Lihat Daftar</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
    /* Glassmorphism Navbar Styles */
    .glass-navbar {
        background: rgba(255, 255, 255, 0.85) !important;
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .tracking-tight {
        letter-spacing: -0.02em;
    }

    /* Animated Underline Effect for Nav Links */
    .custom-nav-link {
        transition: color 0.3s ease;
    }

    .custom-nav-link::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2.5px;
        bottom: 0;
        left: 50%;
        background-color: #0d6efd;
        /* Primary blue color */
        transition: all 0.3s ease-in-out;
        transform: translateX(-50%);
        border-radius: 2px;
    }

    .custom-nav-link:hover {
        color: #0d6efd !important;
    }

    /* Animate line width on hover or active state */
    .custom-nav-link:hover::after,
    .custom-nav-link.active::after {
        width: 80%;
        /* Expand line */
    }

    .custom-nav-link.active {
        color: #0d6efd !important;
        font-weight: 600 !important;
    }
</style>

<!-- Scroll Spy Logic for Active Underline -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const sections = document.querySelectorAll('div[id="heroCarousel"], section[id]');
        const navLinks = document.querySelectorAll('.custom-nav-link');

        // Function to update active link based on scroll
        function updateActiveLink() {
            let currentSectionId = '';
            const scrollPosition = window.scrollY + 200; // offset

            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.offsetHeight;

                if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                    currentSectionId = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                const href = link.getAttribute('href');

                // Highlight 'Beranda' manually if we are on top
                if (currentSectionId === 'heroCarousel' && href === '/') {
                    link.classList.add('active');
                } else if (href === '#' + currentSectionId) {
                    link.classList.add('active');
                }
            });

            // Fallback for extreme top page
            if (window.scrollY < 50) {
                navLinks.forEach(link => link.classList.remove('active'));
                document.querySelector('.custom-nav-link[href="/"]').classList.add('active');
            }
        }

        // Listen to scroll and run once on load
        window.addEventListener('scroll', updateActiveLink);
        updateActiveLink(); // initialize
    });
</script>