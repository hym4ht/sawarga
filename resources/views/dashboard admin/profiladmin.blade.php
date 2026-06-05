@extends('dashboard admin.layouts.admin')

@section('title', 'Profil Admin')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/dashboard admin/profiladmin.css') }}">
@endsection

@section('content')
    <div class="page-header">
        <div class="header-text">
            <h2>Profil Saya</h2>
            <p>Kelola informasi identitas dan keamanan akun Anda.</p>
        </div>
    </div>

    <div class="profil-sections">
        @if(session('success'))
            <div class="toast-pengaduan" id="toastSuccess">
                <div class="toast-icon-wrap">
                    <i class="fa-solid fa-check"></i>
                </div>
                <div class="toast-body-text">
                    <strong>Berhasil!</strong>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" class="toast-close-btn" onclick="this.parentElement.remove()"><i
                        class="fa-solid fa-xmark"></i></button>
            </div>
        @endif
        @if($errors->any())
            <div class="toast-pengaduan" id="toastError" style="border-left-color:#ef4444;">
                <div class="toast-icon-wrap" style="background:#fef2f2; color:#ef4444;">
                    <i class="fa-solid fa-xmark"></i>
                </div>
                <div class="toast-body-text">
                    <strong>Gagal!</strong>
                    <span>{{ $errors->first() }}</span>
                </div>
                <button type="button" class="toast-close-btn" onclick="this.parentElement.remove()"><i
                        class="fa-solid fa-xmark"></i></button>
            </div>
        @endif

        <!-- Section 1: Detail Profil -->
        <div class="profil-card">
            <div class="card-body">
                <div class="profil-identity">
                    <div class="avatar-large">{{ strtoupper(substr($admin->nama_lengkap, 0, 2)) }}</div>
                    <div class="identity-text">
                        <h3>{{ $admin->nama_lengkap }}</h3>
                        <span class="role-badge">{{ strtoupper($admin->role) }}</span>
                    </div>
                </div>

                <form action="{{ route('admin.profil.update') }}" method="POST" class="profil-form">
                    @csrf
                    @method('PUT')
                    <div class="form-row">
                        <div class="form-group-half">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-input"
                                value="{{ old('username', $admin->username) }}" required>
                        </div>
                        <div class="form-group-half">
                            <label class="form-label">Nomor Telepon</label>
                            <div class="input-with-prefix">
                                <span class="prefix">+62</span>
                                <input type="text" name="no_hp" class="form-input with-prefix-input"
                                    value="{{ old('no_hp', $admin->no_hp) }}">
                            </div>
                        </div>
                    </div>
                    <div class="form-actions text-right">
                        <button type="submit" class="btn-primary">
                            Simpan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Section 2: Keamanan Akun -->
        <div class="profil-card mt-4">
            <div class="card-body">
                <form action="{{ route('admin.profil.password') }}" method="POST" class="keamanan-form">
                    @csrf
                    @method('PUT')

                    <div class="form-group-full">
                        <label class="form-label">Password Lama</label>
                        <div class="input-with-eye">
                            <input type="password" name="current_password" class="form-input"
                                placeholder="Masukkan password saat ini" required>
                            <i class="fa-solid fa-eye-slash" onclick="togglePassword(this)"></i>
                        </div>
                    </div>

                    <div class="form-group-full" style="margin-bottom: 8px;">
                        <label class="form-label">Password Baru</label>
                        <div class="input-with-eye">
                            <input type="password" name="password" id="newPassword" class="form-input"
                                placeholder="Minimal 8 karakter" minlength="8" pattern="(?=.*[a-zA-Z])(?=.*\d).{8,}"
                                title="Password harus minimal 8 karakter dan mengandung kombinasi huruf dan angka" required>
                            <i class="fa-solid fa-eye-slash" onclick="togglePassword(this)"></i>
                        </div>
                        <p class="form-hint"><i class="fa-solid fa-circle-info"></i> Minimal 8 karakter dengan kombinasi
                            huruf dan angka.</p>
                    </div>

                    <div class="form-group-full mt-3">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <div class="input-with-eye">
                            <input type="password" name="password_confirmation" id="confirmPassword" class="form-input"
                                placeholder="Ulangi password baru" minlength="8" pattern="(?=.*[a-zA-Z])(?=.*\d).{8,}"
                                title="Password harus minimal 8 karakter dan mengandung kombinasi huruf dan angka" required>
                            <i class="fa-solid fa-eye-slash" onclick="togglePassword(this)"></i>
                        </div>
                    </div>

                    <div class="form-actions text-right">
                        <button type="submit" class="btn-outline-blue">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        function togglePassword(iconObj) {
            var input = iconObj.previousElementSibling;
            if (input.type === 'password') {
                input.type = 'text';
                iconObj.classList.replace('fa-eye-slash', 'fa-eye');
            } else {
                input.type = 'password';
                iconObj.classList.replace('fa-eye', 'fa-eye-slash');
            }
        }

        setTimeout(() => {
            const toastSuccess = document.getElementById('toastSuccess');
            if (toastSuccess) {
                toastSuccess.style.opacity = '0';
                toastSuccess.style.transform = 'translateX(40px)';
                setTimeout(() => toastSuccess.remove(), 400);
            }
            const toastError = document.getElementById('toastError');
            if (toastError) {
                toastError.style.opacity = '0';
                toastError.style.transform = 'translateX(40px)';
                setTimeout(() => toastError.remove(), 400);
            }
        }, 4000);

        document.addEventListener('DOMContentLoaded', function () {
            var form = document.querySelector('.keamanan-form');
            if (form) {
                form.addEventListener('submit', function (e) {
                    var pwd = document.getElementById('newPassword');
                    var confirmPwd = document.getElementById('confirmPassword');
                    if (pwd && pwd.value) {
                        var regex = /^(?=.*[a-zA-Z])(?=.*\d).{8,}$/;
                        if (!regex.test(pwd.value)) {
                            e.preventDefault();
                            alert('Password Baru harus minimal 8 karakter dan mengandung kombinasi huruf dan angka.');
                            return;
                        }
                        if (pwd.value !== confirmPwd.value) {
                            e.preventDefault();
                            alert('Konfirmasi Password tidak cocok!');
                            return;
                        }
                    }
                });
            }
        });
    </script>
@endpush