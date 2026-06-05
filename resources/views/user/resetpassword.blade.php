<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - SAWARGA</title>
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
                <div class="brand-icon"></div>
                <span class="brand-name">SAWARGA</span>
            </div>

            <!-- Hero Text -->
            <div class="left-hero">
                <h1 class="left-title">
                    Keamanan<br>
                    Data Warga.<br>
                    <span class="title-accent">Sistem enkripsi terpusat<br>yang handal.</span>
                </h1>
                <p class="left-subtitle">
                    Pastikan Anda selalu menggunakan password yang<br>
                    unik dan sulit ditebak untuk menjaga kerahasiaan<br>
                    data kependudukan Anda.
                </p>
            </div>

            <!-- Bottom Badges -->
            <div class="left-badges">
                <span class="left-badge"> Sistem Terenkripsi</span>
                <span class="left-badge"> Resmi Desa Bogares Lor</span>
            </div>
        </div>

        <!-- ===== RIGHT PANEL ===== -->
        <div class="auth-right">

            <div class="auth-card">
                <div class="card-header">
                    <h2 class="card-title">Reset Password</h2>
                    <p class="card-subtitle">Buat password baru untuk akun SAWARGA Anda.</p>
                </div>

                <form class="auth-form" method="POST" action="{{ route('password.update') }}">
                    @csrf

                    <input type="hidden" name="token" value="{{ $token }}">

                    {{-- Error reset --}}
                    @if ($errors->any())
                        <div class="auth-error-box">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- Email -->
                    <div class="form-group">
                        <label class="form-label" for="email">Email Terdaftar</label>
                        <div class="input-wrapper">
                            <i class="fa-regular fa-envelope input-icon"></i>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-input"
                                value="{{ $email ?? old('email') }}"
                                required
                                readonly
                                autocomplete="email">
                        </div>
                    </div>

                    <!-- Password Baru -->
                    <div class="form-group">
                        <label class="form-label" for="password">Password Baru</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock input-icon"></i>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-input"
                                placeholder="Minimal 8 karakter"
                                required
                                minlength="8"
                                autocomplete="new-password">
                            <button type="button" class="input-toggle" onclick="togglePassword('password', this)">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Konfirmasi Password Baru</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock input-icon"></i>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-input"
                                placeholder="Ulangi password baru"
                                required
                                minlength="8"
                                autocomplete="new-password">
                            <button type="button" class="input-toggle" onclick="togglePassword('password_confirmation', this)">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn-submit" style="margin-top: 30px;">
                        SIMPAN PASSWORD BARU
                    </button>
                </form>
            </div>

            <!-- Copyright -->
            <p class="auth-copyright">
                &copy; {{ date('Y') }} PEMERINTAH DESA BOGARES LOR &bull; KABUPATEN TEGAL
            </p>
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

</body>
</html>
