<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wawancara Shandika - Portal Pelatihan & Informasi</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Load CSS Custom & Slider -->
    <link rel="stylesheet" href="{{ asset('css/beranda.css') }}">
    <link rel="stylesheet" href="{{ asset('css/slider.css') }}">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-xl navbar-dark bg-dark sticky-top shadow-sm custom-navbar" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ url('/') }}">
                <i class="fas fa-layer-group me-2 text-warning"></i>
                <span>Shandika<span class="text-warning">Edu</span></span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto mb-2 mb-xl-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ url('/') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#tentang-kami">Tentang Kami</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="pelatihanDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Pelatihan
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark shadow border-secondary" aria-labelledby="pelatihanDropdown">
                            @forelse($programs as $program)
                            <li>
                                <a class="dropdown-item" href="#pelatihan-{{ $program->id }}">
                                    <i class="fas fa-code me-2 text-warning"></i>{{ $program->judul }}
                                </a>
                            </li>
                            @empty
                            <li><span class="dropdown-item text-muted">Belum ada program aktif</span></li>
                            @endforelse

                            <li>
                                <hr class="dropdown-divider border-secondary">
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('lihatsemuaprogramaktif') }}">Lihat Semua Program</a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#artikel">Artikel</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#aktivitas">Aktivitas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#kontak">Kontak</a>
                    </li>
                </ul>

                <!-- Bagian Kanan Navbar: Button Search & Hubungi Kami -->
                <div class="d-flex align-items-center gap-2 mt-3 mt-xl-0 nav-action-buttons">
                    <button type="button" class="btn btn-outline-light btn-sm px-3 py-2 d-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#searchModal" aria-label="Cari">
                        <i class="fas fa-search me-2"></i><span>Search</span>
                    </button>
                    <a href="#kontak" class="btn btn-warning btn-sm px-3 py-2 fw-bold text-dark d-flex align-items-center justify-content-center">
                        <i class="fas fa-headset me-2"></i><span>Hubungi Kami</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- MODAL SEARCH -->
    <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white border-secondary">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title" id="searchModalLabel"><i class="fas fa-search me-2 text-warning"></i>Pencarian</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="#" method="GET">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control bg-secondary text-white border-0" placeholder="Cari pelatihan, artikel, atau aktivitas..." required>
                            <button class="btn btn-warning fw-bold text-dark" type="submit">Cari</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION SLIDER 4 GAMBAR UNSPLASH -->
    <!-- SECTION SLIDER DINAMIS DARI DATABASE -->
    <header class="hero-section">
        <div class="custom-slider-container" id="heroSlider">
            <div class="slider-wrapper">
                @forelse($sliders as $index => $slider)
                <div class="slide {{ $index === 0 ? 'active' : '' }}" data-order="{{ $slider->order }}">
                    <img src="{{ asset('storage/' . $slider->image) }}" alt="{{ $slider->title }}">
                    <div class="slide-overlay"></div>
                    <div class="slide-caption">
                        @if(!empty($slider->badge))
                        <span class="badge bg-warning text-dark mb-2">{{ $slider->badge }}</span>
                        @endif

                        @if(!empty($slider->title))
                        <h3>{{ $slider->title }}</h3>
                        @endif

                        @if(!empty($slider->caption))
                        <p>{{ $slider->caption }}</p>
                        @endif

                        @if(!empty($slider->button_text))
                        <div class="mt-3">
                            <a href="{{ !empty($slider->button_url) ? url($slider->button_url) : '#' }}"
                                class="btn btn-warning fw-bold text-dark px-4 py-2 rounded-pill">
                                <i class="fa-solid fa-arrow-right me-2"></i>{{ $slider->button_text }}
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
                @empty
                <!-- Fallback jika data slider kosong -->
                <div class="slide active">
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=85" alt="Default Slider">
                    <div class="slide-overlay"></div>
                    <div class="slide-caption">
                        <span class="badge bg-warning text-dark mb-2">Informasi</span>
                        <h3>Selamat Datang di ShandikaEdu</h3>
                        <p>Portal pelatihan dan informasi terpercaya untuk pengembangan kompetensi Anda.</p>
                    </div>
                </div>
                @endforelse
            </div>

            <!-- Tombol Navigasi Manual -->
            <button type="button" class="slider-btn prev-btn" aria-label="Slide Sebelumnya">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <button type="button" class="slider-btn next-btn" aria-label="Slide Berikutnya">
                <i class="fa-solid fa-chevron-right"></i>
            </button>

            <!-- Indikator Dots & Progress Bar (digenerate otomatis oleh slider.js) -->
            <div class="slider-controls">
                <div class="dots-container" id="sliderDots"></div>
                <div class="slider-progress-container">
                    <div class="slider-progress-bar" id="sliderProgressBar"></div>
                </div>
            </div>
        </div>
    </header>

    <!-- TOP META BAR -->
    <section class="top-meta-header">
        <div class="page-container">
            <div class="meta-bar">
                <div class="meta-item">
                    <i class="fa-regular fa-calendar"></i>
                    <span>1 - 12 September 2025</span>
                </div>
                <div class="meta-item">
                    <i class="fa-regular fa-building"></i>
                    <span>Hotel Bumi Surabaya</span>
                </div>
                <div class="meta-item">
                    <i class="fa-solid fa-location-dot"></i>
                    <span>Yogyakarta</span>
                </div>
            </div>
        </div>
    </section>

    <!-- STICKY TAB NAVIGATION -->
    <nav class="sticky-tabs" id="stickyNav">
        <div class="page-container">
            <ul class="tab-list">
                <li><a href="#overview" class="tab-link active">Overview</a></li>
                <li><a href="#kurikulum" class="tab-link">Kurikulum</a></li>
                <li><a href="#persyaratan" class="tab-link">Persyaratan</a></li>
                <li><a href="#fasilitas" class="tab-link">Fasilitas</a></li>
                <li><a href="#training-method" class="tab-link">Training Method</a></li>
                <li><a href="#jadwal" class="tab-link">Jadwal</a></li>
            </ul>
        </div>
    </nav>

    <!-- MAIN CONTENT LAYOUT (2 Kolom Desktop, 1 Kolom Tablet & Mobile) -->
    <main class="main-wrapper">
        <div class="page-container">
            <div class="content-grid">

                <!-- KOLOM KIRI: KONTEN UTAMA -->
                <div class="left-column">

                    <!-- 1. Tentang Pelatihan -->
                    <section id="overview" class="content-section">
                        <h2 class="section-title">Tentang Pelatihan</h2>
                        <p class="section-desc">
                            Pekerjaan di ketinggian merupakan salah satu aktivitas berisiko tinggi yang sering kali menimbulkan kecelakaan kerja. Dalam upaya mengurangi risiko tersebut, Kementerian Ketenagakerjaan Republik Indonesia telah menerbitkan berbagai peraturan perundangan terkait keselamatan kerja pada kegiatan yang memiliki potensi bahaya jatuh dari ketinggian. Salah satu regulasi utama tersebut adalah Permenaker Nomor 9 Tahun 2016 tentang Keselamatan dan Kesehatan Kerja dalam Pekerjaan pada Ketinggian. Peraturan ini mengatur berbagai aspek penting, mulai dari prosedur kerja aman, penggunaan alat pelindung diri, hingga kewajiban pelatihan dan sertifikasi bagi tenaga kerja yang terlibat. Pelatihan Teknisi K3 pada Ketinggian tingkat 1 dirancang untuk membekali peserta dengan pengetahuan dan keterampilan praktis dalam menerapkan keselamatan kerja di ketinggian sesuai dengan regulasi yang berlaku. Melalui pelatihan ini, peserta diharapkan mampu mengidentifikasi potensi bahaya, melakukan penilaian risiko, serta melaksanakan pekerjaan pada ketinggian secara aman, efisien, dan sesuai prosedur standar. Dengan demikian, perusahaan dapat meningkatkan perlindungan tenaga kerja serta mendukung terciptanya budaya keselamatan dan kesehatan kerja (K3) yang berkelanjutan di lingkungan kerja.
                        </p>
                    </section>

                    <!-- 2. Modul yang Dipelajari (Accordion) -->
                    <section id="kurikulum" class="content-section">
                        <h2 class="section-title">Modul yang Dipelajari</h2>

                        <!-- Accordion 1 -->
                        <div class="accordion-card active">
                            <button type="button" class="accordion-header">
                                <span>Kelompok Dasar</span>
                                <i class="fa-solid fa-chevron-up accordion-icon"></i>
                            </button>
                            <div class="accordion-body">
                                <ul class="check-list">
                                    <li>
                                        <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                        <span>Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2 JP)</span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Accordion 2 -->
                        <div class="accordion-card active">
                            <button type="button" class="accordion-header">
                                <span>Kelompok Inti</span>
                                <i class="fa-solid fa-chevron-up accordion-icon"></i>
                            </button>
                            <div class="accordion-body">
                                <ul class="check-list">
                                    <li>
                                        <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                        <span>Identifikasi Bahaya dalam Kegiatan pada Ketinggian (2 JP)</span>
                                    </li>
                                    <li>
                                        <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                        <span>Alat Pelindung Diri (APD), Alat Pembatas Gerak, dan Alat Penahan Jatuh (4 JP)</span>
                                    </li>
                                    <li>
                                        <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                        <span>Teori dan Prinsip-Prinsip Faktor Jatuh (2 JP)</span>
                                    </li>
                                    <li>
                                        <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                        <span>Teknik dan Prosedur Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan (4 JP)</span>
                                    </li>
                                    <li>
                                        <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                        <span>Teknik dan Prosedur Bekerja dengan Posisi Miring (Work Positioning) dengan Sistem Mengunci Sendiri (Self-Locking) (4 JP)</span>
                                    </li>
                                    <li>
                                        <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                        <span>Teknik dan Prosedur Teknik Menaikkan dan Menurunkan Barang dengan Sistem Katrol (4 JP)</span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Accordion 3 -->
                        <div class="accordion-card active">
                            <button type="button" class="accordion-header">
                                <span>Kelompok Penunjang</span>
                                <i class="fa-solid fa-chevron-up accordion-icon"></i>
                            </button>
                            <div class="accordion-body">
                                <ul class="check-list">
                                    <li>
                                        <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                        <span>Teknik dan Prosedur Upaya Penyelamatan dalam Keadaan Darurat (2 JP)</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </section>

                    <!-- 3. Persyaratan Peserta -->
                    <section id="persyaratan" class="content-section">
                        <h2 class="section-title">Persyaratan Peserta</h2>
                        <div class="info-box-card">
                            <ul class="check-list">
                                <li>
                                    <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                    <span>KTP/Paspor atau Izin Kerja (khusus untuk warga negara asing)</span>
                                </li>
                                <li>
                                    <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                    <span>Berbadan sehat</span>
                                </li>
                                <li>
                                    <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                    <span>Berkelakuan baik</span>
                                </li>
                                <li>
                                    <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                    <span>Bekerja penuh di instansi yang bersangkutan</span>
                                </li>
                            </ul>
                        </div>
                    </section>

                    <!-- 4. Fasilitas -->
                    <section id="fasilitas" class="content-section">
                        <h2 class="section-title">Fasilitas</h2>
                        <div class="info-box-card">
                            <ul class="check-list">
                                <li>
                                    <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                    <span>Training Kit</span>
                                </li>
                                <li>
                                    <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                    <span>Module</span>
                                </li>
                                <li>
                                    <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                    <span>Sertifikat</span>
                                </li>
                                <li>
                                    <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                    <span>1x Makan Siang & 2x Coffee Break</span>
                                </li>
                                <li>
                                    <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                    <span>Souvenir</span>
                                </li>
                            </ul>
                        </div>
                    </section>

                    <!-- 5. Training Method -->
                    <section id="training-method" class="content-section">
                        <h2 class="section-title">Training Method</h2>
                        <div class="info-box-card">
                            <ul class="check-list">
                                <li>
                                    <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                    <span>Pre Test</span>
                                </li>
                                <li>
                                    <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                    <span>Presentation</span>
                                </li>
                                <li>
                                    <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                    <span>Discussion</span>
                                </li>
                                <li>
                                    <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                    <span>Case Study</span>
                                </li>
                                <li>
                                    <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                    <span>Post Test</span>
                                </li>
                                <li>
                                    <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                    <span>Evaluation</span>
                                </li>
                            </ul>
                        </div>
                    </section>

                    <!-- 6. Jadwal Pelatihan Tersedia -->
                    <section id="jadwal" class="content-section">
                        <h2 class="section-title">Jadwal Pelatihan Tersedia</h2>
                        <div class="table-responsive">
                            <table class="schedule-table">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Tempat</th>
                                        <th>Kota</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>10 - 15 Agustus 2025</td>
                                        <td>-</td>
                                        <td>Yogyakarta</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>

                </div>

                <!-- KOLOM KANAN: STICKY FORM PENDAFTARAN -->
                <aside class="right-column">
                    <div class="registration-card">
                        <form id="formPendaftaran" action="#" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="nama_lengkap">Nama Lengkap <span class="required">*</span></label>
                                <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap Anda" required>
                            </div>

                            <div class="form-group">
                                <label for="nama_perusahaan">Nama Perusahaan <span class="required">*</span></label>
                                <input type="text" id="nama_perusahaan" name="nama_perusahaan" placeholder="Masukkan nama perusahaan" required>
                            </div>

                            <div class="form-group">
                                <label for="email">Email <span class="required">*</span></label>
                                <input type="email" id="email" name="email" placeholder="Masukkan email Anda" required>
                            </div>

                            <div class="form-group">
                                <label for="no_hp">No. Hp <span class="required">*</span></label>
                                <input type="tel" id="no_hp" name="no_hp" placeholder="Masukkan nomor HP Anda" required>
                            </div>

                            <div class="form-group">
                                <label for="jenis_sertifikasi">Jenis Sertifikasi <span class="required">*</span></label>
                                <input type="text" id="jenis_sertifikasi" name="jenis_sertifikasi" placeholder="Masukkan jenis sertifikasi" required>
                            </div>

                            <div class="form-group">
                                <label for="pesan">Pesan <span class="required">*</span></label>
                                <input type="text" id="pesan" name="pesan" placeholder="Masukkan pesan" required>
                            </div>

                            <button type="submit" class="btn-submit">Daftar Pelatihan Sekarang</button>
                        </form>
                    </div>
                </aside>

            </div>
        </div>
    </main>

    <!-- RELATED TRAINING SECTION (Pelatihan yang Mungkin Anda Butuhkan) -->
    <section class="related-section" id="semua-pelatihan">
        <div class="page-container">
            <h2 class="section-title">Pelatihan yang Mungkin Anda Butuhkan</h2>

            <div class="related-slider-wrapper" id="relatedSlider">
                @forelse($programs ?? [] as $program)
                @php
                // Validasi path gambar (URL eksternal atau file upload storage)
                $gambar = $program->gambar
                ? (\Illuminate\Support\Str::startsWith($program->gambar, ['http://', 'https://'])
                ? $program->gambar
                : asset('storage/' . ltrim($program->gambar, '/')))
                : 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=300&q=80';
                @endphp

                <article class="related-card">
                    <div class="card-thumb">
                        <span class="badge-online">{{ $program->metode ?? 'Online' }}</span>
                        <img src="{{ $gambar }}" alt="{{ $program->judul ?? $program->nama_program ?? 'Pelatihan' }}">
                    </div>
                    <div class="card-info">
                        <h3 class="card-title">{{ $program->judul ?? $program->nama_program }}</h3>
                        <p class="card-meta">
                            <i class="fa-solid fa-location-dot"></i> {{ $program->lokasi ?? '-' }}
                        </p>
                        <p class="card-meta">
                            <i class="fa-regular fa-calendar"></i> {{ $program->tanggal ?? $program->tanggal_pelaksanaan ?? '-' }}
                        </p>
                    </div>
                </article>
                @empty
                <div class="empty-program" style="width: 100%; text-align: center; padding: 24px; color: #64748b; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px;">
                    <p>Belum ada program pelatihan aktif yang ditambahkan.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- FOOTER SECTION -->
    <footer class="main-footer" id="kontak">
        <div class="page-container">
            <div class="footer-grid">

                <!-- Brand & Alamat -->
                <div class="footer-brand">
                    <div class="footer-logo">
                        <span class="logo-top">Fresh</span>
                        <span class="logo-bottom">Consultant</span>
                    </div>
                    <h4 class="company-name">PT FRESH GALANG MANDIRI</h4>
                    <p class="company-address">
                        Jl. HOS. Cokroaminoto, Gg. Anggrek No. 32, Wirobrajan, Kec. Wirobrajan, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55252
                    </p>

                    <div class="footer-certs">
                        <div class="cert-group">
                            <span class="cert-label">Mitra Resmi:</span>
                            <div class="cert-badges">
                                <span class="badge-kemnaker">KEMNAKER RI</span>
                            </div>
                        </div>
                        <div class="cert-group">
                            <span class="cert-label">Tersertifikasi:</span>
                            <div class="cert-badges">
                                <span class="badge-iso">ISO 9001</span>
                                <span class="badge-iso">ISO 45001</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Navigasi -->
                <div class="footer-nav">
                    <h4 class="footer-heading">Navigasi</h4>
                    <ul>
                        <li><a href="{{ url('/') }}">Beranda</a></li>
                        <li><a href="#tentang-kami">Tentang Kami</a></li>
                        <li><a href="#kontak">Kontak</a></li>
                        <li><a href="#artikel">Artikel</a></li>
                        <li><a href="#aktivitas">Alumni</a></li>
                    </ul>
                </div>

                <!-- Butuh Bantuan -->
                <div class="footer-contact">
                    <h4 class="footer-heading">Butuh Bantuan?</h4>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fa-brands fa-whatsapp"></i>
                        </div>
                        <div>
                            <span class="contact-label">Kontak</span>
                            <a href="tel:087838829688" class="contact-value">0878 3882 9688</a>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fa-regular fa-envelope"></i>
                        </div>
                        <div>
                            <span class="contact-label">Email</span>
                            <a href="mailto:freshconsultant@yahoo.com" class="contact-value">freshconsultant@yahoo.com</a>
                        </div>
                    </div>
                </div>

            </div>

            <div class="footer-bottom">
                <p class="mb-0">Copyright 2024 PT FRESH GALANG MANDIRI</p>
                <div class="social-links">
                    <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="#" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- File JS Custom & Slider -->
    <script src="{{ asset('js/beranda.js') }}"></script>
    <script src="{{ asset('js/slider.js') }}"></script>
</body>

</html>