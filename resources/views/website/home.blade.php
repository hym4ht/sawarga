<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desa Digital SAWARGA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    {{-- ==================== NAVBAR ==================== --}}
    {{-- Memanggil komponen navbar dari file terpisah agar kode tidak kepanjangan --}}
    @include('website.component.navbar')

    {{-- ==================== AMBIL DATA DARI DATABASE ==================== --}}
    {{-- Blok PHP ini untuk mengambil data Profil, Perangkat, dan Misi dari database --}}
    @php
        $profil = App\Models\ProfilDesa::first();
        $perangkats = App\Models\PerangkatDesa::orderBy('urutan')->get();
        $misis = App\Models\Misi::orderBy('urutan')->get();
    @endphp

    <section class="hero">
        <div class="hero-overlay"></div>
        
        <div class="container hero-container">
            <div class="hero-content">
                <div class="hero-badge">PORTAL RESMI DESA DIGITAL</div>
                
                <h1 class="hero-title">
                    Selamat Datang di<br>
                    Pusat Layanan Digital <br>
                    Desa Bogares Lor <br>
                    <span style="color: #1e3a8a;">SAWARGA</span>
                </h1>
                
                <p class="hero-subtitle">
                    Mengintegrasikan layanan publik yang transparan dan cepat demi kemajuan seluruh masyarakat Desa Bogares Lor<br>
                </p>
            </div>
        </div>
    </section>

    <section class="services">
        <div class="container">
            
            <div class="section-header">
                <h2 class="section-title">Layanan Unggulan</h2>
                <p class="section-subtitle">Solusi cerdas untuk efisiensi birokrasi dan kemudahan<br>akses informasi publik.</p>
            </div>

            <div class="services-grid">
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fa-regular fa-file-lines"></i>
                    </div>
                    <h3 class="service-title">Layanan Surat</h3>
                    <p class="service-desc">Urus berbagai surat keterangan kependudukan secara mandiri dari rumah.</p>
                    <a href="{{ url('/layanan-surat') }}" class="service-link">Mulai Pengajuan <i class="fa-solid fa-arrow-right fa-sm"></i></a>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>
                    <h3 class="service-title">Pengaduan</h3>
                    <p class="service-desc">Sampaikan aspirasi dan laporan  desa untuk tindak lanjut cepat.</p>
                    <a href="{{ url('/layanan/pengaduan') }}" class="service-link">Buat Laporan <i class="fa-solid fa-arrow-right fa-sm"></i></a>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fa-solid fa-kit-medical"></i>
                    </div>
                    <h3 class="service-title">Posyandu</h3>
                    <p class="service-desc">Pantau informasi dan jadwal imunisasi rutin di wilayah Anda.</p>
                    <a href="{{ url('/layanan/posyandu') }}" class="service-link">Cek Jadwal <i class="fa-solid fa-arrow-right fa-sm"></i></a>
                </div>
            </div>
        </div>
    </section>

    <section class="organization">
        <div class="container">
            <h2 class="section-title text-center">Struktur Perangkat Desa</h2>

            {{-- Memisahkan data Kepala Desa (urutan pertama) dan sisanya (Maksimal 3 Staff untuk Beranda) --}}
            @php 
                $kepala = $perangkats->first();
                $staffs = $perangkats->skip(1)->take(3);
            @endphp

            {{-- Cek apakah data Kepala Desa ada --}}
            @if($kepala)
            <div class="org-chart">
                
                <div class="org-node org-node-top">
                    <div class="org-avatar">
                        {{-- Jika foto tidak ada di database, tampilkan gambar default --}}
                        <img src="{{ $kepala->foto ? Storage::url($kepala->foto) : 'https://i.pravatar.cc/150?img=11' }}" alt="{{ $kepala->nama }}">
                    </div>
                    <h4 class="org-name">{{ $kepala->nama }}</h4>
                    <span class="org-position text-green">{{ strtoupper($kepala->jabatan) }}</span>
                </div>

                {{-- Cek apakah ada data Staff di bawah Kepala Desa --}}
                @if($staffs->count() > 0)
                
                <div class="org-lines">
                    <div class="line-vertical"></div>
                </div>

                <div class="org-staff-row">
                    {{-- Looping (perulangan) untuk menampilkan semua staff --}}
                    @foreach($staffs as $staff)
                    <div class="org-card">
                        <img src="{{ $staff->foto ? Storage::url($staff->foto) : 'https://i.pravatar.cc/150?img=5' }}" alt="{{ $staff->nama }}" class="org-card-avatar">
                        <div class="org-card-info">
                            <h5 class="org-card-name">{{ $staff->nama }}</h5>
                            <span class="org-card-title">{{ $staff->jabatan }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
            @endif

            <div class="text-center mt-40">
                <a href="{{ url('/profil/perangkat') }}" class="btn btn-outline-primary">Lihat Selengkapnya</a>
            </div>
        </div>
    </section>

    <section class="visi-misi">
        <div class="container">
            <div class="vm-header text-center">
                <h2 class="section-title">Visi <span class="vm-title-accent">& Misi</span> Desa</h2>
            </div>

            <div class="vm-grid">
                
                <div class="vm-vision-card">
                    <h3 class="vm-vision-label">Visi Kami</h3>
                    <div class="vm-vision-text" style="color: rgba(255, 255, 255, 0.9); line-height: 1.8; font-size: 1.1rem; font-weight: 500;">
                        {{-- Mengambil Visi dari database. Jika kosong, pakai teks default --}}
                        {!! $profil->visi ?? '"Mewujudkan Desa Sawarga sebagai pusat pelayanan terpadu yang bersih, transparan, dan partisipatif dalam rangka mendorong kemakmuran dan keadilan bagi seluruh masyarakat."' !!}
                    </div>
                </div>

                <div class="vm-mission-list">
                    {{-- Looping data misi dari database --}}
                    @forelse($misis as $idx => $misi)
                    <div class="vm-mission-item">
                        <div class="vm-mission-number">{{ sprintf('%02d', $idx + 1) }}</div>
                        <div class="vm-mission-body">
                            <h4 class="vm-mission-title">{{ $misi->judul }}</h4>
                            <p class="vm-mission-desc">{{ $misi->deskripsi }}</p>
                        </div>
                    </div>
                    
                    {{-- Jika admin belum memasukkan data misi sama sekali --}}
                    @empty
                    <div class="vm-mission-item">
                        <div class="vm-mission-number">01</div>
                        <div class="vm-mission-body">
                            <h4 class="vm-mission-title">Belum ada misi</h4>
                            <p class="vm-mission-desc">Misi desa belum ditambahkan oleh Admin.</p>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- ==================== FOOTER ==================== --}}
    {{-- Memanggil komponen footer & chatbot dari file terpisah --}}
    @include('website.component.footer')
    @include('website.component.chatbot')

</body>
</html>