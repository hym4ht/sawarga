<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SAWARGA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-body">

    <div class="auth-split">

        <!-- ===== LEFT PANEL ===== -->
        <div class="auth-left register-left">
            <div class="left-overlay register-overlay"></div>

            <!-- Logo -->
            <div class="auth-brand">
                <a href="{{ url('/') }}" style="text-decoration:none;"><span class="brand-name">SAWARGA</span></a>
            </div>

            <!-- Hero Text -->
            <div class="left-hero register-hero">
                <h1 class="left-title register-title">
                    Selamat<br>
                    Datang di<br>
                    SAWARGA.
                </h1>
                <p class="left-subtitle register-subtitle">
                    Daftarkan diri anda untuk dapat mengakses layanan
                </p>
            </div>

        </div>

        <!-- ===== RIGHT PANEL ===== -->
        <div class="auth-right register-right">
            <div class="auth-card register-card">
                <div class="card-header no-card">
                    <h2 class="card-title">Daftar Akun Warga</h2>
                    <p class="card-subtitle">Lengkapi data diri Anda sesuai NIK untuk verifikasi layanan.</p>
                </div>

                <form class="auth-form" method="POST" action="{{ route('register.post') }}" id="registerForm">
                    @csrf

                    <div class="form-group">
                        <label class="form-label form-label-upper" for="nama">NAMA LENGKAP</label>
                        <input type="text" id="nama" name="nama" class="form-input flat-input"
                               placeholder="Sesuai KTP" value="{{ old('nama') }}" required>
                        @error('nama')<p class="error-hint" style="display:flex;"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</p>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label form-label-upper" for="email">EMAIL</label>
                        <input type="email" id="email" name="email" class="form-input flat-input"
                               placeholder="contoh@email.com" value="{{ old('email') }}" required>
                        @error('email')<p class="error-hint" style="display:flex;"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</p>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label form-label-upper" for="nik">NIK</label>
                        <div class="input-wrapper flat-wrapper {{ $errors->has('nik') ? 'has-error' : '' }}">
                            <i class="fa-regular fa-id-card input-icon flat-icon"></i>
                            <input type="text" id="nik" name="nik"
                                   class="form-input flat-input with-icon"
                                   placeholder="16-digit nomor induk kependudukan"
                                   maxlength="16" pattern="\d{16}"
                                   value="{{ old('nik') }}" required>
                        </div>
                        @error('nik')
                        <p class="error-hint" style="display:flex;color:#ef4444;">
                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                        </p>
                        @enderror
                        <p class="form-hint-text"><i class="fa-solid fa-circle-info"></i> NIK harus terdaftar di data kependudukan desa.</p>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label class="form-label form-label-upper" for="password">PASSWORD</label>
                        <div style="position:relative; display:flex; align-items:center;">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-input flat-input"
                                style="padding-right: 46px; width:100%;"
                                placeholder="Min. 8 karakter (huruf & angka)"
                                minlength="8"
                                required
                                oninput="checkPasswordStrength(this)">
                            <button type="button" onclick="togglePasswordRegister('password', 'eyePass')"
                                style="position:absolute; right:14px; background:none; border:none; cursor:pointer; color:#94a3b8; font-size:16px; padding:4px; line-height:1; flex-shrink:0;">
                                <i class="fa-regular fa-eye" id="eyePass"></i>
                            </button>
                        </div>
                        <!-- Strength bar -->
                        <div class="strength-bar" style="height: 4px; background: #e2e8f0; border-radius: 2px; margin-top: 6px; overflow: hidden;">
                            <div class="strength-fill" id="strengthFill" style="height: 100%; width: 0%; background: #EF4444; transition: all 0.3s ease;"></div>
                        </div>
                        <p class="error-hint" id="passError" style="display:none; color: #ef4444; font-size: 0.85rem; margin-top: 6px; align-items: center; gap: 6px;">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            Password minimal harus 8 karakter
                        </p>
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="form-group">
                        <label class="form-label form-label-upper" for="konfirmasi">KONFIRMASI PASSWORD</label>
                        <div style="position:relative; display:flex; align-items:center;">
                            <input
                                type="password"
                                id="konfirmasi"
                                name="password_confirmation"
                                class="form-input flat-input"
                                style="padding-right: 46px; width:100%;"
                                placeholder="Ulangi password"
                                required>
                            <button type="button" onclick="togglePasswordRegister('konfirmasi', 'eyeKonfirmasi')"
                                style="position:absolute; right:14px; background:none; border:none; cursor:pointer; color:#94a3b8; font-size:16px; padding:4px; line-height:1; flex-shrink:0;">
                                <i class="fa-regular fa-eye" id="eyeKonfirmasi"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn-submit">
                        Daftar Akun
                    </button>

                    <!-- Login link -->
                    <p class="auth-link-text">
                        Sudah punya akun?&nbsp;
                        <a href="{{ url('/login') }}" class="auth-link-anchor">Login di sini</a>
                    </p>
                </form>
            </div>

        </div>

    </div>

<script>
    function togglePasswordRegister(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon  = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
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
            err.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> Password minimal harus 8 karakter';
            err.style.display = 'flex';
        } else if (!hasLetter || !hasNumber) {
            fill.style.width = '66%';
            fill.style.backgroundColor = '#F59E0B'; // orange
            err.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> Password harus berupa kombinasi huruf dan angka';
            err.style.display = 'flex';
        } else {
            fill.style.width = '100%';
            fill.style.backgroundColor = '#0AD18B'; // green
            err.style.display = 'none';
        }
    }

    document.getElementById('registerForm').addEventListener('submit', function(e) {
        var passwordInput = document.getElementById('password');
        var val = passwordInput.value;
        var hasLetter = /[A-Za-z]/.test(val);
        var hasNumber = /[0-9]/.test(val);

        if (val.length < 8 || !hasLetter || !hasNumber) {
            e.preventDefault();
            var err = document.getElementById('passError');
            if (val.length < 8) {
                err.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> Password minimal harus 8 karakter';
            } else {
                err.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> Password harus berupa kombinasi huruf dan angka';
            }
            err.style.display = 'flex';
            passwordInput.focus();
        }
    });
</script>

</body>
</html>
