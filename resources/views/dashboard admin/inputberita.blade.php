@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'databerita'; @endphp

@section('title', isset($berita) ? 'Edit Berita' : 'Input Berita Baru')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/dashboard admin/inputberita.css') }}?v={{ time() }}">
    
@endsection

@section('content')

    {{-- Back Link --}}
    <a href="{{ route('admin.berita') }}" class="ib-back-link">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>

    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="alert-success">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    {{-- Main Form Container --}}
    <form action="{{ isset($berita) ? route('admin.berita.update', $berita->id) : route('admin.berita.store') }}"
        method="POST" enctype="multipart/form-data" class="ib-form-container" id="beritaForm">
        @csrf
        @if(isset($berita)) @method('PUT') @endif

        {{-- Header Form Card --}}
        <div class="ib-card form-header-card">
            <div class="form-group">
                <label class="form-label">JUDUL BERITA</label>
                <input type="text" name="judul" class="input-judul"
                    placeholder="Ketikkan judul berita utama yang menarik di sini..."
                    value="{{ old('judul', $berita->judul ?? '') }}" required>
            </div>

            <div class="form-row-3">
                <div class="form-group">
                    <label class="form-label">KATEGORI BERITA</label>
                    <div class="select-wrapper">
                        <select name="kategori_id">
                            <option value="">Pilih Kategori</option>
                            @foreach($kategoris ?? [] as $k)
                                <option value="{{ $k->id }}" {{ old('kategori_id', $berita->kategori_id ?? '') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">ESTIMASI BACA</label>
                    <div class="input-with-suffix">
                        <input type="number" name="estimasi_baca" min="1" max="999"
                            value="{{ old('estimasi_baca', $berita->estimasi_baca ?? 5) }}" required>
                        <span class="suffix">MIN</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">FOTO UTAMA BERITA</label>
                    <label class="upload-box" for="foto-upload">
                        @if(isset($berita) && $berita->foto)
                            <img src="{{ Storage::url($berita->foto) }}" alt="Foto saat ini" class="preview-img"
                                id="imgPreview">
                        @else
                            <img id="imgPreview" class="preview-img" style="display:none;">
                        @endif
                        <div class="upload-placeholder" id="uploadPlaceholder"
                            style="{{ isset($berita) && $berita->foto ? 'display:none' : '' }}">
                            <i class="fa-solid fa-cloud-arrow-up text-green"></i>
                            <div class="upload-text">
                                <span class="upload-title text-green">Unggah Foto Utama</span>
                                <span class="upload-desc">JPG, PNG (MAX 2MB)</span>
                            </div>
                        </div>
                        <input type="file" id="foto-upload" name="foto" accept="image/*" style="display:none"
                            onchange="previewImage(event)">
                    </label>
                </div>
            </div>
        </div>

        {{-- Rich Text Editor Card --}}
        <div class="ib-card editor-card">
            <div class="editor-toolbar">
                <div class="toolbar-group">
                    <button type="button" class="tool-btn" data-cmd="bold" onmousedown="event.preventDefault();" onclick="execCmd('bold')"
                        title="Bold"><strong>B</strong></button>
                    <button type="button" class="tool-btn" data-cmd="italic" onmousedown="event.preventDefault();" onclick="execCmd('italic')"
                        title="Italic"><em>I</em></button>
                    <button type="button" class="tool-btn" data-cmd="underline" onmousedown="event.preventDefault();" onclick="execCmd('underline')"
                        title="Underline"><u>U</u></button>
                    <button type="button" class="tool-btn" data-cmd="formatBlock" onmousedown="event.preventDefault();"
                        onclick="execCmd('formatBlock','blockquote')" title="Quote"><i
                            class="fa-solid fa-quote-right"></i></button>
                    <button type="button" class="tool-btn" data-cmd="justifyLeft" onmousedown="event.preventDefault();" onclick="execCmd('justifyLeft')"
                        title="Rata Kiri"><i class="fa-solid fa-align-left"></i></button>
                    <button type="button" class="tool-btn" data-cmd="justifyFull" onmousedown="event.preventDefault();" onclick="execCmd('justifyFull')"
                        title="Rata Penuh"><i class="fa-solid fa-align-justify"></i></button>
                    <button type="button" class="tool-btn" data-cmd="justifyRight" onmousedown="event.preventDefault();" onclick="execCmd('justifyRight')"
                        title="Rata Kanan"><i class="fa-solid fa-align-right"></i></button>
                    <button type="button" class="tool-btn" data-cmd="insertUnorderedList" onmousedown="event.preventDefault();"
                        onclick="execCmd('insertUnorderedList')" title="Bullet List"><i
                            class="fa-solid fa-list-ul"></i></button>
                    <button type="button" class="tool-btn" data-cmd="createLink" onmousedown="event.preventDefault();" onclick="insertLink()" title="Link"><i
                            class="fa-solid fa-link"></i></button>
                    <button type="button" class="tool-btn" onmousedown="event.preventDefault();" onclick="document.getElementById('inlineImg').click()"
                        title="Insert Image"><i class="fa-regular fa-image"></i></button>
                    <input type="file" id="inlineImg" accept="image/*" style="display:none"
                        onchange="insertInlineImage(event)">
                </div>
                <div class="draft-status" id="autoSaveStatus">
                    <span id="autoSaveText">
                        @if(isset($berita))
                            {{ $berita->status === 'publik' ? 'Dipublikasikan' : 'Tersimpan (Draft)' }}
                        @else
                            Belum disimpan
                        @endif
                    </span>
                    <i class="fa-regular fa-clock text-green"></i>
                </div>
            </div>

            {{-- Hidden textarea (actual konten) --}}
            <textarea name="konten" id="kontenHidden"
                style="display:none">{{ old('konten', $berita->konten ?? '') }}</textarea>

            {{-- Editable area --}}
            <div class="editor-content" id="editorContent" contenteditable="true" oninput="syncEditor()">
                {!! old('konten', $berita->konten ?? '<p>Mulai tuliskan konten berita desa Anda di sini secara detail dan mendalam...</p>') !!}
            </div>
        </div>

        {{-- Footer Actions --}}
        <div class="ib-form-actions">
            {{-- Tombol Draft --}}
            <button type="button" class="btn-cancel" id="btnDraft" onclick="submitForm('draft')">
                 Simpan Draft
            </button>
            {{-- Tombol Publikasikan --}}
            <button type="button" class="btn-submit" id="btnPublish" onclick="submitForm('publik')">
                Publikasikan 
            </button>
        </div>

        {{-- Hidden status field --}}
        <input type="hidden" name="status" id="statusField" value="{{ old('status', $berita->status ?? 'draft') }}">

    </form>

    {{-- MODAL INSERT LINK --}}
    <div class="modal-pengaduan-overlay" id="modalInsertLink" onclick="tutupModalLink()">
        <div class="modal-pengaduan-box" onclick="event.stopPropagation()">
            <div class="modal-pengaduan-icon" style="background:#EFF6FF; color:#1E3A8A;">
                <i class="fa-solid fa-link"></i>
            </div>
            <h3>Sisipkan Tautan</h3>
            <p style="margin-bottom:20px;">
                Masukkan URL / Link yang ingin disisipkan ke dalam teks.
            </p>
            <input type="url" id="linkInput" placeholder="https://contoh.com" style="width:100%; padding:12px 16px; border:2px solid #e2e8f0; border-radius:10px; margin-bottom:28px; outline:none; font-family:inherit; transition:border 0.2s;" onfocus="this.style.borderColor='#1E3A8A'" onblur="this.style.borderColor='#e2e8f0'">
            <div class="modal-pengaduan-actions">
                <button type="button" class="btn-modal-batal" onclick="tutupModalLink()">Batal</button>
                <button type="button" class="btn-modal-hapus-konfirm" style="background:#1E3A8A;" onclick="confirmInsertLink()">
                    <i class="fa-solid fa-check"></i> Sisipkan
                </button>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        // ── Sync editor ke textarea ──────────────────────────
        function syncEditor() {
            document.getElementById('kontenHidden').value =
                document.getElementById('editorContent').innerHTML;
        }

        // ── Init: load konten ke editor + pasang listener state ─
        document.addEventListener('DOMContentLoaded', function () {
            const hidden = document.getElementById('kontenHidden').value;
            if (hidden) {
                document.getElementById('editorContent').innerHTML = hidden;
            }

            const editor = document.getElementById('editorContent');

            // Clear placeholder on focus/typing if it is the placeholder text
            editor.addEventListener('focus', function() {
                const html = editor.innerHTML.trim();
                const placeholderText = 'Mulai tuliskan konten berita desa Anda di sini secara detail dan mendalam...';
                if (html.includes(placeholderText)) {
                    editor.innerHTML = '<p><br></p>';
                }
            });
            
            editor.addEventListener('keydown', function(e) {
                const html = editor.innerHTML.trim();
                const placeholderText = 'Mulai tuliskan konten berita desa Anda di sini secara detail dan mendalam...';
                if (html.includes(placeholderText)) {
                    editor.innerHTML = '';
                }
            });

            // Update state toolbar setiap kali seleksi berubah
            document.addEventListener('selectionchange', function () {
                if (document.activeElement === editor) updateToolbarState();
            });

            // Juga saat key navigasi (arrow, home, end, dll)
            editor.addEventListener('keyup', function (e) {
                const navKeys = ['ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown',
                    'Home', 'End', 'PageUp', 'PageDown'];
                if (navKeys.includes(e.key) || e.ctrlKey || e.metaKey) {
                    updateToolbarState();
                }
            });

            // Saat klik di dalam editor (pindah kursor dengan mouse)
            editor.addEventListener('mouseup', updateToolbarState);
        });

        // ── Submit dengan status tertentu ────────────────────
        function submitForm(status) {
            syncEditor();
            document.getElementById('statusField').value = status;
            document.getElementById('beritaForm').submit();
        }

        // ── Toolbar active state ─────────────────────────────
        // Perintah yang bisa dicek via queryCommandState (toggle on/off)
        const STATE_CMDS = ['bold', 'italic', 'underline', 'insertUnorderedList',
            'justifyLeft', 'justifyFull', 'justifyRight', 'justifyCenter'];

        function updateToolbarState() {
            document.querySelectorAll('.tool-btn[data-cmd]').forEach(function (btn) {
                const cmd = btn.dataset.cmd;

                // Cek apakah perintah sedang aktif pada seleksi saat ini
                let isActive = false;
                if (STATE_CMDS.includes(cmd)) {
                    try { isActive = document.queryCommandState(cmd); } catch (e) { }
                }

                // Khusus formatBlock: cek apakah node terdekat adalah <blockquote>
                if (cmd === 'formatBlock') {
                    const sel = window.getSelection();
                    if (sel && sel.rangeCount > 0) {
                        let node = sel.getRangeAt(0).commonAncestorContainer;
                        if (node.nodeType === 3) node = node.parentNode; // text → element
                        isActive = !!node.closest('blockquote');
                    }
                }

                // Cek apakah kursor berada di dalam link
                if (cmd === 'createLink') {
                    const sel = window.getSelection();
                    if (sel && sel.rangeCount > 0) {
                        let node = sel.getRangeAt(0).commonAncestorContainer;
                        if (node.nodeType === 3) node = node.parentNode;
                        isActive = !!node.closest('a');
                    }
                }

                btn.classList.toggle('active', isActive);
            });
        }

        // ── Toolbar command ──────────────────────────────────
        function execCmd(cmd, val = null) {
            // Fokus tidak dipanggil di sini untuk menghindari hilangnya posisi kursor/seleksi
            // Event mousedown pada tombol sudah ditambahkan e.preventDefault()
            
            // Khusus untuk blockquote, buat agar bisa ditoggle on/off
            if (cmd === 'formatBlock' && val === 'blockquote') {
                const sel = window.getSelection();
                if (sel && sel.rangeCount > 0) {
                    let node = sel.getRangeAt(0).commonAncestorContainer;
                    if (node.nodeType === 3) node = node.parentNode;
                    
                    let isQuote = !!node.closest('blockquote');
                    if (isQuote) {
                        // Jika sudah blockquote, kembalikan ke paragraf biasa
                        document.execCommand('formatBlock', false, 'p');
                    } else {
                        // Jika belum, jadikan blockquote
                        document.execCommand('formatBlock', false, 'blockquote');
                    }
                }
            } else {
                document.execCommand(cmd, false, val);
            }
            
            syncEditor();
            updateToolbarState();
        }

        let savedRange;
        function insertLink() {
            const sel = window.getSelection();
            if(sel.rangeCount > 0) {
                savedRange = sel.getRangeAt(0);
            }
            document.getElementById('modalInsertLink').classList.add('show');
            setTimeout(() => document.getElementById('linkInput').focus(), 100);
        }

        function tutupModalLink() {
            document.getElementById('modalInsertLink').classList.remove('show');
        }

        function confirmInsertLink() {
            const url = document.getElementById('linkInput').value;
            tutupModalLink();
            if (url && savedRange) {
                const sel = window.getSelection();
                sel.removeAllRanges();
                sel.addRange(savedRange);
                execCmd('createLink', url);
                document.getElementById('linkInput').value = '';
            }
        }

        function insertInlineImage(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                execCmd('insertImage', e.target.result);
            };
            reader.readAsDataURL(file);
        }

        // ── Preview foto utama ───────────────────────────────
        function previewImage(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                const img = document.getElementById('imgPreview');
                img.src = e.target.result;
                img.style.display = 'block';
                document.getElementById('uploadPlaceholder').style.display = 'none';
            };
            reader.readAsDataURL(file);
        }

        // ── Auto-save info (visual only) ─────────────────────
        setInterval(function () {
            const now = new Date();
            const time = now.getHours().toString().padStart(2, '0') + ':' +
                now.getMinutes().toString().padStart(2, '0');
            document.getElementById('autoSaveText').textContent = 'Auto-save ' + time;
        }, 60000);
    </script>
@endpush