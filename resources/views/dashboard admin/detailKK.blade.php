@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'penduduk'; @endphp

@section('title', 'Detail Kartu Keluarga')

@section('css')
<link rel="stylesheet" href="{{ asset('css/dashboard admin/detailKK.css') }}?v={{ time() }}">
<style>
    /* Table Centering for Detail KK */
    .dkk-table th, .dkk-table td {
        text-align: center !important;
        vertical-align: middle !important;
    }
    /* Let first column (Name) remain left aligned for readability */
    .dkk-table th:first-child, .dkk-table td:first-child {
        text-align: left !important;
    }
    
    /* ── MODAL CSS ── */
    .modal-pengaduan-overlay {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px);
        z-index: 9999; display: flex; align-items: center; justify-content: center;
        opacity: 0; visibility: hidden; transition: all 0.3s ease;
    }
    .modal-pengaduan-overlay.show { opacity: 1; visibility: visible; }
    .modal-pengaduan-box {
        background: #fff; width: 90%; max-width: 400px;
        border-radius: 20px; padding: 32px 24px; text-align: center;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        transform: scale(0.9); opacity: 0; transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .modal-pengaduan-overlay.show .modal-pengaduan-box { transform: scale(1); opacity: 1; }
    .modal-pengaduan-icon {
        width: 64px; height: 64px; border-radius: 50%;
        background: #fee2e2; color: #ef4444; font-size: 28px;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 20px;
    }
    .modal-pengaduan-box h3 {
        font-size: 20px; color: #0f172a; margin-bottom: 12px; font-weight: 800;
    }
    .modal-pengaduan-box p {
        font-size: 14px; color: #64748b; line-height: 1.6; margin-bottom: 24px;
    }
    .modal-pengaduan-actions {
        display: flex; gap: 12px; justify-content: center;
    }
    .btn-modal-batal {
        flex: 1; padding: 12px; border-radius: 12px; border: 1.5px solid #e2e8f0;
        background: #fff; color: #64748b; font-weight: 700; font-size: 14px;
        cursor: pointer; transition: all 0.2s;
    }
    .btn-modal-batal:hover { background: #f8fafc; border-color: #cbd5e1; color: #0f172a; }
    .btn-modal-hapus-konfirm {
        flex: 1; padding: 12px; border-radius: 12px; border: none;
        background: #ef4444; color: #fff; font-weight: 700; font-size: 14px;
        cursor: pointer; transition: background 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px;
    }
    .btn-modal-hapus-konfirm:hover { background: #dc2626; }
</style>
@endsection

@section('content')

{{-- MODAL KONFIRMASI HAPUS --}}
<div class="modal-pengaduan-overlay" id="modalHapusPengaduan" onclick="tutupModalHapus()">
    <div class="modal-pengaduan-box" onclick="event.stopPropagation()">
        <div class="modal-pengaduan-icon">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h3>Hapus Anggota Keluarga?</h3>
        <p>
            Anda akan menghapus data <strong id="modalNamaPenduduk"></strong> dari Kartu Keluarga ini.<br>
            Semua data yang terkait juga akan terhapus permanen dari server.
        </p>
        <div class="modal-pengaduan-actions">
            <button class="btn-modal-batal" onclick="tutupModalHapus()">Batal</button>
            <form id="formHapusPengaduan" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="btn-modal-hapus-konfirm">
                    <i class="fa-solid fa-trash-can"></i> Hapus Data
                </button>
            </form>
        </div>
    </div>
</div>

<div class="mb-4">
    <a href="{{ route('admin.penduduk') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-[#0B132B] text-sm font-semibold transition-colors duration-200" style="text-decoration: none;">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
    </a>
</div>

{{-- Page Header --}}
<div class="dkk-page-header">
    <div>
        <h1 class="dkk-title">Anggota Keluarga</h1>
        <p class="dkk-subtitle">Daftar lengkap anggota dalam satu Kartu Keluarga.</p>
    </div>
</div>

{{-- Main Card --}}
<div class="dkk-card">

    {{-- Card Top: KK Info --}}
    <div class="dkk-card-top">
        <div class="dkk-kk-info">
            <span class="dkk-kk-label">NOMOR KARTU KELUARGA</span>
            <span class="dkk-kk-number">{{ $noKk }}</span>
        </div>
        <div class="dkk-total-info">
            <span class="dkk-total-label">TOTAL ANGGOTA</span>
            <span class="dkk-total-value">{{ $anggota->count() }} Orang</span>
        </div>
    </div>

    {{-- Table --}}
    <div class="dkk-table-wrap">
        <div class="overflow-x-auto w-full">
            <table class="dkk-table min-w-[900px] w-full">
                <thead>
                    <tr>
                        <th>NAMA</th>
                        <th>NIK</th>
                        <th>HUBUNGAN</th>
                        <th>STATUS</th>
                        <th class="dkk-th-aksi" style="text-align: center !important;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($anggota as $a)
                    <tr>
                        <td class="dkk-td-nama">{{ $a->nama }}</td>
                        <td class="dkk-td-nik">{{ $a->nik }}</td>
                        <td>
                            <span class="dkk-badge-hub {{ $a->status_keluarga === 'Kepala Keluarga' ? 'hub-head' : ($a->status_keluarga === 'Istri' ? 'hub-istri' : 'hub-lain') }}">
                                {{ strtoupper($a->status_keluarga) }}
                            </span>
                        </td>
                        <td>
                            @if($a->status === 'aktif')
                                <span class="dkk-badge-status status-aktif">AKTIF</span>
                            @else
                                <span class="dkk-badge-status status-pending">PENDING</span>
                            @endif
                        </td>
                        <td class="dkk-td-aksi">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.penduduk.edit', $a->id) }}"
                                   class="aksi-btn" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <button type="button" class="aksi-btn aksi-delete" title="Hapus" onclick="bukaModalHapus('{{ route('admin.penduduk.destroy', $a->id) }}', '{{ $a->nama }}')">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="dkk-empty">
                            <i class="fa-solid fa-users-slash"></i>
                            <span>Tidak ada anggota keluarga ditemukan.</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
    // ── Modal Hapus ──
    function bukaModalHapus(url, nama) {
        document.getElementById('formHapusPengaduan').action = url;
        document.getElementById('modalNamaPenduduk').innerText = nama;
        document.getElementById('modalHapusPengaduan').classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    function tutupModalHapus() {
        document.getElementById('modalHapusPengaduan').classList.remove('show');
        document.body.style.overflow = '';
    }
</script>

@endsection
