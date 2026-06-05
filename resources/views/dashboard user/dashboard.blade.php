<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - SAWARGA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/dashboard/dashboard.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <!-- Dashboard Navbar -->
    @include('dashboard user.component user.navbaruser')

    <!-- Dashboard Main -->
    <main class="dash-main">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-5 w-full">

            {{-- Hero Banner --}}
            <section class="dash-hero mb-8">
                <div class="dash-hero-content">
                    <h1>Selamat Datang, {{ Auth::user()->name ?? 'Budi Santoso' }}!</h1>
                    <p>Solusi mudah Masyarakat Ajukan surat tanpa antre, sampaikan aspirasi kapan saja, dan daftarkan
                        produk unggulan UMKM anda.</p>
                </div>
                <div class="dash-hero-bg"></div>
            </section>

            {{-- Content Grid: Profil + Layanan --}}
            <div class="grid grid-cols-1 lg:grid-cols-[320px_1fr] gap-6 items-start">

                {{-- Left: Profil Warga --}}
                <aside>
                    <div class="profile-card">
                        <div class="flex items-center gap-4 mb-7">
                            <div class="profile-avatar-initial flex-shrink-0">
                                {{ strtoupper(substr($penduduk->nama ?? $user->name, 0, 1)) }}
                            </div>
                            <div class="flex flex-col justify-center min-w-0">
                                <h3 class="profile-name truncate">{{ $penduduk->nama ?? $user->name }}</h3>
                                <div>
                                    @if($penduduk)
                                    <span class="badge-verified"><i class="fa-solid fa-circle-check"></i> Warga Terverifikasi</span>
                                    @else
                                    <span class="badge-unverified"><i class="fa-solid fa-circle-xmark"></i> Belum Terverifikasi</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col gap-5">
                            <div class="profile-item">
                                <span class="label">NIK</span>
                                <span class="value monospaced">{{ $penduduk->nik ?? '-' }}</span>
                            </div>
                            <div class="profile-item">
                                <span class="label">STATUS KELUARGA</span>
                                <span class="value flex items-center gap-2">
                                    <i class="fa-solid fa-circle-check text-green"></i>
                                    {{ $penduduk->status_keluarga ?? '-' }}
                                </span>
                            </div>
                            <div class="profile-item">
                                <span class="label">ALAMAT LENGKAP</span>
                                <span class="value">
                                    @if($penduduk)
                                        {{ $penduduk->alamat }}, RT {{ $penduduk->rt }}/RW {{ $penduduk->rw }}
                                    @else
                                        <span style="color:#f59e0b;">Data belum terhubung</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </aside>

                {{-- Right: Ringkasan Layanan --}}
                <div>
                    <div class="flex items-center justify-between gap-3 flex-wrap mb-5">
                        <h2 class="section-title">Ringkasan Layanan</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

                        <div class="service-card">
                            <div class="card-bg-number">01</div>
                            <div class="card-icon"><i class="fa-regular fa-file-lines"></i></div>
                            <div class="card-info">
                                <h3>Surat Saya</h3>

                            </div>
                            <div class="card-stat">
                                <span class="stat-number">{{ $totalSurat ?? 0 }}</span>
                                <span class="stat-label text-blue">TOTAL</span>
                            </div>
                        </div>

                        <div class="service-card">
                            <div class="card-bg-number">02</div>
                            <div class="card-icon text-red-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                            <div class="card-info">
                                <h3>Pengaduan</h3>

                            </div>
                            <div class="card-stat">
                                <span class="stat-number">{{ $totalPengaduan ?? 0 }}</span>
                                <span class="stat-label text-red">MENUNGGU</span>
                            </div>
                        </div>

                        <div class="service-card">
                            <div class="card-bg-number">03</div>
                            <div class="card-icon text-green-icon"><i class="fa-solid fa-store"></i></div>
                            <div class="card-info">
                                <h3>UMKM</h3>

                            </div>
                            <div class="card-stat">
                                <span class="stat-number">{{ $totalUmkm ?? 0 }}</span>
                                <span class="stat-label text-green">TERDAFTAR</span>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </main>

</body>

</html>