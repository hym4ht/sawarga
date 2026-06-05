@extends('dashboard admin.layouts.admin')

@php $activeMenu = 'penduduk'; @endphp

@section('title', 'Master Database Penduduk')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/dashboard admin/datapenduduk.css') }}?v={{ time() }}">
    <style>
        /* Table Centering */
        .data-table th, .data-table td {
            text-align: center !important;
            vertical-align: middle !important;
        }
        .data-table th:first-child, .data-table td:first-child,
        .data-table th:nth-child(3), .data-table td:nth-child(3),
        .data-table th:nth-child(6), .data-table td:nth-child(6) {
            text-align: left !important;
        }
        
        /* ── TOAST CSS ── */
        .toast-pengaduan {
            position: fixed; top: 24px; right: 24px; z-index: 9999;
            background: #fff; border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            display: flex; align-items: center; gap: 16px;
            padding: 16px 24px; border-left: 5px solid #10b981;
            animation: slideInRight 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
            transition: all 0.4s ease;
        }
        .toast-icon-wrap {
            width: 32px; height: 32px; border-radius: 50%;
            background: #d1fae5; color: #10b981;
            display: flex; align-items: center; justify-content: center; font-size: 16px;
        }
        .toast-body-text { display: flex; flex-direction: column; gap: 2px; }
        .toast-body-text strong { font-size: 15px; color: #0F172A; }
        .toast-body-text span { font-size: 13px; color: #64748B; }
        .toast-close-btn {
            background: none; border: none; color: #94A3B8; cursor: pointer;
            padding: 4px; margin-left: auto; transition: color 0.2s;
        }
        .toast-close-btn:hover { color: #0F172A; }
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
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

        /* ── Sawarga Custom Pagination ── */
        .sawarga-pagination-wrapper {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: space-between !important;
            width: 100% !important;
            padding: 16px 24px !important;
            border-top: 1px solid #E8ECF0 !important;
            background-color: #fff !important;
            border-bottom-left-radius: 18px !important;
            border-bottom-right-radius: 18px !important;
            box-sizing: border-box !important;
        }
        .sawarga-pagination-info {
            font-size: 14px !important;
            font-weight: 600 !important;
            color: #64748B !important;
            letter-spacing: normal !important;
            text-transform: none !important;
            margin: 0 !important;
            padding: 0 !important;
            display: flex !important;
            align-items: center !important;
        }
        .sawarga-pagination-links {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            gap: 8px !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .sawarga-pagination-links .page-link {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 40px !important;
            height: 40px !important;
            border-radius: 8px !important;
            border: 1px solid #E2E8F0 !important;
            background: #fff !important;
            font-size: 14px !important;
            font-weight: 700 !important;
            color: #1E293B !important;
            text-decoration: none !important;
            transition: all 0.2s !important;
            box-sizing: border-box !important;
            cursor: pointer !important;
        }
        .sawarga-pagination-links .page-link:hover:not(.disabled):not(.active) {
            background: #F8FAFC !important;
            border-color: #CBD5E1 !important;
            color: #1E293B !important;
        }
        .sawarga-pagination-links .page-link.active {
            background: #0F172A !important;
            color: #fff !important;
            border-color: #0F172A !important;
        }
        .sawarga-pagination-links .page-link.disabled {
            opacity: 0.5 !important;
            cursor: not-allowed !important;
        }
        @media (max-width: 768px) {
            .sawarga-pagination-wrapper {
                flex-direction: column !important;
                justify-content: center !important;
                align-items: center !important;
                gap: 12px !important;
                padding: 16px !important;
                text-align: center !important;
            }
            .sawarga-pagination-info {
                justify-content: center !important;
                text-align: center !important;
                width: 100% !important;
            }
            .sawarga-pagination-links {
                justify-content: center !important;
                width: 100% !important;
            }
        }
    </style>
@endsection

@section('content')

    <div class="page-header">
        <h1 class="page-title">Master Database Penduduk</h1>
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

    {{-- MODAL KONFIRMASI HAPUS --}}
    <div class="modal-pengaduan-overlay" id="modalHapusPengaduan" onclick="tutupModalHapus()">
        <div class="modal-pengaduan-box" onclick="event.stopPropagation()">
            <div class="modal-pengaduan-icon">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h3>Hapus Data Penduduk?</h3>
            <p>
                Anda akan menghapus data penduduk ini.<br>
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

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('admin.penduduk') }}" class="sawarga-filter-card">
        <div class="sawarga-filter-search-wrap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" placeholder="Cari Nama, NIK atau Alamat..." value="{{ request('search') }}">
        </div>

        <div class="sawarga-filter-select-wrap">
            <select name="rt">
                <option value="">RT</option>
                @foreach($rts as $rt)
                    <option value="{{ $rt }}" {{ request('rt') == $rt ? 'selected' : '' }}>RT {{ $rt }}</option>
                @endforeach
            </select>
            <i class="fa-solid fa-chevron-down sawarga-chevron"></i>
        </div>

        <div class="sawarga-filter-select-wrap">
            <select name="rw">
                <option value="">RW</option>
                @foreach($rws as $rw)
                    <option value="{{ $rw }}" {{ request('rw') == $rw ? 'selected' : '' }}>RW {{ $rw }}</option>
                @endforeach
            </select>
            <i class="fa-solid fa-chevron-down sawarga-chevron"></i>
        </div>

        <div class="sawarga-filter-select-wrap">
            <select name="status">
                <option value="">Status</option>
                <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            </select>
            <i class="fa-solid fa-chevron-down sawarga-chevron"></i>
        </div>

        <div class="sawarga-filter-actions">
            <button type="submit" class="sawarga-filter-btn-submit">
             Cari
            </button>
            <a href="{{ route('admin.penduduk') }}" class="sawarga-filter-btn-reset">
             Reset
            </a>
        </div>
    </form>

    {{-- ── CARD EKSPOR LAPORAN ── --}}
    <div class="ds-export-card">
        <div class="export-card-header">
            <div>
                <h3 class="export-card-title">Ekspor Laporan Data Penduduk</h3>
                <p class="export-card-desc">Filter berdasarkan Wilayah (RT/RW) atau Kategori Usia, lalu unduh laporan secara otomatis.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.penduduk.export') }}" class="export-form-row flex flex-col sm:flex-row items-end gap-3 flex-wrap" id="exportFormPenduduk">
            {{-- Filter Wilayah --}}
            <div class="export-field-group w-full sm:w-auto">
                <label class="export-label">Jenis Filter</label>
                <select name="filter_ekspor" id="filterEkspor" class="export-select" onchange="toggleFilterPenduduk()">
                    <option value="">Semua Data</option>
                    <option value="wilayah">Berdasarkan Wilayah (RT/RW)</option>
                    <option value="usia">Berdasarkan Kategori Usia</option>
                </select>
            </div>

            {{-- Input: Wilayah --}}
            <div class="export-field-group w-full sm:w-auto" id="inputWilayah" style="display:none;">
                <label class="export-label">Pilih RT</label>
                <div style="display:flex; gap:8px;">
                    <select name="rt_ekspor" class="export-select-sm">
                        <option value="">Semua RT</option>
                        @foreach($rts as $rt)
                            <option value="{{ $rt }}">RT {{ str_pad($rt, 3, '0', STR_PAD_LEFT) }}</option>
                        @endforeach
                    </select>
                    <select name="rw_ekspor" class="export-select-sm">
                        <option value="">Semua RW</option>
                        @foreach($rws as $rw)
                            <option value="{{ $rw }}">RW {{ str_pad($rw, 2, '0', STR_PAD_LEFT) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Input: Kategori Usia --}}
            <div class="export-field-group w-full sm:w-auto" id="inputUsia" style="display:none;">
                <label class="export-label">Kategori Usia</label>
                <select name="usia_ekspor" class="export-select">
                    <option value="balita">Balita (0–5 Tahun)</option>
                    <option value="anak">Anak-anak (6–12 Tahun)</option>
                    <option value="remaja">Remaja (13–17 Tahun)</option>
                    <option value="dewasa">Dewasa (18–59 Tahun)</option>
                    <option value="lansia">Lansia (≥ 60 Tahun)</option>
                </select>
            </div>

            {{-- Tombol Ekspor (Dropdown) --}}
            <div class="export-field-group export-btn-group w-full sm:w-auto" style="margin-left: auto;">
                <label class="export-label">&nbsp;</label>
                <div class="export-split-wrapper" id="exportSplitWrapperPenduduk">
                    <button type="button" class="btn-ekspor-utama btn-ekspor-single" id="btnEkspor" onclick="toggleExportMenuPenduduk(event)">
                        <span>Ekspor</span>
                        <i class="fa-solid fa-chevron-down btn-ekspor-chevron" id="arrowIconPenduduk"></i>
                    </button>
                    <div class="export-dropdown-menu" id="exportDropdownMenuPenduduk">
                        <a href="#" class="export-dropdown-item" onclick="submitExportPenduduk('excel', event)">
                            <div>
                                <div class="dropdown-item-label">Ekspor Excel (.xlsx)</div>
                            </div>
                        </a>
                        <a href="#" class="export-dropdown-item" onclick="submitExportPenduduk('pdf', event)">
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
    <div class="table-card">
        <div class="table-responsive">
            <div class="overflow-x-auto w-full">
<table class="data-table min-w-[900px] w-full">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NIK</th>
                        <th>NAMA LENGKAP</th>
                        <th>JK</th>
                        <th>TTL</th>
                        <th>ALAMAT DOMISILI</th>
                        <th>RT/RW</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penduduks as $index => $p)
                        <tr>
                            <td class="td-no">{{ str_pad($penduduks->firstItem() + $index, 2, '0', STR_PAD_LEFT) }}</td>
                            <td class="td-nik">{{ $p->nik }}</td>
                            <td class="text-bold">{{ $p->nama }}</td>
                            <td>{{ $p->jenis_kelamin === 'Laki-laki' ? 'L' : 'P' }}</td>
                            <td>{{ $p->tempat_lahir }}, {{ $p->tanggal_lahir->format('d-m-Y') }}</td>
                            <td>{{ Str::limit($p->alamat, 28) }}</td>
                            <td><span
                                    class="rt-rw">{{ str_pad($p->rt, 3, '0', STR_PAD_LEFT) }}/{{ str_pad($p->rw, 2, '0', STR_PAD_LEFT) }}</span>
                            </td>
                            <td>
                                @if($p->status === 'aktif')
                                    <span class="badge badge-aktif">AKTIF</span>
                                @else
                                    <span class="badge badge-pending">PENDING</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.penduduk.detail', $p->no_kk) }}" class="aksi-btn"
                                        title="Lihat Detail KK">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.penduduk.edit', $p->id) }}" class="aksi-btn" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button type="button" class="aksi-btn aksi-delete" title="Hapus" onclick="bukaModalHapus('{{ route('admin.penduduk.destroy', $p->id) }}')">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align:center;padding:48px;color:#94a3b8;">
                                <i class="fa-solid fa-database" style="font-size:32px;display:block;margin-bottom:12px;"></i>
                                Belum ada data penduduk.
                                <a href="{{ route('admin.penduduk.tambah') }}" style="color:#1e3a8a;font-weight:600;">Tambah
                                    sekarang</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
</div>
        </div>

        {{-- Pagination --}}
        {{ $penduduks->links('vendor.pagination.sawarga') }}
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

        // ── TOGGLE FILTER EKSPOR PENDUDUK ──
        function toggleFilterPenduduk() {
            var filter = document.getElementById('filterEkspor').value;
            document.getElementById('inputWilayah').style.display = 'none';
            document.getElementById('inputUsia').style.display    = 'none';
            if (filter === 'wilayah') {
                document.getElementById('inputWilayah').style.display = 'flex';
            } else if (filter === 'usia') {
                var el = document.getElementById('inputUsia');
                el.style.display = 'flex';
            }
        }

        // ── DROPDOWN EKSPOR PENDUDUK ──
        var _exportMenuOpenPenduduk = false;

        function toggleExportMenuPenduduk(e) {
            e.stopPropagation();
            _exportMenuOpenPenduduk = !_exportMenuOpenPenduduk;
            var menu  = document.getElementById('exportDropdownMenuPenduduk');
            var arrow = document.getElementById('arrowIconPenduduk');
            if (_exportMenuOpenPenduduk) {
                menu.classList.add('open');
                arrow.style.transform = 'rotate(180deg)';
            } else {
                menu.classList.remove('open');
                arrow.style.transform = 'rotate(0deg)';
            }
        }

        function submitExportPenduduk(type, e) {
            e.preventDefault();
            _exportMenuOpenPenduduk = false;
            document.getElementById('exportDropdownMenuPenduduk').classList.remove('open');
            document.getElementById('arrowIconPenduduk').style.transform = 'rotate(0deg)';

            var baseExcel = '{{ route("admin.penduduk.export") }}';
            var basePdf   = '{{ route("admin.penduduk.export.pdf") }}';

            var form   = document.getElementById('exportFormPenduduk');
            var params = new URLSearchParams();

            // Ambil parameter dari filter pencarian utama
            var mainSearch = document.querySelector('input[name="search"]');
            if (mainSearch && mainSearch.value) params.append('search', mainSearch.value);
            var mainRt = document.querySelector('.up-filter-bar select[name="rt"]');
            if (mainRt && mainRt.value) params.append('rt', mainRt.value);
            var mainRw = document.querySelector('.up-filter-bar select[name="rw"]');
            if (mainRw && mainRw.value) params.append('rw', mainRw.value);
            var mainStatus = document.querySelector('.up-filter-bar select[name="status"]');
            if (mainStatus && mainStatus.value) params.append('status', mainStatus.value);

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

        // Tutup dropdown saat klik di luar
        document.addEventListener('click', function(e) {
            var wrapper = document.getElementById('exportSplitWrapperPenduduk');
            if (wrapper && _exportMenuOpenPenduduk && !wrapper.contains(e.target)) {
                _exportMenuOpenPenduduk = false;
                document.getElementById('exportDropdownMenuPenduduk').classList.remove('open');
                document.getElementById('arrowIconPenduduk').style.transform = 'rotate(0deg)';
            }
        });
    </script>
@endsection


