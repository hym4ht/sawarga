@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'datasurat'; @endphp

@section('title', 'Data Pengajuan Surat')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/dashboard admin/datasurat.css') }}">
@endsection

@section('content')

{{-- ── TOAST CONTAINER ── --}}
<div id="toast-container"></div>

{{-- ── MODAL KONFIRMASI HAPUS ── --}}
<div id="confirmDeleteModal">
    <div class="confirm-box">
        <div class="confirm-danger-icon">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h3 id="confirmTitle">Hapus Pengajuan?</h3>
        <p id="confirmDesc">Anda akan menghapus pengajuan ini. Tindakan ini tidak dapat dibatalkan.</p>
        <div class="confirm-btns">
            <button class="btn-confirm-cancel" onclick="closeConfirm()">Batal</button>
            <button class="btn-confirm-delete" id="confirmDeleteBtn">
                <i class="fa-solid fa-trash-can"></i> Hapus
            </button>
        </div>
    </div>
</div>

{{-- Page Title --}}
<div class="ds-page-header">
    <div>
        <h1 class="ds-title">Data Pengajuan Surat</h1>
        <p class="ds-subtitle">Kelola dan verifikasi permohonan dokumen warga secara digital.</p>
    </div>
</div>

{{-- Filter Bar — Pencarian & Filter Data --}}
<form method="GET" action="{{ route('admin.datasurat') }}" class="ds-filter-card flex flex-col md:flex-row flex-wrap items-center gap-3">
    {{-- Search --}}
    <div class="filter-search w-full md:w-auto flex-grow">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" name="search" placeholder="Cari Nama atau Nomor Surat" value="{{ request('search') }}" class="w-full">
    </div>

    <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
        {{-- Status --}}
        <select name="status" class="filter-select w-full sm:w-auto">
            <option value="">Status</option>
            <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
            <option value="Selesai"  {{ request('status') == 'Selesai'  ? 'selected' : '' }}>Selesai</option>
            <option value="Ditolak"  {{ request('status') == 'Ditolak'  ? 'selected' : '' }}>Ditolak</option>
        </select>

        {{-- Jenis Surat --}}
        <select name="jenis_surat" class="filter-select w-full sm:w-auto">
            <option value="">Jenis Surat</option>
            @if(isset($jenisSurats))
                @foreach($jenisSurats as $jenis)
                    <option value="{{ $jenis->id }}" {{ request('jenis_surat') == $jenis->id ? 'selected' : '' }}>
                        {{ $jenis->nama_surat }}
                    </option>
                @endforeach
            @endif
        </select>
    </div>

    {{-- Tombol Aksi --}}
    <div class="flex gap-3 w-full md:w-auto">
        <button type="submit" class="btn-filter flex-1 md:flex-none">
            Cari
        </button>
        <a href="{{ route('admin.datasurat') }}" class="btn-reset flex-1 md:flex-none" style="text-decoration:none;">
            Reset
        </a>
    </div>
</form>

{{-- ── CARD EKSPOR LAPORAN ── --}}
<div class="ds-export-card">
    <div class="export-card-header">
        <div>
            <h3 class="export-card-title">Ekspor Laporan Pengajuan Surat</h3>
            <p class="export-card-desc">Pilih periode dan unduh laporan data pengajuan surat secara otomatis.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.surat.export') }}" class="export-form-row flex flex-col sm:flex-row items-end gap-3 flex-wrap" id="exportForm">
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
        <div class="export-field-group export-btn-group w-full sm:w-auto sm:ml-auto mt-2 sm:mt-0">
            <label class="export-label">&nbsp;</label>
            <div class="export-split-wrapper w-full sm:w-auto relative" id="exportSplitWrapper">
                {{-- Tombol Tunggal --}}
                <button type="button" class="btn-ekspor-utama btn-ekspor-single w-full sm:w-auto flex justify-center sm:justify-between items-center" id="btnEkspor" onclick="toggleExportMenu(event)">
                    <div class="flex items-center gap-2">
                        <span>Ekspor</span>
                    </div>
                    <i class="fa-solid fa-chevron-down btn-ekspor-chevron ml-2" id="arrowIcon"></i>
                </button>
                {{-- Menu Dropdown --}}
                <div class="export-dropdown-menu absolute right-0 top-full mt-2" id="exportDropdownMenu">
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
<div class="ds-table-card">
    <div class="overflow-x-auto w-full">
<table class="ds-table min-w-[900px] w-full">
        <thead>
            <tr>
                <th>NO</th>
                <th>TANGGAL</th>
                <th>NOMOR SURAT</th>
                <th>PENDUDUK</th>
                <th>JENIS SURAT</th>
                <th>STATUS</th>
                <th>AKSI</th>
            </tr>
        </thead>
        <tbody>
            @php
                $bulanId = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            @endphp
            @foreach($pengajuans as $index => $row)
            @php
                $tgl = $row->created_at;
                $tanggalIndo = $tgl->format('d') . ' ' . $bulanId[(int)$tgl->format('n')] . ' ' . $tgl->format('Y, H:i');
            @endphp
                <tr>
                    <td class="td-no">{{ str_pad($pengajuans->firstItem() + $index, 2, '0', STR_PAD_LEFT) }}</td>
                    <td class="td-tanggal">{{ $tanggalIndo }}</td>
                    <td class="td-nomor">
                        @if(!$row->nomor_surat)
                            <span class="nomor-empty">—</span>
                        @else
                            <strong>{{ $row->nomor_surat }}</strong>
                        @endif
                    </td>
                    <td class="td-penduduk">
                        <span class="penduduk-nama">{{ $row->user->penduduk->nama ?? $row->user->name }}</span>
                        <span class="penduduk-nik">{{ $row->user->penduduk->nik ?? '-' }}</span>
                    </td>
                    <td class="td-jenis">{{ $row->jenisSurat->nama_surat ?? '-' }}</td>
                    <td class="td-status">
                        @if($row->status === 'Selesai')
                            <span class="status-badge status-aktif"><span class="status-dot"></span>SELESAI</span>
                        @elseif($row->status === 'Menunggu')
                            <span class="status-badge status-menunggu"><span class="status-dot"></span>MENUNGGU</span>
                        @else
                            <span class="status-badge status-ditolak"><span class="status-dot"></span>DITOLAK</span>
                        @endif
                    </td>
                    <td class="td-aksi">
                        <div class="td-aksi-inner">
                            <button class="aksi-btn" title="Lihat"
                                onclick="window.location.href='{{ route('admin.surat.detail', $row->id) }}'">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                            @if($row->file_hasil)
                                <button class="aksi-btn" title="Unduh"
                                    onclick="window.open('{{ route('admin.surat.download', $row->id) }}')">
                                    <i class="fa-solid fa-download"></i>
                                </button>
                                <button class="aksi-btn" title="Cetak"
                                    onclick="cetakSurat('{{ route('admin.surat.download', $row->id) }}')">
                                    <i class="fa-solid fa-print"></i>
                                </button>
                            @else
                                <button class="aksi-btn opacity-40 cursor-not-allowed" title="Unduh" disabled>
                                    <i class="fa-solid fa-download"></i>
                                </button>
                                <button class="aksi-btn opacity-40 cursor-not-allowed" title="Cetak" disabled>
                                    <i class="fa-solid fa-print"></i>
                                </button>
                            @endif

                            {{-- Form hapus — disubmit via modal kustom --}}
                            <form id="form-hapus-surat-{{ $row->id }}"
                                  action="{{ route('admin.surat.destroy', $row->id) }}"
                                  method="POST" style="display:none; margin:0;">
                                @csrf @method('DELETE')
                            </form>
                            <button type="button" class="aksi-btn aksi-delete" title="Hapus"
                                onclick="openConfirmSurat(
                                    'Hapus Pengajuan Surat?',
                                    'Anda akan menghapus pengajuan dari <strong>{{ addslashes($row->user->penduduk->nama ?? $row->user->name) }}</strong>. Data ini tidak dapat dikembalikan.',
                                    'form-hapus-surat-{{ $row->id }}'
                                )">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

    {{-- Pagination --}}
    @if($pengajuans->hasPages())
        {{ $pengajuans->links('vendor.pagination.sawarga') }}
    @else
        <div class="sawarga-pagination-wrapper">
            <div class="sawarga-pagination-info">Menampilkan {{ $pengajuans->count() > 0 ? 1 : 0 }}-{{ $pengajuans->count() }} dari {{ $pengajuans->total() }} pengajuan</div>
            <div class="sawarga-pagination-links">
                <span class="page-link disabled"><i class="fa-solid fa-chevron-left"></i></span>
                <span class="page-link active">1</span>
                <span class="page-link disabled"><i class="fa-solid fa-chevron-right"></i></span>
            </div>
        </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
    // ── TOAST ──
    function showToast(type, title, msg, duration) {
        duration = duration || 4000;
        var icon = type === 'success'
            ? '<i class="fa-solid fa-circle-check"></i>'
            : '<i class="fa-solid fa-circle-xmark"></i>';
        var el = document.createElement('div');
        el.className = 'toast toast-' + type;
        el.innerHTML =
            '<div class="toast-icon">' + icon + '</div>' +
            '<div class="toast-body"><div class="toast-title">' + title + '</div><div class="toast-msg">' + msg + '</div></div>' +
            '<button class="toast-close" onclick="dismissToast(this.parentElement)">\u00d7</button>';
        document.getElementById('toast-container').appendChild(el);
        setTimeout(function() { dismissToast(el); }, duration);
    }
    function dismissToast(el) {
        if (!el || !el.parentElement) return;
        el.classList.add('toast-out');
        setTimeout(function() { if (el.parentElement) el.parentElement.removeChild(el); }, 300);
    }

    // ── MODAL KONFIRMASI HAPUS ──
    var _pendingFormId = null;
    function openConfirmSurat(title, desc, formId) {
        _pendingFormId = formId;
        document.getElementById('confirmTitle').innerText = title;
        document.getElementById('confirmDesc').innerHTML = desc;
        document.getElementById('confirmDeleteModal').classList.add('show');
    }
    function closeConfirm() {
        _pendingFormId = null;
        document.getElementById('confirmDeleteModal').classList.remove('show');
    }
    document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        if (_pendingFormId) document.getElementById(_pendingFormId).submit();
    });
    document.getElementById('confirmDeleteModal').addEventListener('click', function(e) {
        if (e.target === this) closeConfirm();
    });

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

        var baseExcel = '{{ route("admin.surat.export") }}';
        var basePdf   = '{{ route("admin.surat.export.pdf") }}';

        var form   = document.getElementById('exportForm');
        var params = new URLSearchParams();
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
        setTimeout(function() { btn.innerHTML = origHtml; btn.disabled = false; }, 6000);

        // Download langsung via hidden anchor (tidak buka tab baru)
        var a = document.createElement('a');
        a.href = url;
        a.download = '';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    }

    document.addEventListener('click', function(e) {
        if (_exportMenuOpen && !document.getElementById('exportSplitWrapper').contains(e.target)) {
            _exportMenuOpen = false;
            document.getElementById('exportDropdownMenu').classList.remove('open');
            document.getElementById('arrowIcon').style.transform = 'rotate(0deg)';
        }
    });




    function cetakSurat(url) {
        var printWin = window.open(url, '_blank', 'width=900,height=700,scrollbars=yes,resizable=yes');
        if (!printWin) { window.open(url, '_blank'); return; }
        printWin.addEventListener('load', function () {
            setTimeout(function () { try { printWin.print(); } catch(e) {} }, 800);
        });
    }

    // ── Session toast ──
    @if(session('success'))
        showToast('success', 'Berhasil!', '{{ addslashes(session('success')) }}');
    @endif
    @if(session('error'))
        showToast('error', 'Gagal!', '{{ addslashes(session('error')) }}');
    @endif
</script>
@endpush
