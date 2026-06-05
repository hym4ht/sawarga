<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil User - SAWARGA</title>
    <!-- Fonts and Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="{{ asset('css/dashboard/profile.css') }}?v={{ time() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <!-- Dashboard Navbar -->
    @include('dashboard user.component user.navbaruser')

    <!-- Main Content -->
    <main class="dash-main container">
        
        <div class="profile-container">
            <!-- Hero Banner -->
            <div class="profile-hero-banner">
                <div class="hero-info">
                    <h2>{{ $penduduk->nama ?? $user->name }}</h2>
                    <p>{{ $user->email }}</p>
                </div>
                
                <div class="hero-avatar">
                    <div class="avatar-circle">{{ strtoupper(substr($penduduk->nama ?? Auth::user()->name ?? 'User', 0, 1)) }}</div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="profile-tabs">
                <a href="{{ url('/user/profile') }}" class="tab-btn active">Data Pribadi</a>
                <a href="{{ url('/user/informasiakun') }}" class="tab-btn">Informasi Akun</a>
            </div>

            <!-- Form -->
            <div class="profile-form-section">
                <h3 class="section-title">Data Pribadi</h3>

                @if(session('success'))
                <div class="toast-pengaduan" id="toastSuccess">
                    <div class="toast-icon-wrap">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div class="toast-body-text">
                        <strong>Berhasil!</strong>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" class="toast-close-btn" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <script>
                    setTimeout(() => {
                        const toastSuccess = document.getElementById('toastSuccess');
                        if (toastSuccess) {
                            toastSuccess.style.opacity = '0';
                            toastSuccess.style.transform = 'translateX(40px)';
                            setTimeout(() => toastSuccess.remove(), 400);
                        }
                    }, 4000);
                </script>
                @endif

                @if(!$penduduk)
                <div style="margin-bottom:1.5rem;padding:1rem 1.25rem;background:#fef9c3;border-left:4px solid #eab308;border-radius:8px;color:#92400e;font-size:14px;">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    Data kependudukan Anda belum terhubung. Hubungi admin desa untuk verifikasi NIK Anda.
                </div>
                @endif

                <form action="{{ route('user.profile.update') }}" method="POST">
                    @csrf @method('PUT')
                    
                    <div class="form-grid grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6 w-full">
                        
                        <!-- NIK - READONLY -->
                        <div class="form-group">
                            <label class="form-label">NIK</label>
                            <input type="text" class="form-input" value="{{ $penduduk->nik ?? '-' }}" disabled>
                            <span class="form-hint">NIK tidak dapat diubah</span>
                        </div>

                        <!-- No KK - READONLY -->
                        <div class="form-group">
                            <label class="form-label">No. KK</label>
                            <input type="text" class="form-input" value="{{ $penduduk->no_kk ?? '-' }}" disabled>
                            <span class="form-hint">Nomor KK tidak dapat diubah</span>
                        </div>

                        <!-- Nama Lengkap - READONLY -->
                        <div class="form-group">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-input" value="{{ $penduduk->nama ?? $user->name }}" disabled>
                            <span class="form-hint">Nama tidak dapat diubah</span>
                        </div>

                        <!-- Tempat Lahir - READONLY -->
                        <div class="form-group">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text" class="form-input" value="{{ $penduduk->tempat_lahir ?? '-' }}" disabled>
                            <span class="form-hint">Tempat lahir tidak dapat diubah</span>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Tanggal Lahir</label>
                            @php
                                $tglLahirProfile = '-';
                                if (isset($penduduk) && $penduduk->tanggal_lahir) {
                                    $bulanIdProfile = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                                    $tlProfile = \Carbon\Carbon::parse($penduduk->tanggal_lahir);
                                    $tglLahirProfile = $tlProfile->format('d') . ' ' . $bulanIdProfile[(int)$tlProfile->format('n')] . ' ' . $tlProfile->format('Y');
                                }
                            @endphp
                            <input type="text" class="form-input" value="{{ $tglLahirProfile }}" disabled>
                            <span class="form-hint">Tanggal lahir tidak dapat diubah</span>
                        </div>

                        <!-- Jenis Kelamin - READONLY -->
                        <div class="form-group">
                            <label class="form-label">Jenis Kelamin</label>
                            <input type="text" class="form-input" value="{{ $penduduk->jenis_kelamin ?? '-' }}" disabled>
                        </div>

                        <!-- Golongan Darah - BISA EDIT -->
                        <div class="form-group">
                            <label class="form-label">Golongan Darah <span class="text-red">*</span></label>
                            <select class="form-select" name="golongan_darah">
                                @foreach(['Tidak Tahu','A','B','AB','O'] as $gd)
                                <option value="{{ $gd }}" {{ ($penduduk->golongan_darah ?? 'Tidak Tahu') === $gd ? 'selected' : '' }}>{{ $gd }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Agama - BISA EDIT -->
                        <div class="form-group">
                            <label class="form-label">Agama <span class="text-red">*</span></label>
                            <select class="form-select" name="agama">
                                @foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $ag)
                                <option value="{{ $ag }}" {{ ($penduduk->agama ?? 'Islam') === $ag ? 'selected' : '' }}>{{ $ag }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Status Perkawinan - BISA EDIT -->
                        <div class="form-group">
                            <label class="form-label">Status Perkawinan <span class="text-red">*</span></label>
                            <select class="form-select" name="status_perkawinan">
                                @foreach(['Belum Kawin','Kawin','Cerai Hidup','Cerai Mati'] as $sp)
                                <option value="{{ $sp }}" {{ ($penduduk->status_perkawinan ?? '') === $sp ? 'selected' : '' }}>{{ $sp }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Pekerjaan - BISA EDIT -->
                        <div class="form-group">
                            <label class="form-label">Pekerjaan <span class="text-red">*</span></label>
                            <input type="text" class="form-input" name="pekerjaan"
                                   value="{{ $penduduk->pekerjaan ?? '' }}" placeholder="Masukkan pekerjaan">
                        </div>

                        <!-- Pendidikan - BISA EDIT -->
                        <div class="form-group">
                            <label class="form-label">Pendidikan <span class="text-red">*</span></label>
                            <select class="form-select" name="pendidikan">
                                @foreach(['Tidak Sekolah','SD / Sederajat','SMP / Sederajat','SMA / Sederajat','D3','S1','S2','S3'] as $pd)
                                <option value="{{ $pd }}" {{ ($penduduk->pendidikan ?? '') === $pd ? 'selected' : '' }}>{{ $pd }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Nomor HP - BISA EDIT oleh User -->
                        <div class="form-group">
                            <label class="form-label">Nomor HP <span class="text-red">*</span></label>
                            <input type="text" class="form-input" name="no_hp"
                                   value="{{ $penduduk->no_hp ?? '' }}"
                                   placeholder="08XXXXXXXXXX">
                            <span class="form-hint">Nomor HP aktif yang dapat dihubungi</span>
                        </div>

                        <!-- Email - BISA EDIT -->
                        <div class="form-group">
                            <label class="form-label">Email <span class="text-red">*</span></label>
                            <input type="email" class="form-input" name="email" value="{{ $user->email }}" required>
                            @error('email')<span style="color:#ef4444;font-size:12px;margin-top:4px;display:block;">{{ $message }}</span>@enderror
                        </div>

                        <!-- Alamat - BISA EDIT -->
                        <div class="form-group full-width">
                            <label class="form-label">Alamat <span class="text-red">*</span></label>
                            <textarea class="form-input" name="alamat" rows="2" placeholder="Masukkan alamat lengkap">{{ $penduduk->alamat ?? '' }}</textarea>
                            <span class="form-hint">Contoh: Jl. Mawar No. 5, RT 01/RW 02</span>
                        </div>

                        <!-- RT/RW - BISA EDIT -->
                        <div class="form-group">
                            <label class="form-label">RT <span class="text-red">*</span></label>
                            <input type="text" class="form-input" name="rt" value="{{ $penduduk->rt ?? '' }}" placeholder="Contoh: 01">
                        </div>

                        <div class="form-group">
                            <label class="form-label">RW <span class="text-red">*</span></label>
                            <input type="text" class="form-input" name="rw" value="{{ $penduduk->rw ?? '' }}" placeholder="Contoh: 02">
                        </div>

                    </div>
                    
                    <div class="form-actions-area">
                        <span class="disclaimer"><span class="text-red">*</span> Field yang bisa diperbarui</span>
                        <button type="submit" class="btn-primary">Perbarui Data</button>
                    </div>

                </form>
            </div>
        </div>

    </main>



</body>
</html>
