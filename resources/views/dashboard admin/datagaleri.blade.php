@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'galeri'; @endphp

@section('title', 'Manajemen Galeri')

@section('css')
<link rel="stylesheet" href="{{ asset('css/dashboard admin/datagaleri.css') }}?v={{ time() }}">
@endsection

@section('content')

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

{{-- Page Header --}}
<div class="db-page-header">
    <div>
        <h1 class="db-title">Daftar Galeri Desa</h1>
        <p class="db-subtitle">Manajemen dokumentasi dan arsip visual desa</p>
    </div>
    <a href="{{ route('admin.galeri.tambah') }}" class="btn-add-news">
        <i class="fa-solid fa-plus"></i> Tambah Gambar
    </a>
</div>

{{-- Filter Bar --}}
<form method="GET" action="{{ route('admin.galeri') }}" class="sawarga-filter-card">
    <div class="sawarga-filter-search-wrap">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" name="search" placeholder="Cari foto atau judul..." value="{{ request('search') }}">
    </div>

    <div class="sawarga-filter-select-wrap">
        <select name="kategori">
            <option value="">Kategori</option>
            @foreach($kategoris as $k)
            <option value="{{ $k->id }}" {{ request('kategori') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
            @endforeach
        </select>
        <i class="fa-solid fa-chevron-down sawarga-chevron"></i>
    </div>

    <div class="sawarga-filter-actions">
        <button type="submit" class="sawarga-filter-btn-submit">
         Cari
        </button>
        <a href="{{ route('admin.galeri') }}" class="sawarga-filter-btn-reset">
        Reset
        </a>
    </div>
</form>

{{-- Main Card --}}
<div class="db-table-card">
    <div style="overflow-x: auto;">
        <div class="overflow-x-auto w-full">
<table class="db-table min-w-[900px] w-full">
            <thead>
                <tr>
                    <th style="width: 5%; text-align: center;">NO</th>
                    <th style="width: 15%; text-align: center;">FOTO</th>
                    <th style="width: 30%; text-align: center;">JUDUL</th>
                    <th style="width: 20%; text-align: center;">KATEGORI</th>
                    <th style="width: 15%; text-align: center;">DIUNGGAH</th>
                    <th style="width: 15%; text-align: center;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($galeris as $index => $g)
                <tr>
                    <td class="td-no" style="text-align: center;">{{ $galeris->firstItem() + $index }}</td>
                    <td class="td-thumb" style="text-align: center;">
                        @if($g->foto)
                            <img src="{{ asset('storage/' . $g->foto) }}" alt="{{ $g->judul }}" style="width:80px; height:55px; object-fit:cover; border-radius:8px; border:1.5px solid #e2e8f0; display:inline-block;">
                        @else
                            <div style="width:80px; height:55px; background:#f1f5f9; border-radius:8px; display:inline-flex; align-items:center; justify-content:center; color:#94a3b8; font-size:1.2rem; border:1.5px solid #e2e8f0;"><i class="fa-regular fa-image"></i></div>
                        @endif
                    </td>
                    <td class="td-judul" style="text-align: center;">
                        <span style="font-weight:600; color:#1e293b;">{{ $g->judul }}</span>
                    </td>
                    <td class="td-kategori" style="text-align: center;">
                        @if($g->kategori)
                        <span class="badge-kategori-abu">{{ strtoupper($g->kategori->nama) }}</span>
                        @else
                        <span style="color:#94a3b8; font-size:.85rem;">—</span>
                        @endif
                    </td>
                    <td class="td-tanggal" style="text-align: center; font-size:.85rem; color:#64748b; font-weight:500;">
                        {{ $g->created_at->translatedFormat('d F Y') }}
                    </td>
                    <td class="td-aksi" style="text-align: center;">
                        <div style="display:flex; justify-content:center; gap:8px;">
                            <a href="{{ route('admin.galeri.edit', $g->id) }}" class="aksi-btn" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <button class="aksi-btn aksi-delete" title="Hapus" onclick="bukaModalHapus('/admin/galeri/{{ $g->id }}', '{{ addslashes($g->judul) }}')">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding:48px 20px; color:#94a3b8;">
                        <i class="fa-regular fa-image" style="font-size:3rem; display:block; margin-bottom:16px;"></i>
                        <p style="font-size:1.1rem; font-weight:600; color:#64748b; margin-bottom:8px;">Belum ada foto galeri.</p>
                        <p>Klik tombol "Tambah Gambar" untuk mengunggah.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
</div>
        
        {{-- Pagination --}}
        @if($galeris->hasPages())
            {{ $galeris->links('vendor.pagination.sawarga') }}
        @else
            <div class="sawarga-pagination-wrapper">
                <div class="sawarga-pagination-info">Menampilkan {{ $galeris->count() > 0 ? 1 : 0 }}-{{ $galeris->count() }} dari {{ $galeris->total() }} data</div>
                <div class="sawarga-pagination-links">
                    <span class="page-link disabled"><i class="fa-solid fa-chevron-left"></i></span>
                    <span class="page-link active">1</span>
                    <span class="page-link disabled"><i class="fa-solid fa-chevron-right"></i></span>
                </div>
            </div>
        @endif
    </div>
</div>

{{-- Modal Konfirmasi Hapus --}}
<div class="modal-pengaduan-overlay" id="modalHapusGaleri" onclick="tutupModalHapus()">
    <div class="modal-pengaduan-box" onclick="event.stopPropagation()">
        <div class="modal-pengaduan-icon">
            <i class="fa-solid fa-trash-can"></i>
        </div>
        <h3>Hapus Foto?</h3>
        <p>Anda yakin ingin menghapus foto <strong id="modalFotoName" style="color:#1e293b;"></strong>? Tindakan ini tidak dapat dibatalkan.</p>
        <div class="modal-pengaduan-actions">
            <button class="btn-modal-batal" onclick="tutupModalHapus()">Batal</button>
            <form id="formHapusGaleri" method="POST" style="margin:0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-modal-hapus-konfirm">
                    <i class="fa-solid fa-trash-can"></i> Hapus
                </button>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function bukaModalHapus(url, judul) {
        document.getElementById('formHapusGaleri').action = url;
        document.getElementById('modalFotoName').textContent = '"' + judul + '"';
        document.getElementById('modalHapusGaleri').classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    function tutupModalHapus() {
        document.getElementById('modalHapusGaleri').classList.remove('show');
        document.body.style.overflow = '';
    }
</script>
@endpush


