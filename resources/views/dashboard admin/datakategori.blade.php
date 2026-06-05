@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'kategori'; @endphp

@section('title', 'Master Kategori')

@section('css')
<link rel="stylesheet" href="{{ asset('css/dashboard admin/datakategori.css') }}?v={{ time() }}">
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
    <button type="button" class="toast-close-btn" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
</div>
@endif

{{-- Page Header --}}
<div class="dk-page-header">
    <div>
        <h1 class="dk-title">Master Kategori</h1>
        <p class="dk-subtitle">Kelola direktori kategori untuk berbagai modul layanan desa.</p>
    </div>
    <a href="{{ route('admin.kategori.tambah') }}" class="btn-add-kategori">
        <i class="fa-solid fa-plus"></i> Tambah Kategori
    </a>
</div>

{{-- Filter Bar --}}
<form method="GET" action="{{ route('admin.kategori') }}" class="sawarga-filter-card">
    <div class="sawarga-filter-search-wrap">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" name="search" placeholder="Cari nama kategori atau slug..." value="{{ request('search') }}">
    </div>

    <div class="sawarga-filter-select-wrap">
        <select name="type">
            <option value="">Type</option>
            <option value="berita"    {{ request('type') == 'berita'    ? 'selected' : '' }}>Berita</option>
            <option value="umkm"      {{ request('type') == 'umkm'      ? 'selected' : '' }}>UMKM</option>
            <option value="galeri"    {{ request('type') == 'galeri'    ? 'selected' : '' }}>Galeri</option>
            <option value="pengaduan" {{ request('type') == 'pengaduan' ? 'selected' : '' }}>Pengaduan</option>
        </select>
        <i class="fa-solid fa-chevron-down sawarga-chevron"></i>
    </div>

    <div class="sawarga-filter-actions">
        <button type="submit" class="sawarga-filter-btn-submit">
         Cari
        </button>
        <a href="{{ route('admin.kategori') }}" class="sawarga-filter-btn-reset">
         Reset
        </a>
    </div>
</form>

{{-- Main Card --}}
<div class="dk-main-card">

    {{-- Table --}}
    <div class="table-responsive" style="overflow-x: auto;">
        <div class="overflow-x-auto w-full">
<table class="dk-table min-w-[900px] w-full">
        <thead>
            <tr>
                <th style="width: 5%; text-align: center;">NO</th>
                <th style="width: 30%; text-align: center;">NAMA KATEGORI</th>
                <th style="width: 30%; text-align: center;">SLUG</th>
                <th style="width: 20%; text-align: center;">TYPE</th>
                <th style="width: 15%; text-align: center;">AKSI</th>
            </tr>
        </thead>
        <tbody>
            @php
            $typeColors = [
                'berita'    => 'type-berita',
                'umkm'      => 'type-umkm',
                'galeri'    => 'type-galeri',
                'pengaduan' => 'type-pengaduan',
            ];
            @endphp

            @forelse($kategoris as $index => $k)
            <tr>
                <td class="td-no" style="text-align: center;">{{ $kategoris->firstItem() + $index }}</td>
                <td class="td-nama" style="text-align: center;"><span>{{ $k->nama }}</span></td>
                <td class="td-slug" style="text-align: center;"><code>{{ $k->slug }}</code></td>
                <td class="td-type" style="text-align: center;">
                    <span class="badge-type {{ $typeColors[$k->type] ?? '' }}">{{ strtoupper($k->type) }}</span>
                </td>
                <td class="td-aksi" style="text-align: center;">
                    <div style="display:flex; justify-content:center; gap:8px;">
                        <a href="{{ route('admin.kategori.edit', $k->id) }}" class="aksi-btn" title="Edit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <button type="button" class="aksi-btn aksi-delete" title="Hapus"
                            onclick="bukaModalHapus('{{ route('admin.kategori.destroy', $k->id) }}', '{{ addslashes($k->nama) }}')">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center; padding:32px; color:#94a3b8;">
                    <i class="fa-solid fa-folder-open" style="font-size:2rem; display:block; margin-bottom:8px;"></i>
                    Belum ada kategori. Silakan tambahkan kategori baru.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
    </div>

    {{-- Pagination --}}
    @if($kategoris->hasPages())
        {{ $kategoris->links('vendor.pagination.sawarga') }}
    @else
        <div class="sawarga-pagination-wrapper">
            <div class="sawarga-pagination-info">Menampilkan {{ $kategoris->count() > 0 ? 1 : 0 }}-{{ $kategoris->count() }} dari {{ $kategoris->total() }} data</div>
            <div class="sawarga-pagination-links">
                <span class="page-link disabled"><i class="fa-solid fa-chevron-left"></i></span>
                <span class="page-link active">1</span>
                <span class="page-link disabled"><i class="fa-solid fa-chevron-right"></i></span>
            </div>
        </div>
    @endif
</div>

{{-- Modal Konfirmasi Hapus --}}
<div class="modal-pengaduan-overlay" id="modalHapusKategori" onclick="tutupModalHapus()">
    <div class="modal-pengaduan-box" onclick="event.stopPropagation()">
        <div class="modal-pengaduan-icon">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h3>Hapus Kategori?</h3>
        <p>Anda akan menghapus kategori "<strong id="hapusTitle"></strong>". <br><span style="color:#ef4444;">⚠ Peringatan:</span> Konten yang masih menggunakan kategori ini sebaiknya dipindahkan terlebih dahulu agar data tidak hilang.</p>
        <div class="modal-pengaduan-actions">
            <button class="btn-modal-batal" onclick="tutupModalHapus()">Batal</button>
            <form id="formHapusKategori" method="POST" style="margin:0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-modal-hapus-konfirm">
                    <i class="fa-solid fa-trash-can"></i> Hapus Kategori
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function bukaModalHapus(actionUrl, judul) {
    document.getElementById('hapusTitle').innerText = judul;
    document.getElementById('formHapusKategori').action = actionUrl;
    document.getElementById('modalHapusKategori').classList.add('show');
}
function tutupModalHapus() {
    document.getElementById('modalHapusKategori').classList.remove('show');
}
setTimeout(() => {
    const toast = document.getElementById('toastSuccess');
    if (toast) {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(40px)';
        setTimeout(() => toast.remove(), 400);
    }
}, 4000);
</script>
@endpush

@endsection



