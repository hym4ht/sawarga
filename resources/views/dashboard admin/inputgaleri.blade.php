@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'galeri'; @endphp

@section('title', isset($galeri) ? 'Edit Koleksi' : 'Tambah Koleksi Baru')

@section('css')
<link rel="stylesheet" href="{{ asset('css/dashboard admin/inputgaleri.css') }}">

@endsection

@section('content')

{{-- Back Link --}}
<a href="{{ route('admin.galeri') }}" class="ig-back-link">
    <i class="fa-solid fa-arrow-left"></i> KEMBALI KE GALERI
</a>

{{-- Page Header --}}
<div class="ig-page-header">
    <h1 class="ig-title">{{ isset($galeri) ? 'Edit Koleksi' : 'Tambah Koleksi Baru' }}</h1>
    <p class="ig-subtitle">Publikasikan dokumentasi kegiatan desa dalam format galeri yang rapi dan profesional.</p>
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
    <button class="toast-close-btn" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
</div>
<script>
    setTimeout(() => {
        const toast = document.getElementById('toastSuccess');
        if (toast) {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(40px)';
            setTimeout(() => toast.remove(), 400);
        }
    }, 4000);
</script>
@endif

{{-- Main Form --}}
<form action="{{ isset($galeri) ? route('admin.galeri.update', $galeri->id) : route('admin.galeri.store') }}"
      method="POST" enctype="multipart/form-data" class="ig-form-container">
    @csrf
    @if(isset($galeri)) @method('PUT') @endif

    <div class="ig-card">

        {{-- Judul --}}
        <div class="form-group">
            <label class="form-label">Judul Koleksi</label>
            <input type="text" name="judul" class="form-input"
                   placeholder="Contoh: Peresmian Jembatan Desa Sawarga"
                   value="{{ old('judul', $galeri->judul ?? '') }}" required>
            @error('judul') <span style="color:#ef4444;font-size:.85rem;">{{ $message }}</span> @enderror
        </div>

        {{-- Kategori --}}
        <div class="form-group">
            <label class="form-label">Kategori</label>
            <div class="select-wrapper">
                <select name="kategori_id">
                    <option value="">Pilih kategori koleksi...</option>
                    @foreach($kategoris ?? [] as $k)
                    <option value="{{ $k->id }}" {{ old('kategori_id', $galeri->kategori_id ?? '') == $k->id ? 'selected' : '' }}>
                        {{ $k->nama }}
                    </option>
                    @endforeach
                </select>
                <div class="select-icon">
                    <i class="fa-solid fa-chevron-up"></i>
                    <i class="fa-solid fa-chevron-down"></i>
                </div>
            </div>
            @error('kategori_id') <span style="color:#ef4444;font-size:.85rem;">{{ $message }}</span> @enderror
        </div>

        {{-- Upload Foto --}}
        <div class="form-group">
            <label class="form-label">Unggah Media {{ isset($galeri) ? '(Biarkan kosong jika tidak diganti)' : '' }}</label>
            <div class="upload-area" onclick="document.getElementById('fotoInput').click()">
                <div class="upload-icon">
                    <i class="fa-regular fa-image"></i>
                    <i class="fa-solid fa-plus overlay-icon"></i>
                </div>
                <h3 class="upload-title">Tarik foto ke sini</h3>
                <p class="upload-desc">Atau <span class="text-blue">pilih dari perangkat</span></p>
                <div class="upload-tags">
                    <span class="tag">JPG</span>
                    <span class="tag">PNG</span>
                    <span class="tag">WEBP</span>
                </div>
                <input type="file" id="fotoInput" name="foto" accept="image/*" onchange="previewImage(this)">
            </div>

            {{-- Preview gambar baru --}}
            <img id="imgPreview" class="img-preview-box" src="#" alt="Preview">

            {{-- Preview gambar yang sudah ada (saat edit) --}}
            @if(isset($galeri) && $galeri->foto)
            <div style="margin-top:12px;">
                <p style="font-size:.85rem; color:#64748b; margin-bottom:6px;"><i class="fa-solid fa-image"></i> Foto saat ini:</p>
                <img src="{{ asset('storage/' . $galeri->foto) }}" alt="Current photo"
                     style="width:100%; max-height:200px; object-fit:cover; border-radius:10px; border:2px solid #e2e8f0;">
            </div>
            @endif
        </div>

    </div>

    {{-- Footer Actions --}}
    <div class="ig-form-actions">
        <button type="submit" class="btn-submit">
            {{ isset($galeri) ? 'Simpan Perubahan' : 'Publikasikan Koleksi' }}
        </button>
        <a href="{{ route('admin.galeri') }}" class="btn-cancel" style="display:inline-flex; align-items:center; text-decoration:none; padding:12px 24px; border-radius:10px; border:1.5px solid #e2e8f0; background:#ffffff; color:#374151; font-weight:600; cursor:pointer; box-shadow: 0 1px 4px rgba(0,0,0,0.06); transition: box-shadow 0.2s, border-color 0.2s;" onmouseover="this.style.borderColor='#94a3b8'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)'" onmouseout="this.style.borderColor='#e2e8f0'; this.style.boxShadow='0 1px 4px rgba(0,0,0,0.06)'">
            Batal
        </a>
    </div>

</form>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var img = document.getElementById('imgPreview');
            img.src = e.target.result;
            img.classList.add('show');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Drag and drop
var uploadArea = document.querySelector('.upload-area');
uploadArea.addEventListener('dragover', function(e) {
    e.preventDefault();
    this.style.borderColor = '#0AD18B';
    this.style.background = '#f0fdf4';
});
uploadArea.addEventListener('dragleave', function() {
    this.style.borderColor = '';
    this.style.background = '';
});
uploadArea.addEventListener('drop', function(e) {
    e.preventDefault();
    this.style.borderColor = '';
    this.style.background = '';
    var file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        var input = document.getElementById('fotoInput');
        var dt = new DataTransfer();
        dt.items.add(file);
        input.files = dt.files;
        previewImage(input);
    }
});
</script>

@endsection
