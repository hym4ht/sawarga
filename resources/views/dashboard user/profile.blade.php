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
                <div class="hero-avatar">
                    <div class="avatar-circle">{{ strtoupper(substr($penduduk->nama ?? Auth::user()->name ?? 'User', 0, 1)) }}</div>
                </div>

                <div class="hero-info">
                    <h2>{{ $penduduk->nama ?? $user->name }}</h2>
                    <p>{{ $user->email }}</p>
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
                    
                    <div style="margin-bottom:1.5rem;padding:1rem 1.25rem;background:#f8fafc;border-left:4px solid #120A45;border-radius:8px;color:#1e293b;font-size:13px;line-height:1.6;border-top:1px solid #e2e8f0;border-right:1px solid #e2e8f0;border-bottom:1px solid #e2e8f0;">
                        <div style="display: flex; gap: 12px; align-items: flex-start;">
                            <i class="fa-solid fa-circle-info" style="margin-top: 3px; color: #120A45; font-size: 16px;"></i>
                            <div>
                                <strong style="display:block; margin-bottom: 4px; color: #120A45;">Informasi Data Kependudukan</strong>
                                Sebagian besar data utama Anda (seperti Agama, Pendidikan, Alamat, dll) telah dikunci sesuai data registrasi. Apabila terdapat kesalahan atau perubahan data, silakan hubungi Perangkat Desa atau datang langsung ke Balai Desa.
                            </div>
                        </div>
                    </div>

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

                        <!-- Agama - READONLY -->
                        <div class="form-group">
                            <label class="form-label">Agama</label>
                            <input type="text" class="form-input" value="{{ $penduduk->agama ?? 'Islam' }}" disabled>
                        </div>

                        <!-- Status Perkawinan - READONLY -->
                        <div class="form-group">
                            <label class="form-label">Status Perkawinan</label>
                            <input type="text" class="form-input" value="{{ $penduduk->status_perkawinan ?? '' }}" disabled>
                        </div>

                        <!-- Pekerjaan - READONLY -->
                        <div class="form-group">
                            <label class="form-label">Pekerjaan</label>
                            <input type="text" class="form-input" value="{{ $penduduk->pekerjaan ?? '' }}" disabled>
                        </div>

                        <!-- Pendidikan - READONLY -->
                        <div class="form-group">
                            <label class="form-label">Pendidikan</label>
                            <input type="text" class="form-input" value="{{ $penduduk->pendidikan ?? '' }}" disabled>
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

                        <!-- Alamat - READONLY -->
                        <div class="form-group full-width">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-input" rows="2" disabled>{{ $penduduk->alamat ?? '' }}</textarea>
                        </div>

                        <!-- RT/RW - READONLY -->
                        <div class="form-group">
                            <label class="form-label">RT</label>
                            <input type="text" class="form-input" value="{{ $penduduk->rt ?? '' }}" disabled>
                        </div>

                        <div class="form-group">
                            <label class="form-label">RW</label>
                            <input type="text" class="form-input" value="{{ $penduduk->rw ?? '' }}" disabled>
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
