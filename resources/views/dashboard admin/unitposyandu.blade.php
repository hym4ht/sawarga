@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'unitposyandu'; @endphp

@section('title', 'Daftar Unit Posyandu')

@section('css')
<link rel="stylesheet" href="{{ asset('css/dashboard admin/unitposyandu.css') }}?v={{ time() }}">



@endsection

@section('content')

{{-- Flash --}}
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

{{-- MODAL KONFIRMASI HAPUS --}}
<div class="modal-pengaduan-overlay" id="modalHapusPengaduan" onclick="tutupModalHapus()">
    <div class="modal-pengaduan-box" onclick="event.stopPropagation()">
        <div class="modal-pengaduan-icon">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h3>Hapus Unit?</h3>
        <p>
            Anda akan menghapus unit posyandu ini.<br>
            Semua jadwal yang terkait juga akan terhapus permanen dari server.
        </p>
        <div class="modal-pengaduan-actions">
            <button class="btn-modal-batal" onclick="tutupModalHapus()">Batal</button>
            <form id="formHapusPengaduan" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="btn-modal-hapus-konfirm">
                    <i class="fa-solid fa-trash-can"></i> Hapus Unit
                </button>
            </form>
        </div>
    </div>
</div>{{-- Page Header --}}
<div class="up-page-header">
    <div>
        <h1 class="up-title">Daftar Unit Posyandu</h1>
        <p class="up-subtitle">Kelola infrastruktur unit kesehatan desa yang terdaftar dalam sistem.</p>
    </div>
    <a href="{{ route('admin.unitposyandu.tambah') }}" class="btn-tambah-unit" style="text-decoration:none;">
        <i class="fa-solid fa-plus"></i> Tambah Unit Baru
    </a>
</div>

{{-- Filter Bar --}}
<form method="GET" action="{{ route('admin.unitposyandu') }}" class="up-filter-bar">
    <div class="up-search-wrap w-full md:w-auto flex-grow">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" name="search" placeholder="Cari Nama Unit atau Alamat..." class="up-search-input" value="{{ request('search') }}">
    </div>
    <button type="submit" class="btn-search-up">
        <i class="fa-solid fa-magnifying-glass"></i> Cari
    </button>
    @if(request('search'))
        <a href="{{ route('admin.unitposyandu') }}" class="btn-reset-up">Reset</a>
    @endif
</form>

{{-- Table --}}
<div class="up-table-card">
    <div class="overflow-x-auto w-full">
<table class="up-table min-w-[900px] w-full">
        <thead>
            <tr>
                <th>NO</th>
                <th>NAMA UNIT</th>
                <th>KOORDINAT LOKASI</th>
                <th>ALAMAT</th>
                <th>AKSI</th>
            </tr>
        </thead>
        <tbody>
            @foreach($units as $index => $u)
            <tr>
                <td class="td-no">{{ $units->firstItem() + $index }}</td>
                <td class="td-nama"><strong>{{ $u->nama_unit }}</strong></td>
                <td class="td-koordinat">
                    <span class="koordinat-tag">{{ $u->latitude }}, {{ $u->longitude }}</span>
                </td>
                <td class="td-alamat">{{ \Illuminate\Support\Str::limit($u->alamat_lengkap, 50) }}</td>
                <td class="td-aksi">
                    <div class="flex items-center justify-center gap-2">
                        <a href="{{ route('admin.unitposyandu.edit', $u->id) }}" class="aksi-btn" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                        <button type="button" class="aksi-btn aksi-delete" title="Hapus" onclick="bukaModalHapus('{{ route('admin.unitposyandu.destroy', $u->id) }}')">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

    {{-- Footer Pagination --}}
    {{ $units->links('vendor.pagination.sawarga') }}
</div>

<script>
    // ── Toast auto-hide ──
    setTimeout(() => {
        const t = document.getElementById('toastPengaduanOk');
        if (t) { t.style.opacity = '0'; t.style.transform = 'translateX(40px)'; setTimeout(() => t.remove(), 400); }
    }, 5000);

    // ── Modal Hapus ──
    function bukaModalHapus(url) {
        document.getElementById('formHapusPengaduan').action = url;
        document.getElementById('modalHapusPengaduan').classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    function tutupModalHapus() {
        document.getElementById('modalHapusPengaduan').classList.remove('show');
        document.body.style.overflow = '';
    }
</script>

@endsection


