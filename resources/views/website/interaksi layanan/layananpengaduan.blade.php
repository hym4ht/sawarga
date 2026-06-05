<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan E-Lapor - SAWARGA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/pengaduan.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    {{-- ==================== NAVBAR ==================== --}}
    @include('website.component.navbar')

    <!-- ==================== HERO LAYANAN ==================== -->
    <section class="hero-pengaduan">
        <div class="container hero-container">
            <div class="hero-content">
                <h1 class="hero-title">
                    Layanan Pengaduan<br>
                    Masyarakat <span class="text-green">(E-Lapor)</span><br>
                    Desa Bogares Lor.
                </h1>
                <p class="hero-subtitle">
                    Sampaikan keluhan Anda terkait infrastruktur, keamanan,
                    atau layanan sosial secara digital. Kami siap mendengar dan
                    bertindak untuk kenyamanan warga.
                </p>
                <div class="hero-buttons">
                    @auth
                        <a href="{{ url('/user/pengaduan') }}" class="btn btn-dark">
                            Kirim Laporan Baru</a>
                    @else
                        <a href="javascript:void(0)" class="btn btn-dark" onclick="showAuthModal()">Kirim Laporan Baru</a>
                    @endauth
                    <a href="#prosedur" class="btn btn-outline-dark"
                        onclick="document.getElementById('prosedur').scrollIntoView({ behavior: 'smooth' }); return false;">Lihat
                        Prosedur</a>
                </div>
            </div>
        </div>
    </section>

    <section class="transparansi">
        <div class="container">
            <div class="transparansi-header">
                <h2 class="section-title">Transparansi Laporan</h2>
                <p class="section-subtitle">Statistik real-time penanganan keluhan warga Desa Bogares Lor.</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <p class="stat-label">Total Laporan</p>
                    <h2 class="stat-value">{{ number_format($stats['total']) }}
                        <span class="trend-label">laporan</span>
                    </h2>
                </div>
                <div class="stat-card">
                    <p class="stat-label">Selesai Ditangani</p>
                    <h2 class="stat-value">{{ number_format($stats['selesai']) }}
                        <span class="trend-label">laporan</span>
                    </h2>
                </div>
                <div class="stat-card">
                    <p class="stat-label">Sedang Diproses</p>
                    <h2 class="stat-value">{{ number_format($stats['diproses']) }}
                        <span class="trend-label">laporan</span>
                    </h2>
                </div>
            </div>
        </div>
    </section>

    <section class="prosedur" id="prosedur">
        <div class="container">
            <div class="prosedur-wrapper">
                <h2 class="section-title text-center">Prosedur Pelaporan</h2>
                <div class="underline-center"></div>

                <div class="step-grid">
                    <div class="step-card">
                        <div class="step-icon step-icon-dark"><i class="fa-solid fa-right-to-bracket"></i></div>
                        <h4>Step 1: Login & Lapor</h4>
                        <p>Masuk akun dan isi formulir pengaduan secara lengkap.</p>
                    </div>
                    <div class="step-card">
                        <div class="step-icon step-icon-dark"><i class="fa-solid fa-camera"></i></div>
                        <h4>Step 2: Unggah Bukti</h4>
                        <p>Lampirkan foto/file masalah untuk mempercepat verifikasi.</p>
                    </div>
                    <div class="step-card">
                        <div class="step-icon step-icon-dark"><i class="fa-solid fa-user-shield"></i></div>
                        <h4>Step 3: Verifikasi Admin</h4>
                        <p>Perangkat desa akan melakukan validasi laporan Anda.</p>
                    </div>
                    <div class="step-card">
                        <div class="step-icon step-icon-dark"><i class="fa-solid fa-bolt"></i></div>
                        <h4>Step 4: Tindak Lanjut</h4>
                        <p>Tim lapangan desa akan turun untuk melakukan perbaikan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="laporan-terbaru">
        <div class="container">
            <h2 class="section-title">Laporan Terbaru</h2>

            <div class="laporan-grid">
                @forelse($laporanPublik as $laporan)
                    <div class="laporan-card">
                        <div class="laporan-card-header">
                            @php $sc = ['menunggu' => 'menunggu', 'diproses' => 'diproses', 'selesai' => 'selesai', 'ditolak' => 'ditolak']; @endphp
                            <span class="status {{ $sc[$laporan->status] ?? '' }}">
                                {{ strtoupper($laporan->status) }}
                            </span>
                            <span class="tanggal">{{ $laporan->created_at->translatedFormat('j F Y') }}</span>
                        </div>
                        <h4 class="laporan-title">{{ $laporan->subjek }}</h4>
                        <p class="laporan-desc">{{ Str::limit($laporan->deskripsi, 100) }}</p>
                        <div class="laporan-footer">
                            <div class="reporter">
                                <div class="reporter-avatar"><i class="fa-solid fa-user"></i></div>
                                <span>Warga Desa</span>
                            </div>
                        </div>
                    </div>
                @empty
                    {{-- Fallback cards --}}
                    <div class="laporan-card">
                        <div class="laporan-card-header">
                            <span class="status selesai">SELESAI</span>
                            <span class="tanggal">2 April 2026</span>
                        </div>
                        <h4 class="laporan-title">Perbaikan Lampu Jalan RT 03</h4>
                        <p class="laporan-desc">Lampu penerangan jalan utama di lingkungan RT 03 padam selama 3 hari,
                            mengganggu...</p>
                        <div class="laporan-footer">
                            <div class="reporter">
                                <div class="reporter-avatar"><i class="fa-solid fa-user"></i></div>
                                <span>Warga RT 03</span>
                            </div>
                        </div>
                    </div>
                    <div class="laporan-card">
                        <div class="laporan-card-header">
                            <span class="status diproses">DIPROSES</span>
                            <span class="tanggal">3 April 2026</span>
                        </div>
                        <h4 class="laporan-title">Sampah Menumpuk di Jl. Melati</h4>
                        <p class="laporan-desc">Penumpukan sampah rumah tangga di ujung jalan Melati, akibat keterlambatan
                            armada...</p>
                        <div class="laporan-footer">
                            <div class="reporter">
                                <div class="reporter-avatar"><i class="fa-solid fa-user"></i></div>
                                <span>Janette</span>
                            </div>
                        </div>
                    </div>
                    <div class="laporan-card">
                        <div class="laporan-card-header">
                            <span class="status diproses">DIPROSES</span>
                            <span class="tanggal">4 April 2026</span>
                        </div>
                        <h4 class="laporan-title">Drainase Tersumbat Blok C</h4>
                        <p class="laporan-desc">Saluran air di depan pintu masuk Blok C tersumbat sisa proyek, berpotensi
                            genangan...</p>
                        <div class="laporan-footer">
                            <div class="reporter">
                                <div class="reporter-avatar"><i class="fa-solid fa-user"></i></div>
                                <span>Warga Bengle</span>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ==================== FOOTER ==================== --}}
    @include('website.component.footer')
    @include('website.component.chatbot')
    @include('website.component.auth-modal')

</body>

</html>