<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LPK MITRA SAURI - Lembaga Pelatihan Kerja Perhotelan &amp; Bahasa Profesional Medan</title>
    <meta name="description"
        content="LPK MITRA SAURI adalah lembaga pelatihan kerja profesional di Medan dengan program perhotelan, restoran, bar, MICE, bahasa Inggris dan Mandarin.">
    <meta name="author" content="LPK MITRA SAURI">
    <meta name="robots" content="index, follow">

    <link rel="icon" href="{{ asset('asset/msuri.png') }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('asset/msuri.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    @vite('resources/css/style.css')

</head>

<body>

    {{-- WhatsApp Float --}}
    <a href="https://wa.me/6281344923073" class="whatsapp-float" target="_blank" title="Chat WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#home">
                <img src="{{ asset('asset/logosauri.png') }}" alt="Logo LPK MITRA SAURI" class="logo me-2"
                    width="180">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#program">Program</a></li>
                    <li class="nav-item"><a class="nav-link" href="#galeri">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12 hero-content mt-5">
                    <h1 class="hero-title">Wujudkan Karir Impian Anda Bersama LPK MITRA SAURI</h1>
                    <p class="hero-subtitle">Lembaga pelatihan kerja profesional dengan program berkualitas untuk
                        mengembangkan kompetensi di bidang perhotelan, kuliner, dan bahasa internasional</p>

                    <nav aria-label="Social Media LPK MITRA SAURI" class="social-media-hero mb-4">
                        <a href="https://www.instagram.com/mitrasauri?utm_source=qr&igsh=MTZvMHdka3A5b3JvNQ=="
                            target="_blank" rel="noopener noreferrer" class="social-icon instagram" title="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="https://youtube.com/@mitrasauri1459?si=ld3OVnF-FpWaP4xG" target="_blank"
                            rel="noopener noreferrer" class="social-icon youtube" title="YouTube">
                            <i class="bi bi-youtube"></i>
                        </a>
                        <a href="https://www.facebook.com/share/1BzZFZ1iYp/" target="_blank" rel="noopener noreferrer"
                            class="social-icon facebook" title="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                    </nav>

                    <div class="text-center text-lg-start">
                        <button class="btn btn-cta"
                            onclick="document.getElementById('program').scrollIntoView({behavior:'smooth'})">
                            Lihat Program Kami
                            <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </div>
                </div>

                <div class="col-lg-6 col-md-12 hero-image text-center">
                    <div id="heroLottie" style="max-width: 500px; margin: auto;" role="img"
                        aria-label="Animasi ilustrasi pelatihan kerja"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- Partners Section --}}
    <section class="partners-section">
        <div class="container">
            <div class="text-center mb-5">
                <p class="section-subtitle">Bekerja sama dengan perusahaan terkemuka untuk peluang karir terbaik</p>
            </div>
            <div class="partners-logos">
                <div class="partner-logo">
                    <img src="{{ asset('asset/anara.png') }}" alt="Anara">
                </div>
                <div class="partner-logo">
                    <img src="{{ asset('asset/flamingo.png') }}" alt="Flamingo">
                </div>
                <div class="partner-logo">
                    <img src="{{ asset('asset/grandcentral.png') }}" alt="Grand Central">
                </div>
                <div class="partner-logo">
                    <img src="{{ asset('asset/grandkanaya.png') }}" alt="Grand Kanaya">
                </div>
                <div class="partner-logo">
                    <img src="{{ asset('asset/harpper.png') }}" alt="Harper">
                </div>
                <div class="partner-logo">
                    <img src="{{ asset('asset/hometon.png') }}" alt="Hometon">
                </div>
                <div class="partner-logo">
                    <img src="{{ asset('asset/ixora.png') }}" alt="Ixora">
                </div>
                <div class="partner-logo">
                    <img src="{{ asset('asset/jwmarriot.png') }}" alt="JW Marriott">
                </div>
                <div class="partner-logo">
                    <img src="{{ asset('asset/kinta riverftont.png') }}" alt="Kinta Riverfront">
                </div>
                <div class="partner-logo">
                    <img src="{{ asset('asset/pintar.png') }}" alt="Pintar">
                </div>
                <div class="partner-logo">
                    <img src="{{ asset('asset/poloniahotel.png') }}" alt="Polonia">
                </div>
                <div class="partner-logo">
                    <img src="{{ asset('asset/putramulia.png') }}" alt="Putra Mulia">
                </div>
                <div class="partner-logo">
                    <img src="{{ asset('asset/red rock hotel.png') }}" alt="Red Rock">
                </div>
                <div class="partner-logo">
                    <img src="{{ asset('asset/scott.png') }}" alt="Scott">
                </div>
                <div class="partner-logo">
                    <img src="{{ asset('asset/singaporehotel.png') }}" alt="Singapore Hotel">
                </div>
                <div class="partner-logo">
                    <img src="{{ asset('asset/sunway hotel.png') }}" alt="Sunway">
                </div>
                {{-- Duplicate untuk seamless scroll loop --}}
                <div class="partner-logo">
                    <img src="{{ asset('asset/anara.png') }}" alt="Anara">
                </div>
                <div class="partner-logo">
                    <img src="{{ asset('asset/flamingo.png') }}" alt="Flamingo">
                </div>
                <div class="partner-logo">
                    <img src="{{ asset('asset/grandcentral.png') }}" alt="Grand Central">
                </div>
                <div class="partner-logo">
                    <img src="{{ asset('asset/grandkanaya.png') }}" alt="Grand Kanaya">
                </div>
                <div class="partner-logo">
                    <img src="{{ asset('asset/harpper.png') }}" alt="Harper">
                </div>
                <div class="partner-logo">
                    <img src="{{ asset('asset/hometon.png') }}" alt="Hometon">
                </div>
                <div class="partner-logo">
                    <img src="{{ asset('asset/ixora.png') }}" alt="Ixora">
                </div>
                <div class="partner-logo">
                    <img src="{{ asset('asset/jwmarriot.png') }}" alt="JW Marriott">
                </div>
            </div>
        </div>
    </section>

    {{-- About Section --}}
    <section id="tentang" class="about-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">
                    <h2 class="section-title-tentang">Tentang Kami</h2>
                    <p class="section-subtitle">Mitra Terpercaya untuk Pengembangan Karir Anda</p>
                    <p class="text-muted mb-4" style="line-height: 1.8;">
                        LPK MITRA SAURI adalah lembaga pelatihan kerja yang berkomitmen untuk menghasilkan tenaga kerja
                        profesional dan kompeten. Dengan pengalaman bertahun-tahun, kami telah meluluskan ribuan peserta
                        yang kini berkarir di berbagai industri hospitality dan jasa di dalam maupun luar negeri.
                    </p>
                    <p class="text-muted" style="line-height: 1.8;">
                        Kami menyediakan program pelatihan yang terstruktur, instruktur berpengalaman, serta fasilitas
                        modern untuk memastikan setiap peserta mendapatkan pembelajaran yang optimal dan siap bersaing
                        di dunia kerja.
                    </p>
                </div>
                <div class="col-lg-6 col-md-12">
                    <div class="row g-4">
                        <div class="col-6">
                            <div class="text-center p-4 bg-light rounded">
                                <h3 class="fw-bold" style="color: var(--secondary-color); font-size: 2.5rem;">1000+
                                </h3>
                                <p class="mb-0 text-muted">Lulusan Sukses</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-4 bg-light rounded">
                                <h3 class="fw-bold" style="color: var(--secondary-color); font-size: 2.5rem;">15+</h3>
                                <p class="mb-0 text-muted">Tahun Pengalaman</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-4 bg-light rounded">
                                <h3 class="fw-bold" style="color: var(--secondary-color); font-size: 2.5rem;">6</h3>
                                <p class="mb-0 text-muted">Program Unggulan</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-4 bg-light rounded">
                                <h3 class="fw-bold" style="color: var(--secondary-color); font-size: 2.5rem;">95%</h3>
                                <p class="mb-0 text-muted">Tingkat Penempatan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Article Section --}}
    <section id="artikel" class="article-section py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Artikel & Informasi</h2>
                <p class="section-subtitle">
                    Informasi pelatihan, tips karir, dan peluang kerja untuk masa depan profesional Anda
                </p>

            </div>

            <div class="row g-4" id="articleContainer">

                @forelse($articles as $index => $article)
                    <div class="col-md-6 col-lg-4 article-item article-hidden">

                        <div class="article-card">
                            <div class="article-img">
                                <img src="{{ asset('storage/' . $article->thumbnail) }}"
                                    alt="{{ $article->title }}">

                                <span class="article-badge">
                                    {{ ucfirst($article->category ?? 'Artikel') }}
                                </span>
                            </div>

                            <div class="article-content">
                                <div class="article-meta">
                                    <i class="bi bi-calendar3"></i>
                                    {{ $article->published_at?->format('d F Y') }}
                                </div>

                                <h5 class="article-title">
                                    {{ $article->title }}
                                </h5>

                                <p class="article-excerpt">
                                    {{ \Illuminate\Support\Str::limit($article->excerpt, 80) }}
                                </p>

                                <a href="{{ route('detail.artikel', $article->slug) }}" class="article-link">
                                    Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                @empty
                    <p class="text-center">Belum ada artikel</p>
                @endforelse

            </div>

            {{-- BUTTON --}}
            <div class="text-center mt-5">
                <button id="loadMoreBtn" class="btn btn-cta me-2">
                    Lihat Lebih Banyak
                </button>

                <button id="showLessBtn" class="btn btn-secondary" style="display:none;">
                    Lihat Lebih Sedikit
                </button>
            </div>

        </div>
    </section>


    {{-- Banner --}}
    <div class="container">
        <img src="{{ asset('asset/banner mitra sauri.webp') }}" class="banner-img mb-5" alt="Banner Mitra Sauri">
    </div>

    {{-- Programs Section --}}
    <section id="program" class="programs-section py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Program Pelatihan Kami</h2>
                <p class="section-subtitle">Program berbasis kompetensi untuk menyiapkan Anda siap kerja di industri
                    profesional</p>
            </div>
            <div class="row g-4">

                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card program-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="program-icon mb-3">
                                <i class="bi bi-building"></i>
                            </div>
                            <h5 class="card-title">Perhotelan</h5>
                            <p class="card-text">Pelatihan berbasis standar industri untuk mencetak tenaga profesional
                                perhotelan yang siap kerja dan berdaya saing.</p>
                            <a href="{{ route('perhotelan') }}" class="btn btn-program mt-3">
                                <span>Lihat Detail</span>
                                <i class="bi bi-arrow-right-circle"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card program-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="program-icon mb-3">
                                <i class="bi bi-shop"></i>
                            </div>
                            <h5 class="card-title">Restoran</h5>
                            <p class="card-text">Program pelatihan food service dan operasional restoran dengan praktik
                                langsung di lingkungan profesional.</p>
                            <a href="#" class="btn btn-program mt-3">
                                <span>Lihat Detail</span>
                                <i class="bi bi-arrow-right-circle"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card program-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="program-icon mb-3">
                                <i class="bi bi-cup-straw"></i>
                            </div>
                            <h5 class="card-title">Bar</h5>
                            <p class="card-text">Pelatihan bartending dan beverage service untuk membentuk bartender
                                profesional bersertifikat.</p>
                            <a href="#" class="btn btn-program mt-3">
                                <span>Lihat Detail</span>
                                <i class="bi bi-arrow-right-circle"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card program-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="program-icon mb-3">
                                <i class="bi bi-calendar-event"></i>
                            </div>
                            <h5 class="card-title">MICE</h5>
                            <p class="card-text">Pelatihan Meeting, Incentive, Convention, dan Exhibition untuk
                                manajemen event skala nasional dan internasional.</p>
                            <a href="#" class="btn btn-program mt-3">
                                <span>Lihat Detail</span>
                                <i class="bi bi-arrow-right-circle"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card program-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="program-icon mb-3">
                                <i class="bi bi-translate"></i>
                            </div>
                            <h5 class="card-title">Bahasa Inggris</h5>
                            <p class="card-text">Program Bahasa Inggris khusus hospitality dan bisnis untuk
                                meningkatkan kemampuan komunikasi internasional.</p>
                            <a href="#" class="btn btn-program mt-3">
                                <span>Lihat Detail</span>
                                <i class="bi bi-arrow-right-circle"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card program-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="program-icon mb-3">
                                <i class="bi bi-chat-quote"></i>
                            </div>
                            <h5 class="card-title">Bahasa Mandarin</h5>
                            <p class="card-text">Pelatihan Bahasa Mandarin dari dasar hingga lanjutan untuk kebutuhan
                                profesional dan industri pariwisata.</p>
                            <a href="#" class="btn btn-program mt-3">
                                <span>Lihat Detail</span>
                                <i class="bi bi-arrow-right-circle"></i>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Gallery Section --}}
    <section id="galeri" class="gallery-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Galeri Kegiatan</h2>
                <p class="section-subtitle">Dokumentasi kegiatan pelatihan dan pencapaian peserta kami</p>
            </div>
            <div class="gallery-grid" id="galleryContainer">

                @foreach ($galleries as $index => $gallery)
                    <article class="gallery-item gallery-hidden">
                        <img src="{{ asset('storage/' . $gallery->image) }}" loading="lazy">
                        <div class="gallery-overlay"></div>
                    </article>
                @endforeach

            </div>

            <div class="text-center mt-5">
                <button id="loadMoreGallery" class="btn btn-cta me-2">
                    Lihat Lebih Banyak
                </button>

                <button id="showLessGallery" class="btn btn-secondary" style="display:none;">
                    Lihat Lebih Sedikit
                </button>
            </div>



        </div>
    </section>


    {{-- Lightbox --}}
    <div id="lightbox" class="lightbox" onclick="closeLightbox()">
        <span class="lightbox-close">&times;</span>
        <button class="lightbox-nav lightbox-prev" onclick="event.stopPropagation(); navigateLightbox(-1)">
            <i class="bi bi-chevron-left"></i>
        </button>
        <button class="lightbox-nav lightbox-next" onclick="event.stopPropagation(); navigateLightbox(1)">
            <i class="bi bi-chevron-right"></i>
        </button>
        <div class="lightbox-content" onclick="event.stopPropagation()">
            <img id="lightbox-img" src="" alt="">
            <div class="lightbox-info">
                <h4 id="lightbox-title" class="lightbox-caption-title"></h4>
                <p id="lightbox-desc" class="lightbox-caption"></p>
            </div>
        </div>
    </div>

    {{-- Features Section --}}
    <section class="features-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Keunggulan Kami</h2>
                <p class="section-subtitle">Mengapa memilih LPK MITRA SAURI?</p>
            </div>
            <div class="row g-4">

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="bi bi-award"></i>
                        </div>
                        <h6 class="feature-title">Bersertifikat Resmi</h6>
                        <p class="feature-text">Sertifikat pelatihan yang diakui industri dan pemerintah</p>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <h6 class="feature-title">Instruktur Berpengalaman</h6>
                        <p class="feature-text">Tenaga pengajar profesional dan praktisi industri</p>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="bi bi-gear"></i>
                        </div>
                        <h6 class="feature-title">Fasilitas Modern</h6>
                        <p class="feature-text">Ruang kelas dan peralatan praktik yang lengkap</p>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="bi bi-briefcase"></i>
                        </div>
                        <h6 class="feature-title">Bantuan Penempatan Kerja</h6>
                        <p class="feature-text">Dukungan job placement dan networking industri</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="cta-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10">
                    <h2 class="cta-title">Siap Memulai Perjalanan Karir Anda?</h2>
                    <p class="cta-text">Bergabunglah dengan ribuan alumni sukses kami dan raih kesempatan karir yang
                        lebih baik</p>
                    <button class="btn btn-cta-white"
                        onclick="document.getElementById('kontak').scrollIntoView({behavior:'smooth'})">
                        Hubungi Kami Sekarang <i class="bi bi-telephone ms-2"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer id="kontak" class="footer">
        <div class="container">
            <div class="row g-4">

                <div class="col-lg-4 col-md-6">
                    <h2 class="footer-title">LPK MITRA SAURI</h2>
                    <p class="text-white-50">Lembaga Pelatihan Kerja profesional untuk pengembangan SDM berkualitas di
                        bidang hospitality dan bahasa internasional.</p>
                    <nav aria-label="Social Media Links Footer" class="social-media-footer mt-4">
                        <a href="https://www.instagram.com/mitrasauri?utm_source=qr&igsh=MTZvMHdka3A5b3JvNQ=="
                            target="_blank" rel="noopener noreferrer" class="social-footer-icon"
                            aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="https://youtube.com/@mitrasauri1459?si=ld3OVnF-FpWaP4xG" target="_blank"
                            rel="noopener noreferrer" class="social-footer-icon" aria-label="YouTube">
                            <i class="bi bi-youtube"></i>
                        </a>
                        <a href="https://www.facebook.com/share/1BzZFZ1iYp/" target="_blank"
                            rel="noopener noreferrer" class="social-footer-icon" aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                    </nav>
                </div>

                <div class="col-lg-4 col-md-6">
                    <h2 class="footer-title">Kontak Kami</h2>
                    <address class="mb-3">
                        <i class="bi bi-geo-alt-fill footer-icon"></i>
                        <span class="text-white-50">Jl. Pendidikan No. 123, Medan, Sumatera Utara</span>
                    </address>
                    <div class="mb-3">
                        <i class="bi bi-envelope-fill footer-icon"></i>
                        <a href="mailto:info@mitrasauri.com" class="footer-link d-inline">info@mitrasauri.com</a>
                    </div>
                    <div>
                        <i class="bi bi-telephone-fill footer-icon"></i>
                        <a href="tel:+6281344923073" class="footer-link d-inline">+62 813-4492-3073</a>
                    </div>
                </div>

                <nav class="col-lg-4 col-md-6" aria-label="Footer Navigation">
                    <h2 class="footer-title">Link Cepat</h2>
                    <a href="#home" class="footer-link">Home</a>
                    <a href="#program" class="footer-link">Program Pelatihan</a>
                    <a href="#tentang" class="footer-link">Tentang Kami</a>
                    <a href="#galeri" class="footer-link">Galeri</a>
                    <a href="#kontak" class="footer-link">Kontak</a>
                </nav>

            </div>

            <div class="footer-bottom">
                <p class="mb-0">
                    &copy; 2026 LPK MITRA SAURI. All Rights Reserved. |
                    <a href="#" class="text-white-50" style="text-decoration: none;">Privacy Policy</a> |
                    <a href="#" class="text-white-50" style="text-decoration: none;">Terms of Service</a>
                </p>
            </div>
        </div>
    </footer>

    {{-- JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>

    <script>
        // artikel load more logic
        document.addEventListener('DOMContentLoaded', function() {

            const items = document.querySelectorAll('.article-item');
            const loadMoreBtn = document.getElementById('loadMoreBtn');
            const showLessBtn = document.getElementById('showLessBtn');

            let initial = 3;
            let visible = initial;

            function updateView() {
                items.forEach((item, index) => {
                    if (index < visible) {
                        item.style.display = 'block';
                        setTimeout(() => item.classList.add('show'), 50);
                    } else {
                        item.style.display = 'none';
                        item.classList.remove('show');
                    }
                });

                loadMoreBtn.style.display = visible >= items.length ? 'none' : 'inline-block';
                showLessBtn.style.display = visible > initial ? 'inline-block' : 'none';
            }

            updateView();

            loadMoreBtn.addEventListener('click', () => {
                visible += 3;
                updateView();
            });

            showLessBtn.addEventListener('click', () => {
                visible = initial;
                updateView();

                document.getElementById('artikel').scrollIntoView({
                    behavior: 'smooth'
                });
            });

        });

        // galeri load more logic
        const items = document.querySelectorAll('.gallery-item');
        const loadMoreBtn = document.getElementById('loadMoreGallery');
        const showLessBtn = document.getElementById('showLessGallery');

        let initial = 8;
        let visible = initial;

        function updateView() {
            items.forEach((item, index) => {
                if (index < visible) {
                    item.style.display = 'block';

                    setTimeout(() => {
                        item.classList.add('show');
                    }, 50);
                } else {
                    item.style.display = 'none';
                    item.classList.remove('show');
                }
            });

            // tombol logic (pakai safety biar ga error)
            if (loadMoreBtn) {
                loadMoreBtn.style.display =
                    visible >= items.length ? 'none' : 'inline-block';
            }

            if (showLessBtn) {
                showLessBtn.style.display =
                    visible > initial ? 'inline-block' : 'none';
            }
        }

        // initial render
        updateView();

        // load more
        if (loadMoreBtn) {
            loadMoreBtn.addEventListener('click', () => {
                visible += 4;
                updateView();
            });
        }

        // show less
        if (showLessBtn) {
            showLessBtn.addEventListener('click', () => {
                visible = initial;
                updateView();

                document.getElementById('galeri').scrollIntoView({
                    behavior: 'smooth'
                });
            });
        }

        // Lottie animation
        lottie.loadAnimation({
            container: document.getElementById('heroLottie'),
            renderer: 'svg',
            loop: true,
            autoplay: true,
            path: '{{ asset('asset/animasi.json') }}'
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            var navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });


        var galleryData = [{
                img: 'https://lh3.googleusercontent.com/proxy/847sKUiJlySfwO9xdJnIpT-4XfvOS76Ej7jJMSqAx4NmSN2uMXE4ztPqyzWE49XybCqmLE9T78Wpr0TfKL6NI9KDqyfzyGLJISdhyKLqwzapPrqmtTovOXa1NDeQFjI_PdzXXvBIyh95E9K1m9fvRQ2f8WlFgk8EHjWE0g=s680-w680-h510-rw',
                title: 'Pelatihan Perhotelan',
                desc: 'Praktik housekeeping dan room service'
            },
            {
                img: "{{ asset('asset/WhatsApp Image 2026-02-05 at 13.15.13 (3).jpeg') }}",
                title: 'Pelatihan Restoran',
                desc: 'Table setting dan food service training'
            },
            {
                img: "{{ asset('asset/WhatsApp Image 2026-02-05 at 13.15.16.jpeg') }}",
                title: 'Bartending Class',
                desc: 'Praktik cocktail mixing dan presentation'
            },
            {
                img: "{{ asset('asset/WhatsApp Image 2026-02-05 at 13.15.16 (1).jpeg') }}",
                title: 'Kelas Bahasa',
                desc: 'Pelatihan bahasa Inggris dan Mandarin'
            },
            {
                img: "{{ asset('asset/WhatsApp Image 2026-02-05 at 13.15.16 (2).jpeg') }}",
                title: 'Wisuda Peserta',
                desc: 'Kelulusan batch ke-45'
            },
            {
                img: "{{ asset('asset/WhatsApp Image 2026-02-05 at 13.15.11 (1).jpeg') }}",
                title: 'Fasilitas Training',
                desc: 'Ruang kelas modern dan nyaman'
            },
            {
                img: "{{ asset('asset/WhatsApp Image 2026-02-05 at 13.15.11 (2).jpeg') }}",
                title: 'Praktik Kuliner',
                desc: 'Pelatihan kuliner dan F&B service'
            },
            {
                img: "{{ asset('asset/WhatsApp Image 2026-02-05 at 13.15.12 (1).jpeg') }}",
                title: 'Sertifikasi Peserta',
                desc: 'Penyerahan sertifikat kompetensi'
            }
        ];

        var currentLightboxIndex = 0;

        function openLightbox(index) {
            currentLightboxIndex = index;
            updateLightboxContent();
            document.getElementById('lightbox').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        function navigateLightbox(direction) {
            currentLightboxIndex += direction;
            if (currentLightboxIndex < 0) {
                currentLightboxIndex = galleryData.length - 1;
            } else if (currentLightboxIndex >= galleryData.length) {
                currentLightboxIndex = 0;
            }
            updateLightboxContent();
        }

        function updateLightboxContent() {
            document.getElementById('lightbox-img').src = galleryData[currentLightboxIndex].img;
            document.getElementById('lightbox-title').textContent = galleryData[currentLightboxIndex].title;
            document.getElementById('lightbox-desc').textContent = galleryData[currentLightboxIndex].desc;
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') navigateLightbox(-1);
            if (e.key === 'ArrowRight') navigateLightbox(1);
        });

        document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                var target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>

</body>

</html>
