<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Akun - SAWARGA</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="{{ asset('css/dashboard/informasi.css') }}?v={{ time() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    @include('dashboard user.component user.navbaruser')

    <main class="dash-main container">
        
        <div class="profile-container">
            <!-- Hero Banner  -->
            <div class="profile-hero-banner">
                <div class="hero-info">
                    <h2>{{ $penduduk->nama ?? $user->name }}</h2>
                    <p>{{ $user->email }}</p>
                </div>
                
                <div class="hero-avatar">
                    <div class="avatar-circle">{{ strtoupper(substr($penduduk->nama ?? $user->name ?? 'User', 0, 1)) }}</div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="profile-tabs">
                <a href="{{ url('/user/profile') }}" class="tab-btn">Data Pribadi</a>
                <a href="{{ url('/user/informasiakun') }}" class="tab-btn active">Informasi Akun</a>
            </div>

            <!-- Informasi Akun Content Grid -->
            <div class="informasi-grid">
                <!-- Form Panel -->
                <div class="form-panel">
                    <h2 class="panel-title">Ubah Password</h2>
                    <p class="panel-subtitle">Masukkan password saat ini dan password baru Anda.</p>

                    @if(session('success'))
                    <div class="alert-success">
                        <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                    </div>
                    @endif

                    @if($errors->any())
                    <div class="alert-error">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $errors->first() }}
                    </div>
                    @endif

                    <form action="{{ route('user.password.update') }}" method="POST" class="password-form">
                        @csrf
                        @method('PUT')

                        <div class="form-group-full">
                            <label class="form-label">Password Saat Ini</label>
                            <div class="input-with-eye">
                                <input type="password" name="current_password" placeholder="Masukkan password saat ini" required>
                                <i class="fa-regular fa-eye" onclick="togglePassword(this)"></i>
                            </div>
                        </div>

                        <div class="form-group-row">
                            <div class="form-group-full">
                                <label class="form-label">Password Baru</label>
                                <div class="input-with-eye">
                                    <input type="password" name="password" id="password" placeholder="Minimal 8 karakter (huruf & angka)" required oninput="checkPasswordStrength(this)">
                                    <i class="fa-regular fa-eye" onclick="togglePassword(this)"></i>
                                </div>
                                <div class="strength-bar" style="height: 4px; background: #e2e8f0; border-radius: 2px; margin-top: 6px; overflow: hidden;">
                                    <div class="strength-fill" id="strengthFill" style="height: 100%; width: 0%; background: #EF4444; transition: all 0.3s ease;"></div>
                                </div>
                                <p class="error-hint" id="passError" style="display:none; color: #ef4444; font-size: 0.85rem; margin-top: 6px; align-items: center; gap: 6px;">
                                    <i class="fa-solid fa-circle-exclamation"></i>
                                    Password baru minimal harus 8 karakter
                                </p>
                            </div>
                            
                            <div class="form-group-full">
                                <label class="form-label">Konfirmasi Password</label>
                                <div class="input-with-eye">
                                    <input type="password" name="password_confirmation" placeholder="Ulangi password baru" required>
                                    <i class="fa-regular fa-eye" onclick="togglePassword(this)"></i>
                                </div>
                            </div>
                        </div>

                        <div class="submit-btn-row">
                            <button type="submit" class="btn-dark">
                                Perbarui Password
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>

    </main>

    <script>
        function togglePassword(icon) {
            const input = icon.previousElementSibling;
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        function checkPasswordStrength(input) {
            var val  = input.value;
            var fill = document.getElementById('strengthFill');
            var err  = document.getElementById('passError');

            var hasLetter = /[A-Za-z]/.test(val);
            var hasNumber = /[0-9]/.test(val);

            if (val.length === 0) {
                fill.style.width = '0%';
                fill.style.backgroundColor = '#e2e8f0';
                err.style.display = 'none';
            } else if (val.length < 8) {
                fill.style.width = '33%';
                fill.style.backgroundColor = '#EF4444';
                err.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> Password baru minimal harus 8 karakter';
                err.style.display = 'flex';
            } else if (!hasLetter || !hasNumber) {
                fill.style.width = '66%';
                fill.style.backgroundColor = '#F59E0B'; // orange
                err.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> Password baru harus berupa kombinasi huruf dan angka';
                err.style.display = 'flex';
            } else {
                fill.style.width = '100%';
                fill.style.backgroundColor = '#0AD18B'; // green
                err.style.display = 'none';
            }
        }

        document.querySelector('.password-form').addEventListener('submit', function(e) {
            var passwordInput = document.getElementById('password');
            var val = passwordInput.value;
            var hasLetter = /[A-Za-z]/.test(val);
            var hasNumber = /[0-9]/.test(val);

            if (val.length < 8 || !hasLetter || !hasNumber) {
                e.preventDefault();
                var err = document.getElementById('passError');
                if (val.length < 8) {
                    err.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> Password baru minimal harus 8 karakter';
                } else {
                    err.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> Password baru harus berupa kombinasi huruf dan angka';
                }
                err.style.display = 'flex';
                passwordInput.focus();
            }
        });
    </script>
</body>
</html>