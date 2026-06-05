@extends('dashboard admin.layouts.admin')

@section('title', 'Data Admin')

@section('css')
<link rel="stylesheet" href="{{ asset('css/dashboard admin/dataadmin.css') }}">
@endsection

@section('content')
<div class="page-header">
    <div class="header-text">
        <h2>Manajemen Staf Admin</h2>
        <p>Kelola akses dan peran staf desa untuk sistem administrasi.</p>
    </div>
    <div class="header-action">
        <a href="{{ route('admin.manajemen.tambah') }}" class="btn-tambah">
            <i class="fa-solid fa-plus"></i> Tambah Admin Baru
        </a>
    </div>
</div>

<div class="admin-card">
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
    
    @if(session('error') || $errors->any())
    <div class="toast-pengaduan" id="toastError" style="border-left-color:#ef4444;">
        <div class="toast-icon-wrap" style="background:#fef2f2; color:#ef4444;">
            <i class="fa-solid fa-xmark"></i>
        </div>
        <div class="toast-body-text">
            <strong>Gagal!</strong>
            <span>{{ session('error') ?? $errors->first() }}</span>
        </div>
        <button type="button" class="toast-close-btn" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
    </div>
    @endif

    <div class="table-responsive">
        <div class="overflow-x-auto w-full">
<table class="admin-table min-w-[900px] w-full">
            <thead>
                <tr>
                    <th style="width: 5%; text-align: center;">NO</th>
                    <th style="width: 25%; text-align: center;">NAMA</th>
                    <th style="width: 20%; text-align: center;">USERNAME</th>
                    <th style="width: 15%; text-align: center;">ROLE</th>
                    <th style="width: 15%; text-align: center;">STATUS</th>
                    <th style="width: 20%; text-align: center;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($admins as $index => $admin)
                <tr>
                    <td style="text-align: center;">{{ $admins->firstItem() + $index }}</td>
                    <td style="text-align: center;">
                        <div class="admin-name" style="justify-content: center;">{{ $admin->nama_lengkap }}</div>
                    </td>
                    <td style="text-align: center;">{{ $admin->username }}</td>
                    <td style="text-align: center;">
                        @if($admin->role === 'Super Admin')
                            <span class="role-badge role-super">SUPER ADMIN</span>
                        @else
                            <span class="role-badge role-operator">OPERATOR</span>
                        @endif
                    </td>
                    <td style="text-align: center;">
                        @if($admin->status === 'online')
                            <span class="status-badge status-online">ONLINE</span>
                        @else
                            <span class="status-badge status-offline">OFFLINE</span>
                        @endif
                    </td>
                    <td class="action-cell" style="text-align: center;">
                        <div style="display:flex; justify-content:center; gap:8px;">
                            <a href="{{ route('admin.manajemen.edit', $admin->id) }}" class="aksi-btn" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                            
                            <button type="button" class="aksi-btn" title="Reset Password" onclick="bukaModalReset('{{ route('admin.manajemen.reset', $admin->id) }}', '{{ addslashes($admin->nama_lengkap) }}')">
                                <i class="fa-solid fa-clock-rotate-left"></i>
                            </button>
                            
                            @if($admin->id !== session('admin_id'))
                            <button type="button" class="aksi-btn aksi-delete" title="Hapus" onclick="bukaModalHapus('{{ route('admin.manajemen.destroy', $admin->id) }}', '{{ addslashes($admin->nama_lengkap) }}')">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 24px; text-align: center;">Belum ada data admin.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
</div>
    </div>

    @if($admins->hasPages())
        {{ $admins->links('vendor.pagination.sawarga') }}
    @else
        <div class="sawarga-pagination-wrapper">
            <div class="sawarga-pagination-info">Menampilkan {{ $admins->count() > 0 ? 1 : 0 }}-{{ $admins->count() }} dari {{ $admins->total() }} data</div>
            <div class="sawarga-pagination-links">
                <span class="page-link disabled"><i class="fa-solid fa-chevron-left"></i></span>
                <span class="page-link active">1</span>
                <span class="page-link disabled"><i class="fa-solid fa-chevron-right"></i></span>
            </div>
        </div>
    @endif
</div>

{{-- Modal Konfirmasi Hapus --}}
<div class="modal-pengaduan-overlay" id="modalHapusAdmin" onclick="tutupModalHapus()">
    <div class="modal-pengaduan-box" onclick="event.stopPropagation()">
        <div class="modal-pengaduan-icon">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h3>Hapus Admin?</h3>
        <p>Anda akan menghapus data admin "<strong id="hapusTitle"></strong>". Data ini akan dihapus permanen dari sistem.</p>
        <div class="modal-pengaduan-actions">
            <button class="btn-modal-batal" onclick="tutupModalHapus()">Batal</button>
            <form id="formHapusAdmin" method="POST" style="margin:0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-modal-hapus-konfirm">
                    <i class="fa-solid fa-trash-can"></i> Hapus Admin
                </button>
            </form>
        </div>
    </div>
</div>

{{-- Modal Konfirmasi Reset Password --}}
<div class="modal-pengaduan-overlay" id="modalResetAdmin" onclick="tutupModalReset()">
    <div class="modal-pengaduan-box" onclick="event.stopPropagation()">
        <div class="modal-pengaduan-icon" style="color: #f59e0b; background: #fffbeb;">
            <i class="fa-solid fa-clock-rotate-left"></i>
        </div>
        <h3>Reset Password?</h3>
        <p>Anda akan mereset password admin "<strong id="resetTitle"></strong>" menjadi <strong>sawarga123</strong>.</p>
        <div class="modal-pengaduan-actions">
            <button class="btn-modal-batal" onclick="tutupModalReset()">Batal</button>
            <form id="formResetAdmin" method="POST" style="margin:0;">
                @csrf
                @method('PUT')
                <button type="submit" class="btn-modal-hapus-konfirm" style="background: #f59e0b;">
                    <i class="fa-solid fa-clock-rotate-left"></i> Reset Password
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function bukaModalHapus(actionUrl, judul) {
    document.getElementById('hapusTitle').innerText = judul;
    document.getElementById('formHapusAdmin').action = actionUrl;
    document.getElementById('modalHapusAdmin').classList.add('show');
}
function tutupModalHapus() {
    document.getElementById('modalHapusAdmin').classList.remove('show');
}
function bukaModalReset(actionUrl, judul) {
    document.getElementById('resetTitle').innerText = judul;
    document.getElementById('formResetAdmin').action = actionUrl;
    document.getElementById('modalResetAdmin').classList.add('show');
}
function tutupModalReset() {
    document.getElementById('modalResetAdmin').classList.remove('show');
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
</script>
@endpush
@endsection


