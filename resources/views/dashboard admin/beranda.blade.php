@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'beranda'; @endphp

@section('title', 'Beranda')

@section('css')
<link rel="stylesheet" href="{{ asset('css/dashboard admin/beranda.css') }}">
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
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
        <h3 id="confirmTitle">Hapus Item?</h3>
        <p id="confirmDesc">Anda akan menghapus item ini. Tindakan ini tidak dapat dibatalkan.</p>
        <div class="confirm-btns">
            <button class="btn-confirm-cancel" onclick="closeConfirm()">Batal</button>
            <button class="btn-confirm-delete" id="confirmDeleteBtn">
                <i class="fa-solid fa-trash-can"></i> <span id="confirmBtnLabel">Hapus</span>
            </button>
        </div>
    </div>
</div>

<div class="konten-page-header">
    <h1 class="konten-page-title">Manajemen Perangkat Desa & Kontak</h1>
    <p class="konten-page-subtitle">Atur struktur organisasi dan informasi publik desa Anda dalam satu tempat.</p>
</div>

{{-- Perangkat Desa --}}
<div class="admin-card">
    <div class="card-header-bar">
        <div class="bar-accent"></div>
        <h2>Manajemen Perangkat Desa & Hierarki</h2>
    </div>

    <div class="perangkat-list" id="perangkat-list">
        @foreach($perangkats as $p)
        <div class="perangkat-item" data-id="{{ $p->id }}">
            <div class="drag-handle"><i class="fa-solid fa-grip-vertical"></i></div>
            <div class="perangkat-photo">
                @if($p->foto)
                    <img src="{{ Storage::url($p->foto) }}" alt="{{ $p->nama }}">
                @else
                    <i class="fa-solid fa-user"></i>
                @endif
            </div>
            <div class="perangkat-info">
                <span class="info-label">NAMA LENGKAP</span>
                <strong>{{ $p->nama }}</strong>
            </div>
            <div class="perangkat-role">
                <span class="info-label">JABATAN</span>
                <span class="role-text">{{ $p->jabatan }}</span>
            </div>
            <div class="perangkat-actions">
                {{-- Form hapus — disubmit via JS modal, bukan confirm() bawaan browser --}}
                <form id="form-hapus-perangkat-{{ $p->id }}"
                      action="{{ route('admin.konten.perangkat.destroy', $p->id) }}"
                      method="POST" style="display:none;">
                    @csrf @method('DELETE')
                </form>
                <button type="button" class="btn-delete"
                    onclick="openConfirm(
                        'Hapus Perangkat Desa?',
                        'Anda akan menghapus perangkat <strong>{{ addslashes($p->nama) }}</strong>. Data ini tidak dapat dikembalikan.',
                        'Hapus Perangkat',
                        'form-hapus-perangkat-{{ $p->id }}'
                    )">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Form Tambah Perangkat --}}
    <form action="{{ route('admin.konten.perangkat.store') }}" method="POST" enctype="multipart/form-data" class="form-tambah-perangkat" id="form-tambah-perangkat" style="display:none;">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label>Foto (Opsi)</label>
                <input type="file" name="foto" accept="image/*" class="input-file">
            </div>
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="input-text" placeholder="Masukkan nama..." required>
            </div>
            <div class="form-group">
                <label>Jabatan</label>
                <input type="text" name="jabatan" class="input-text" placeholder="Masukkan jabatan..." required>
            </div>
            <div class="form-actions-inline">
                <button type="button" class="btn-cancel" onclick="document.getElementById('form-tambah-perangkat').style.display='none'">Batal</button>
                <button type="submit" class="btn-save">Simpan</button>
            </div>
        </div>
    </form>

    <button type="button" class="btn-add-block" onclick="document.getElementById('form-tambah-perangkat').style.display='flex'">
        <i class="fa-solid fa-user-plus"></i> Tambah Perangkat Desa
    </button>
</div>

{{-- Visi Misi --}}
<div class="admin-card">
    <div class="card-header-bar">
        <div class="bar-accent"></div>
        <h2>Visi & Misi Desa</h2>
    </div>

    <form action="{{ route('admin.konten.visi.update') }}" method="POST" class="visi-form">
        @csrf @method('PUT')
        <h3>Kelola Visi Kami</h3>
        <div class="rich-editor">
            <div class="editor-toolbar">
                <button type="button" class="tool-btn" data-cmd="bold" onmousedown="event.preventDefault();" onclick="execCmd('bold')"><b>B</b></button>
                <button type="button" class="tool-btn" data-cmd="italic" onmousedown="event.preventDefault();" onclick="execCmd('italic')"><i>I</i></button>
                <button type="button" class="tool-btn" data-cmd="underline" onmousedown="event.preventDefault();" onclick="execCmd('underline')"><u>U</u></button>
            </div>
            <div class="editor-content" id="visiEditor" contenteditable="true" oninput="document.getElementById('visiInput').value = this.innerHTML">
                {!! $profil->visi ?? 'Mewujudkan Desa Sawarga yang Mandiri, Sejahtera...' !!}
            </div>
            <input type="hidden" name="visi" id="visiInput" value="{{ $profil->visi }}">
        </div>
        <button type="submit" class="btn-save mt-3">Simpan Visi</button>
    </form>

    <hr class="divider">

    <div class="misi-section">
        <div class="misi-header">
            <h3>Kelola Misi Kami</h3>
            <button class="btn-outline" onclick="openMisiModal()">+ Tambah Misi Baru</button>
        </div>

        <div class="misi-grid">
            @foreach($misis as $i => $m)
            <div class="misi-card">
                <div class="misi-number">{{ sprintf('%02d', $i + 1) }}</div>
                <div class="misi-text">
                    <h4>{{ $m->judul }}</h4>
                    <p>{{ $m->deskripsi }}</p>
                </div>
                <div class="misi-actions">
                    <button class="icon-btn"
                        onclick="editMisi({{ $m->id }}, '{{ addslashes($m->judul) }}', '{{ addslashes($m->deskripsi) }}')">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </button>
                    {{-- Form hapus misi --}}
                    <form id="form-hapus-misi-{{ $m->id }}"
                          action="{{ route('admin.konten.misi.destroy', $m->id) }}"
                          method="POST" style="display:none;">
                        @csrf @method('DELETE')
                    </form>
                    <button type="button" class="icon-btn text-danger"
                        onclick="openConfirm(
                            'Hapus Misi?',
                            'Anda akan menghapus misi <strong>{{ addslashes($m->judul) }}</strong>. Data ini tidak dapat dikembalikan.',
                            'Hapus Misi',
                            'form-hapus-misi-{{ $m->id }}'
                        )">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Modal Misi --}}
<div class="modal-overlay" id="misiModal">
    <div class="modal-box">
        <h3 id="modalTitle">Tambah Misi Baru</h3>
        <form action="" method="POST" id="misiForm">
            @csrf
            <input type="hidden" name="_method" value="POST" id="misiMethod">
            <div class="form-group">
                <label>Judul Misi</label>
                <input type="text" name="judul" id="misiJudul" class="input-text" required>
            </div>
            <div class="form-group">
                <label>Deskripsi Misi</label>
                <textarea name="deskripsi" id="misiDeskripsi" class="input-textarea" rows="3" required></textarea>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeMisiModal()">Batal</button>
                <button type="submit" class="btn-save">Simpan Misi</button>
            </div>
        </form>
    </div>
</div>

<script>
    // ── Sortable drag & drop ──
    var el = document.getElementById('perangkat-list');
    var sortable = Sortable.create(el, {
        handle: '.drag-handle',
        animation: 150,
        onEnd: function () {
            let order = [];
            document.querySelectorAll('.perangkat-item').forEach(function(item) {
                order.push(item.getAttribute('data-id'));
            });
            fetch("{{ route('admin.konten.perangkat.reorder') }}", {
                method: "POST",
                headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" },
                body: JSON.stringify({ urutan: order })
            });
        }
    });

    // ── Rich Text Toolbar ──
    function updateToolbarState() {
        document.querySelectorAll('.tool-btn[data-cmd]').forEach(function (btn) {
            let isActive = false;
            try { isActive = document.queryCommandState(btn.dataset.cmd); } catch (e) {}
            btn.classList.toggle('active', isActive);
        });
    }
    function execCmd(cmd) {
        document.getElementById('visiEditor').focus();
        document.execCommand(cmd, false, null);
        document.getElementById('visiInput').value = document.getElementById('visiEditor').innerHTML;
        updateToolbarState();
    }
    document.getElementById('visiEditor').addEventListener('keyup', updateToolbarState);
    document.getElementById('visiEditor').addEventListener('mouseup', updateToolbarState);

    // ── Modal Misi ──
    function openMisiModal() {
        document.getElementById('misiModal').style.display = 'flex';
        document.getElementById('misiForm').action = "{{ route('admin.konten.misi.store') }}";
        document.getElementById('misiMethod').value = "POST";
        document.getElementById('modalTitle').innerText = "Tambah Misi Baru";
        document.getElementById('misiJudul').value = "";
        document.getElementById('misiDeskripsi').value = "";
    }
    function editMisi(id, judul, deskripsi) {
        document.getElementById('misiModal').style.display = 'flex';
        document.getElementById('misiForm').action = "/admin/konten/beranda/misi/" + id;
        document.getElementById('misiMethod').value = "PUT";
        document.getElementById('modalTitle').innerText = "Edit Misi";
        document.getElementById('misiJudul').value = judul;
        document.getElementById('misiDeskripsi').value = deskripsi;
    }
    function closeMisiModal() {
        document.getElementById('misiModal').style.display = 'none';
    }

    // ── TOAST NOTIFIKASI ──
    function showToast(type, title, msg, duration) {
        duration = duration || 4000;
        var icon = type === 'success'
            ? '<i class="fa-solid fa-circle-check"></i>'
            : '<i class="fa-solid fa-circle-xmark"></i>';
        var el = document.createElement('div');
        el.className = 'toast toast-' + type;
        el.innerHTML =
            '<div class="toast-icon">' + icon + '</div>' +
            '<div class="toast-body">' +
                '<div class="toast-title">' + title + '</div>' +
                '<div class="toast-msg">' + msg + '</div>' +
            '</div>' +
            '<button class="toast-close" onclick="dismissToast(this.parentElement)">×</button>';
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
    function openConfirm(title, desc, btnLabel, formId) {
        _pendingFormId = formId;
        document.getElementById('confirmTitle').innerText = title;
        document.getElementById('confirmDesc').innerHTML = desc;
        document.getElementById('confirmBtnLabel').innerText = btnLabel;
        document.getElementById('confirmDeleteModal').classList.add('show');
    }
    function closeConfirm() {
        _pendingFormId = null;
        document.getElementById('confirmDeleteModal').classList.remove('show');
    }
    document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        if (_pendingFormId) {
            document.getElementById(_pendingFormId).submit();
        }
    });
    // Tutup modal saat klik backdrop
    document.getElementById('confirmDeleteModal').addEventListener('click', function(e) {
        if (e.target === this) closeConfirm();
    });

    // ── Tampilkan toast dari session Laravel ──
    @if(session('success'))
        showToast('success', 'Berhasil!', '{{ addslashes(session('success')) }}');
    @endif
    @if(session('error'))
        showToast('error', 'Gagal!', '{{ addslashes(session('error')) }}');
    @endif
</script>
@endsection

