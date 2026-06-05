@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'umkm'; @endphp

@section('title', 'Moderasi Produk UMKM')

@section('css')
<link rel="stylesheet" href="{{ asset('css/dashboard admin/dataumkm.css') }}?v={{ time() }}">

@endsection

@section('content')

{{-- Page Header --}}
<div class="du-page-header">
    <h1 class="du-title">Moderasi Produk UMKM</h1>
</div>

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

{{-- ── MODAL KONFIRMASI HAPUS ── --}}
<div class="modal-pengaduan-overlay" id="modalHapusPengaduan" onclick="tutupModalHapus()">
    <div class="modal-pengaduan-box" onclick="event.stopPropagation()">
        <div class="modal-pengaduan-icon">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h3>Hapus Produk?</h3>
        <p>
            Anda akan menghapus produk ini secara permanen.<br>
            Tindakan ini <strong>tidak dapat diurungkan</strong>.
        </p>
        <div class="modal-pengaduan-actions">
            <button class="btn-modal-batal" onclick="tutupModalHapus()">Batal</button>
            <form id="formHapusPengaduan" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="btn-modal-hapus-konfirm">
                    <i class="fa-solid fa-trash-can"></i> Hapus Produk
                </button>
            </form>
        </div>
    </div>
</div>

{{-- Filter Bar --}}
<form method="GET" action="{{ route('admin.umkm') }}" class="sawarga-filter-card">
    <div class="sawarga-filter-search-wrap">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" name="search" placeholder="Cari nama produk..." value="{{ request('search') }}">
    </div>

    <div class="sawarga-filter-select-wrap">
        <select name="status">
            <option value="">Status</option>
            <option value="menunggu"  {{ request('status') == 'menunggu'  ? 'selected' : '' }}>Menunggu</option>
            <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
            <option value="ditolak"   {{ request('status') == 'ditolak'   ? 'selected' : '' }}>Ditolak</option>
        </select>
        <i class="fa-solid fa-chevron-down sawarga-chevron"></i>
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
        <a href="{{ route('admin.umkm') }}" class="sawarga-filter-btn-reset">
          Reset
        </a>
    </div>
</form>

{{-- ── CARD EKSPOR LAPORAN ── --}}
<div class="ds-export-card">
    <div class="export-card-header">
        <div>
            <h3 class="export-card-title">Ekspor Laporan Data UMKM</h3>
            <p class="export-card-desc">Pilih periode dan unduh laporan data umkm secara otomatis.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.umkm.export') }}" class="export-form-row flex flex-col sm:flex-row items-end gap-3 flex-wrap" id="exportForm">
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

{{-- Table Section --}}
<div class="du-table-card">
    <div class="overflow-x-auto w-full">
<table class="du-table min-w-[900px] w-full">
        <colgroup>
            <col style="width:5%">
            <col style="width:12%">
            <col style="width:23%">
            <col style="width:20%">
            <col style="width:15%">
            <col style="width:15%">
            <col style="width:10%">
        </colgroup>
        <thead>
            <tr>
                <th style="text-align: center;">NO</th>
                <th style="text-align: center;">FOTO</th>
                <th style="text-align: center;">NAMA PRODUK</th>
                <th style="text-align: center;">NAMA PENJUAL</th>
                <th style="text-align: center;">KATEGORI</th>
                <th style="text-align: center;">STATUS</th>
                <th style="text-align: center;">AKSI</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $index => $u)
            <tr>
                <td class="td-no text-center">{{ $products->firstItem() + $index }}</td>
                <td class="td-foto text-center">
                    <img src="{{ asset('storage/' . $u->gambar) }}" alt="Foto Produk" style="margin: 0 auto;">
                </td>
                <td class="td-produk text-center">{{ $u->nama_produk }}</td>
                <td class="td-penjual text-center">{{ $u->user->name ?? 'User' }}</td>
                <td class="td-kategori text-center">
                    <span class="badge-kategori">{{ strtoupper($u->kategori->nama ?? 'UMKM') }}</span>
                </td>
                <td class="td-status text-center">
                    @if($u->status === 'menunggu')
                        <span class="badge-status status-menunggu"><span class="dot"></span>MENUNGGU</span>
                    @elseif($u->status === 'disetujui')
                        <span class="badge-status status-disetujui"><span class="dot"></span>DISETUJUI</span>
                    @else
                        <span class="badge-status status-ditolak"><span class="dot"></span>DITOLAK</span>
                    @endif
                </td>
                <td class="td-aksi text-center">
                    <div style="display:flex; justify-content:center; gap:8px;">
                        <a href="{{ route('admin.umkm.detail', $u->id) }}"
                           class="aksi-btn" title="Lihat Detail">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <button type="button" class="aksi-btn aksi-delete" title="Hapus Produk"
                            onclick="bukaModalHapus('{{ route('admin.umkm.destroy', $u->id) }}')">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center; padding:40px; color:#64748b;">
                    <i class="fa-solid fa-box-open" style="font-size:36px; display:block; margin-bottom:12px; color:#d1d5db;"></i>
                    Belum ada produk UMKM.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

    <div class="sawarga-pagination-wrapper">
        <div class="sawarga-pagination-info">
            @if($products->total() > 0)
                Menampilkan {{ $products->firstItem() }}–{{ $products->lastItem() }} dari {{ $products->total() }} produk
            @else
                Tidak ada produk ditemukan
            @endif
        </div>
        <div class="sawarga-pagination-links">
            @if($products->onFirstPage())
                <span class="page-link disabled"><i class="fa-solid fa-chevron-left"></i></span>
            @else
                <a href="{{ $products->previousPageUrl() }}" class="page-link"><i class="fa-solid fa-chevron-left"></i></a>
            @endif

            @foreach($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                @if($page == $products->currentPage())
                    <span class="page-link active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                @endif
            @endforeach

            @if($products->hasMorePages())
                <a href="{{ $products->nextPageUrl() }}" class="page-link"><i class="fa-solid fa-chevron-right"></i></a>
            @else
                <span class="page-link disabled"><i class="fa-solid fa-chevron-right"></i></span>
            @endif
        </div>
    </div>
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

        var baseExcel = '{{ route("admin.umkm.export") }}';
        var basePdf   = '{{ route("admin.umkm.export.pdf") }}';

        var form   = document.getElementById('exportForm');
        var params = new URLSearchParams();

        // Ambil parameter dari form filter utama
        var mainFilterSearch = document.querySelector('input[name="search"]');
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
</script>
@endsection


