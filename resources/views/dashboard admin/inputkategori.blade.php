@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'kategori'; @endphp

@section('title', isset($kategori) ? 'Edit Kategori' : 'Tambah Kategori Baru')

@section('css')
<link rel="stylesheet" href="{{ asset('css/dashboard admin/inputkategori.css') }}">
<style>
.slug-preview { background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:8px; padding:10px 14px; font-family:monospace; font-size:.9rem; color:#0ea5e9; margin-top:6px; word-break:break-all; }
</style>
@endsection

@section('content')

{{-- Back Link --}}
<a href="{{ route('admin.kategori') }}" class="ik-back-link">
    <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
</a>

{{-- Page Header --}}
<div class="ik-page-header">
    <h1 class="ik-title">{{ isset($kategori) ? 'Edit Kategori' : 'Tambah Kategori Baru' }}</h1>
    <p class="ik-subtitle">
        {{ isset($kategori) ? 'Perubahan nama kategori akan otomatis diperbarui di seluruh konten yang menggunakannya.' : 'Definisikan kategori tiap menu untuk sistem sawarga' }}
    </p>
</div>

{{-- Toast Notification --}}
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
@endif

{{-- Main Form Container --}}
<form action="{{ isset($kategori) ? route('admin.kategori.update', $kategori->id) : route('admin.kategori.store') }}"
      method="POST" class="ik-form-container">
    @csrf
    @if(isset($kategori))
        @method('PUT')
    @endif

    <div class="ik-card">

        {{-- Nama Kategori --}}
        <div class="form-group">
            <label class="form-label">NAMA KATEGORI</label>
            <input type="text" name="nama" id="namaInput" class="form-input"
                   placeholder="Misal: Infrastruktur Dasar"
                   value="{{ old('nama', $kategori->nama ?? '') }}"
                   oninput="generateSlug(this.value)"
                   required>
            @error('nama')
                <span style="color:#ef4444; font-size:.85rem;">{{ $message }}</span>
            @enderror
        </div>

        {{-- Slug (auto-generated) --}}
        <div class="form-group">
            <label class="form-label">SLUG (URL)</label>
            <div class="slug-preview" id="slugPreview">
                {{ old('slug', $kategori->slug ?? 'akan-dibuat-otomatis') }}
            </div>
        </div>

        {{-- Type --}}
        <div class="form-group">
            <label class="form-label">TYPE (MODUL TARGET)</label>
            <div class="select-wrapper">
                <select name="type" required>
                    <option value="" disabled {{ !isset($kategori) ? 'selected' : '' }}>Pilih modul target...</option>
                    <option value="berita"    {{ old('type', $kategori->type ?? '') == 'berita'    ? 'selected' : '' }}>Berita</option>
                    <option value="umkm"      {{ old('type', $kategori->type ?? '') == 'umkm'      ? 'selected' : '' }}> UMKM </option>
                    <option value="galeri"    {{ old('type', $kategori->type ?? '') == 'galeri'    ? 'selected' : '' }}>Galeri </option>
                    <option value="pengaduan" {{ old('type', $kategori->type ?? '') == 'pengaduan' ? 'selected' : '' }}>Pengaduan </option>
                </select>
                <i class="fa-solid fa-chevron-down select-icon"></i>
            </div>
            @error('type')
                <span style="color:#ef4444; font-size:.85rem;">{{ $message }}</span>
            @enderror

        </div>

    </div>

    <div class="flex flex-col-reverse sm:flex-row justify-start gap-4 pb-10" style="margin-top: 32px;">
        <a href="{{ route('admin.kategori') }}" class="btn-batal w-full sm:w-auto text-center">Batal</a>
        <button type="submit" class="btn-submit w-full sm:w-auto text-center justify-center">
            {{ isset($kategori) ? 'Update Kategori' : 'Simpan Data' }}
        </button>
    </div>
</form>

<script>
function generateSlug(value) {
    // Simple slug generator in JS
    var slug = value.toLowerCase()
        .replace(/[^a-z0-9\s-]/g, '')
        .trim()
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-');
    document.getElementById('slugPreview').textContent = slug || 'dibuat-otomatis';
}

// Initialize on page load if editing
document.addEventListener('DOMContentLoaded', function() {
    var nama = document.getElementById('namaInput').value;
    if (nama) generateSlug(nama);
});

setTimeout(() => {
    const toast = document.getElementById('toastSuccess');
    if (toast) {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(40px)';
        setTimeout(() => toast.remove(), 400);
    }
}, 4000);
</script>

@endsection
