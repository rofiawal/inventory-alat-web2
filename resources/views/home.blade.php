@extends('layouts.main')

@section('title', 'Beranda - ' . $appName)

@section('content')

    <!-- Banner / Carousel Section (Bonus Criterion) -->
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active" style="height: 450px; background: linear-gradient(rgba(0,40,90,0.7), rgba(0,40,90,0.7)), url('{{ asset('img/hero-1.png') }}') center/cover;">
                <div class="carousel-caption d-flex flex-column justify-content-center h-100 pb-5">
                    <h1 class="display-5 fw-bold text-white">Selamat Datang di {{ $appName }}</h1>
                    <p class="lead text-light mb-4">Platform manajemen alat laboratorium dan teknis terbaik Anda.</p>
                    <div>
                        <a href="#daftar-alat" class="btn btn-primary btn-lg rounded-pill px-4 shadow">Lihat Katalog Alat</a>
                    </div>
                </div>
            </div>
            <!-- Slide 2 -->
            <div class="carousel-item" style="height: 450px; background: linear-gradient(rgba(0,40,90,0.7), rgba(0,40,90,0.7)), url('{{ asset('img/hero-2.png') }}') center/cover;">
                <div class="carousel-caption d-flex flex-column justify-content-center h-100 pb-5">
                    <h1 class="display-5 fw-bold text-white">Pemantauan Stok Waktu Nyata</h1>
                    <p class="lead text-light mb-4">Pantau ketersediaan perangkat dengan akurasi dan efisiensi tinggi.</p>
                    <div>
                        <a href="#tentang" class="btn btn-outline-light btn-lg rounded-pill px-4">Pelajari Lebih Lanjut</a>
                    </div>
                </div>
            </div>
            <!-- Slide 3 -->
            <div class="carousel-item" style="height: 450px; background: linear-gradient(rgba(0,40,90,0.7), rgba(0,40,90,0.7)), url('{{ asset('img/hero-3.png') }}') center/cover;">
                <div class="carousel-caption d-flex flex-column justify-content-center h-100 pb-5">
                    <h1 class="display-5 fw-bold text-white">Teknologi Modern</h1>
                    <p class="lead text-light mb-4">Dibangun menggunakan Laravel Blade dan didesain responsif dengan Bootstrap.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- Tentang Sistem Section -->
    <section id="tentang" class="py-5 bg-white position-relative">
        <div class="container my-5 py-lg-4">
            <div class="row align-items-center gx-5">
                <div class="col-lg-6 mb-5 mb-lg-0 order-2 order-lg-1" data-aos="fade-right">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold text-uppercase tracking-wide mb-3">Ikhtisar Platform</span>
                    <h2 class="fw-bold display-5 text-dark mb-4">Mengenal Lebih Dekat <span class="text-primary">{{ $appName }}</span></h2>
                    <p class="text-secondary fs-5" style="line-height: 1.7;">
                        Sistem informasi data terpadu yang didesain secara khusus untuk memudahkan pemantauan, pencatatan masuk-keluar alat, dan manajemen ketersediaan di instansi atau laboratorium berkinerja tinggi.
                    </p>
                    
                    <div class="row mt-5">
                        <div class="col-md-6 mb-4">
                            <div class="d-flex align-items-start">
                                <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-circle me-3 mt-1 shadow-sm flex-shrink-0">
                                    <!-- Secure Icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-shield-check" viewBox="0 0 16 16">
                                      <path d="M5.338 1.59a61.44 61.44 0 0 0-2.837.856.481.481 0 0 0-.328.39c-.554 4.157.726 7.19 2.253 9.188a10.725 10.725 0 0 0 2.287 2.233c.346.244.652.42.893.533.12.057.218.095.293.118a.55.55 0 0 0 .101.025.615.615 0 0 0 .1-.025c.076-.023.174-.061.294-.118.24-.113.547-.29.893-.533a10.726 10.726 0 0 0 2.287-2.233c1.527-1.997 2.807-5.031 2.253-9.188a.48.48 0 0 0-.328-.39c-.651-.213-1.75-.56-2.837-.855C9.552 1.29 8.531 1.067 8 1.067c-.53 0-1.552.223-2.662.524zM5.072.56C6.157.265 7.31 0 8 0s1.843.265 2.928.56c1.11.3 2.229.655 2.887.87a1.54 1.54 0 0 1 1.044 1.262c.596 4.477-.787 7.795-2.465 9.99a11.775 11.775 0 0 1-2.517 2.453 7.159 7.159 0 0 1-1.048.625c-.28.132-.581.24-.829.24s-.548-.108-.829-.24a7.158 7.158 0 0 1-1.048-.625 11.777 11.777 0 0 1-2.517-2.453C1.928 10.463.545 7.15 1.141 2.692A1.54 1.54 0 0 1 2.185 1.43 62.456 62.456 0 0 1 5.072.56z"/>
                                      <path d="M10.854 5.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 7.793l2.646-2.647a.5.5 0 0 1 .708 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-2 text-dark">Data Akurat & Teruji</h5>
                                    <p class="text-secondary small mb-0">Seluruh histori catatan tersimpan dengan reliabel serta mengurangi kelalaian administrasi stok.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="d-flex align-items-start">
                                <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-circle me-3 mt-1 shadow-sm flex-shrink-0">
                                    <!-- Sync/Time Icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-clock-history" viewBox="0 0 16 16">
                                      <path d="M8.515 1.019A7 7 0 0 0 8 1V0a8 8 0 0 1 .589.022l-.074.997zm2.004.45a7.003 7.003 0 0 0-.985-.299l.219-.976c.383.086.76.2 1.126.342l-.36.933zm1.37.71a7.01 7.01 0 0 0-.439-.27l.493-.87a8.025 8.025 0 0 1 .979.654l-.615.789a6.996 6.996 0 0 0-.418-.302zm1.834 1.79a6.99 6.99 0 0 0-.653-.796l.724-.69c.27.285.52.59.747.91l-.818.576zm.744 1.352a7.08 7.08 0 0 0-.214-.468l.893-.45a7.976 7.976 0 0 1 .45 1.088l-.95.313a7.023 7.023 0 0 0-.179-.483zm.53 2.507a6.991 6.991 0 0 0-.1-1.025l.985-.17c.067.386.106.778.116 1.17l-1 .025zm-.131 1.538c.033-.17.06-.339.081-.51l.993.123a7.957 7.957 0 0 1-.23 1.155l-.964-.267c.046-.165.086-.332.12-.501zm-.952 2.379c.184-.29.346-.594.486-.908l.914.405c-.16.36-.345.706-.555 1.038l-.845-.535zm-.964 1.205c.122-.122.239-.248.35-.378l.758.653a8.073 8.073 0 0 1-.401.432l-.707-.707z"/>
                                      <path d="M8 1a7 7 0 1 0 4.95 11.95l.707.707A8.001 8.001 0 1 1 8 0v1z"/>
                                      <path d="M7.5 3a.5.5 0 0 1 .5.5v5.21l3.248 1.856a.5.5 0 0 1-.496.868l-3.5-2A.5.5 0 0 1 7 9V3.5a.5.5 0 0 1 .5-.5z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-2 text-dark">Laporan Real-Time</h5>
                                    <p class="text-secondary small mb-0">Informasi ketersediaan dan rekam kondisi alat sinkron otomatis sesuai operasi lapangan terkini.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Image Section with Decorative Frame & Polish Effects -->
                <div class="col-lg-6 order-1 order-lg-2 mb-5 mb-lg-0 position-relative" data-aos="fade-left">
                    <!-- Decor 1: Highlight Box Behind -->
                    <div class="position-absolute bg-primary rounded-5" style="width: 100%; height: 100%; top: 25px; left: -25px; z-index: 0; opacity: 0.08;"></div>
                    <!-- Decor 2: Light Flare -->
                    <div class="position-absolute bg-info rounded-circle" style="width: 120px; height: 120px; bottom: -20px; right: -20px; z-index: 0; opacity: 0.15; filter: blur(35px);"></div>
                    
                    <!-- Main Image Wrapped with Frame -->
                    <img src="{{ asset('img/hero-2.png') }}" alt="Tentang {{ $appName }}" class="img-fluid rounded-4 shadow-lg position-relative w-100" style="z-index: 1; border: 6px solid #ffffff;">
                </div>
            </div>
        </div>
    </section>

    <!-- Dynamic Variables Section (Kriteria: Menampilkan data dinamis) -->
    <section id="daftar-alat" class="py-5 position-relative overflow-hidden" style="background-color: #fcfcfc;">
        <!-- Decorative Background Elements -->
        <div class="position-absolute top-0 start-0 w-100 h-100" style="z-index: 0; pointer-events: none;">
            <div class="position-absolute bg-primary rounded-circle" style="width: 400px; height: 400px; top: -100px; right: -50px; opacity: 0.04; filter: blur(60px);"></div>
            <div class="position-absolute bg-info rounded-circle" style="width: 300px; height: 300px; bottom: 5%; left: -50px; opacity: 0.04; filter: blur(50px);"></div>
        </div>
        
        <div class="container my-5 py-lg-4 position-relative" style="z-index: 1;">
            <div class="text-center mb-5 pb-2" data-aos="fade-up">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold text-uppercase tracking-wide mb-3">Katalog Ekstensif</span>
                <h2 class="fw-bold display-5 text-dark mb-3">Daftar Inventaris Alat</h2>
                <div class="mx-auto bg-primary rounded" style="width: 80px; height: 5px;"></div>
                <p class="text-secondary mx-auto fs-5 mt-4" style="max-width: 650px; line-height: 1.7;">
                    Jelajahi ketersediaan perangkat operasional secara real-time untuk memastikan dukungan maksimal terhadap kebutuhan kerja Anda.
                </p>
            </div>
            
            <div class="row g-4 mt-2">
                <!-- Blade Loop and Variables for Dynamic Rendering -->
                @forelse ($items as $item)
                    <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 150 }}">
                        <div class="card h-100 border-0 modern-card">
                            <div class="card-body p-4 p-xl-5">
                                <div class="d-flex justify-content-between align-items-start mb-4">
                                    <div class="icon-wrapper shadow-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M8.186 1.113a.5.5 0 0 0-.372 0L1.846 3.5 8 5.961 14.154 3.5 8.186 1.113zM15 4.239l-6.5 2.6v7.922l6.5-2.6V4.24zM7.5 14.762V6.838L1 4.239v7.923l6.5 2.6zM7.443.184a1.5 1.5 0 0 1 1.114 0l7.129 2.852A.5.5 0 0 1 16 3.5v8.662a1 1 0 0 1-.629.928l-7.185 2.874a.5.5 0 0 1-.372 0L.63 13.09a1 1 0 0 1-.63-.928V3.5a.5.5 0 0 1 .314-.464L7.443.184z"/>
                                        </svg>
                                    </div>
                                    <!-- Dynamic Badge Coloring -->
                                    <span class="badge {{ $item['stok'] > 0 ? 'bg-success bg-opacity-10 text-success border border-success' : 'bg-danger bg-opacity-10 text-danger border border-danger' }} border-opacity-25 rounded-pill px-3 py-2 status-badge shadow-sm">
                                        Stok: {{ $item['stok'] }}
                                    </span>
                                </div>
                                
                                <h5 class="card-title fw-bold text-dark mb-2 fs-4" style="letter-spacing: -0.01em;">{{ $item['nama'] }}</h5>
                                
                                <div class="mb-4">
                                    <span class="d-inline-flex align-items-center bg-light border border-secondary border-opacity-10 text-secondary px-2 py-1 rounded-2 fw-medium" style="font-size: 0.8rem;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="me-1 text-primary" viewBox="0 0 16 16">
                                          <path d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5H3a.5.5 0 0 1-.5-.5v-1zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5H3a.5.5 0 0 1-.5-.5v-1zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5H3a.5.5 0 0 1-.5-.5v-1z"/>
                                        </svg>
                                        {{ $item['kategori'] }}
                                    </span>
                                </div>
                                
                                <p class="card-text text-secondary" style="line-height: 1.6; font-size: 0.95rem;">
                                    {{ $item['deskripsi'] }}
                                </p>
                            </div>
                            
                            <div class="card-footer bg-transparent border-top border-light border-opacity-50 mt-auto pt-3 pb-4 px-4 px-xl-5">
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="text-muted fw-medium" style="font-size: 0.85rem;">Kondisi Alat:</span>
                                    <span class="d-flex align-items-center fw-bold {{ $item['kondisi'] == 'Baik' ? 'text-success' : ($item['kondisi'] == 'Perbaikan' ? 'text-warning' : 'text-danger') }}" style="font-size: 0.9rem;">
                                        @if($item['kondisi'] == 'Baik')
                                            <span class="bg-success rounded-circle me-2 shadow-sm" style="width: 8px; height: 8px; box-shadow: 0 0 0 2px rgba(25,135,84,0.2) !important;"></span>
                                        @elseif($item['kondisi'] == 'Perbaikan')
                                            <span class="bg-warning rounded-circle me-2 shadow-sm" style="width: 8px; height: 8px; box-shadow: 0 0 0 2px rgba(255,193,7,0.2) !important;"></span>
                                        @else
                                            <span class="bg-danger rounded-circle me-2 shadow-sm" style="width: 8px; height: 8px; box-shadow: 0 0 0 2px rgba(220,53,69,0.2) !important;"></span>
                                        @endif
                                        {{ $item['kondisi'] }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 py-5">
                        <div class="alert alert-light text-center rounded-4 shadow-sm border border-warning border-opacity-25 p-5">
                            <div class="text-warning mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                    <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
                                </svg>
                            </div>
                            <h4 class="alert-heading fw-bold mb-2">Oops, Belum Ada Data!</h4>
                            <p class="text-secondary mb-0">Informasi inventaris alat belum tersedia pada katalog sistem kami saat ini.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    
    <style>
        .tracking-wide { letter-spacing: 0.15em; }
        
        /* Modern Card Styling */
        .modern-card {
            background: #ffffff;
            border-radius: 1.25rem !important;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            transform: translateY(0);
        }
        
        .modern-card::before {
            content: '';
            position: absolute;
            top: 0; 
            left: 0; 
            right: 0; 
            height: 4px;
            background: linear-gradient(90deg, #0d6efd, #0dcaf0);
            border-top-left-radius: 1.25rem;
            border-top-right-radius: 1.25rem;
            opacity: 0;
            transition: opacity 0.4s ease;
            z-index: 2;
        }
        
        .modern-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(13, 110, 253, 0.12);
        }
        
        .modern-card:hover::before {
            opacity: 1;
        }
        
        /* Interactive Icon Wrapper */
        .icon-wrapper {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(13, 110, 253, 0.08), rgba(13, 202, 240, 0.08));
            color: #0d6efd;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(13, 110, 253, 0.1);
        }
        
        .modern-card:hover .icon-wrapper {
            background: linear-gradient(135deg, #0d6efd, #0dcaf0);
            color: #ffffff;
            transform: scale(1.1) rotate(6deg);
            box-shadow: 0 8px 16px rgba(13, 110, 253, 0.2) !important;
        }
        
        /* Status Badge Enhancement */
        .status-badge {
            font-weight: 700;
            letter-spacing: 0.02em;
        }
    </style>
@endsection
