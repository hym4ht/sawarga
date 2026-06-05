@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'pengaduan'; @endphp

@section('title', 'Manajemen Pengaduan')

@section('css')
<link rel="stylesheet" href="{{ asset('css/dashboard admin/datapengaduan.css') }}?v={{ time() }}">
@endsection

@section('content')

{{-- Page Header --}}
<div class="dp-page-header">
    <div>
        <h1 class="dp-title">Manajemen Pengaduan</h1>
        <p class="dp-subtitle">Kelola dan monitor setiap aspirasi warga</p>
    </div>
</div>

{{-- Flash --}}
@if(session('success'))
    <div class="alert-success-bar mb-3">
        <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
    </div>
@endif

{{-- Filter Bar --}}
<form method="GET" action="{{ route('admin.pengaduan') }}" class="dp-filter-card flex flex-col md:flex-row flex-wrap items-center gap-3">
    {{-- Search --}}
    <div class="filter-search w-full md:w-auto flex-grow">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" name="search" placeholder="Cari Pengaduan" value="{{ request('search') }}" class="w-full">
    </div>

    <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
        {{-- Status --}}
        <select name="status" class="filter-select w-full sm:w-auto">
            <option value="">Status</option>
            <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
            <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>Diproses</option>
            <option value="selesai"  {{ request('status') === 'selesai'  ? 'selected' : '' }}>Selesai</option>
            <option value="ditolak"  {{ request('status') === 'ditolak'  ? 'selected' : '' }}>Ditolak</option>
        </select>

        {{-- Kategori --}}
        <select name="kategori" class="filter-select w-full sm:w-auto">
            <option value="">Kategori</option>
            @foreach($kategoris as $k)
                <option value="{{ $k->id }}" {{ request('kategori') == $k->id ? 'selected' : '' }}>
                    {{ $k->nama }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Tombol Aksi --}}
    <div class="flex gap-3 w-full md:w-auto">
        <button type="submit" class="btn-filter flex-1 md:flex-none">
         Cari
        </button>
        <a href="{{ route('admin.pengaduan') }}" class="btn-reset flex-1 md:flex-none" style="text-decoration:none;">
         Reset
        </a>
    </div>
</form>

{{-- ── CARD EKSPOR LAPORAN ── --}}
<div class="ds-export-card">
    <div class="export-card-header">
        <div>
            <h3 class="export-card-title">Ekspor Laporan Data Pengaduan</h3>
            <p class="export-card-desc">Pilih periode dan unduh laporan data pengaduan secara otomatis.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.pengaduan.export') }}" class="export-form-row flex flex-col sm:flex-row items-end gap-3 flex-wrap" id="exportForm">
        {{-- Periode --}}
        <div class="export-field-group w-full sm:w-[240px]">
            <label class="export-label">Periode</label>
            <select name="periode_ekspor" id="periodeEkspor" class="filter-select export-select w-full" onchange="togglePeriodeInput()">
                <option value="">Semua Data</option>
                <option value="harian">Harian</option>
                <option value="mingguan">Mingguan</option>
                <option value="bulanan">Bulanan</option>
                <option value="tahunan">Tahunan</option>
            </select>
        </div>

        {{-- Input: Harian --}}
        <div class="export-field-group w-full sm:w-[240px]" id="inputHarian" style="display:none;">
            <label class="export-label">Pilih Tanggal</label>
            <input type="date" name="tgl_ekspor" id="tglEkspor" class="export-date-input w-full"
                   value="{{ date('Y-m-d') }}">
        </div>

        {{-- Input: Mingguan --}}
        <div class="export-field-group w-full sm:w-[240px]" id="inputMingguan" style="display:none;">
            <label class="export-label">Tanggal dalam Minggu</label>
            <input type="date" name="tgl_minggu_ekspor" id="tglMingguEkspor" class="export-date-input w-full"
                   value="{{ date('Y-m-d') }}">
        </div>

        {{-- Input: Bulanan --}}
        <div class="export-field-group w-full sm:w-[280px]" id="inputBulanan" style="display:none;">
            <label class="export-label">Pilih Bulan</label>
            <div style="display:flex; gap:8px;" class="w-full">
                <select name="bulan_ekspor" class="filter-select export-select-sm flex-1">
                    @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $bln)
                        <option value="{{ $i+1 }}" {{ ($i+1) == date('n') ? 'selected' : '' }}>{{ $bln }}</option>
                    @endforeach
                </select>
                <select name="tahun_bulan_ekspor" class="filter-select export-select-sm flex-1">
                    @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                        <option value="{{ $y }}" {{ $y == date('Y') ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
        </div>

        {{-- Input: Tahunan --}}
        <div class="export-field-group w-full sm:w-[240px]" id="inputTahunan" style="display:none;">
            <label class="export-label">Pilih Tahun</label>
            <select name="tahun_ekspor" class="filter-select export-select w-full">
                @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                    <option value="{{ $y }}" {{ $y == date('Y') ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </div>

        {{-- Tombol Ekspor (Dropdown) --}}
        <div class="export-field-group export-btn-group w-full sm:w-auto sm:ml-auto">
            <label class="export-label">&nbsp;</label>
            <div class="export-split-wrapper" id="exportSplitWrapper">
                {{-- Tombol Tunggal --}}
                <button type="button" class="btn-ekspor-utama btn-ekspor-single" id="btnEkspor" onclick="toggleExportMenu(event)">
                    <span>Ekspor</span>
                    <i class="fa-solid fa-chevron-down btn-ekspor-chevron" id="arrowIcon"></i>
                </button>
                {{-- Menu Dropdown --}}
                <div class="export-dropdown-menu" id="exportDropdownMenu">
                    <a href="#" class="export-dropdown-item" id="btnExcel" onclick="submitExport('excel', event)">
                        <div>
                            <div class="dropdown-item-label">Ekspor Excel (.xlsx)</div>

                        </div>
                    </a>
                    <a href="#" class="export-dropdown-item" id="btnPdf" onclick="submitExport('pdf', event)">
                        
                        <div>
                            <div class="dropdown-item-label">Ekspor PDF (.pdf)</div>
                            
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- Table --}}
<div class="dp-table-card">
    <div class="overflow-x-auto w-full">
<table class="dp-table min-w-[900px] w-full">
        <thead>
            <tr>
                <th style="text-align: center;">NO</th>
                <th style="text-align: center;">TANGGAL</th>
                <th style="text-align: left;">PELAPOR</th>
                <th style="text-align: left;">SUBJEK</th>
                <th style="text-align: center;">KATEGORI</th>
                <th style="text-align: center;">STATUS</th>
                <th style="text-align: center;">PUBLIK</th>
                <th style="text-align: center;">AKSI</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengaduans as $p)
            <tr>
                <td class="td-no" style="text-align: center;">{{ $loop->iteration + ($pengaduans->currentPage() - 1) * $pengaduans->perPage() }}</td>
                <td class="td-tanggal" style="text-align: center;">{{ $p->created_at->format('d/m/Y') }}</td>
                <td class="td-subjek" style="font-size:.82rem;">{{ $p->user->name ?? '-' }}</td>
                <td class="td-subjek">{{ Str::limit($p->subjek, 50) }}</td>
                <td class="td-kategori" style="text-align: center;">
                    <span class="cat-badge">{{ $p->kategori->nama ?? '-' }}</span>
                </td>
                <td class="td-status" style="text-align: center;">
                    @php
                        $statusClasses = ['menunggu'=>'status-menunggu','diproses'=>'status-diproses','selesai'=>'status-selesai','ditolak'=>'status-ditolak'];
                        $cls = $statusClasses[$p->status] ?? '';
                    @endphp
                    <span class="status-badge {{ $cls }}">
                        <span class="status-dot"></span>{{ strtoupper($p->status) }}
                    </span>
                </td>
                <td class="td-toggle" style="text-align: center; vertical-align: middle;">
                    <label class="toggle-switch" style="margin: 0 auto;">
                        <input type="checkbox" class="toggle-publik"
                               data-id="{{ $p->id }}"
                               {{ $p->tampil_publik ? 'checked' : '' }}>
                        <span class="toggle-slider"></span>
                    </label>
                </td>
                <td class="td-aksi">
                    <div class="td-aksi-inner">
                        <a href="{{ route('admin.pengaduan.detail', $p) }}" class="aksi-btn" title="Lihat Detail">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <form id="delete-form-{{ $p->id }}" action="{{ route('admin.pengaduan.destroy', $p) }}" method="POST" style="display:inline; margin:0;">
                            @csrf @method('DELETE')
                            <button type="button" class="aksi-btn aksi-delete" title="Hapus"
                                    onclick="openConfirmPengaduan('Anda akan menghapus laporan <strong>{{ e(Str::limit($p->subjek, 30)) }}</strong>.<br>Laporan akan dihapus permanen dari server dan<br>tidak lagi tampil di halaman website.', 'delete-form-{{ $p->id }}')">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;padding:2rem;color:#9ca3af;">
                    <i class="fa-regular fa-folder-open"></i> Belum ada data pengaduan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

    {{-- Pagination --}}
    @if($pengaduans->hasPages())
        {{ $pengaduans->links('vendor.pagination.sawarga') }}
    @else
        <div class="sawarga-pagination-wrapper">
            <div class="sawarga-pagination-info">Menampilkan {{ $pengaduans->count() > 0 ? 1 : 0 }}-{{ $pengaduans->count() }} dari {{ $pengaduans->total() }} laporan</div>
            <div class="sawarga-pagination-links">
                <span class="page-link disabled"><i class="fa-solid fa-chevron-left"></i></span>
                <span class="page-link active">1</span>
                <span class="page-link disabled"><i class="fa-solid fa-chevron-right"></i></span>
            </div>
        </div>
    @endif
</div>

{{-- Tempat Munculnya Toast --}}
<div id="toast-container"></div>

<style>
.confirm-modal {
    position: fixed;
    top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(15, 23, 42, 0.6);
    display: flex; align-items: center; justify-content: center;
    z-index: 9999;
    opacity: 0; visibility: hidden;
    transition: all 0.3s ease;
}
.confirm-modal.show {
    opacity: 1; visibility: visible;
}
.confirm-modal .confirm-box {
    transform: scale(0.95); transition: all 0.3s ease;
}
.confirm-modal.show .confirm-box {
    transform: scale(1);
}
</style>

{{-- MODAL KONFIRMASI HAPUS --}}
<div id="confirmDeleteModal" class="confirm-modal">
    <div class="confirm-box" style="background: white; padding: 32px; border-radius: 16px; text-align: center; max-width: 400px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1);">
        <div class="confirm-danger-icon" style="color: #ef4444; font-size: 48px; margin-bottom: 16px; background: none;">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h3 id="confirmTitle" style="font-size: 20px; font-weight: 700; color: #1e293b; margin-bottom: 12px; font-family: 'Plus Jakarta Sans', sans-serif;">Hapus Laporan?</h3>
        <p id="confirmDesc" style="font-size: 14px; color: #64748b; line-height: 1.6; margin-bottom: 24px; font-family: 'Plus Jakarta Sans', sans-serif;">Apakah Anda yakin ingin menghapus data ini?</p>
        <div class="confirm-btns" style="display: flex; gap: 12px; justify-content: center;">
            <button type="button" class="btn-confirm-cancel" onclick="closeConfirm()" style="padding: 10px 24px; border: 1px solid #e2e8f0; border-radius: 8px; background: white; color: #334155; font-weight: 600; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif;">Batal</button>
            <button type="button" class="btn-confirm-delete" onclick="executeDelete()" style="padding: 10px 24px; background: #ef4444; color: white; border: none; border-radius: 8px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif;">
                <i class="fa-solid fa-trash-can"></i> Hapus Laporan
            </button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ── TOAST ──
function showToast(type, title, msg, duration) {
    duration = duration || 4000;
    
    var iconHTML = type === 'success'
        ? '<div style="width: 40px; height: 40px; background-color: #D1FAE5; color: #059669; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;"><i class="fa-solid fa-circle-check"></i></div>'
        : '<div style="width: 40px; height: 40px; background-color: #FEE2E2; color: #DC2626; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;"><i class="fa-solid fa-circle-xmark"></i></div>';
        
    var borderColor = type === 'success' ? '#10B981' : '#EF4444';
    
    var el = document.createElement('div');
    el.style.cssText = 'display: flex; align-items: flex-start; gap: 16px; background: white; padding: 16px 24px; border-radius: 12px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1); border-left: 6px solid ' + borderColor + '; width: max-content; max-width: 450px; position: fixed; top: 24px; right: 24px; z-index: 9999; animation: slideIn 0.3s ease forwards; font-family: "Plus Jakarta Sans", sans-serif;';
    
    // Add keyframes if not exists
    if (!document.getElementById('toast-keyframes')) {
        const style = document.createElement('style');
        style.id = 'toast-keyframes';
        style.innerHTML = '@keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } } @keyframes slideOut { from { transform: translateX(0); opacity: 1; } to { transform: translateX(100%); opacity: 0; } }';
        document.head.appendChild(style);
    }
    
    el.innerHTML =
        iconHTML +
        '<div style="flex: 1;"><div style="font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 4px;">' + title + '</div><div style="font-size: 14px; color: #64748b; line-height: 1.5;">' + msg + '</div></div>' +
        '<button onclick="dismissToast(this.parentElement)" style="background: none; border: none; color: #94a3b8; font-size: 20px; cursor: pointer; padding: 0; line-height: 1; margin-left: 8px;">&times;</button>';
        
    document.getElementById('toast-container').appendChild(el);
    setTimeout(function() { dismissToast(el); }, duration);
}
function dismissToast(el) {
    if (!el || !el.parentElement) return;
    el.style.animation = 'slideOut 0.3s ease forwards';
    setTimeout(function() { if (el.parentElement) el.parentElement.removeChild(el); }, 300);
}

@if(session('success'))
    showToast('success', 'Berhasil', '{{ session("success") }}');
@endif

// ── MODAL KONFIRMASI HAPUS ──
var _pendingFormId = null;
function openConfirmPengaduan(desc, formId) {
    _pendingFormId = formId;
    document.getElementById('confirmDesc').innerHTML = desc;
    document.getElementById('confirmDeleteModal').classList.add('show');
}
function closeConfirm() {
    document.getElementById('confirmDeleteModal').classList.remove('show');
    _pendingFormId = null;
}
function executeDelete() {
    if (_pendingFormId) {
        document.getElementById(_pendingFormId).submit();
    }
}

// ── TOGGLE INPUT PERIODE EKSPOR ──
function togglePeriodeInput() {
    var periode = document.getElementById('periodeEkspor').value;
    var ids = ['inputHarian', 'inputMingguan', 'inputBulanan', 'inputTahunan'];
    ids.forEach(function(id) {
        document.getElementById(id).style.display = 'none';
    });
    var map = {
        'harian'   : 'inputHarian',
        'mingguan' : 'inputMingguan',
        'bulanan'  : 'inputBulanan',
        'tahunan'  : 'inputTahunan',
    };
    if (map[periode]) {
        var el = document.getElementById(map[periode]);
        el.style.display = 'flex';
        el.style.flexDirection = 'column';
    }
}

// ── DROPDOWN EKSPOR (Excel / PDF) ──
var _exportMenuOpen = false;

function toggleExportMenu(e) {
    e.stopPropagation();
    _exportMenuOpen = !_exportMenuOpen;
    var menu  = document.getElementById('exportDropdownMenu');
    var arrow = document.getElementById('arrowIcon');
    if (_exportMenuOpen) {
        menu.classList.add('open');
        arrow.style.transform = 'rotate(180deg)';
    } else {
        menu.classList.remove('open');
        arrow.style.transform = 'rotate(0deg)';
    }
}

function submitExport(type, e) {
    e.preventDefault();
    _exportMenuOpen = false;
    document.getElementById('exportDropdownMenu').classList.remove('open');
    document.getElementById('arrowIcon').style.transform = 'rotate(0deg)';

    var baseExcel = '{{ route("admin.pengaduan.export") }}';
    var basePdf   = '{{ route("admin.pengaduan.export.pdf") }}';

    var form   = document.getElementById('exportForm');
    var params = new URLSearchParams();

    // Ambil parameter dari form filter utama jika ada
    var mainFilterSearch = document.querySelector('.filter-search-input');
    if (mainFilterSearch && mainFilterSearch.value) params.append('search', mainFilterSearch.value);

    var mainFilterStatus = document.querySelector('select[name="status"]');
    if (mainFilterStatus && mainFilterStatus.value) params.append('status', mainFilterStatus.value);

    var mainFilterKategori = document.querySelector('select[name="kategori"]');
    if (mainFilterKategori && mainFilterKategori.value) params.append('kategori', mainFilterKategori.value);

    // Ambil parameter dari form ekspor (hanya yang visible)
    form.querySelectorAll('input, select').forEach(function(el) {
        if (el.name && el.value) {
            var parent = el.closest('[id^="input"]');
            if (!parent || parent.style.display !== 'none') {
                params.append(el.name, el.value);
            }
        }
    });

    var base = (type === 'pdf') ? basePdf : baseExcel;
    var url  = base + (params.toString() ? '?' + params.toString() : '');

    // Loading state
    var btn = document.getElementById('btnEkspor');
    var origHtml = btn.innerHTML;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Menyiapkan...</span>';
    btn.disabled = true;
    setTimeout(function() { btn.innerHTML = origHtml; btn.disabled = false; }, 8000);

    // Gunakan window.location.href — cara paling andal untuk semua browser & tipe file
    window.location.href = url;
}

// Tutup menu ketika klik di luar
document.addEventListener('click', function(e) {
    if (_exportMenuOpen && !document.getElementById('exportSplitWrapper').contains(e.target)) {
        _exportMenuOpen = false;
        document.getElementById('exportDropdownMenu').classList.remove('open');
        document.getElementById('arrowIcon').style.transform = 'rotate(0deg)';
    }
});


// Toggle tampil_publik via AJAX
document.querySelectorAll('.toggle-publik').forEach(toggle => {
    toggle.addEventListener('change', function () {
        const id  = this.dataset.id;
        const chk = this;

        fetch(`/admin/pengaduan/${id}/toggle-publik`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept':       'application/json',
                'Content-Type': 'application/json',
            },
        })
        .then(async r => {
            if (!r.ok) {
                const data = await r.json();
                throw new Error(data.error || 'Terjadi kesalahan.');
            }
            return r.json();
        })
        .then(data => {
            chk.checked = data.tampil_publik;
            if (data.tampil_publik) {
                showToast('success', 'Berhasil', 'Pengaduan ditampilkan di publik.');
            } else {
                showToast('success', 'Berhasil', 'Pengaduan disembunyikan dari publik.');
            }
        })
        .catch((err) => {
            // revert on error
            chk.checked = !chk.checked;
            showToast('error', 'Gagal', err.message);
        });
    });
});
</script>
@endpush


