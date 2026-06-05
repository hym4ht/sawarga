<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SAWARGA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-body">

    <div class="auth-split">

        <!-- ===== LEFT PANEL ===== -->
        <div class="auth-left login-left">
            <div class="left-overlay"></div>

            <!-- Logo -->
            <div class="auth-brand">
                <a href="{{ url('/') }}" style="text-decoration:none;"><span class="brand-name">SAWARGA</span></a>
            </div>

            <!-- Hero Text -->
            <div class="left-hero">
                <h1 class="left-title">
                    Selamat Datang di<br>
                    SAWARGA.<br>
                    <span class="title-accent">Akses layanan desa<br>dalam satu genggaman.</span>
                </h1>
                <p class="left-subtitle">
                    Platform integrasi warga untuk administrasi yang lebih<br>
                    cepat, transparan, dan terpercaya bagi masyarakat<br>
                    Desa Bogares Lor.
                </p>
            </div>

            
        </div>

        <!-- ===== RIGHT PANEL ===== -->
        <div class="auth-right">

            <div class="auth-card">
                <div class="card-header">
                    <h2 class="card-title">Masuk ke SAWARGA</h2>
                    <p class="card-subtitle">Silakan masuk untuk mengakses layanan mandiri warga.</p>
                </div>

                <form class="auth-form" method="POST" action="{{ route('login.post') }}">
                    @csrf

                    {{-- Sukses register --}}
                    @if (session('success'))
                        <div class="auth-success-box">
                            <i class="fa-solid fa-circle-check"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Error login --}}
                    @if ($errors->any())
                        <div class="auth-error-box">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            {{ $errors->first('email') }}
                        </div>
                    @endif

                    <!-- Email -->
                    <div class="form-group">
                        <label class="form-label" for="email">Email</label>
                        <div class="input-wrapper">
                            <i class="fa-regular fa-envelope input-icon"></i>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-input {{ $errors->has('email') ? 'input-error' : '' }}"
                                placeholder="nama@email.com"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email">
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <div class="label-row">
                            <label class="form-label" for="password">Password</label>
                            <a href="javascript:void(0)" class="forgot-link" onclick="openForgotPasswordModal()">Lupa Password?</a>
                        </div>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock input-icon"></i>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-input"
                                placeholder="••••••••"
                                required
                                autocomplete="current-password">
                            <button type="button" class="input-toggle" onclick="togglePassword('password', this)">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Ingat Saya -->
                    <div class="form-group form-remember">
                        <label class="remember-label">
                            <input type="checkbox" name="remember" id="remember">
                            <span>Ingat saya</span>
                        </label>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn-submit">
                        MASUK SEKARANG
                    </button>

                    <!-- Register link -->
                    <p class="auth-link-text">
                        Belum punya akun?&nbsp;
                        <a href="{{ url('/register') }}" class="auth-link-anchor">Daftar Sekarang</a>
                    </p>
                </form>
            </div>
        </div>

    </div>

<script>
    function togglePassword(inputId, btn) {
        var input = document.getElementById(inputId);
        var icon  = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }
</script>

@include('user.lupapassword')

</body>
</html>
