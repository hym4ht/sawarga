@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'jadwalposyandu'; @endphp

@section('title', 'Jadwal Kegiatan Posyandu')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/dashboard admin/jadwalposyandu.css') }}?v={{ time() }}">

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
            <h3>Hapus Jadwal?</h3>
            <p>
                Anda akan menghapus jadwal posyandu ini.<br>
                Data akan dihapus permanen dari server.
            </p>
            <div class="modal-pengaduan-actions">
                <button class="btn-modal-batal" onclick="tutupModalHapus()">Batal</button>
                <form id="formHapusPengaduan" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-modal-hapus-konfirm">
                        <i class="fa-solid fa-trash-can"></i> Hapus Jadwal
                    </button>
                </form>
            </div>
        </div>
    </div>
    {{-- Page Header --}}
    <div class="jp-page-header">
        <div>
            <h1 class="jp-title">Jadwal Kegiatan Posyandu</h1>
            <p class="jp-subtitle">Kelola dan pantau seluruh agenda pelayanan kesehatan unit posyandu.</p>
        </div>
        <button class="btn-tambah-jadwal" onclick="window.location.href='{{ url('/admin/posyandu/jadwal/tambah') }}'">
            <i class="fa-solid fa-plus"></i> Tambah Jadwal
        </button>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('admin.jadwalposyandu') }}" class="sawarga-filter-card">
        <div class="sawarga-filter-search-wrap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" placeholder="Cari layanan, tanggal, atau unit..." value="{{ request('search') }}">
        </div>
        
        <div class="sawarga-filter-select-wrap">
            <select name="status">
                <option value="">Status</option>
                <option value="berlangsung" {{ request('status') == 'berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="mendatang" {{ request('status') == 'mendatang' ? 'selected' : '' }}>Mendatang</option>
            </select>
            <i class="fa-solid fa-chevron-down sawarga-chevron"></i>
        </div>
        
        <div class="sawarga-filter-actions">
            <button type="submit" class="sawarga-filter-btn-submit">
             Cari
            </button>
            <a href="{{ route('admin.jadwalposyandu') }}" class="sawarga-filter-btn-reset">
            Reset
            </a>
        </div>
    </form>

    {{-- Table --}}
    <div class="jp-table-card">
        <div class="overflow-x-auto w-full">
<table class="jp-table min-w-[900px] w-full">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>JENIS LAYANAN</th>
                    <th>TANGGAL</th>
                    <th>WAKTU</th>
                    <th>UNIT POSYANDU</th>
                    <th>STATUS</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jadwals as $index => $j)
                    @php
                        // Gunakan timezone WIB agar status akurat
                        $now   = \Carbon\Carbon::now('Asia/Jakarta');
                        $start = \Carbon\Carbon::parse($j->tanggal . ' ' . $j->waktu_mulai, 'Asia/Jakarta');
                        $end   = \Carbon\Carbon::parse($j->tanggal . ' ' . $j->waktu_selesai, 'Asia/Jakarta');

                        if ($now->lessThan($start)) {
                            $status = 'mendatang';
                        } elseif ($now->between($start, $end)) {
                            $status = 'berlangsung';
                        } else {
                            $status = 'selesai';
                        }
                    @endphp
                    <tr>
                        <td class="td-no">{{ $jadwals->firstItem() + $index }}</td>
                        <td class="td-layanan"><strong>{{ $j->jenis_kegiatan }}</strong></td>
                        <td class="td-tanggal">{{ \Carbon\Carbon::parse($j->tanggal)->format('d/m/Y') }}</td>
                        <td class="td-waktu">{{ \Carbon\Carbon::parse($j->waktu_mulai)->format('H:i') }} -
                            {{ \Carbon\Carbon::parse($j->waktu_selesai)->format('H:i') }}</td>
                        <td class="td-unit">{{ $j->unitPosyandu->nama_unit ?? 'Unit Terhapus' }}</td>
                        <td class="td-status">
                            @if($status === 'berlangsung')
                                <span class="status-badge st-berlangsung">BERLANGSUNG</span>
                            @elseif($status === 'selesai')
                                <span class="status-badge st-selesai">SELESAI</span>
                            @else
                                <span class="status-badge st-mendatang">MENDATANG</span>
                            @endif
                        </td>
                        <td class="td-aksi">
                            <div class="td-aksi-inner">
                                <a href="{{ route('admin.jadwalposyandu.edit', $j->id) }}" class="aksi-btn"
                                    title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                                <button type="button" class="aksi-btn aksi-delete" title="Hapus"
                                    onclick="bukaModalHapus('{{ route('admin.jadwalposyandu.destroy', $j->id) }}')">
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
        {{ $jadwals->links('vendor.pagination.sawarga') }}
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

