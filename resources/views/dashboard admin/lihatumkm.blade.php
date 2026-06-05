@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'umkm'; @endphp

@section('title', 'Detail UMKM')

@section('css')
<link rel="stylesheet" href="{{ asset('css/dashboard admin/lihatumkm.css') }}">

@endsection

@section('content')

{{-- Breadcrumb --}}
<div class="lu-breadcrumb">
    <a href="{{ url('/admin/umkm') }}"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
</div>

{{-- Flash Toast --}}
@if(session('success'))
<div class="toast-pengaduan" id="toastPengaduanOk">
    <div class="toast-icon-wrap"><i class="fa-solid fa-circle-check"></i></div>
    <div class="toast-body-text">
        <strong>Berhasil!</strong>
        <span>{{ session('success') }}</span>
    </div>
    <button class="toast-close-btn" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
</div>
@endif

<div class="lu-grid-container">
    {{-- Left Column --}}
    <div class="lu-col-left">
        {{-- Main Info Card --}}
        <div class="lu-card info-card">
            <h1 class="produk-title">{{ $product->nama_produk }}</h1>
            <p class="produk-owner">Oleh: {{ $product->user->name ?? 'User' }}</p>
            
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-text">
                        <span class="info-label">KATEGORI</span>
                        <span class="info-value">{{ strtoupper($product->kategori->nama ?? 'UMKM') }}</span>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-text">
                        <span class="info-label">HARGA</span>
                        <span class="info-value">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-text">
                        <span class="info-label">STOK TERSEDIA</span>
                        <span class="info-value">{{ $product->stock }}</span>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-text">
                        <span class="info-label">LOKASI</span>
                        <span class="info-value">{{ $product->lokasi }}</span>
                    </div>
                </div>
                
                <div class="info-item info-wa">
                    <div class="info-text">
                        <span class="info-label">NOMOR WHATSAPP</span>
                        <span class="info-value">{{ $product->no_whatsapp }}</span>
                    </div>
                </div>
            </div>
            
            <a href="{{ $product->wa_link }}" target="_blank" class="btn-wa" style="text-decoration:none; display:inline-flex; align-items:center; justify-content:center;">
                <i class="fa-brands fa-whatsapp" style="font-size: 18px;"></i> Hubungi Penjual
            </a>
        </div>
        
        {{-- Description Card --}}
        <div class="lu-card desc-card">
            <h2 class="desc-title">Deskripsi Usaha</h2>
            <div class="desc-content">
                <p>{{ $product->deskripsi }}</p>
            </div>
        </div>
    </div>
    
    {{-- Right Column --}}
    <div class="lu-col-right">
        {{-- Profile Image --}}
        <div class="profile-image-card">
            <img src="{{ asset('storage/' . $product->gambar) }}" alt="Foto Produk" class="profile-img" style="object-fit: cover;">
        </div>
        
        {{-- Status Card — Unified --}}
        <div class="verif-card">
            
            {{-- Header Badge --}}
            @if($product->status == 'menunggu')
            <div class="verif-header verif-header-pending">
                <div>
                    <div class="verif-status-label">Status Verifikasi</div>
                    <div class="verif-status-value pending">Menunggu Review</div>
                </div>
            </div>
            @elseif($product->status == 'disetujui')
            <div class="verif-header verif-header-approved">
                <div>
                    <div class="verif-status-label">Status Verifikasi</div>
                    <div class="verif-status-value approved">Disetujui</div>
                </div>
            </div>
            @else
            <div class="verif-header verif-header-rejected">
                <div>
                    <div class="verif-status-label">Status Verifikasi</div>
                    <div class="verif-status-value rejected">Ditolak</div>
                </div>
            </div>
            @endif

            {{-- Divider --}}
            <div class="verif-divider"></div>

            {{-- Meta Info --}}
            <div class="verif-meta">
                <div class="verif-meta-item">
                    <span class="verif-meta-label"><i class="fa-regular fa-calendar"></i> Terakhir Diperbarui</span>
                    <span class="verif-meta-value">{{ $product->updated_at->translatedFormat('d F Y') }}</span>
                </div>

                @if($product->status != 'menunggu' && $product->admin)
                <div class="verif-meta-item">
                    <span class="verif-meta-label">
                        {{ $product->status == 'disetujui' ? 'Disetujui Oleh' : 'Ditolak Oleh' }}
                    </span>
                    <span class="verif-meta-value admin-name">{{ $product->admin->username }}</span>
                </div>
                @endif
            </div>

        </div>
    </div>
    
    @if($product->status === 'menunggu')
    {{-- Action Buttons --}}
    <div class="flex flex-col-reverse sm:flex-row justify-start gap-4 pb-10" style="margin-top: 32px; grid-column: 1 / -1;">
        <form action="{{ route('admin.umkm.updateStatus', $product->id) }}" method="POST" style="display:inline-block; margin:0;">
            @csrf @method('PUT')
            <input type="hidden" name="status" value="ditolak">
            <button type="submit" class="btn-mod-reject w-full sm:w-auto text-center justify-center">
             Tolak Produk
            </button>
        </form>

        <form action="{{ route('admin.umkm.updateStatus', $product->id) }}" method="POST" style="display:inline-block; margin:0;">
            @csrf @method('PUT')
            <input type="hidden" name="status" value="disetujui">
            <button type="submit" class="btn-mod-approve w-full sm:w-auto text-center justify-center">
             Setujui Produk
            </button>
        </form>
    </div>
    @endif
    
</div>

<script>
    setTimeout(() => {
        const t = document.getElementById('toastPengaduanOk');
        if (t) { t.style.opacity = '0'; t.style.transform = 'translateX(40px)'; setTimeout(() => t.remove(), 400); }
    }, 5000);
</script>

@endsection
