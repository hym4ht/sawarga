<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan Saya - SAWARGA Dashboard</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="{{ asset('css/dashboard/pengaduan.css') }}?v={{ time() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    @include('dashboard user.component user.navbaruser')

    {{-- ── TOAST SUCCESS ── --}}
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

    @if(session('error'))
    <div class="toast-pengaduan toast-error" id="toastPengaduanErr">
        <div class="toast-icon-wrap"><i class="fa-solid fa-circle-exclamation"></i></div>
        <div class="toast-body-text">
            <strong>Gagal!</strong>
            <span>{{ session('error') }}</span>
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
            <h3>Batalkan Laporan?</h3>
            <p>
                Anda akan menghapus laporan pengaduan ini secara permanen.<br>
                Tindakan ini <strong>tidak dapat diurungkan</strong>.
            </p>
            <div class="modal-pengaduan-actions">
                <button class="btn-modal-batal" onclick="tutupModalHapus()">Batal</button>
                <form id="formHapusPengaduan" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-modal-hapus-konfirm">
                        <i class="fa-solid fa-trash-can"></i> Hapus Laporan
                    </button>
                </form>
            </div>
        </div>
    </div>


    <main class="dash-main">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-5 w-full">

            {{-- Page Header --}}
            <div class="page-header">
                <h1 id="form-top">Layanan Pengaduan Saya</h1>
                <p>Sampaikan aspirasi, keluhan, atau laporan fasilitas desa secara langsung.<br class="hidden sm:block">Transparan, terukur, dan tertangani dengan profesional.</p>
            </div>

            {{-- Flash validation errors --}}
            @if($errors->any())
                <div class="alert alert-danger mb-5">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <ul>
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Content wrapper: Form + Table --}}
            <div class="flex flex-col gap-6">

                {{-- ── FORM CONTAINER ── --}}
                <div class="form-container">
                    <div class="form-header">
                        <h2 id="form-section-title">
                            <span id="form-section-label">Buat Laporan Baru</span>
                        </h2>
                    </div>

                    {{-- CREATE FORM --}}
                    <form id="form-create" action="{{ route('user.pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Grid 2 kolom di lg, 1 kolom di mobile --}}
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                            {{-- Kolom Kiri --}}
                            <div class="flex flex-col gap-4">
                                <div class="form-group">
                                    <label for="subjek">Subjek Laporan <span class="text-red">*</span></label>
                                    <input type="text" id="subjek" name="subjek"
                                           class="form-control @error('subjek') is-invalid @enderror"
                                           placeholder="Singkat dan jelas..." value="{{ old('subjek') }}">
                                    @error('subjek')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group">
                                    <label for="kategori_id">Kategori Pengaduan <span class="text-red">*</span></label>
                                    <div class="select-wrapper">
                                        <select id="kategori_id" name="kategori_id"
                                                class="form-control @error('kategori_id') is-invalid @enderror">
                                            <option value="">Pilih kategori...</option>
                                            @foreach($kategoris as $k)
                                            <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>
                                                {{ $k->nama }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('kategori_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group">
                                    <label>Lampiran Foto (Opsional)</label>
                                    <div class="upload-box" id="uploadBox" onclick="document.getElementById('foto').click()">
                                        <i class="fa-solid fa-camera" id="uploadIcon"></i>
                                        <span id="uploadLabel">Klik untuk unggah atau seret file ke sini</span>
                                        <img id="previewImg" src="" alt="Preview" style="display:none;">
                                    </div>
                                    <input type="file" id="foto" name="foto" accept="image/*" style="display:none" onchange="previewFoto(this)">
                                    @error('foto')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- Kolom Kanan --}}
                            <div class="flex flex-col">
                                <div class="form-group flex-1 flex flex-col">
                                    <label for="deskripsi">Deskripsi Detail <span class="text-red">*</span></label>
                                    <textarea id="deskripsi" name="deskripsi"
                                              class="form-control flex-1 @error('deskripsi') is-invalid @enderror"
                                              style="min-height: 220px;"
                                              placeholder="Ceritakan detail kejadian atau keluhan Anda...">{{ old('deskripsi') }}</textarea>
                                    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3 mt-5">
                            <button type="submit" class="btn btn-primary w-full sm:w-auto" id="btn-create">
                             Kirim Laporan
                            </button>
                        </div>
                    </form>

                    {{-- EDIT FORM --}}
                    <form id="form-edit" action="" method="POST" enctype="multipart/form-data" style="display:none;">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                            {{-- Kolom Kiri --}}
                            <div class="flex flex-col gap-4">
                                <div class="form-group">
                                    <label for="edit-subjek">Subjek Laporan <span class="text-red">*</span></label>
                                    <input type="text" id="edit-subjek" name="subjek" class="form-control" placeholder="Singkat dan jelas...">
                                </div>

                                <div class="form-group">
                                    <label for="edit-kategori_id">Kategori Pengaduan <span class="text-red">*</span></label>
                                    <div class="select-wrapper">
                                        <select id="edit-kategori_id" name="kategori_id" class="form-control">
                                            <option value="">Pilih kategori...</option>
                                            @foreach($kategoris as $k)
                                            <option value="{{ $k->id }}">{{ $k->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Lampiran Foto</label>
                                    <div id="edit-foto-preview-wrap" style="display:none; margin-bottom: 10px;">
                                        <img id="edit-foto-current" src="" alt="Foto saat ini" class="max-h-20 rounded-lg">
                                        <p class="edit-foto-note">Foto saat ini. Upload baru untuk mengganti.</p>
                                    </div>
                                    <div class="upload-box" id="editUploadBox" onclick="document.getElementById('edit-foto').click()">
                                        <i class="fa-solid fa-camera" id="editUploadIcon"></i>
                                        <span id="editUploadLabel">Klik untuk unggah foto baru</span>
                                        <img id="editPreviewImg" src="" alt="Preview" style="display:none;">
                                    </div>
                                    <input type="file" id="edit-foto" name="foto" accept="image/*" style="display:none" onchange="previewEditFoto(this)">
                                </div>
                            </div>

                            {{-- Kolom Kanan --}}
                            <div class="flex flex-col">
                                <div class="form-group flex-1 flex flex-col">
                                    <label for="edit-deskripsi">Deskripsi Detail <span class="text-red">*</span></label>
                                    <textarea id="edit-deskripsi" name="deskripsi"
                                              class="form-control flex-1"
                                              style="min-height: 220px;"
                                              placeholder="Ceritakan detail kejadian..."></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3 mt-5">
                            <button type="button" class="btn btn-secondary w-full sm:w-auto" onclick="cancelEdit()">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-primary w-full sm:w-auto">
                                 Perbarui Laporan
                            </button>
                        </div>
                    </form>
                </div>

                {{-- ── TABLE CONTAINER ── --}}
                <div class="table-container">
                    <div class="mb-5">
                        <h2 class="table-title">Riwayat Pengaduan</h2>
                        <p class="table-subtitle">Pantau perkembangan laporan Anda secara real-time.</p>
                    </div>

                    <div class="table-responsive">
                        <table class="data-table w-full" style="min-width: 680px;">
                            <colgroup>
                                <col style="width:13%">
                                <col style="width:13%">
                                <col style="width:28%">
                                <col style="width:16%">
                                <col style="width:16%">
                                <col style="width:14%">
                            </colgroup>
                            <thead>
                                <tr>
                                    <th class="text-center">Tanggal</th>
                                    <th class="text-center">Kode</th>
                                    <th class="text-center">Subjek</th>
                                    <th class="text-center">Kategori</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $bulanId = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
                                @endphp
                                @forelse($riwayat as $laporan)
                                <tr>
                                    <td class="col-date text-center">
                                        @php
                                            $tgl = $laporan->created_at;
                                            echo $tgl->format('d') . ' ' . $bulanId[(int)$tgl->format('n')] . ' ' . $tgl->format('Y');
                                        @endphp
                                    </td>
                                    <td class="col-code text-center">{{ $laporan->kode_laporan }}</td>

                                    <td class="col-subjek text-center">
                                        <span class="title">{{ Str::limit($laporan->subjek, 40) }}</span>
                                    </td>

                                    <td class="col-kategori text-center">
                                        <span class="category-badge">{{ $laporan->kategori->nama }}</span>
                                    </td>

                                    <td class="col-status text-center">
                                        @if($laporan->status == 'selesai')
                                            <span class="status success"><i class="fa-solid fa-circle"></i> {{ $laporan->status_label }}</span>
                                        @elseif($laporan->status == 'diproses')
                                            <span class="status info"><i class="fa-solid fa-circle"></i> {{ $laporan->status_label }}</span>
                                        @elseif($laporan->status == 'menunggu')
                                            <span class="status warning"><i class="fa-solid fa-circle"></i> {{ $laporan->status_label }}</span>
                                        @elseif($laporan->status == 'ditolak')
                                            <span class="status danger"><i class="fa-solid fa-circle"></i> {{ $laporan->status_label }}</span>
                                        @else
                                            <span class="status info"><i class="fa-solid fa-circle"></i> {{ $laporan->status_label }}</span>
                                        @endif
                                    </td>

                                    <td class="col-actions text-center">
                                        <div class="inline-flex flex-row flex-nowrap gap-1.5 items-center justify-center">
                                        @if($laporan->status === 'menunggu')
                                            <button type="button" class="action-icon text-primary" title="Edit Laporan"
                                                onclick="openEdit(
                                                    '{{ route('user.pengaduan.update', $laporan) }}',
                                                    '{{ addslashes($laporan->subjek) }}',
                                                    '{{ $laporan->kategori_id }}',
                                                    '{{ addslashes($laporan->deskripsi) }}',
                                                    '{{ $laporan->foto ? asset('storage/' . $laporan->foto) : '' }}'
                                                )">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            <button type="button" class="action-icon text-red" title="Hapus Laporan"
                                                onclick="bukaModalHapus('{{ route('user.pengaduan.destroy', $laporan) }}')">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        @else
                                            <span class="locked-badge" title="Laporan sudah diproses/selesai"><i class="fa-solid fa-lock"></i></span>
                                        @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="empty-state">
                                        <i class="fa-regular fa-folder-open"></i><br>
                                        Belum ada laporan yang dikirim.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 mt-5 pt-5 border-t border-slate-100">
                        <div class="footer-info">
                            @if($riwayat->total() > 0)
                                Menampilkan {{ $riwayat->firstItem() }}–{{ $riwayat->lastItem() }}
                                dari {{ $riwayat->total() }} laporan
                            @else
                                Tidak ada laporan yang ditemukan
                            @endif
                        </div>
                        <div class="flex flex-wrap gap-1.5 justify-center">
                            {{-- Prev --}}
                            @if($riwayat->onFirstPage())
                                <button class="page-btn" disabled><i class="fa-solid fa-chevron-left"></i></button>
                            @else
                                <a href="{{ $riwayat->previousPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-left"></i></a>
                            @endif

                            {{-- Halaman --}}
                            @for($i = 1; $i <= $riwayat->lastPage(); $i++)
                                <a href="{{ $riwayat->url($i) }}" class="page-btn {{ $riwayat->currentPage() == $i ? 'active' : '' }}">{{ $i }}</a>
                            @endfor

                            {{-- Next --}}
                            @if($riwayat->hasMorePages())
                                <a href="{{ $riwayat->nextPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-right"></i></a>
                            @else
                                <button class="page-btn" disabled><i class="fa-solid fa-chevron-right"></i></button>
                            @endif
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </main>

<script>
    // ── Toast auto-hide ──
    setTimeout(() => {
        ['toastPengaduanOk','toastPengaduanErr'].forEach(id => {
            const t = document.getElementById(id);
            if (t) { t.style.opacity = '0'; t.style.transform = 'translateX(40px)'; setTimeout(() => t?.remove(), 400); }
        });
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

    // ── Inline Edit ──
    function openEdit(actionUrl, subjek, kategoriId, deskripsi, fotoUrl) {
        document.getElementById('form-create').style.display = 'none';
        document.getElementById('form-edit').style.display   = 'block';
        document.getElementById('form-section-label').textContent = 'Edit Laporan';

        document.getElementById('form-edit').action        = actionUrl;
        document.getElementById('edit-subjek').value       = subjek;
        document.getElementById('edit-deskripsi').value    = deskripsi;

        const sel = document.getElementById('edit-kategori_id');
        for (let opt of sel.options) { opt.selected = (opt.value == kategoriId); }

        const previewWrap = document.getElementById('edit-foto-preview-wrap');
        const currentImg  = document.getElementById('edit-foto-current');
        if (fotoUrl) { previewWrap.style.display = 'block'; currentImg.src = fotoUrl; }
        else { previewWrap.style.display = 'none'; }

        document.getElementById('editPreviewImg').style.display  = 'none';
        document.getElementById('editUploadIcon').style.display  = '';
        document.getElementById('editUploadLabel').textContent   = 'Klik untuk unggah foto baru';

        document.getElementById('form-top').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function cancelEdit() {
        document.getElementById('form-create').style.display = 'block';
        document.getElementById('form-edit').style.display   = 'none';
        document.getElementById('form-section-label').textContent = 'Buat Laporan Baru';
    }

    // ── File preview (create) ──
    function previewFoto(input) {
        const icon = document.getElementById('uploadIcon');
        const label = document.getElementById('uploadLabel');
        const prev  = document.getElementById('previewImg');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => { prev.src = e.target.result; prev.style.display = 'block'; icon.style.display = 'none'; label.textContent = input.files[0].name; };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // ── File preview (edit) ──
    function previewEditFoto(input) {
        const icon  = document.getElementById('editUploadIcon');
        const label = document.getElementById('editUploadLabel');
        const prev  = document.getElementById('editPreviewImg');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => { prev.src = e.target.result; prev.style.display = 'block'; icon.style.display = 'none'; label.textContent = input.files[0].name; };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // ── Drag & drop (create) ──
    const box = document.getElementById('uploadBox');
    box.addEventListener('dragover', e => { e.preventDefault(); box.classList.add('dragover'); });
    box.addEventListener('dragleave', () => box.classList.remove('dragover'));
    box.addEventListener('drop', e => {
        e.preventDefault(); box.classList.remove('dragover');
        const file = e.dataTransfer.files[0];
        const inp  = document.getElementById('foto');
        const dl   = new DataTransfer(); dl.items.add(file); inp.files = dl.files;
        previewFoto(inp);
    });

    // ── Drag & drop (edit) ──
    const editBox = document.getElementById('editUploadBox');
    editBox.addEventListener('dragover', e => { e.preventDefault(); editBox.classList.add('dragover'); });
    editBox.addEventListener('dragleave', () => editBox.classList.remove('dragover'));
    editBox.addEventListener('drop', e => {
        e.preventDefault(); editBox.classList.remove('dragover');
        const file = e.dataTransfer.files[0];
        const inp  = document.getElementById('edit-foto');
        const dl   = new DataTransfer(); dl.items.add(file); inp.files = dl.files;
        previewEditFoto(inp);
    });
</script>
</body>
</html>
