<style>
.fp-modal-overlay {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0, 0, 0, 0.4);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}
.fp-card {
    background: #fff;
    width: 100%;
    max-width: 450px;
    border-radius: 12px;
    padding: 32px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    font-family: 'Plus Jakarta Sans', sans-serif;
    text-align: center;
}
.fp-icon {
    font-size: 40px;
    color: #0F172A;
    margin-bottom: 16px;
}
.fp-title {
    font-size: 24px;
    font-weight: 700;
    color: #0F172A;
    margin-bottom: 12px;
}
.fp-subtitle {
    font-size: 14px;
    color: #64748B;
    margin-bottom: 32px;
    line-height: 1.5;
}
.fp-form-group {
    text-align: left;
    margin-bottom: 24px;
}
.fp-label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: #0F172A;
    margin-bottom: 8px;
}
.fp-input-wrapper {
    position: relative;
}
.fp-input-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #94A3B8;
}
.fp-input {
    width: 100%;
    padding: 12px 14px 12px 40px;
    border: 1px solid #CBD5E1;
    border-radius: 8px;
    font-size: 14px;
    color: #0F172A;
    outline: none;
    transition: border-color 0.2s;
    box-sizing: border-box;
}
.fp-input:focus {
    border-color: #3B82F6;
}
.fp-btn-submit {
    width: 100%;
    padding: 14px;
    background: #1E293B;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    margin-bottom: 24px;
    transition: background 0.2s;
}
.fp-btn-submit:hover {
    background: #0F172A;
}
.fp-btn-back {
    background: none;
    border: none;
    color: #475569;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
}
.fp-btn-back:hover {
    color: #0F172A;
}
.fp-success-state {
    display: none;
}
.fp-success-icon {
    font-size: 48px;
    color: #0AD18B;
    margin-bottom: 16px;
}
</style>

<div class="fp-modal-overlay" id="forgotPasswordModal">
    <div class="fp-card" id="fpInitialState">
        <div style="position: relative; display: inline-block; margin-bottom: 16px;">
            <i class="fa-solid fa-arrow-rotate-left" style="font-size: 40px; color: #0F172A;"></i>
            <i class="fa-solid fa-lock" style="font-size: 16px; color: #0F172A; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);"></i>
        </div>
        <h2 class="fp-title">Lupa Password</h2>
        <p class="fp-subtitle">Masukkan Nomor Induk Kependudukan (NIK) Anda yang terdaftar untuk menerima tautan pemulihan.</p>

        <form id="forgotPasswordForm" onsubmit="submitForgotPassword(event)">
            @csrf
            <div class="fp-form-group">
                <label class="fp-label" for="fp_nik">NIK (Nomor Induk Kependudukan)</label>
                <div class="fp-input-wrapper">
                    <i class="fa-regular fa-id-card fp-input-icon"></i>
                    <input type="text" id="fp_nik" name="nik" class="fp-input" placeholder="Masukkan 16 digit NIK" required pattern="\d{16}" maxlength="16">
                </div>
                <div id="fp_error" style="color:#EF4444; font-size: 13px; margin-top: 8px; display: none; text-align: left;"><i class="fa-solid fa-circle-exclamation"></i> <span></span></div>
            </div>

            <button type="submit" class="fp-btn-submit" id="fp_submit_btn">KIRIM LINK PEMULIHAN</button>
        </form>

        <button class="fp-btn-back" onclick="closeForgotPasswordModal()"><i class="fa-solid fa-arrow-left"></i> Kembali ke Login</button>
    </div>

    <!-- Success State -->
    <div class="fp-card fp-success-state" id="fpSuccessState">
        <i class="fa-solid fa-circle-check fp-success-icon"></i>
        <h2 class="fp-title">Berhasil Terkirim</h2>
        <p class="fp-subtitle" id="fpSuccessMessage">Link telah dikirim ke email terdaftar Anda. Silakan cek kotak masuk.</p>
        
        <button class="fp-btn-submit" onclick="closeForgotPasswordModal()">KEMBALI KE LOGIN</button>
    </div>
</div>

<script>
    function openForgotPasswordModal() {
        document.getElementById('forgotPasswordModal').style.display = 'flex';
        // Reset states
        document.getElementById('fpInitialState').style.display = 'block';
        document.getElementById('fpSuccessState').style.display = 'none';
        document.getElementById('fp_nik').value = '';
        document.getElementById('fp_error').style.display = 'none';
    }

    function closeForgotPasswordModal() {
        document.getElementById('forgotPasswordModal').style.display = 'none';
    }

    // Close when clicking outside
    window.addEventListener('click', function(e) {
        if (e.target === document.getElementById('forgotPasswordModal')) {
            closeForgotPasswordModal();
        }
    });

    function submitForgotPassword(e) {
        e.preventDefault();
        const nik = document.getElementById('fp_nik').value;
        const btn = document.getElementById('fp_submit_btn');
        const errorDiv = document.getElementById('fp_error');
        
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> MEMPROSES...';
        btn.disabled = true;
        errorDiv.style.display = 'none';

        fetch('{{ route('forgot.password.post') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ nik: nik })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                document.getElementById('fpInitialState').style.display = 'none';
                document.getElementById('fpSuccessState').style.display = 'block';
                document.getElementById('fpSuccessMessage').textContent = data.message;
            } else {
                errorDiv.querySelector('span').textContent = data.message;
                errorDiv.style.display = 'block';
                btn.innerHTML = 'KIRIM LINK PEMULIHAN';
                btn.disabled = false;
            }
        })
        .catch(err => {
            errorDiv.querySelector('span').textContent = 'Terjadi kesalahan sistem. Coba lagi.';
            errorDiv.style.display = 'block';
            btn.innerHTML = 'KIRIM LINK PEMULIHAN';
            btn.disabled = false;
        });
    }
</script>
