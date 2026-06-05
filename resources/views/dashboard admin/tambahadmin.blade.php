@extends('dashboard admin.layouts.admin')

@section('title', isset($admin) ? 'Edit Admin' : 'Tambah Admin')

@section('css')
<link rel="stylesheet" href="{{ asset('css/dashboard admin/tambahadmin.css') }}?v={{ time() }}">
@endsection

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.manajemen.data') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-[#0B132B] text-sm font-semibold transition-colors duration-200" style="text-decoration: none;">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
    </a>
</div>

<div class="page-header">
    <div class="header-text">
        <h2>{{ isset($admin) ? 'Edit Data Admin' : 'Tambah Admin Baru' }}</h2>
        <p>Lengkapi formulir di bawah ini untuk {{ isset($admin) ? 'memperbarui' : 'menambahkan' }} akses administratif ke dalam sistem.</p>
    </div>
</div>

<form action="{{ isset($admin) ? route('admin.manajemen.update', $admin->id) : route('admin.manajemen.store') }}" method="POST" class="admin-form">
    @csrf
    @if(isset($admin))
        @method('PUT')
    @endif

    <div class="admin-card">
        @if($errors->any())
            <div style="padding: 16px; background-color: #fee2e2; color: #b91c1c; border-bottom: 1px solid #e2e8f0;">
                {{ $errors->first() }}
            </div>
        @endif
        
        <div class="form-group-full">
            <label class="form-label">NAMA LENGKAP</label>
            <input type="text" name="nama_lengkap" class="form-input" placeholder="Masukkan nama lengkap" value="{{ old('nama_lengkap', $admin->nama_lengkap ?? '') }}" required>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="form-group-full !mb-0">
                <label class="form-label">USERNAME</label>
                <input type="text" name="username" class="form-input" placeholder="Pilih username" value="{{ old('username', $admin->username ?? '') }}" required>
            </div>
            
            <div class="form-group-full !mb-0">
                <label class="form-label">PILIH ROLE</label>
                <div class="select-wrapper">
                    <select name="role" class="form-select" required>
                        <option value="" disabled {{ !isset($admin) ? 'selected' : '' }}>Pilih hak akses</option>
                        <option value="Super Admin" {{ old('role', $admin->role ?? '') === 'Super Admin' ? 'selected' : '' }}>Super Admin</option>
                        <option value="Operator" {{ old('role', $admin->role ?? '') === 'Operator' ? 'selected' : '' }}>Operator</option>
                    </select>
                    <i class="fa-solid fa-chevron-down select-icon"></i>
                </div>
            </div>
        </div>

        @if(!isset($admin))
        <div class="form-group-full" style="margin-bottom: 8px;">
            <label class="form-label">PASSWORD</label>
            <div class="input-with-eye">
                <input type="password" name="password" class="form-input" placeholder="Buat password yang kuat" minlength="8" pattern="(?=.*[a-zA-Z])(?=.*\d).{8,}" title="Password harus minimal 8 karakter dan mengandung kombinasi huruf dan angka" required>
                <i class="fa-solid fa-eye-slash" onclick="togglePassword(this)"></i>
            </div>
            <p class="form-hint">Minimal 8 karakter dengan kombinasi huruf dan angka.</p>
        </div>
        @endif

    </div>

    <div class="flex flex-col-reverse sm:flex-row justify-start gap-4 pb-10" style="margin-top: 32px;">
        <a href="{{ route('admin.manajemen.data') }}" class="btn-cancel w-full sm:w-auto text-center">Batal</a>
        <button type="submit" class="btn-submit w-full sm:w-auto text-center">Simpan Data</button>
    </div>
</form>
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

    document.addEventListener('DOMContentLoaded', function() {
        var form = document.querySelector('.admin-form');
        if (form) {
            form.addEventListener('submit', function(e) {
                var pwd = document.querySelector('input[name="password"]');
                if (pwd && pwd.value) {
                    var regex = /^(?=.*[a-zA-Z])(?=.*\d).{8,}$/;
                    if (!regex.test(pwd.value)) {
                        e.preventDefault();
                        alert('Password harus minimal 8 karakter dan mengandung kombinasi huruf dan angka.');
                    }
                }
            });
        }
    });
</script>
@endpush
