<style>
    .auth-modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.4);
        backdrop-filter: blur(4px);
        align-items: center;
        justify-content: center;
    }

    .auth-modal-content {
        background-color: white;
        border-radius: 20px;
        padding: 40px;
        width: 90%;
        max-width: 420px;
        text-align: center;
        position: relative;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        font-family: 'Plus Jakarta Sans', sans-serif;
        animation: modalFadeIn 0.3s ease-out forwards;
    }

    @keyframes modalFadeIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .close-modal {
        position: absolute;
        top: 15px;
        right: 20px;
        background: none;
        border: none;
        font-size: 20px;
        color: #6c757d;
        cursor: pointer;
        transition: color 0.2s;
    }

    .close-modal:hover {
        color: #343a40;
    }

    .auth-icon {
        margin-bottom: 25px;
        display: flex;
        justify-content: center;
    }

    .fingerprint-icon {
        width: 70px;
        height: 70px;
        background-color: #f1f3f5;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 35px;
        color: #1a237e;
        position: relative;
    }

    .badge-success {
        position: absolute;
        top: -5px;
        right: -5px;
        background-color: #20c997;
        color: white;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        border: 2px solid white;
    }

    .auth-modal h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0b1460;
        margin-bottom: 15px;
    }

    .auth-modal p {
        font-size: 14px;
        color: #495057;
        line-height: 1.6;
        margin-bottom: 30px;
    }

    .btn-login-modal {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        background-color: #111827;
        color: white;
        padding: 14px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        font-size: 15px;
        margin-bottom: 25px;
        transition: background-color 0.3s;
        border: none;
        cursor: pointer;
    }

    .btn-login-modal:hover {
        background-color: #1f2937;
        color: white;
    }

    .register-link {
        font-size: 14px;
        color: #495057;
        margin-bottom: 30px;
    }

    .register-link a {
        color: #0b1460;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 8px;
        font-size: 15px;
    }

    .register-link a:hover {
        text-decoration: underline;
    }

    .security-note {
        font-size: 11px;
        color: #adb5bd;
        border-top: 1px solid #f1f3f5;
        padding-top: 20px;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 15px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .security-note span {
        display: flex;
        align-items: center;
        gap: 5px;
    }
</style>

<div id="authModal" class="auth-modal">
    <div class="auth-modal-content">
        <button class="close-modal" onclick="closeAuthModal()"><i class="fa-solid fa-xmark"></i></button>

        <div class="auth-icon">
            <div class="fingerprint-icon">
                <i class="fa-solid fa-fingerprint"></i>
                <div class="badge-success"><i class="fa-solid fa-check"></i></div>
            </div>
        </div>

        <h2>Identitas Diperlukan</h2>
        <p>Untuk alasan keamanan dan integritas data kependudukan, pelayanan hanya dapat dilakukan oleh
            warga yang telah terverifikasi melalui NIK.</p>

        <a href="{{ route('login') }}" class="btn-login-modal">
            <i class="fa-solid fa-right-to-bracket"></i> Login
        </a>

        <div class="register-link">
            Belum punya akun?<br>
            <a href="{{ route('register') }}">Daftar Sekarang <i class="fa-solid fa-chevron-right"
                    style="font-size: 12px;"></i></a>
        </div>
    </div>
</div>

<script>
    function showAuthModal() {
        const modal = document.getElementById('authModal');
        modal.style.display = 'flex';
    }

    function closeAuthModal() {
        const modal = document.getElementById('authModal');
        modal.style.display = 'none';
    }

    // Close when clicking outside the modal content
    window.addEventListener('click', function (event) {
        const modal = document.getElementById('authModal');
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });
</script>