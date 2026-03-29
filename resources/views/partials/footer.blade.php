<footer class="mt-5 position-relative bg-white pt-5 pb-4 border-top shadow-sm" style="z-index: 10;">
    <!-- Top Gradient Accent -->
    <div class="position-absolute top-0 start-0 w-100"
        style="height: 4px; background: linear-gradient(90deg, #0d6efd, #0dcaf0);"></div>

    <div class="container pt-lg-3">
        <div class="row layout-gap justify-content-between gy-5">

            <!-- Brand Section (Kiri) -->
            <div class="col-lg-5 col-md-12 text-center text-lg-start">
                <div class="d-flex align-items-center justify-content-center justify-content-lg-start gap-3 mb-4">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center"
                        style="width: 48px; height: 48px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                            class="bi bi-box-seam" viewBox="0 0 16 16">
                            <path
                                d="M8.186 1.113a.5.5 0 0 0-.372 0L1.846 3.5l2.404.961L10.404 2zm3.564 1.426L5.596 5 8 5.961 14.154 3.5zm3.25 1.7-6.5 2.6v7.922l6.5-2.6V4.24zM7.5 14.762V6.838L1 4.239v7.923zM2.623 3.836l2.404-.961L11.846 5.5l-2.404.961L2.623 3.836z" />
                        </svg>
                    </div>
                    <span class="fs-4 fw-bold text-dark tracking-tight">{{ $appName ?? 'Inventaris Alat' }}</span>
                </div>
                <p class="text-secondary mb-0 pe-lg-4" style="line-height: 1.7; font-size: 0.95rem;">
                    Sistem informasi data terpadu untuk memantau pencatatan ketersediaan stok perangkat instansi dan
                    laboratorium dengan antarmuka visual modern dan terpercaya.
                </p>
            </div>

            <!-- Quick Links (Tengah) -->
            <div class="col-lg-2 col-md-5 col-6">
                <h6 class="text-dark fw-bold mb-4 text-uppercase" style="letter-spacing: 0.05em; font-size: 0.85rem;">
                    Tautan Cepat</h6>
                <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                    <li><a href="/"
                            class="text-decoration-none text-secondary hover-primary transition-all d-inline-flex align-items-center"><span
                                class="me-2 text-primary opacity-50 fw-bold">&bull;</span> Beranda</a></li>
                    <li><a href="#tentang"
                            class="text-decoration-none text-secondary hover-primary transition-all d-inline-flex align-items-center"><span
                                class="me-2 text-primary opacity-50 fw-bold">&bull;</span> Tentang</a></li>
                    <li><a href="#daftar-alat"
                            class="text-decoration-none text-secondary hover-primary transition-all d-inline-flex align-items-center"><span
                                class="me-2 text-primary opacity-50 fw-bold">&bull;</span> Katalog Alat</a></li>
                </ul>
            </div>

            <!-- Contact Info (Kanan) -->
            <div class="col-lg-3 col-md-7 col-6">
                <h6 class="text-dark fw-bold mb-4 text-uppercase" style="letter-spacing: 0.05em; font-size: 0.85rem;">
                    Pusat Bantuan</h6>
                <ul class="list-unstyled d-flex flex-column gap-3 mb-0 text-secondary" style="font-size: 0.95rem;">
                    <li class="d-flex align-items-start gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor"
                            class="bi bi-geo-alt text-primary mt-1 flex-shrink-0" viewBox="0 0 16 16">
                            <path
                                d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A31.493 31.493 0 0 1 8 14.58a31.481 31.481 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94zM8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10z" />
                            <path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" />
                        </svg>
                        <span>Jl.Raya Katapang-Andir<br>Kabupaten Bandung</span>
                    </li>
                    <li class="d-flex align-items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor"
                            class="bi bi-envelope text-primary flex-shrink-0" viewBox="0 0 16 16">
                            <path
                                d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741ZM1 11.105l4.708-2.897L1 5.383v5.722Z" />
                        </svg>
                        <span>admin@inventory.lab</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Subtle Divider memanjang -->
        <div class="my-5"
            style="height: 1px; background: linear-gradient(90deg, rgba(0,0,0,0.01), rgba(0,0,0,0.08), rgba(0,0,0,0.01));">
        </div>

        <!-- Bottom Copyright Section -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <p class="mb-0 text-secondary small">
                &copy; {{ date('Y') }} <span class="fw-bold text-dark">{{ $appName ?? 'Inventaris Alat Lab' }}</span>.
                Hak Cipta Dilindungi.
            </p>
            <div
                class="text-secondary small d-flex align-items-center bg-light px-3 py-2 rounded-pill shadow-sm border border-light">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor"
                    class="bi bi-code-slash me-2 text-primary" viewBox="0 0 16 16">
                    <path
                        d="M10.478 1.647a.5.5 0 1 0-.956-.294l-4 13a.5.5 0 0 0 .956.294l4-13zM4.854 4.146a.5.5 0 0 1 0 .708L1.707 8l3.147 3.146a.5.5 0 0 1-.708.708l-3.5-3.5a.5.5 0 0 1 0-.708l3.5-3.5a.5.5 0 0 1 .708 0zm6.292 0a.5.5 0 0 0 0 .708L14.293 8l-3.147 3.146a.5.5 0 0 0 .708.708l3.5-3.5a.5.5 0 0 0 0-.708l-3.5-3.5a.5.5 0 0 0-.708 0z" />
                </svg>
                <span class="fw-medium">Tugas Web 2 &bull; Laravel & Bootstrap</span>
            </div>
        </div>
    </div>
</footer>

<style>
    .transition-all {
        transition: all 0.3s ease;
    }

    /* Micro-animation: Geser sedikit ke kanan saat kursor diarahkan */
    .hover-primary:hover {
        color: #0d6efd !important;
        transform: translateX(5px);
    }
</style>