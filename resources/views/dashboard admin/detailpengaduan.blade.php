@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'pengaduan'; @endphp

@section('title', 'Detail Pengaduan')

@section('css')
<link rel="stylesheet" href="{{ asset('css/dashboard admin/detailpengaduan.css') }}">
@endsection

@section('content')

<div class="detail-wrapper">

    {{-- ── Topbar ── --}}
    <div class="detail-topbar">
        <div class="detail-topbar-left">
            <a href="{{ route('admin.pengaduan') }}">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Data Pengaduan
            </a>
            <h1>Detail Laporan <span>#{{ $pengaduan->kode_laporan }}</span></h1>
        </div>
        @php
            $badgeMap = [
                'menunggu' => ['color'=>'#854d0e', 'bg'=>'#fef9c3', 'label'=>'LAPORAN BARU'],
                'diproses' => ['color'=>'#0369a1', 'bg'=>'#e0f2fe', 'label'=>'DIPROSES'],
                'selesai'  => ['color'=>'#15803d', 'bg'=>'#dcfce7', 'label'=>'SELESAI'],
                'ditolak'  => ['color'=>'#b91c1c', 'bg'=>'#fee2e2', 'label'=>'DITOLAK'],
            ];
            $badge = $badgeMap[$pengaduan->status] ?? ['color'=>'#854d0e', 'bg'=>'#fef9c3', 'label'=>'BARU'];
        @endphp
        <span class="status-badge-pill" style="background:{{ $badge['bg'] }}; color:{{ $badge['color'] }};">
            {{ $badge['label'] }}
        </span>
    </div>

    {{-- Flash Toast --}}
    <div id="toast-container"></div>

    {{-- ── Main Content ── --}}
    <div class="detail-content">

        {{-- ═══════════ LEFT COLUMN ═══════════ --}}
        <div>

            {{-- Unified Info Card --}}
            <div class="info-card">
                <div class="info-card-header">
                 DETAIL LAPORAN PENGADUAN
                </div>

                {{-- Section: Informasi Pelapor --}}
                <div class="info-card-section">
                    <div class="info-section-label">
                         Informasi Pelapor
                    </div>
                    @php $penduduk = $pengaduan->user->penduduk ?? null; @endphp
                    <div class="info-grid">
                        <div class="info-field-box">
                            <div class="field-label">Nama Lengkap</div>
                            <p class="field-value">{{ $pengaduan->user->name ?? '-' }}</p>
                        </div>
                        <div class="info-field-box">
                            <div class="field-label">NIK</div>
                            <p class="field-value monospace">{{ $pengaduan->user->nik ?? $pengaduan->user->penduduk->nik ?? '-' }}</p>
                        </div>
                        <div class="info-field-box" style="grid-column: span 2;">
                            <div class="field-label">Wilayah / Alamat</div>
                            <p class="field-value">
                                {{ $penduduk
                                    ? 'RT ' . $penduduk->rt . ' / RW ' . $penduduk->rw . ', ' . $penduduk->alamat
                                    : '-' }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Section: Klasifikasi --}}
                <div class="info-card-section">
                    <div class="info-section-label">
                     Klasifikasi
                    </div>
                    <div class="info-grid">
                        <div class="info-field-box" style="grid-column: span 2;">
                            <div class="field-label">Subjek Laporan</div>
                            <p class="field-value subjek">{{ $pengaduan->subjek }}</p>
                        </div>
                        <div class="info-field-box">
                            <div class="field-label">Kategori</div>
                            <div>
                                <span class="kategori-badge">
                                    <span class="kat-dot"></span>
                                    {{ strtoupper($pengaduan->kategori->nama ?? '-') }}
                                </span>
                            </div>
                        </div>
                        <div class="info-field-box">
                            <div class="field-label">Tanggal Laporan</div>
                            <p class="field-value">{{ \Carbon\Carbon::parse($pengaduan->created_at)->locale('id')->translatedFormat('d F Y') }}</p>
                        </div>
                    </div>
                </div>

                {{-- Section: Lampiran Foto --}}
                <div class="info-card-section">
                    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; margin-bottom: 4px;">
                        <div class="info-section-label" style="margin-bottom:0;">
                         Lampiran Foto Bukti
                        </div>
                        <span class="foto-date-badge">DIUNGGAH: {{ \Carbon\Carbon::parse($pengaduan->created_at)->locale('id')->translatedFormat('d F Y') }}</span>
                    </div>

                    @if($pengaduan->foto)
                    <div class="foto-item">
                        <img src="{{ asset('storage/' . $pengaduan->foto) }}" alt="Foto Bukti">
                        <span class="foto-caption">Foto Bukti Pelapor</span>
                    </div>
                    @else
                    <div class="foto-empty">
                        <i class="fa-regular fa-image fa-2x" style="color:#d1d5db;"></i>
                        <p style="margin:.5rem 0 0; color:#9ca3af; font-size:.85rem;">Tidak ada foto yang dilampirkan.</p>
                    </div>
                    @endif
                </div>

                {{-- Section: Deskripsi --}}
                <div class="info-card-section">
                    <div class="info-section-label">
                        Deskripsi Detail
                    </div>
                    <div class="deskripsi-box">
                        {!! nl2br(e($pengaduan->deskripsi)) !!}
                    </div>
                </div>

            </div>{{-- /info-card --}}
        </div>

        {{-- ═══════════ RIGHT COLUMN ═══════════ --}}
        <div>

            {{-- Toggle Publik --}}
            <div class="right-card">
                <div class="right-card-header">
                    Tampilkan di Halaman Publik
                </div>
                <div class="right-card-body">
                    <div class="toggle-publik-row">
                        <label class="toggle-switch-lg">
                            <input type="checkbox" id="togglePublikDetail"
                                   class="toggle-publik"
                                   data-id="{{ $pengaduan->id }}"
                                   {{ $pengaduan->tampil_publik ? 'checked' : '' }}>
                            <span class="toggle-slider-lg"></span>
                        </label>
                        <span id="toggleLabel" class="toggle-label {{ $pengaduan->tampil_publik ? 'label-active' : 'label-inactive' }}">
                            {{ $pengaduan->tampil_publik ? 'Aktif – Terlihat oleh publik' : 'Nonaktif – Tidak terlihat publik' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Meta Info --}}
            <div class="right-card" style="margin-top: 20px;">
                <div class="right-card-header">
                    Riwayat & Info
                </div>
                <div class="right-card-body">
                    @if($pengaduan->status !== 'menunggu' && $pengaduan->admin)
                    @php
                        $labelAdmin = match($pengaduan->status) {
                            'diproses' => 'DIPROSES OLEH',
                            'selesai'  => 'DIVERIFIKASI OLEH',
                            default    => 'DITOLAK OLEH',
                        };
                        $colorA = match($pengaduan->status) {
                            'diproses' => '#ca8a04',
                            'selesai'  => '#15803d',
                            default    => '#b91c1c',
                        };
                    @endphp
                    <div class="meta-item">
                        <span class="meta-label" style="color:{{ $colorA }};">{{ $labelAdmin }}</span>
                        <span class="meta-value" style="color:#111827; font-weight:700;">{{ $pengaduan->admin->username }}</span>
                    </div>
                    @endif
                    <div class="meta-item">
                        <span class="meta-label">Tanggal Laporan</span>
                        <span class="meta-value">{{ \Carbon\Carbon::parse($pengaduan->created_at)->locale('id')->translatedFormat('d F Y, H:i') }} WIB</span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Terakhir Diperbarui</span>
                        <span class="meta-value">{{ \Carbon\Carbon::parse($pengaduan->updated_at)->locale('id')->translatedFormat('d F Y, H:i') }} WIB</span>
                    </div>
                </div>
            </div>

            {{-- Update Status --}}
            <div class="right-card" style="margin-top: 20px;">
                <div class="right-card-header">
                    Perbarui Status Penanganan
                </div>
                <div class="right-card-body">
                    <form action="{{ route('admin.pengaduan.update', $pengaduan) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="status-select-wrap">
                            <select class="status-select" name="status"
                                {{ in_array($pengaduan->status, ['selesai', 'ditolak']) ? 'disabled' : '' }}>
                                <option value="menunggu" {{ $pengaduan->status === 'menunggu' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                                <option value="diproses" {{ $pengaduan->status === 'diproses' ? 'selected' : '' }}>Diproses (Tim Teknis Meluncur)</option>
                                <option value="selesai"  {{ $pengaduan->status === 'selesai'  ? 'selected' : '' }}>Selesai</option>
                                <option value="ditolak"  {{ $pengaduan->status === 'ditolak'  ? 'selected' : '' }}>Ditolak</option>
                            </select>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        @if($pengaduan->status === 'selesai')
                            <div class="status-locked-info" style="background:#f0fdf4; border:1px solid #bbf7d0; color:#166534;">
                                <i class="fa-solid fa-lock"></i> Pengaduan telah selesai dan status dikunci.
                            </div>
                        @elseif($pengaduan->status === 'ditolak')
                            <div class="status-locked-info" style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b;">
                                <i class="fa-solid fa-lock"></i> Pengaduan telah ditolak dan status dikunci.
                            </div>
                        @else
                            <button type="submit" class="btn-simpan-perubahan">
                                Simpan Perubahan
                            </button>
                        @endif
                    </form>
                </div>
            </div>

        </div>{{-- /right column --}}

    </div>{{-- /detail-content --}}

</div>{{-- /detail-wrapper --}}

@endsection

@push('scripts')
<script>
// ── TOAST ──
function showToast(type, title, msg, duration) {
    duration = duration || 4000;
    var iconHTML = type === 'success'
        ? '<div style="width:40px;height:40px;background:#D1FAE5;color:#059669;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;"><i class="fa-solid fa-circle-check"></i></div>'
        : '<div style="width:40px;height:40px;background:#FEE2E2;color:#DC2626;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;"><i class="fa-solid fa-circle-xmark"></i></div>';
    var borderColor = type === 'success' ? '#10B981' : '#EF4444';
    var el = document.createElement('div');
    el.style.cssText = 'display:flex;align-items:flex-start;gap:16px;background:white;padding:16px 24px;border-radius:12px;box-shadow:0 10px 25px -5px rgba(0,0,0,0.1);border-left:6px solid '+borderColor+';width:max-content;max-width:450px;position:fixed;top:24px;right:24px;z-index:9999;animation:slideIn 0.3s ease forwards;font-family:"Plus Jakarta Sans",sans-serif;';
    if (!document.getElementById('toast-keyframes')) {
        const style = document.createElement('style');
        style.id = 'toast-keyframes';
        style.innerHTML = '@keyframes slideIn{from{transform:translateX(100%);opacity:0}to{transform:translateX(0);opacity:1}}@keyframes slideOut{from{transform:translateX(0);opacity:1}to{transform:translateX(100%);opacity:0}}';
        document.head.appendChild(style);
    }
    el.innerHTML = iconHTML +
        '<div style="flex:1"><div style="font-size:16px;font-weight:700;color:#1e293b;margin-bottom:4px;">'+title+'</div><div style="font-size:14px;color:#64748b;line-height:1.5;">'+msg+'</div></div>' +
        '<button onclick="dismissToast(this.parentElement)" style="background:none;border:none;color:#94a3b8;font-size:20px;cursor:pointer;padding:0;line-height:1;margin-left:8px;">&times;</button>';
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

document.querySelectorAll('.toggle-publik').forEach(toggle => {
    toggle.addEventListener('change', function () {
        const id    = this.dataset.id;
        const chk   = this;
        const label = document.getElementById('toggleLabel');
        fetch(`/admin/pengaduan/${id}/toggle-publik`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
        })
        .then(async r => {
            if (!r.ok) { const data = await r.json(); throw new Error(data.error || 'Terjadi kesalahan.'); }
            return r.json();
        })
        .then(data => {
            chk.checked = data.tampil_publik;
            if (label) {
                label.textContent = data.tampil_publik ? 'Aktif – Terlihat oleh publik' : 'Nonaktif – Tidak terlihat publik';
                label.className = 'toggle-label ' + (data.tampil_publik ? 'label-active' : 'label-inactive');
            }
            showToast('success', 'Berhasil', data.tampil_publik ? 'Pengaduan ditampilkan di publik.' : 'Pengaduan disembunyikan dari publik.');
        })
        .catch((err) => { chk.checked = !chk.checked; showToast('error', 'Gagal', err.message); });
    });
});
</script>
@endpush
