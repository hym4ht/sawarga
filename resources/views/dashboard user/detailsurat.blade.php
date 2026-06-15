<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Surat - SAWARGA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard/detailsurat.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    {{-- Toast Notification: Berhasil Kirim --}}
    @if(session('success'))
        <div class="toast-notification" id="toastSuccess">
            <div class="toast-icon"><i class="fa-solid fa-circle-check"></i></div>
            <div class="toast-body">
                <strong>Berhasil!</strong>
                <span>{{ session('success') }}</span>
            </div>
            <button class="toast-close" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
        </div>
    @endif

    @if(session('error'))
        <div class="toast-notification toast-error" id="toastError">
            <div class="toast-icon"><i class="fa-solid fa-circle-exclamation"></i></div>
            <div class="toast-body">
                <strong>Gagal!</strong>
                <span>{{ session('error') }}</span>
            </div>
            <button class="toast-close" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
        </div>
    @endif

    {{-- Modal Konfirmasi Hapus --}}
    <div class="modal-overlay" id="modalHapus" onclick="closeModal()">
        <div class="modal-box" onclick="event.stopPropagation()">
            <div class="modal-icon-wrap">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h3 class="modal-title">Batalkan Pengajuan?</h3>
            <p class="modal-desc">
                Anda akan membatalkan pengajuan surat
                <strong>"{{ $pengajuan->jenisSurat->nama_surat ?? 'ini' }}"</strong>.
                Tindakan ini tidak dapat diurungkan dan semua berkas terlampir akan dihapus.
            </p>
            <div class="modal-actions">
                <button class="btn-modal-cancel" onclick="closeModal()">Batal</button>
                <form id="formHapus" method="POST" action="{{ route('user.surat.destroy', $pengajuan->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-modal-hapus"><i class="fa-solid fa-trash-can"></i> Batalkan
                        Pengajuan</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="dash-main container">

        {{-- Tombol Kembali --}}
        <a href="{{ url('/user/surat') }}" class="back-btn">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>

        {{-- Page Header --}}
        <div class="page-header-row">
            <h1 class="page-title">Detail Status Surat</h1>
        </div>

        <div class="detail-container">

            {{-- STATUS TRACKER CARD --}}
            <div class="content-card">
                <div class="card-header-between">
                    <span class="card-subtitle-blue">STATUS PENGAJUAN </span>
                    @if($pengajuan->status === 'Selesai')
                        <span class="badge-tahap" style="background:#dcfce7;color:#166534;"><i
                                class="fa-solid fa-check"></i> Selesai</span>
                    @elseif($pengajuan->status === 'Menunggu')
                        <span class="badge-tahap" style="background:#fff7ed;color:#c2410c;"><i
                                class="fa-solid fa-hourglass-half"></i> Menunggu</span>
                    @else
                        <span class="badge-tahap" style="background:#fee2e2;color:#991b1b;"><i
                                class="fa-solid fa-xmark"></i> Ditolak</span>
                    @endif
                </div>

                {{-- 3-step Timeline --}}
                <div class="horizontal-timeline">

                    {{-- Step 1: Diajukan (always completed) --}}
                    <div class="step completed">
                        <div class="step-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="step-text">
                            <span class="step-status text-blue">SELESAI</span>
                            <span class="step-title">Diajukan</span>
                        </div>
                    </div>

                    {{-- Step 2: Diverifikasi --}}
                    @if($pengajuan->status === 'Menunggu')
                        <div class="step current">
                            <div class="step-icon"><i class="fa-solid fa-spinner fa-spin"></i></div>
                            <div class="step-text">
                                <span class="step-status text-blue">PROSES</span>
                                <span class="step-title">Diverifikasi</span>
                            </div>
                        </div>
                    @elseif($pengajuan->status === 'Selesai')
                        <div class="step completed">
                            <div class="step-icon"><i class="fa-solid fa-check"></i></div>
                            <div class="step-text">
                                <span class="step-status text-blue">SELESAI</span>
                                <span class="step-title">Diverifikasi</span>
                            </div>
                        </div>
                    @else
                        <div class="step">
                            <div class="step-icon" style="background:#fee2e2;color:#ef4444;"><i
                                    class="fa-solid fa-xmark"></i></div>
                            <div class="step-text">
                                <span class="step-status" style="color:#ef4444;">DITOLAK</span>
                                <span class="step-title">Diverifikasi</span>
                            </div>
                        </div>
                    @endif

                    {{-- Step 3: Selesai --}}
                    @if($pengajuan->status === 'Selesai')
                        <div class="step completed">
                            <div class="step-icon"><i class="fa-solid fa-flag"></i></div>
                            <div class="step-text">
                                <span class="step-status text-blue">TERSEDIA</span>
                                <span class="step-title">Selesai</span>
                            </div>
                        </div>
                    @elseif($pengajuan->status === 'Ditolak')
                        <div class="step">
                            <div class="step-icon"><i class="fa-regular fa-flag"></i></div>
                            <div class="step-text">
                                <span class="step-status text-muted">ANTRIAN</span>
                                <span class="step-title">Selesai</span>
                            </div>
                        </div>
                    @else
                        <div class="step">
                            <div class="step-icon"><i class="fa-regular fa-flag"></i></div>
                            <div class="step-text">
                                <span class="step-status text-muted">ANTRIAN</span>
                                <span class="step-title">Selesai</span>
                            </div>
                        </div>
                    @endif

                </div>{{-- end horizontal-timeline --}}
            </div>

            {{-- ═══ UNIFIED DETAIL CONTAINER ═══ --}}
            <div class="content-card unified-card">

                {{-- Jenis Layanan --}}
                <div class="unified-section">
                    <span class="section-label">JENIS LAYANAN</span>
                    <div class="unified-field-row">
                        <div class="unified-field">
                            <span class="field-label">JENIS SURAT</span>
                            <span class="field-value strong">{{ $pengajuan->jenisSurat->nama_surat ?? '-' }}</span>
                            @if($pengajuan->nomor_surat)
                                <span class="nomor-surat-badge">{{ $pengajuan->nomor_surat }}</span>
                            @endif
                        </div>
                        <div class="unified-field">
                            <span class="field-label">TANGGAL PENGAJUAN</span>
                            <span
                                class="field-value">{{ \Carbon\Carbon::parse($pengajuan->created_at)->translatedFormat('d F Y') }}</span>
                        </div>
                    </div>
                </div>

                <div class="unified-divider"></div>

                {{-- Data Diri Pemohon --}}
                @php
                    $penduduk = $pengajuan->user->penduduk ?? null;
                    $bulanId = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    $tglLahirIndo = '-';
                    if ($penduduk && $penduduk->tanggal_lahir) {
                        $tl = \Carbon\Carbon::parse($penduduk->tanggal_lahir);
                        $tglLahirIndo = $tl->format('d') . ' ' . $bulanId[(int) $tl->format('n')] . ' ' . $tl->format('Y');
                    }
                @endphp
                <div class="unified-section">
                    <span class="section-label">DATA DIRI PEMOHON</span>
                    <div class="unified-field-row">
                        <div class="unified-field">
                            <span class="field-label">NAMA LENGKAP</span>
                            <span class="field-value">{{ $penduduk->nama ?? $pengajuan->user->name }}</span>
                        </div>
                        <div class="unified-field">
                            <span class="field-label">NIK</span>
                            <span class="field-value mono">{{ $penduduk->nik ?? '-' }}</span>
                        </div>
                        <div class="unified-field">
                            <span class="field-label">TEMPAT, TANGGAL LAHIR</span>
                            <span class="field-value">{{ $penduduk->tempat_lahir ?? '-' }}, {{ $tglLahirIndo }}</span>
                        </div>
                        <div class="unified-field">
                            <span class="field-label">ALAMAT LENGKAP</span>
                            <span
                                class="field-value">{{ ($penduduk->alamat ?? '-') . ($penduduk->rt ? ', RT ' . $penduduk->rt . '/RW ' . $penduduk->rw : '') }}</span>
                        </div>
                    </div>
                </div>

                <div class="unified-divider"></div>

                {{-- Keperluan --}}
                <div class="unified-section">
                    <span class="section-label">KEPERLUAN</span>
                    <div class="unified-field full-width">
                        <span class="field-value italic">"{{ $pengajuan->keperluan }}"</span>
                    </div>
                </div>

                {{-- Parameter Khusus --}}
                @php
                    $dataCustom = $pengajuan->data_custom ?? [];
                    $paramDef = $pengajuan->jenisSurat->parameter_custom ?? [];
                    $paramLabelMap = [];
                    foreach ($paramDef as $p) {
                        if (!empty($p['key']))
                            $paramLabelMap[$p['key']] = $p['label'] ?? $p['key'];
                    }
                @endphp
                @if(is_array($dataCustom) && count($dataCustom) > 0)
                    <div class="unified-divider"></div>
                    <div class="unified-section">
                        <span class="section-label">PERSYARATAN KHUSUS LAYANAN INI</span>
                        <div class="unified-field-row">
                            @foreach($dataCustom as $key => $val)
                                <div class="unified-field">
                                    <span
                                        class="field-label">{{ strtoupper($paramLabelMap[$key] ?? str_replace('_', ' ', $key)) }}</span>
                                    <span class="field-value">{{ $val ?: '-' }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="unified-divider"></div>

                {{-- Berkas Terlampir --}}
                <div class="unified-section">
                    <div class="flex items-center justify-between mb-4">
                        <span class="section-label" style="margin-bottom:0;">BERKAS TERLAMPIR</span>
                        <span
                            class="text-small text-muted">{{ is_array($pengajuan->dokumen_lampiran) ? count($pengajuan->dokumen_lampiran) : 0 }}
                            Dokumen</span>
                    </div>
                    <div class="berkas-list">
                        @if(is_array($pengajuan->dokumen_lampiran) && count($pengajuan->dokumen_lampiran) > 0)
                            @foreach($pengajuan->dokumen_lampiran as $nama => $path)
                                @php $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION)); @endphp
                                <div class="berkas-item">
                                    <div class="berkas-icon-container">
                                        @if(in_array($ext, ['jpg', 'jpeg', 'png']))
                                            <i class="fa-regular fa-image text-blue"></i>
                                        @else
                                            <i class="fa-solid fa-file-pdf" style="color:#ef4444;"></i>
                                        @endif
                                    </div>
                                    <div class="berkas-info">
                                        <span class="berkas-name">{{ $nama }}.{{ strtoupper($ext) }}</span>
                                        <span class="berkas-size">
                                            @if(in_array($ext, ['jpg', 'jpeg', 'png'])) JPG Image
                                            @elseif($ext === 'pdf') PDF Document
                                            @else Dokumen
                                            @endif
                                        </span>
                                    </div>
                                    <div class="berkas-actions">
                                        @if($pengajuan->status === 'Selesai')
                                            <span class="badge-terverifikasi"><i class="fa-solid fa-check"></i> TERVERIFIKASI</span>
                                        @endif
                                        <a href="{{ asset('storage/' . $path) }}" target="_blank" class="btn-icon"><i
                                                class="fa-regular fa-eye"></i></a>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div style="color:#6b7280; font-size:14px; text-align:center; padding:20px 0;">Tidak ada dokumen
                                terlampir.</div>
                        @endif
                    </div>
                </div>

            </div>{{-- end unified-card --}}

            {{-- Bottom Action --}}
            @if($pengajuan->status === 'Selesai' && $pengajuan->file_hasil)
                <div class="bottom-action-bar">
                    <a href="{{ route('user.surat.download', $pengajuan->id) }}" class="btn-lihat-surat" target="_blank">
                        <i class="fa-regular fa-eye"></i> Preview Surat
                    </a>
                    <div class="toast-info-bar">
                        <i class="fa-solid fa-circle-check"></i>
                        Surat sudah siap! Silakan ambil surat di Kantor Balai Desa Bogares Lor.
                    </div>
                </div>
            @endif

            {{-- Tombol Batalkan (jika masih Menunggu) --}}
            @if($pengajuan->status === 'Menunggu')
                <div style="display:flex; justify-content:flex-start; margin-top:4px;">
                    <button type="button" class="btn-hapus-pengajuan" onclick="openModal()">
                        <i class="fa-solid fa-trash-can"></i> Batalkan Pengajuan
                    </button>
                </div>
            @endif


        </div>
    </main>

    <script>
        // Toast auto-hide
        setTimeout(() => {
            const t = document.getElementById('toastSuccess') || document.getElementById('toastError');
            if (t) t.style.animation = 'toastOut 0.4s ease forwards';
            setTimeout(() => { if (t) t.remove(); }, 400);
        }, 4000);

        function openModal() {
            document.getElementById('modalHapus').classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('modalHapus').classList.remove('show');
            document.body.style.overflow = '';
        }

        function toggleUserDropdown() {
            document.getElementById('userDropdown').classList.toggle('show');
        }

        window.onclick = function (event) {
            if (!event.target.closest('.dash-user-wrapper')) {
                var dropdowns = document.getElementsByClassName("user-dropdown");
                for (var i = 0; i < dropdowns.length; i++) {
                    dropdowns[i].classList.remove('show');
                }
            }
        }
    </script>

</body>

</html>