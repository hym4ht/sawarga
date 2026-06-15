@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'datasurat'; @endphp

@section('title', 'Verifikasi Permohonan Surat')

@section('css')
<link rel="stylesheet" href="{{ asset('css/dashboard admin/detailsuratadmin.css') }}">
@endsection

@section('content')

{{-- ── TOAST CONTAINER ── --}}
<div id="toast-container"></div>

{{-- ── MODAL KONFIRMASI SETUJUI ── --}}
<div id="confirmApproveModal">
    <div class="confirm-box">
        <div class="confirm-approve-icon">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <h3>Setujui & Generate Surat?</h3>
        <p>Anda akan menyetujui pengajuan ini dan sistem akan <strong>men-generate dokumen surat</strong> secara otomatis. Pastikan data penduduk sudah sesuai.</p>
        <div class="confirm-btns">
            <button class="btn-confirm-cancel" onclick="closeAllModals()">Batal</button>
            <button class="btn-confirm-approve" onclick="document.getElementById('formGenerate').submit()">
                <i class="fa-solid fa-circle-check"></i> Setujui & Generate
            </button>
        </div>
    </div>
</div>

{{-- ── MODAL KONFIRMASI TOLAK ── --}}
<div id="confirmRejectModal">
    <div class="confirm-box">
        <div class="confirm-danger-icon">
            <i class="fa-solid fa-circle-xmark"></i>
        </div>
        <h3>Tolak Pengajuan?</h3>
        <p>Anda akan <strong>menolak pengajuan</strong> ini. Warga akan mendapatkan notifikasi bahwa permohonannya tidak dapat diproses.</p>
        <div class="confirm-btns">
            <button class="btn-confirm-cancel" onclick="closeAllModals()">Batal</button>
            <button class="btn-confirm-delete" onclick="document.getElementById('formReject').submit()">
                <i class="fa-solid fa-circle-xmark"></i> Tolak Pengajuan
            </button>
        </div>
    </div>
</div>

{{-- ── MODAL KONFIRMASI GENERATE ULANG ── --}}
<div id="confirmRegenModal">
    <div class="confirm-box">
        <div class="confirm-regen-icon">
            <i class="fa-solid fa-rotate"></i>
        </div>
        <h3>Generate Ulang Surat?</h3>
        <p>File surat yang sudah ada akan <strong>diganti dengan yang baru</strong>. Pastikan template sudah benar sebelum melanjutkan.</p>
        <div class="confirm-btns">
            <button class="btn-confirm-cancel" onclick="closeAllModals()">Batal</button>
            <button class="btn-confirm-regen" onclick="document.getElementById('formRegen').submit()">
                <i class="fa-solid fa-rotate"></i> Generate Ulang
            </button>
        </div>
    </div>
</div>

@php
    $bulanId = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    function tglIndo($date, $bulanId, $withTime = true) {
        $d = \Carbon\Carbon::parse($date)->timezone('Asia/Jakarta');
        $str = $d->format('d') . ' ' . $bulanId[(int)$d->format('n')] . ' ' . $d->format('Y');
        if ($withTime) $str .= ', ' . $d->format('H:i');
        return $str;
    }
@endphp

{{-- Page Title --}}
<div class="dsa-page-header">
    <h1 class="dsa-title">Verifikasi Permohonan</h1>
    <p class="dsa-subtitle">Tinjau detail berkas dan verifikasi kelayakan dokumen warga sebelum melakukan pencetakan fisik atau validasi digital.</p>
</div>

<div class="dsa-layout">
    {{-- Left Column --}}
    <div class="dsa-main-column">

        {{-- Detail Pengajuan Card --}}
        <div class="dsa-card">
            <div class="dsa-card-header dsa-flex-between">
                <h2 class="dsa-card-title">DETAIL PENGAJUAN</h2>
                @if($pengajuan->status === 'Selesai')
                    <span class="dsa-badge dsa-badge-success"><i class="fa-solid fa-check"></i> SELESAI</span>
                @elseif($pengajuan->status === 'Ditolak')
                    <span class="dsa-badge dsa-badge-danger"><i class="fa-solid fa-xmark"></i> DITOLAK</span>
                @else
                    <span class="dsa-badge dsa-badge-warning">MENUNGGU VERIFIKASI</span>
                @endif
            </div>
            <div class="dsa-card-body">
                <div class="dsa-info-row">
                    <div class="dsa-info-label">NOMOR SURAT</div>
                    @if($pengajuan->nomor_surat)
                        <div class="dsa-info-value" style="color:#166534;font-weight:700;">{{ $pengajuan->nomor_surat }}</div>
                    @else
                        <div class="dsa-info-value dsa-text-muted">Belum digenerate</div>
                    @endif
                </div>
                <div class="dsa-info-row">
                    <div class="dsa-info-label">JENIS SURAT</div>
                    <div class="dsa-info-value">{{ $pengajuan->jenisSurat->nama_surat ?? '-' }}</div>
                </div>
                <div class="dsa-info-row">
                    <div class="dsa-info-label">TANGGAL PENGAJUAN</div>
                    <div class="dsa-info-value dsa-font-bold">
                        {{ tglIndo($pengajuan->created_at, $bulanId, true) }} WIB
                    </div>
                </div>
                <div class="dsa-info-row">
                    <div class="dsa-info-label">KEPERLUAN</div>
                    <div class="dsa-info-value">{{ $pengajuan->keperluan }}</div>
                </div>
            </div>
        </div>

        {{-- Parameter Khusus Card (muncul jika ada data_custom terisi) --}}
        @php
            $dataCustomAdmin = $pengajuan->data_custom ?? [];
            $paramDefAdmin   = $pengajuan->jenisSurat->parameter_custom ?? [];
            $paramLabelAdmin = [];
            foreach ($paramDefAdmin as $p) {
                if (!empty($p['key'])) $paramLabelAdmin[$p['key']] = $p['label'] ?? $p['key'];
            }
        @endphp
        @if(is_array($dataCustomAdmin) && count($dataCustomAdmin) > 0)
        <div class="dsa-card">
            <div class="dsa-card-header">
                <h2 class="dsa-card-title">PERSYARATAN KHUSUS PENGAJUAN</h2>
            </div>
            <div class="dsa-card-body">
                @foreach($dataCustomAdmin as $key => $val)
                <div class="dsa-info-row">
                    <div class="dsa-info-label">{{ strtoupper($paramLabelAdmin[$key] ?? str_replace('_', ' ', $key)) }}</div>
                    <div class="dsa-info-value dsa-font-bold">{{ $val ?: '-' }}</div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Data Penduduk Card --}}
        <div class="dsa-card">
            <div class="dsa-card-header">
                <h2 class="dsa-card-title">DATA PENDUDUK</h2>
            </div>
            <div class="dsa-card-body">
                @php $penduduk = $pengajuan->user->penduduk ?? null; @endphp
                <div class="dsa-info-row">
                    <div class="dsa-info-label">NAMA LENGKAP</div>
                    <div class="dsa-info-value">{{ $penduduk->nama ?? $pengajuan->user->name }}</div>
                </div>
                <div class="dsa-info-row">
                    <div class="dsa-info-label">NIK / NOMOR INDUK KEPENDUDUKAN</div>
                    <div class="dsa-info-value dsa-font-bold">{{ $penduduk->nik ?? '-' }}</div>
                </div>
                <div class="dsa-info-row">
                    <div class="dsa-info-label">TEMPAT, TANGGAL LAHIR</div>
                    <div class="dsa-info-value">
                        {{ $penduduk->tempat_lahir ?? '-' }},
                        @if($penduduk && $penduduk->tanggal_lahir)
                            @php
                                $tl = \Carbon\Carbon::parse($penduduk->tanggal_lahir);
                                echo $tl->format('d') . ' ' . $bulanId[(int)$tl->format('n')] . ' ' . $tl->format('Y');
                            @endphp
                        @else
                            -
                        @endif
                    </div>
                </div>
                <div class="dsa-info-row">
                    <div class="dsa-info-label">ALAMAT DOMISILI</div>
                    <div class="dsa-info-value">{{ $penduduk->alamat ?? '-' }}{{ ($penduduk && $penduduk->rt) ? ', RT '.$penduduk->rt.'/RW '.$penduduk->rw.', Desa '.($penduduk->desa ?? '') : '' }}</div>
                </div>
            </div>
        </div>

        {{-- Lampiran Berkas Card --}}
        <div class="dsa-card">
            <div class="dsa-card-header">
                <h2 class="dsa-card-title">LAMPIRAN BERKAS</h2>
            </div>
            <div class="dsa-card-body">
                <div class="dsa-berkas-grid">
                    @if(is_array($pengajuan->dokumen_lampiran) && count($pengajuan->dokumen_lampiran) > 0)
                        @foreach($pengajuan->dokumen_lampiran as $nama => $path)
                        @php $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION)); @endphp
                        <div class="dsa-berkas-item">
                            <a href="{{ asset('storage/' . $path) }}" target="_blank" class="dsa-berkas-img-wrap">
                                @if(in_array($ext, ['jpg','jpeg','png']))
                                    <img src="{{ asset('storage/' . $path) }}" alt="{{ $nama }}">
                                @else
                                    <i class="fa-solid fa-file-pdf" style="font-size:40px;color:#ef4444;"></i>
                                @endif
                            </a>
                            <div class="dsa-berkas-name">{{ strtoupper($nama) }}.{{ strtoupper($ext) }}</div>
                        </div>
                        @endforeach
                    @else
                        <div class="dsa-info-value" style="grid-column:1/-1;">Tidak ada berkas yang dilampirkan.</div>
                    @endif
                </div>
            </div>
        </div>

    </div>

    {{-- Right Column (Sidebar Actions) --}}
    <div class="dsa-side-column">

        @if($pengajuan->status === 'Selesai')
        {{-- ========= POST-GENERATE SIDEBAR ========= --}}

        {{-- Status Dokumen Card --}}
        <div class="dsa-action-card">
            <div class="dsa-action-header dsa-action-header-green">
                <i class="fa-solid fa-circle-check dsa-action-icon"></i>
                <div>
                    <h3 class="dsa-action-title">Status Dokumen</h3>
                    <p class="dsa-action-subtitle">DOKUMEN BERHASIL DIGENERATE</p>
                </div>
            </div>
            <div class="dsa-action-body">
                {{-- Diverifikasi oleh --}}
                <div class="dsa-status-info-row">
                    <span class="dsa-status-info-label">DIVERIFIKASI OLEH</span>
                    <div class="dsa-verifikator">
                        <div class="dsa-verifikator-avatar">{{ strtoupper(substr($pengajuan->admin->username ?? 'A', 0, 1)) }}</div>
                        <span class="dsa-verifikator-name">{{ $pengajuan->admin->username ?? 'Admin' }}</span>
                    </div>
                </div>
                {{-- Waktu verifikasi — bulan Indonesia --}}
                <div class="dsa-status-info-row">
                    <span class="dsa-status-info-label">WAKTU VERIFIKASI</span>
                    <div class="dsa-status-info-value">
                        <i class="fa-regular fa-calendar" style="color:#3b82f6;"></i>
                        {{ tglIndo($pengajuan->updated_at, $bulanId, true) }} WIB
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="dsa-action-buttons-post">
                    <a href="{{ route('admin.surat.download', $pengajuan->id) }}" target="_blank" download class="dsa-btn dsa-btn-green-solid w-100" style="margin-bottom: 8px; text-align: center; justify-content: center;">
                        <i class="fa-solid fa-download"></i> Unduh Dokumen Surat
                    </a>
                    {{-- Form Generate Ulang --}}
                    <form action="{{ route('admin.surat.generate', $pengajuan->id) }}" method="POST" id="formRegen" style="display:none;">@csrf</form>
                    <button type="button" class="dsa-btn dsa-btn-orange-solid w-100" style="margin-bottom: 8px;" onclick="document.getElementById('confirmRegenModal').classList.add('show')">
                        <i class="fa-solid fa-rotate"></i> Generate Ulang
                    </button>
                    @if($pengajuan->file_hasil && strtolower(pathinfo($pengajuan->file_hasil, PATHINFO_EXTENSION)) === 'pdf')
                    <button type="button" class="dsa-btn dsa-btn-blue-solid w-100" style="margin-bottom: 8px;" onclick="cetakSurat('{{ route('admin.surat.download', $pengajuan->id) }}')">
                        <i class="fa-solid fa-print"></i> Cetak Dokumen
                    </button>
                    @endif
                    <a href="{{ route('admin.datasurat') }}" class="dsa-btn dsa-btn-white-outline w-100" style="justify-content: center;">
                        Kembali ke List
                    </a>
                </div>
            </div>
        </div>

        {{-- Validasi Hukum Card --}}
        <div class="dsa-alert-card">
            <div class="dsa-alert-card-header">
                <i class="fa-solid fa-shield-halved"></i> VALIDASI HUKUM
            </div>
            <p class="dsa-alert-card-body">
                Dokumen ini merupakan surat resmi Desa yang telah divalidasi. Dokumen bersifat sah sesuai dengan tata cara peraturan desa yang berlaku.
            </p>
        </div>

        @elseif($pengajuan->status === 'Menunggu')
        {{-- ========= PRE-GENERATE SIDEBAR ========= --}}

        {{-- Hidden forms --}}
        <form action="{{ route('admin.surat.generate', $pengajuan->id) }}" method="POST" id="formGenerate" style="display:none;">@csrf</form>
        <form action="{{ route('admin.surat.reject', $pengajuan->id) }}"   method="POST" id="formReject"   style="display:none;">@csrf</form>

        <div class="dsa-action-card">
            <div class="dsa-action-header dsa-action-header-yellow">
                <i class="fa-solid fa-shield-check dsa-action-icon"></i>
                <div>
                    <h3 class="dsa-action-title">Verifikasi Dokumen</h3>
                    <p class="dsa-action-subtitle">PROSES VALIDASI AKHIR</p>
                </div>
            </div>
            <div class="dsa-action-body">


                <div class="dsa-action-buttons-pre">
                    <button type="button" class="dsa-btn dsa-btn-green-solid w-100"
                        onclick="document.getElementById('confirmApproveModal').classList.add('show')">
                        <i class="fa-regular fa-circle-check"></i> Setuju & Generate Surat
                    </button>
                    <button type="button" class="dsa-btn dsa-btn-danger-outline w-100"
                        onclick="document.getElementById('confirmRejectModal').classList.add('show')">
                        <i class="fa-regular fa-circle-xmark"></i> Tolak Pengajuan
                    </button>
                </div>
            </div>
        </div>

        {{-- Kembali --}}
        <a href="{{ route('admin.datasurat') }}" class="dsa-btn dsa-btn-white-outline w-100" style="margin-bottom:20px;display:flex; justify-content: center;">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Antrean
        </a>

        {{-- Info Alert --}}
        <div class="dsa-alert dsa-alert-info">
            <i class="fa-solid fa-circle-info"></i>
            <p>Pastikan seluruh data penduduk telah sesuai dengan berkas fisik yang diunggah sebelum menekan tombol setuju.</p>
        </div>

        @else
        {{-- ========= REJECTED SIDEBAR ========= --}}
        <div class="dsa-action-card">
            <div class="dsa-action-header" style="background:#ef4444;">
                <i class="fa-solid fa-ban dsa-action-icon"></i>
                <div>
                    <h3 class="dsa-action-title">Pengajuan Ditolak</h3>
                    <p class="dsa-action-subtitle">STATUS FINAL</p>
                </div>
            </div>
            <div class="dsa-action-body">
                <div class="dsa-alert" style="background:#fee2e2;border:none;color:#991b1b;margin-bottom:16px;">
                    <i class="fa-solid fa-ban"></i>
                    <p>Pengajuan ini telah ditolak dan tidak dapat diproses lebih lanjut.</p>
                </div>

                {{-- Card: Ditolak Oleh Admin --}}
                @if($pengajuan->admin)
                <div style="background:#fff5f5; border:1.5px solid #fecaca; border-radius:12px; padding:16px; margin-bottom:16px;">
                    <div style="display:flex; align-items:center; gap:10px; margin-bottom:12px;">
                        <div style="width:36px; height:36px; border-radius:50%; background:#ef4444; display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:15px; flex-shrink:0;">
                            {{ strtoupper(substr($pengajuan->admin->username ?? 'A', 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-size:11px; font-weight:600; color:#ef4444; letter-spacing:.06em; text-transform:uppercase;">Ditolak Oleh</div>
                            <div style="font-size:14px; font-weight:700; color:#1e293b;">{{ $pengajuan->admin->username ?? 'Admin' }}</div>
                        </div>
                    </div>
                    <div style="display:flex; align-items:center; gap:8px; font-size:12px; color:#64748b;">
                        <i class="fa-regular fa-calendar" style="color:#ef4444;"></i>
                        <span>{{ tglIndo($pengajuan->updated_at, $bulanId, true) }} WIB</span>
                    </div>
                </div>
                @endif

                <a href="{{ route('admin.datasurat') }}" class="dsa-btn dsa-btn-white-outline w-100" style="display:flex; justify-content: center;">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Antrean
                </a>
            </div>
        </div>
        @endif

    </div>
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

// ── TUTUP SEMUA MODAL ──
function closeAllModals() {
    ['confirmApproveModal','confirmRejectModal','confirmRegenModal'].forEach(function(id) {
        var el = document.getElementById(id);
        if (el) el.classList.remove('show');
    });
}
// Tutup saat klik backdrop
['confirmApproveModal','confirmRejectModal','confirmRegenModal'].forEach(function(id) {
    var el = document.getElementById(id);
    if (el) el.addEventListener('click', function(e) { if (e.target === this) closeAllModals(); });
});

// ── Session toast ──
@if(session('success'))
    showToast('success', 'Berhasil!', '{{ addslashes(session('success')) }}');
@endif
@if(session('error'))
    showToast('error', 'Gagal!', '{{ addslashes(session('error')) }}');
@endif

// ── Cetak PDF ──
function cetakSurat(url) {
    var printWin = window.open(url, '_blank', 'width=900,height=700,scrollbars=yes,resizable=yes');
    if (!printWin) { window.open(url, '_blank'); return; }
    printWin.addEventListener('load', function () {
        setTimeout(function () { try { printWin.print(); } catch(e) {} }, 800);
    });
}
</script>
@endpush
