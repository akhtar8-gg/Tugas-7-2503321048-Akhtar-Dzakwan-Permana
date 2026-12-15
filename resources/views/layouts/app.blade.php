<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MikroLab Store — Microcontrollers & Mini PCs')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-teal: #00878F;
            --brand-dark: #005C5F;
            --brand-soft: #E8F5F5;
            --ink-dark: #16202A;
        }
        body {
            background-color: #FFFFFF;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: var(--ink-dark);
            overflow-x: hidden;
        }
        .announcement-bar {
            background-color: var(--brand-teal);
            font-size: 0.82rem;
            letter-spacing: 0.2px;
        }
        .navbar-store {
            background-color: #FFFFFF;
            border-bottom: 1px solid #E5ECEC;
            z-index: 1040;
        }
        .brand-mark {
            width: 36px;
            height: 36px;
            background-color: var(--brand-teal);
            color: #FFFFFF;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }
        .brand-text {
            color: var(--brand-teal);
            font-weight: 800;
            letter-spacing: 0.7px;
            white-space: nowrap;
        }
        .nav-link-store {
            color: #2B3A42;
            font-weight: 600;
            font-size: 0.9rem;
            white-space: nowrap;
            padding: 0.5rem 0.75rem !important;
            border-bottom: 2px solid transparent;
            transition: color 0.15s ease, border-color 0.15s ease;
        }
        .nav-link-store:hover, .nav-link-store.active {
            color: var(--brand-teal);
            border-bottom-color: var(--brand-teal);
        }
        .nav-search {
            width: 210px;
        }
        .btn-brand {
            background-color: var(--brand-teal);
            border-color: var(--brand-teal);
            color: #FFFFFF;
            font-weight: 600;
            border-radius: 50px;
            white-space: nowrap;
        }
        .btn-brand:hover {
            background-color: var(--brand-dark);
            border-color: var(--brand-dark);
            color: #FFFFFF;
        }
        .btn-outline-brand {
            color: var(--brand-teal);
            border-color: var(--brand-teal);
            font-weight: 600;
            border-radius: 50px;
        }
        .btn-outline-brand:hover, .btn-outline-brand.active {
            background-color: var(--brand-teal);
            color: #FFFFFF;
        }

        /* Mega Menu Full-Width ala store.arduino.cc */
        .navbar-store .dropdown-toggle::after {
            display: none !important;
        }
        .nav-item.mega-dropdown {
            position: static !important;
        }
        .nav-chevron {
            font-size: 0.72rem;
            transition: transform 0.2s ease;
            display: inline-block;
        }
        .nav-link-store[aria-expanded="true"] {
            color: var(--brand-teal);
            border-bottom-color: var(--brand-teal);
        }
        .nav-link-store[aria-expanded="true"] .nav-chevron {
            transform: rotate(180deg);
        }
        .mega-menu {
            position: absolute !important;
            left: 0 !important;
            right: 0 !important;
            top: 100% !important;
            width: 100% !important;
            margin-top: 0 !important;
            border: none !important;
            border-top: 1px solid #E5ECEC !important;
            border-bottom: 1px solid #DCE5E5 !important;
            border-radius: 0 !important;
            background-color: #F1F5F5 !important;
            box-shadow: 0 18px 36px rgba(22, 32, 42, 0.12);
            padding: 2.25rem 0 !important;
        }
        .mega-heading {
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.9px;
            text-transform: uppercase;
            color: #6B7B83;
            border-bottom: 1px solid #D5E0E0;
            padding-bottom: 0.5rem;
            margin-bottom: 0.85rem;
        }
        .mega-link {
            display: block;
            padding: 0.38rem 0;
            color: #1F2D36 !important;
            text-decoration: none !important;
            font-size: 0.94rem;
            font-weight: 500;
            transition: color 0.15s ease, transform 0.15s ease;
        }
        .mega-link:hover {
            color: var(--brand-teal) !important;
            transform: translateX(4px);
        }

        /* Hero Carousel — Gambar Menyatu Tanpa Kotak Putih */
        .hero-carousel {
            cursor: grab;
            user-select: none;
        }
        .hero-carousel:active {
            cursor: grabbing;
        }
        .hero-slide {
            min-height: 430px;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        .slide-arduino {
            background: linear-gradient(115deg, #DDE6E9 0%, #EEF4F5 46%, #88C9CC 100%);
        }
        .slide-raspi {
            background: linear-gradient(115deg, #EAE1E8 0%, #F6EFF4 46%, #D7A4BE 100%);
        }
        .slide-esp {
            background: linear-gradient(115deg, #DFE7F0 0%, #EFF4FA 46%, #8EB8DF 100%);
        }
        .hero-floating-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            min-height: 300px;
        }
        .hero-floating-img {
            max-height: 300px;
            max-width: 100%;
            object-fit: contain;
            transform: rotate(-5deg);
            filter: drop-shadow(0 26px 32px rgba(22, 32, 42, 0.28));
            transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .hero-slide:hover .hero-floating-img {
            transform: rotate(-2deg) scale(1.04);
        }
        .img-blend {
            mix-blend-mode: multiply;
        }
        .hero-floating-img.img-blend {
            filter: none;
        }
        .hero-spec-pill {
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.85);
            color: var(--ink-dark);
            font-size: 0.78rem;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 50px;
            margin-top: 14px;
        }
        .hero-carousel .carousel-indicators {
            bottom: 18px;
            gap: 10px;
            align-items: center;
        }
        .hero-carousel .carousel-indicators [data-bs-target] {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            border: 2px solid transparent;
            background-color: rgba(22, 32, 42, 0.28);
            opacity: 1;
            margin: 0;
            transition: all 0.25s ease;
        }
        .hero-carousel .carousel-indicators .active {
            width: 13px;
            height: 13px;
            background-color: transparent;
            border: 2.5px solid #16202A;
        }
        .hero-carousel .carousel-control-prev-icon,
        .hero-carousel .carousel-control-next-icon {
            filter: invert(1) grayscale(100);
        }

        /* Quick Nav Cards */
        .quick-card {
            border: 1px solid #E5ECEC;
            border-radius: 8px;
            background: #FFFFFF;
            transition: all 0.25s ease;
            text-decoration: none;
            color: inherit;
        }
        .quick-card:hover {
            border-color: var(--brand-teal);
            transform: translateY(-4px);
            box-shadow: 0 10px 22px rgba(0, 92, 95, 0.09);
        }

        /* Storefront Product Cards */
        .store-card {
            border: 1px solid #E5ECEC;
            border-radius: 8px;
            background: #FFFFFF;
            transition: box-shadow 0.25s ease, border-color 0.25s ease, transform 0.25s ease;
        }
        .store-card:hover {
            border-color: #B9D8DA;
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(22, 32, 42, 0.09);
        }
        .store-thumb {
            height: 205px;
            background-color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 18px 8px;
            border-top-left-radius: 7px;
            border-top-right-radius: 7px;
            overflow: hidden;
            cursor: pointer;
        }
        .store-thumb img {
            max-height: 170px;
            max-width: 100%;
            object-fit: contain;
            transition: transform 0.3s ease;
        }
        .store-card:hover .store-thumb img {
            transform: scale(1.06);
        }
        .product-title-link {
            cursor: pointer;
            transition: color 0.15s ease;
        }
        .product-title-link:hover {
            color: var(--brand-teal);
        }
        .badge-status {
            font-size: 0.7rem;
            letter-spacing: 0.5px;
            font-weight: 700;
            padding: 5px 8px;
            border-radius: 4px;
        }

        /* Equal-Height Solution Cards — Tanpa Kotak Putih */
        .solution-card {
            border-radius: 14px;
            color: #FFFFFF;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            height: 100%;
            width: 100%;
        }
        .solution-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 36px rgba(22, 32, 42, 0.18);
        }
        .solution-body {
            padding: 2rem 1.75rem 1rem;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }
        .solution-img-wrap {
            height: 185px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px 20px 24px;
            position: relative;
        }
        .solution-img-wrap img {
            max-height: 155px;
            max-width: 88%;
            object-fit: contain;
            filter: drop-shadow(0 18px 24px rgba(0, 0, 0, 0.38));
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .solution-card:hover .solution-img-wrap img {
            transform: translateY(-6px) scale(1.05);
        }

        /* Pagination Rapi & Tidak Nabrak */
        .pagination-wrap {
            width: 100%;
        }
        .pagination-wrap nav {
            width: 100%;
        }
        .pagination-wrap nav > div {
            gap: 1.25rem;
            flex-wrap: wrap;
        }
        .pagination-wrap p.small {
            margin-bottom: 0;
            color: #5C6B73 !important;
        }
        .pagination-wrap .pagination {
            margin-bottom: 0;
            gap: 5px;
            flex-wrap: wrap;
        }
        .pagination-wrap .page-link {
            color: var(--brand-dark);
            border-radius: 6px !important;
            border: 1px solid #DCE5E5;
            font-weight: 500;
            font-size: 0.88rem;
            padding: 0.42rem 0.78rem;
            transition: all 0.15s ease;
        }
        .pagination-wrap .page-link:hover {
            background-color: var(--brand-soft);
            border-color: var(--brand-teal);
            color: var(--brand-dark);
        }
        .pagination-wrap .page-item.active .page-link {
            background-color: var(--brand-teal);
            border-color: var(--brand-teal);
            color: #FFFFFF;
        }
        .pagination-wrap .page-item.disabled .page-link {
            color: #A0AEB5;
            background-color: #F8FAFA;
        }

        /* Animasi Scroll Reveal */
        .reveal {
            opacity: 0;
            transform: translateY(30px) scale(0.98);
            transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }
        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
        @media (prefers-reduced-motion: reduce) {
            .reveal {
                opacity: 1;
                transform: none;
                transition: none;
            }
        }

        footer.store-footer {
            background-color: #F3F6F6;
            border-top: 1px solid #DCE5E5;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-store sticky-top">
        <div class="container py-1">
            <a class="navbar-brand d-flex align-items-center gap-2 me-4" href="{{ route('products.index') }}">
                <span class="brand-mark"><i class="bi bi-cpu-fill"></i></span>
                <span class="brand-text fs-5">MIKROLAB<span class="fw-normal text-dark">STORE</span></span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav align-items-lg-center mx-auto mb-2 mb-lg-0 gap-lg-2">
                    {{-- MEGA MENU PRODUK --}}
                    <li class="nav-item dropdown mega-dropdown">
                        <a class="nav-link nav-link-store dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                            Produk <i class="bi bi-chevron-down nav-chevron ms-1"></i>
                        </a>
                        <div class="dropdown-menu mega-menu">
                            <div class="container">
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <div class="mega-heading">Boards &amp; Mini PC</div>
                                        <a class="mega-link" href="{{ route('products.index') }}#katalog">Semua Produk</a>
                                        <a class="mega-link" href="{{ route('products.index', ['kategori' => 'Arduino']) }}#katalog">Arduino Boards</a>
                                        <a class="mega-link" href="{{ route('products.index', ['kategori' => 'Raspberry Pi & Mini PC']) }}#katalog">Raspberry Pi &amp; Mini PC</a>
                                        <a class="mega-link" href="{{ route('products.index', ['kategori' => 'ESP32 & IoT']) }}#katalog">ESP32 &amp; IoT</a>
                                        <a class="mega-link" href="{{ route('products.index', ['kategori' => 'STM32 & ARM']) }}#katalog">STM32 &amp; ARM</a>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mega-heading">Sensors &amp; Kits</div>
                                        <a class="mega-link" href="{{ route('products.index', ['kategori' => 'Sensors & Modules']) }}#katalog">Sensors &amp; Modules</a>
                                        <a class="mega-link" href="{{ route('products.index', ['kategori' => 'Starter Kits']) }}#katalog">Starter Kits</a>

                                        <div class="mega-heading mt-4">Seri Populer</div>
                                        <a class="mega-link" href="{{ route('products.index', ['q' => 'UNO R4']) }}#katalog">Arduino UNO R4</a>
                                        <a class="mega-link" href="{{ route('products.index', ['q' => 'Raspberry Pi 5']) }}#katalog">Raspberry Pi 5</a>
                                        <a class="mega-link" href="{{ route('products.index', ['q' => 'ESP32']) }}#katalog">ESP32 Series</a>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mega-heading">Ekosistem &amp; Merek</div>
                                        <a class="mega-link" href="{{ route('products.index', ['q' => 'Arduino']) }}#katalog">Arduino</a>
                                        <a class="mega-link" href="{{ route('products.index', ['q' => 'Raspberry']) }}#katalog">Raspberry Pi</a>
                                        <a class="mega-link" href="{{ route('products.index', ['q' => 'ESP']) }}#katalog">Espressif (ESP32/8266)</a>
                                        <a class="mega-link" href="{{ route('products.index', ['q' => 'STM32']) }}#katalog">STMicroelectronics</a>
                                        <a class="mega-link" href="{{ route('products.index', ['q' => 'NVIDIA']) }}#katalog">NVIDIA Jetson</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link nav-link-store {{ !request('kategori') && !request('q') ? 'active' : '' }}" href="{{ route('products.index') }}#katalog">
                            Katalog
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link nav-link-store {{ request('kategori') === 'Starter Kits' ? 'active' : '' }}" href="{{ route('products.index', ['kategori' => 'Starter Kits']) }}#katalog">
                            Starter Kits
                        </a>
                    </li>

                    {{-- DROPDOWN SOLUSI ALA USE CASES --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link nav-link-store dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Solusi <i class="bi bi-chevron-down nav-chevron ms-1"></i>
                        </a>
                        <ul class="dropdown-menu border shadow-sm py-2 mt-2">
                            <li><a class="dropdown-item py-2" href="{{ route('products.index', ['kategori' => 'Arduino']) }}#katalog">Boards Proyek Kreatif</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('products.index', ['kategori' => 'Starter Kits']) }}#katalog">Starter Kits &amp; Praktikum</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('products.index', ['kategori' => 'Raspberry Pi & Mini PC']) }}#katalog">Mini PC &amp; Industrial IoT</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item py-2 text-muted small" href="{{ route('products.index') }}#solusi">Lihat Semua Platform</a></li>
                        </ul>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2 ms-lg-3">
                    <form action="{{ route('products.index') }}#katalog" method="GET" class="d-flex">
                        <div class="input-group input-group-sm nav-search">
                            <input type="text" name="q" value="{{ request('q') }}" class="form-control rounded-start-pill ps-3" placeholder="Cari board, Pi, sensor...">
                            <button class="btn btn-outline-secondary rounded-end-pill px-3" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                    <a href="{{ route('products.create') }}" class="btn btn-brand btn-sm px-3">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Produk
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="announcement-bar text-white text-center py-2 px-3">
        Stok terbaru tersedia: <strong>Arduino UNO R4</strong>, <strong>Raspberry Pi 5</strong>, & <strong>ESP32-S3</strong> siap kirim untuk proyek lab maupun produksi.
    </div>

    @if (session('success'))
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show shadow-sm mb-0" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="store-footer mt-5 pt-5 pb-4">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="brand-mark" style="width:30px;height:30px;font-size:1rem;"><i class="bi bi-cpu-fill"></i></span>
                        <span class="brand-text fs-5">MIKROLAB<span class="fw-normal text-dark">STORE</span></span>
                    </div>
                    <p class="text-muted small mb-3">
                        Etalase perangkat keras untuk mahasiswa teknik, hobiis, hingga pengembang IoT. Menyediakan mikrokontroler, single-board computer, sensor, dan kit praktikum.
                    </p>
                    <div class="d-flex gap-3 fs-5">
                        <a href="#" class="text-dark"><i class="bi bi-github"></i></a>
                        <a href="#" class="text-dark"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-dark"><i class="bi bi-youtube"></i></a>
                        <a href="#" class="text-dark"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="fw-bold small text-uppercase mb-3">Kategori</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('products.index', ['kategori' => 'Arduino']) }}#katalog" class="text-decoration-none text-muted">Arduino Boards</a></li>
                        <li><a href="{{ route('products.index', ['kategori' => 'Raspberry Pi & Mini PC']) }}#katalog" class="text-decoration-none text-muted">Raspberry Pi &amp; Mini PC</a></li>
                        <li><a href="{{ route('products.index', ['kategori' => 'ESP32 & IoT']) }}#katalog" class="text-decoration-none text-muted">ESP32 &amp; IoT</a></li>
                        <li><a href="{{ route('products.index', ['kategori' => 'Sensors & Modules']) }}#katalog" class="text-decoration-none text-muted">Sensors &amp; Modules</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="fw-bold small text-uppercase mb-3">Layanan</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 text-muted">
                        <li>Pengiriman &amp; Garansi</li>
                        <li>Panduan Pemula</li>
                        <li>Pengadaan Kampus</li>
                        <li>Bantuan Teknis</li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="fw-bold small text-uppercase mb-3">Info Stok &amp; Rilis Baru</h6>
                    <div class="input-group input-group-sm">
                        <input type="email" class="form-control rounded-start-pill ps-3" placeholder="Masukkan email kamu">
                        <button class="btn btn-outline-dark rounded-end-pill px-3" type="button">Ikuti</button>
                    </div>
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-3 text-muted small">
                <span>&copy; {{ date('Y') }} MikroLab Store. Proyek edukasi katalog perangkat keras.</span>
                <span>Laravel + Bootstrap 5</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const revealEls = document.querySelectorAll('.reveal');
            if (!revealEls.length) return;

            if (!('IntersectionObserver' in window)) {
                revealEls.forEach(el => el.classList.add('is-visible'));
                return;
            }

            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const delay = Number(entry.target.dataset.delay || 0);
                        setTimeout(() => {
                            entry.target.classList.add('is-visible');
                        }, delay);
                        obs.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.08,
                rootMargin: '0px 0px -35px 0px'
            });

            revealEls.forEach(el => observer.observe(el));
        });
    </script>
    @stack('scripts')
</body>
</html>