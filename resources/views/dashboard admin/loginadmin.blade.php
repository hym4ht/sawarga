<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — SAWARGA</title>
    <meta name="description" content="Halaman login Admin Portal SAWARGA">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('css/dashboard admin/loginadmin.css') }}">
</head>

<body>

    {{-- ===== MAIN WRAPPER ===== --}}
    <main class="admin-login-wrapper">

        {{-- Decorative blobs --}}
        <div class="blob blob-green"></div>
        <div class="blob blob-gray"></div>

        {{-- ===== LOGIN CARD ===== --}}
        <div class="admin-login-card">

            {{-- Logo & Title --}}
            <div class="card-logo-wrap">
                <div class="card-logo-icon">
                    <i class="fa-solid fa-landmark"></i>
                </div>
                <div class="card-site-name">SAWARGA</div>
                <div class="card-portal-label">Login Admin</div>
            </div>

            {{-- Error Box --}}
            @if ($errors->any())
                <div class="admin-error-box">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- Login Form --}}
            <form method="POST" action="{{ route('admin.login.post') }}" id="adminLoginForm">
                @csrf

                {{-- Username / NIP --}}
                <div class="form-group">
                    <label for="username" class="form-label">Username</label>
                    <div class="input-wrapper">
                        <i class="fa-regular fa-user input-icon"></i>
                        <input type="text" id="username" name="username"
                            class="form-input @error('username') input-error @enderror"
                            placeholder="Enter administrative ID" value="{{ old('username') }}" autocomplete="username"
                            required>
                    </div>
                </div>

                {{-- Password --}}
                <div class="form-group">
                    <label for="admin_password" class="form-label">Password</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input type="password" id="admin_password" name="password"
                            class="form-input @error('password') input-error @enderror" placeholder="••••••••"
                            autocomplete="current-password" required>
                        <button type="button" class="input-toggle" id="togglePassword"
                            aria-label="Toggle password visibility">
                            <i class="fa-regular fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                {{-- Remember Me & Forgot Password --}}
                <div class="remember-row">
                    <label class="remember-label">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        Remember Me
                    </label>
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-login" id="adminLoginBtn">
                    Login
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

            </form>

        </div>
        {{-- end .admin-login-card --}}

    </main>


    {{-- ===== SCRIPTS ===== --}}
    <script>
        // Toggle password visibility
        const toggleBtn = document.getElementById('togglePassword');
        const pwdInput = document.getElementById('admin_password');
        const eyeIcon = document.getElementById('eyeIcon');

        toggleBtn.addEventListener('click', function () {
            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
                eyeIcon.className = 'fa-regular fa-eye-slash';
            } else {
                pwdInput.type = 'password';
                eyeIcon.className = 'fa-regular fa-eye';
            }
        });
    </script>

</body>

</html>