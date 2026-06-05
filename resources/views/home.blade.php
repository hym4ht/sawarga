<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desa Digital SAWARGA</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>
<body>

    <!-- ==================== NAVBAR ==================== -->
    <nav class="navbar">
        <div class="container navbar-container">
            <div class="navbar-logo">
                <a href="{{ url('/') }}">SAWARGA</a>
            </div>
            
            <ul class="navbar-nav">
                <li><a href="{{ url('/') }}" class="active">Beranda</a></li>
                <li><a href="{{ url('/layanan-surat') }}">Layanan <i class="fa-solid fa-chevron-down fa-xs"></i></a></li>
                <li><a href="{{ url('/statistik') }}">Statistik</a></li>
                <li><a href="{{ url('/umkm') }}">UMKM</a></li>
                <li><a href="{{ url('/berita') }}">Berita</a></li>
                <li><a href="{{ url('/galeri') }}">Galeri</a></li>
            </ul>
            
            <div class="navbar-actions">
                <button class="btn-search"><i class="fa-solid fa-search"></i></button>
                <a href="{{ url('/login') }}" class="btn btn-primary btn-masuk">Masuk</a>
            </div>
        </div>
    </nav>

    <!-- ==================== HERO SECTION ==================== -->
    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="container hero-container">
            <div class="hero-content">
                <div class="hero-badge">PORTAL RESMI DESA DIGITAL</div>
                <h1 class="hero-title">
                    Selamat Datang di<br>
                    Desa Digital<br>
                    <span class="text-gradient">SAWARGA</span>
                </h1>
                <p class="hero-subtitle">
                    Membangun kemajuan desa melalui digitalisasi layanan publik<br>
                    yang transparan, cepat, dan terintegrasi untuk seluruh warga.
                </p>
                <div class="hero-buttons">
                    <a href="#" class="btn btn-white">Mulai Sekarang <i class="fa-solid fa-arrow-right"></i></a>
                    <a href="#" class="btn btn-outline-white">Pelajari Selengkapnya</a>
                </div>
            </div>
        </div>
        
        <!-- Chat widget icon -->
        <div class="chat-widget">
            <i class="fa-solid fa-comment-dots"></i>
            <span class="chat-badge">1</span>
        </div>
    </section>

    <!-- ==================== LAYANAN UNGGULAN ==================== -->
    <section class="services">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Layanan Unggulan</h2>
                <p class="section-subtitle">Solusi cerdas untuk efisiensi birokrasi dan kemudahan<br>akses informasi publik.</p>
            </div>
            
            <div class="services-grid">
                <!-- Card 1 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fa-regular fa-file-lines"></i>
                    </div>
                    <h3 class="service-title">Layanan Surat</h3>
                    <p class="service-desc">Urus berbagai surat keterangan kependudukan secara mandiri dari rumah.</p>
                    <a href="#" class="service-link">Mulai Pengajuan <i class="fa-solid fa-arrow-right fa-sm"></i></a>
                </div>
                
                <!-- Card 2 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>
                    <h3 class="service-title">Pengaduan</h3>
                    <p class="service-desc">Sampaikan aspirasi dan laporan infrastruktur desa untuk tindak lanjut cepat.</p>
                    <a href="#" class="service-link">Buat Laporan <i class="fa-solid fa-arrow-right fa-sm"></i></a>
                </div>
                
                <!-- Card 3 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fa-solid fa-kit-medical"></i>
                    </div>
                    <h3 class="service-title">Posyandu</h3>
                    <p class="service-desc">Pantau tumbuh kembang anak dan jadwal imunisasi rutin di wilayah Anda.</p>
                    <a href="#" class="service-link">Cek Jadwal <i class="fa-solid fa-arrow-right fa-sm"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== STRUKTUR ORGANISASI ==================== -->
    <section class="organization">
        <div class="container">
            <h2 class="section-title text-center">Struktur Organisasi Desa</h2>
            
            <div class="org-chart">
                <!-- Kepala Desa -->
                <div class="org-node org-node-top">
                    <div class="org-avatar">
                        <img src="https://i.pravatar.cc/150?img=11" alt="H. Ahmad Fauzi">
                    </div>
                    <h4 class="org-name">H. Ahmad Fauzi</h4>
                    <span class="org-position text-green">KEPALA DESA</span>
                </div>
                
                <!-- Connecting Lines -->
                <div class="org-lines">
                    <div class="line-vertical"></div>
                </div>
                
                <!-- Staff -->
                <div class="org-staff-row">
                    <div class="org-card">
                        <img src="https://i.pravatar.cc/150?img=5" alt="Siti Rahayu" class="org-card-avatar">
                        <div class="org-card-info">
                            <h5 class="org-card-name">Siti Rahayu., S.E.</h5>
                            <span class="org-card-title">Sekretaris Desa</span>
                        </div>
                    </div>
                    
                    <div class="org-card">
                        <img src="https://i.pravatar.cc/150?img=8" alt="Budi Santoso" class="org-card-avatar">
                        <div class="org-card-info">
                            <h5 class="org-card-name">Budi Santoso</h5>
                            <span class="org-card-title">Bendahara Desa</span>
                        </div>
                    </div>
                    
                    <div class="org-card">
                        <img src="https://i.pravatar.cc/150?img=9" alt="Dr. Linda Maya" class="org-card-avatar">
                        <div class="org-card-info">
                            <h5 class="org-card-name">Dr. Linda Maya</h5>
                            <span class="org-card-title">Kasi Perencanaan</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-40">
                <a href="#" class="btn btn-outline-primary">Lihat Selengkapnya</a>
            </div>
        </div>
    </section>

    <!-- ==================== TRANSPARANSI ==================== -->
    <section class="transparency">
        <div class="container">
            <div class="transparency-header">
                <div class="transparency-title-wrapper">
                    <h2 class="section-title">Transparansi Kependudukan</h2>
                    <p class="section-subtitle">Data kependudukan terbaru yang diperbarui secara real-time untuk<br>mendukung tata kelola desa yang akuntabel.</p>
                </div>
                <div class="transparency-stats-header">
                    <div class="stat-number">
                        <h3 class="number">4,281</h3>
                        <span class="label">TOTAL PENDUDUK</span>
                    </div>
                    <div class="stat-number stat-green">
                        <h3 class="number">1,142</h3>
                        <span class="label">TOTAL KK</span>
                    </div>
                </div>
            </div>
            
            <div class="transparency-grid">
                <!-- Bar Chart Card -->
                <div class="chart-card">
                    <div class="chart-header">
                        <i class="fa-solid fa-chart-simple"></i>
                        <h4>Distribusi Kelompok Usia</h4>
                    </div>
                    <div class="bar-chart-container">
                        <!-- Custom CSS Bar Chart -->
                        <div class="bar-group">
                            <div class="bar" style="height: 17%; background-color: var(--primary);"></div>
                            <span class="bar-label">0-15th<br><b>17.2%</b></span>
                        </div>
                        <div class="bar-group">
                            <div class="bar" style="height: 66%; background-color: var(--primary);"></div>
                            <span class="bar-label">16-59th<br><b>66.4%</b></span>
                        </div>
                        <div class="bar-group">
                            <div class="bar" style="height: 16%; background-color: var(--primary);"></div>
                            <span class="bar-label">60+ th<br><b>16.4%</b></span>
                        </div>
                    </div>
                </div>
                
                <!-- Donut Chart Card -->
                <div class="chart-card">
                    <div class="chart-header">
                        <h4>Sebaran Gender</h4>
                    </div>
                    <div class="donut-chart-container">
                        <div class="donut-chart">
                            <div class="donut-center">
                                <h3>52%</h3>
                                <span>PRIA</span>
                            </div>
                        </div>
                    </div>
                    <div class="gender-stats">
                        <div class="gender-pill">
                            <span class="gender-dot" style="background-color: var(--primary);"></span>
                            <div class="gender-text">
                                <span class="gender-label">PRIA</span>
                                <b>2,228</b>
                            </div>
                        </div>
                        <div class="gender-pill">
                            <span class="gender-dot" style="background-color: var(--green);"></span>
                            <div class="gender-text">
                                <span class="gender-label">WANITA</span>
                                <b>2,053</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== FOOTER ==================== -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                
                <!-- Brand -->
                <div class="footer-brand">
                    <h3 class="footer-logo">SAWARGA</h3>
                    <p class="footer-desc">
                        Solusi terpadu untuk pelayanan publik<br>
                        Desa yang mandiri, cerdas, dan<br>
                        terstruktur. Melayani dengan integritas,<br>
                        sepenuh hati.
                    </p>
                    <div class="social-links">
                        <a href="#"><i class="fa-solid fa-earth-americas"></i></a>
                        <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    </div>
                </div>
                
                <!-- Navigation -->
                <div class="footer-links">
                    <h4>Navigasi</h4>
                    <ul>
                        <li><a href="#">Kebijakan Privasi</a></li>
                        <li><a href="#">Syarat & Ketentuan</a></li>
                        <li><a href="#">Kontak Kami</a></li>
                        <li><a href="#">Peta Wilayah</a></li>
                    </ul>
                </div>
                
                <!-- Contact -->
                <div class="footer-contact">
                    <h4>Kontak Kami</h4>
                    <ul>
                        <li>
                            <i class="fa-solid fa-location-dot"></i>
                            <span>Jl. Raya Desa No. 1, Kec. Digital,<br>Kab. Inovasi</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-phone"></i>
                            <span>+62 21 1234 5678</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-envelope"></i>
                            <span>kontak@sawargadesa.id</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Map -->
                <div class="footer-map">
                    <h4>Peta Wilayah</h4>
                    <!-- Random map snapshot as placeholder -->
                    <div class="map-container">
                        <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?auto=format&fit=crop&w=300&q=80" alt="Peta Wilayah">
                    </div>
                </div>
                
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2024 SAWARGA Digital Commons. Melayani dengan integritas.</p>
                <div class="footer-system">
                    <span class="dot"></span> SISTEM INFORMASI
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
