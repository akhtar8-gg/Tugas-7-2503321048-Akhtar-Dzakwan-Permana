@extends('layouts.app')

@section('title', 'MikroLab Store — Microcontrollers, Boards & Mini PCs')

@section('content')
    @php
        $findImg = function (array $candidates) {
            foreach ($candidates as $file) {
                $relative = 'images/products/' . $file;
                if (file_exists(public_path($relative))) {
                    return asset($relative);
                }
            }
            return null;
        };

        $dbHeroImg = function (string $sku) {
            return \App\Models\Product::where('sku', $sku)->first()?->image_src;
        };

        // Hanya 5 file transparan asli ini yang memakai drop-shadow; foto lain otomatis disatukan dengan background
        $transparentOriginals = [
            '1781539854-uno-r4-wi-fi.avif',
            '1781539893-uno-r4-minima.avif',
            '1781792840-nano-matter.avif',
            'portenta_h7.avif',
            'nicla.avif',
        ];

        $needsBlend = function (?string $url) use ($transparentOriginals): bool {
            if (!$url) {
                return false;
            }
            $filename = basename(parse_url($url, PHP_URL_PATH) ?? '');
            return !in_array($filename, $transparentOriginals, true);
        };

        $heroArduino = $dbHeroImg('ARD-001') ?? $findImg(['uno-r4-wifi.avif', 'uno-r4-wifi.webp', 'uno-r4-wifi.png', 'uno-r4-wifi.jpg', '1781539854-uno-r4-wi-fi.avif']);
        $heroRaspi   = $dbHeroImg('RPI-001') ?? $findImg(['rpi5.avif', 'rpi5.webp', 'rpi5.png', 'rpi5.jpg', 'rpi5.jpeg', 'portenta_h7.avif']);
        $heroEsp     = $dbHeroImg('ESP-001') ?? $findImg(['esp32.avif', 'esp32.webp', 'esp32.png', 'esp32.jpg', 'esp32.jpeg', '1781792840-nano-matter.avif']);

        $solBoardImg = $findImg(['1781539893-uno-r4-minima.avif', '1781539854-uno-r4-wi-fi.avif']);
        $solKitImg   = $findImg(['nicla.avif', '1781792840-nano-matter.avif', '1781539854-uno-r4-wi-fi.avif']);
        $solMiniImg  = $findImg(['portenta_h7.avif', '1781539893-uno-r4-minima.avif']);
    @endphp

    {{-- HERO CAROUSEL 3 SLIDE --}}
    <div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel" data-bs-interval="5500" data-bs-touch="true">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        <div class="carousel-inner">
            {{-- SLIDE 1: ARDUINO --}}
            <div class="carousel-item active">
                <div class="hero-slide slide-arduino">
                    <div class="container py-5">
                        <div class="row align-items-center g-4">
                            <div class="col-lg-6">
                                <span class="badge rounded-pill px-3 py-2 mb-3 text-white" style="background-color: #00878F;">PROTOTYPING FAVORITE</span>
                                <h1 class="display-5 fw-bold mb-3 text-dark">Arduino UNO R4 WiFi Tersedia Sekarang!</h1>
                                <p class="lead text-secondary mb-4">
                                    Arsitektur 32-bit Arm Cortex-M4 lengkap dengan Wi-Fi, Bluetooth, dan matriks LED bawaan untuk eksperimen elektronika modern.
                                </p>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('products.index', ['kategori' => 'Arduino']) }}#katalog" class="btn btn-brand px-4 py-2">
                                        Lihat Koleksi Arduino
                                    </a>
                                    <a href="#katalog" class="btn btn-light border rounded-pill px-4 py-2 fw-semibold">
                                        Jelajahi Semua
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-5 offset-lg-1">
                                <div class="hero-floating-wrap">
                                    @if ($heroArduino)
                                        <img src="{{ $heroArduino }}" alt="Arduino UNO R4 WiFi"
                                             class="hero-floating-img {{ $needsBlend($heroArduino) ? 'img-blend' : '' }}"
                                             @if ($needsBlend($heroArduino)) style="mix-blend-mode: multiply; filter: brightness(1.04) contrast(1.05);" @endif>
                                    @else
                                        <i class="bi bi-motherboard display-1 text-secondary"></i>
                                    @endif
                                    <span class="hero-spec-pill">Arduino UNO R4 WiFi &bull; 32-bit MCU</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SLIDE 2: RASPBERRY PI & MINI PC --}}
            <div class="carousel-item">
                <div class="hero-slide slide-raspi">
                    <div class="container py-5">
                        <div class="row align-items-center g-4">
                            <div class="col-lg-6">
                                <span class="badge rounded-pill px-3 py-2 mb-3 text-white" style="background-color: #A61D4C;">SINGLE BOARD COMPUTER</span>
                                <h1 class="display-5 fw-bold mb-3 text-dark">Raspberry Pi 5 &amp; Industrial Mini PC</h1>
                                <p class="lead text-secondary mb-4">
                                    Performa setara desktop dalam ukuran ringkas. Ideal untuk Linux server, pengolahan citra, Edge AI lokal, hingga sistem otomasi.
                                </p>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('products.index', ['kategori' => 'Raspberry Pi & Mini PC']) }}#katalog" class="btn rounded-pill px-4 py-2 fw-semibold text-white" style="background-color: #A61D4C;">
                                        Lihat Mini PC &amp; SBC
                                    </a>
                                    <a href="{{ route('products.create') }}" class="btn btn-light border rounded-pill px-4 py-2 fw-semibold">
                                        + Tambah Unit Baru
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-5 offset-lg-1">
                                <div class="hero-floating-wrap">
                                    @if ($heroRaspi)
                                        <img src="{{ $heroRaspi }}" alt="Raspberry Pi 5 & Mini PC"
                                             class="hero-floating-img {{ $needsBlend($heroRaspi) ? 'img-blend' : '' }}"
                                             @if ($needsBlend($heroRaspi)) style="mix-blend-mode: multiply; filter: brightness(1.04) contrast(1.05);" @endif>
                                    @else
                                        <i class="bi bi-pc-display-horizontal display-1 text-secondary"></i>
                                    @endif
                                    <span class="hero-spec-pill">Quad-Core 64-bit &bull; Dual 4K &amp; PCIe</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SLIDE 3: ESP32, STM32 & IOT --}}
            <div class="carousel-item">
                <div class="hero-slide slide-esp">
                    <div class="container py-5">
                        <div class="row align-items-center g-4">
                            <div class="col-lg-6">
                                <span class="badge rounded-pill px-3 py-2 mb-3 text-white" style="background-color: #1E5A8A;">CONNECTED HARDWARE</span>
                                <h1 class="display-5 fw-bold mb-3 text-dark">ESP32, Nano Matter &amp; Modul Sensor</h1>
                                <p class="lead text-secondary mb-4">
                                    Konektivitas nirkabel hemat daya dengan dukungan Wi-Fi, BLE, dan Matter untuk membangun perangkat IoT siap pakai.
                                </p>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('products.index', ['kategori' => 'ESP32 & IoT']) }}#katalog" class="btn rounded-pill px-4 py-2 fw-semibold text-white" style="background-color: #1E5A8A;">
                                        Lihat Modul IoT
                                    </a>
                                    <a href="{{ route('products.index', ['kategori' => 'Sensors & Modules']) }}#katalog" class="btn btn-light border rounded-pill px-4 py-2 fw-semibold">
                                        Cek Sensor &amp; Aktuator
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-5 offset-lg-1">
                                <div class="hero-floating-wrap">
                                    @if ($heroEsp)
                                        <img src="{{ $heroEsp }}" alt="ESP32 & Nano Matter"
                                             class="hero-floating-img {{ $needsBlend($heroEsp) ? 'img-blend' : '' }}"
                                             @if ($needsBlend($heroEsp)) style="mix-blend-mode: multiply; filter: brightness(1.04) contrast(1.05);" @endif>
                                    @else
                                        <i class="bi bi-wifi display-1 text-secondary"></i>
                                    @endif
                                    <span class="hero-spec-pill">Wi-Fi / BLE / Matter &bull; Low Power IoT</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" style="width: 4.5%;">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Sebelumnya</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" style="width: 4.5%;">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Berikutnya</span>
        </button>
    </div>

    <div class="container">
        {{-- 4 KARTU PINTASAN KATEGORI --}}
        <section class="py-4 my-2">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
                <div class="col reveal" data-delay="0">
                    <a href="{{ route('products.index', ['kategori' => 'Arduino']) }}#katalog" class="quick-card d-block p-4 h-100">
                        <i class="bi bi-cpu fs-2 mb-3 d-block" style="color: #00878F;"></i>
                        <h6 class="fw-bold mb-1">Arduino Boards <i class="bi bi-arrow-right ms-1"></i></h6>
                        <p class="text-muted small mb-0">UNO, Mega, Nano, hingga Portenta untuk riset dan praktikum.</p>
                    </a>
                </div>
                <div class="col reveal" data-delay="80">
                    <a href="{{ route('products.index', ['kategori' => 'Raspberry Pi & Mini PC']) }}#katalog" class="quick-card d-block p-4 h-100">
                        <i class="bi bi-pc-display fs-2 mb-3 d-block" style="color: #A61D4C;"></i>
                        <h6 class="fw-bold mb-1">Raspberry Pi &amp; Mini PC <i class="bi bi-arrow-right ms-1"></i></h6>
                        <p class="text-muted small mb-0">Single-board computer untuk Linux, robotika, dan Edge AI.</p>
                    </a>
                </div>
                <div class="col reveal" data-delay="160">
                    <a href="{{ route('products.index', ['kategori' => 'ESP32 & IoT']) }}#katalog" class="quick-card d-block p-4 h-100">
                        <i class="bi bi-router fs-2 mb-3 d-block" style="color: #1E5A8A;"></i>
                        <h6 class="fw-bold mb-1">ESP32 &amp; STM32 <i class="bi bi-arrow-right ms-1"></i></h6>
                        <p class="text-muted small mb-0">Mikrokontroler nirkabel &amp; ARM performa tinggi hemat daya.</p>
                    </a>
                </div>
                <div class="col reveal" data-delay="240">
                    <a href="{{ route('products.index', ['kategori' => 'Sensors & Modules']) }}#katalog" class="quick-card d-block p-4 h-100">
                        <i class="bi bi-box-seam fs-2 mb-3 d-block" style="color: #D96B27;"></i>
                        <h6 class="fw-bold mb-1">Sensors &amp; Kits <i class="bi bi-arrow-right ms-1"></i></h6>
                        <p class="text-muted small mb-0">RFID, OLED, modul audio, driver motor, dan paket belajar.</p>
                    </a>
                </div>
            </div>
        </section>

        {{-- KATALOG PRODUK --}}
        <section id="katalog" class="py-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4 reveal">
                <div>
                    <h2 class="fw-bold mb-1">Katalog Perangkat Keras</h2>
                    <p class="text-muted small mb-0">
                        Menampilkan {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} dari <strong>{{ $products->total() }}</strong> produk tersedia di etalase.
                    </p>
                </div>

                @php $activeCategory = request('kategori', 'Semua'); @endphp
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('products.index', ['q' => request('q')]) }}#katalog"
                       class="btn btn-sm btn-outline-brand px-3 {{ $activeCategory === 'Semua' ? 'active' : '' }}">
                        Semua
                    </a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('products.index', ['kategori' => $cat, 'q' => request('q')]) }}#katalog"
                           class="btn btn-sm btn-outline-brand px-3 {{ $activeCategory === $cat ? 'active' : '' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>
            </div>

            @if (request('q'))
                <div class="mb-3 d-flex align-items-center gap-2 small">
                    <span class="text-muted">Hasil pencarian untuk: <strong>"{{ request('q') }}"</strong></span>
                    <a href="{{ route('products.index') }}#katalog" class="text-decoration-none text-danger">
                        <i class="bi bi-x-circle"></i> Hapus pencarian
                    </a>
                </div>
            @endif

            @if ($products->isEmpty())
                <div class="border rounded-3 text-center py-5 bg-light reveal">
                    <i class="bi bi-cpu display-4 text-secondary"></i>
                    <h5 class="mt-3 fw-bold">Belum ada produk di kategori ini</h5>
                    <p class="text-muted small">Tambahkan board Arduino, ESP32, atau Raspberry Pi lengkap dengan fotonya.</p>
                    <a href="{{ route('products.create') }}" class="btn btn-brand px-4">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Produk
                    </a>
                </div>
            @else
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                    @foreach ($products as $product)
                        <div class="col reveal" data-delay="{{ ($loop->index % 4) * 75 }}">
                            @php
                                $descFull = $product->deskripsi ?: 'Perangkat pengembangan original siap digunakan untuk proyek elektronika dan otomasi.';
                                $stokLabel = $product->stok == 0 ? 'SOLD OUT' : ($product->stok <= 5 ? 'SISA ' . $product->stok : 'STOK: ' . $product->stok);
                                $stokClass = $product->stok == 0 ? 'bg-dark text-white' : ($product->stok <= 5 ? 'bg-warning text-dark' : 'text-white');
                            @endphp
                            <div class="store-card h-100 d-flex flex-column">
                                <div class="store-thumb position-relative js-open-detail"
                                     data-nama="{{ $product->nama_produk }}"
                                     data-sku="{{ $product->sku }}"
                                     data-kategori="{{ $product->kategori }}"
                                     data-harga="Rp {{ number_format($product->harga, 0, ',', '.') }}"
                                     data-stok="{{ $stokLabel }}"
                                     data-deskripsi="{{ $descFull }}"
                                     data-gambar="{{ $product->image_src ?? '' }}"
                                     data-edit-url="{{ route('products.edit', $product) }}">
                                    @if ($product->image_src)
                                        <img src="{{ $product->image_src }}" alt="{{ $product->nama_produk }}" class="{{ $needsBlend($product->image_src) ? 'img-blend' : '' }}">
                                    @else
                                        <div class="text-center text-secondary opacity-75">
                                            <i class="bi bi-motherboard display-3 d-block"></i>
                                            <span class="small font-monospace">{{ $product->sku }}</span>
                                        </div>
                                    @endif

                                    <span class="position-absolute top-0 start-0 m-2 badge-status {{ $stokClass }}"
                                          @if ($product->stok > 5) style="background-color: #00878F;" @endif>
                                        {{ $stokLabel }}
                                    </span>
                                </div>

                                <div class="p-3 d-flex flex-column flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="small fw-semibold" style="color: #00878F;">{{ $product->kategori }}</span>
                                        <span class="text-muted font-monospace" style="font-size: 0.72rem;">{{ $product->sku }}</span>
                                    </div>

                                    <h6 class="fw-bold mb-1 product-title-link js-open-detail"
                                        data-nama="{{ $product->nama_produk }}"
                                        data-sku="{{ $product->sku }}"
                                        data-kategori="{{ $product->kategori }}"
                                        data-harga="Rp {{ number_format($product->harga, 0, ',', '.') }}"
                                        data-stok="{{ $stokLabel }}"
                                        data-deskripsi="{{ $descFull }}"
                                        data-gambar="{{ $product->image_src ?? '' }}"
                                        data-edit-url="{{ route('products.edit', $product) }}">
                                        {{ $product->nama_produk }}
                                    </h6>
                                    <p class="text-muted small flex-grow-1 mb-3" style="font-size: 0.82rem;">
                                        {{ \Illuminate\Support\Str::limit($descFull, 80) }}
                                    </p>

                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                        <div class="fw-bold fs-6" style="color: #005C5F;">
                                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                                        </div>
                                        <div class="d-flex gap-1">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-primary rounded-pill px-2 js-open-detail"
                                                    title="Lihat detail"
                                                    data-nama="{{ $product->nama_produk }}"
                                                    data-sku="{{ $product->sku }}"
                                                    data-kategori="{{ $product->kategori }}"
                                                    data-harga="Rp {{ number_format($product->harga, 0, ',', '.') }}"
                                                    data-stok="{{ $stokLabel }}"
                                                    data-deskripsi="{{ $descFull }}"
                                                    data-gambar="{{ $product->image_src ?? '' }}"
                                                    data-edit-url="{{ route('products.edit', $product) }}">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-2" title="Edit produk">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk {{ $product->nama_produk }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2" title="Hapus produk">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($products->hasPages())
                    <div class="pagination-wrap mt-5 pt-2 reveal">
                        {{ $products->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            @endif
        </section>

        {{-- EXPLORE SOLUTIONS --}}
        <section id="solusi" class="py-5">
            <h3 class="fw-bold text-center mb-4 reveal">Temukan Platform Sesuai Proyekmu</h3>
            <div class="row g-4 align-items-stretch">
                <div class="col-md-4 d-flex reveal" data-delay="0">
                    <div class="solution-card" style="background: linear-gradient(155deg, #00979D, #005C5F);">
                        <div class="solution-body">
                            <h4 class="fw-bold mb-2">Boards Proyek Kreatif</h4>
                            <p class="small opacity-75 flex-grow-1 mb-3">Mulai dari kendali LED, sensor suhu, hingga robot otonom menggunakan ekosistem Arduino &amp; ESP32.</p>
                            <a href="{{ route('products.index', ['kategori' => 'Arduino']) }}#katalog" class="btn btn-light btn-sm rounded-pill px-4 fw-semibold align-self-start">
                                Telusuri Boards
                            </a>
                        </div>
                        <div class="solution-img-wrap">
                            @if ($solBoardImg)
                                <img src="{{ $solBoardImg }}" alt="Arduino Board">
                            @else
                                <i class="bi bi-motherboard display-4 text-white opacity-75"></i>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-4 d-flex reveal" data-delay="120">
                    <div class="solution-card" style="background: linear-gradient(155deg, #E85D22, #B83D0B);">
                        <div class="solution-body">
                            <h4 class="fw-bold mb-2">Starter Kits &amp; Praktikum</h4>
                            <p class="small opacity-75 flex-grow-1 mb-3">Paket breadboard, sensor, aktuator, dan mikrokontroler siap pakai untuk praktikum kampus maupun belajar mandiri.</p>
                            <a href="{{ route('products.index', ['kategori' => 'Starter Kits']) }}#katalog" class="btn btn-light btn-sm rounded-pill px-4 fw-semibold align-self-start">
                                Telusuri Kits
                            </a>
                        </div>
                        <div class="solution-img-wrap">
                            @if ($solKitImg)
                                <img src="{{ $solKitImg }}" alt="Starter Kit">
                            @else
                                <i class="bi bi-mortarboard display-4 text-white opacity-75"></i>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-4 d-flex reveal" data-delay="240">
                    <div class="solution-card" style="background: linear-gradient(155deg, #32434F, #182229);">
                        <div class="solution-body">
                            <h4 class="fw-bold mb-2">Mini PC &amp; Industrial IoT</h4>
                            <p class="small opacity-75 flex-grow-1 mb-3">Jalankan Linux, pengolahan citra, atau gateway industri dengan Raspberry Pi, Portenta, dan modul berbasis ARM.</p>
                            <a href="{{ route('products.index', ['kategori' => 'Raspberry Pi & Mini PC']) }}#katalog" class="btn btn-light btn-sm rounded-pill px-4 fw-semibold align-self-start">
                                Telusuri Mini PC
                            </a>
                        </div>
                        <div class="solution-img-wrap">
                            @if ($solMiniImg)
                                <img src="{{ $solMiniImg }}" alt="Mini PC & Industrial IoT">
                            @else
                                <i class="bi bi-hdd-network display-4 text-white opacity-75"></i>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- MODAL DETAIL PRODUK --}}
    <div class="modal fade" id="productDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-bottom-0 pb-0">
                    <span id="modalKategori" class="badge rounded-pill px-3 py-2 text-white" style="background-color: #00878F;"></span>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body px-4 pb-4 pt-2">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-5 text-center">
                            <div class="p-3 bg-white rounded-3 d-flex align-items-center justify-content-center" style="min-height: 230px;">
                                <img id="modalGambar" src="" alt="" class="img-fluid" style="max-height: 220px; object-fit: contain;">
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span id="modalSku" class="text-muted font-monospace small"></span>
                                <span id="modalStok" class="badge bg-light text-dark border"></span>
                            </div>
                            <h4 id="modalNama" class="fw-bold mb-2"></h4>
                            <div id="modalHarga" class="fs-4 fw-bold mb-3" style="color: #005C5F;"></div>
                            <p id="modalDeskripsi" class="text-secondary small mb-4" style="line-height: 1.65;"></p>
                            <div class="d-flex flex-wrap gap-2">
                                <a id="modalEditUrl" href="#" class="btn btn-brand px-4">
                                    <i class="bi bi-pencil-square me-1"></i> Edit Produk
                                </a>
                                <button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">
                                    Tutup
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // 1. Hero Carousel bisa digeser pakai mouse (drag)
        const carouselEl = document.getElementById('heroCarousel');
        if (carouselEl) {
            const carousel = bootstrap.Carousel.getOrCreateInstance(carouselEl);
            let startX = 0;
            let isDragging = false;

            carouselEl.addEventListener('mousedown', (e) => {
                if (e.target.closest('a, button')) return;
                isDragging = true;
                startX = e.clientX;
            });

            carouselEl.addEventListener('mouseup', (e) => {
                if (!isDragging) return;
                isDragging = false;
                const diff = e.clientX - startX;
                if (diff > 50) carousel.prev();
                else if (diff < -50) carousel.next();
            });

            carouselEl.addEventListener('mouseleave', () => {
                isDragging = false;
            });
        }

        // 2. Modal Detail Produk
        const detailModalEl = document.getElementById('productDetailModal');
        if (detailModalEl) {
            const detailModal = new bootstrap.Modal(detailModalEl);
            document.querySelectorAll('.js-open-detail').forEach((trigger) => {
                trigger.addEventListener('click', () => {
                    document.getElementById('modalNama').textContent = trigger.dataset.nama;
                    document.getElementById('modalSku').textContent = 'SKU: ' + trigger.dataset.sku;
                    document.getElementById('modalKategori').textContent = trigger.dataset.kategori;
                    document.getElementById('modalHarga').textContent = trigger.dataset.harga;
                    document.getElementById('modalStok').textContent = trigger.dataset.stok;
                    document.getElementById('modalDeskripsi').textContent = trigger.dataset.deskripsi;
                    document.getElementById('modalEditUrl').href = trigger.dataset.editUrl;

                    const imgEl = document.getElementById('modalGambar');
                    if (trigger.dataset.gambar) {
                        imgEl.src = trigger.dataset.gambar;
                        imgEl.alt = trigger.dataset.nama;
                        imgEl.classList.remove('d-none');
                    } else {
                        imgEl.classList.add('d-none');
                    }

                    detailModal.show();
                });
            });
        }
    });
</script>
@endpush