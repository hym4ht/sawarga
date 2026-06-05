@extends('dashboard admin/layouts/admin')

@php
    $activeMenu = 'jenissurat';
    $isEdit = isset($jenisSurat);
    $dokumenWajib  = $isEdit && is_array($jenisSurat->dokumen_wajib) ? $jenisSurat->dokumen_wajib : [];
    $defaultDocs   = ['KTP', 'KK', 'Foto', 'Surat RT/RW'];
    $customDocs    = array_diff($dokumenWajib, $defaultDocs);
@endphp

@section('title', $isEdit ? 'Edit Jenis Surat' : 'Tambah Jenis Surat')

@section('css')
<link rel="stylesheet" href="{{ asset('css/dashboard admin/tambahsurat.css') }}?v={{ time() }}">
@endsection

@section('content')

{{-- ── TOAST CONTAINER ── --}}
<div id="toast-container"></div>

{{-- Page Header --}}
<div class="mb-4">
    <a href="{{ route('admin.jenissurat') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-[#0B132B] text-sm font-semibold transition-colors duration-200" style="text-decoration: none;">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="ts-page-header">
    <h1 class="ts-title">{{ $isEdit ? 'Edit Jenis Surat' : 'Tambah Jenis Surat' }}</h1>
</div>

<form action="{{ $isEdit ? route('admin.surat.jenis.update', $jenisSurat->id) : route('admin.surat.jenis.store') }}"
      method="POST" enctype="multipart/form-data">
    @csrf
    @if($isEdit) @method('PUT') @endif

    {{-- Top Row --}}
    <div class="ts-top-row">
        {{-- Informasi Dasar --}}
        <div class="ts-card ts-info-card">
            <h2 class="ts-card-title"> Informasi Dasar</h2>

            <div class="ts-form-grid">
                <div class="ts-form-group">
                    <label>NAMA SURAT</label>
                    <input type="text" name="nama_surat" class="ts-input"
                           placeholder="Contoh: Surat Keterangan Usaha"
                           value="{{ old('nama_surat', $isEdit ? $jenisSurat->nama_surat : '') }}"
                           required>
                </div>
                <div class="ts-form-group">
                    <label>KODE SURAT</label>
                    <input type="text" name="kode_surat" class="ts-input"
                           placeholder="Contoh: SKU"
                           value="{{ old('kode_surat', $isEdit ? $jenisSurat->kode_surat : '') }}"
                           required>
                </div>
            </div>

            <div class="ts-form-group mt-4">
                <label>DESKRIPSI</label>
                <textarea name="deskripsi" class="ts-textarea"
                          placeholder="Deskripsi singkat jenis surat">{{ old('deskripsi', $isEdit ? $jenisSurat->deskripsi : '') }}</textarea>
            </div>
        </div>

        {{-- Pengaturan --}}
        <div class="ts-card ts-setting-card">
            <h2 class="ts-card-title">Pengaturan</h2>

            <div class="ts-form-group">
                <label>URUTAN TAMPILAN</label>
                <input type="number" name="urutan" class="ts-input w-50"
                       value="{{ old('urutan', $isEdit ? $jenisSurat->urutan : 1) }}">
                <span class="ts-help-text">Prioritas tampilan di portal warga.</span>
            </div>

            <div class="ts-status-box">
                <div>
                    <strong class="ts-status-title">Status Active</strong>
                    <span class="ts-status-desc">Warga dapat mengajukan</span>
                </div>
                <label class="ts-toggle">
                    <input type="checkbox" name="is_active"
                           {{ old('is_active', $isEdit ? $jenisSurat->is_active : true) ? 'checked' : '' }}>
                    <span class="ts-slider"></span>
                </label>
            </div>

            <button type="submit" class="ts-btn-dark w-100 mt-4">
                {{ $isEdit ? 'Update Jenis Surat' : 'Simpan Jenis Surat' }}
            </button>
        </div>
    </div>

    {{-- Template Surat --}}
    <div class="ts-card mt-4">
        <div class="ts-card-header">
            <h2 class="ts-card-title">Template Surat</h2>
        </div>

        <div class="ts-upload-area" style="position: relative;">
            <input type="file" name="template_surat" accept=".docx"
                   {{ $isEdit ? '' : 'required' }}
                   style="position: absolute; top:0; left:0; width:100%; height:100%; opacity:0; cursor:pointer;"
                   onchange="document.getElementById('filename_display').innerText = this.files[0].name">
            <div class="ts-upload-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
            <h3>Klik atau tarik file template ke sini{{ $isEdit ? ' (opsional jika tidak diubah)' : '' }}</h3>
            <p>Hanya mendukung format .docx (Maks. 5MB)</p>
            <div class="ts-uploaded-file" style="margin-top: 15px;">
                <i class="fa-regular fa-circle-check text-green"></i>
                <span id="filename_display">
                    {{ $isEdit && $jenisSurat->template_path ? basename($jenisSurat->template_path) : 'Belum ada file terpilih' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Parameter Custom --}}
    <div class="ts-card mt-4">
        <div class="ts-card-header">
            <h2 class="ts-card-title">Parameter Custom</h2>
            <button type="button" class="ts-btn-outline" onclick="addParameter()">
            Tambah Parameter
            </button>
        </div>
        <div class="overflow-x-auto w-full">
<table class="ts-table min-w-[900px] w-full" id="customParamTable">
            <thead>
                <tr>
                    <th>KEY TEMPLATE</th>
                    <th>LABEL INPUT</th>
                    <th>TIPE DATA</th>
                    <th>WAJIB</th>
                    <th style="text-align: center; width: 80px;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @if($isEdit && is_array($jenisSurat->parameter_custom))
                    @foreach($jenisSurat->parameter_custom as $idx => $param)
                    <tr>
                        <td><input type="text" name="custom_keys[{{ $idx }}]" class="ts-input" value="{{ $param['key'] ?? '' }}"></td>
                        <td><input type="text" name="custom_labels[{{ $idx }}]" class="ts-input" value="{{ $param['label'] ?? '' }}"></td>
                        <td>
                            <select name="custom_types[{{ $idx }}]" class="ts-input">
                                <option value="text"     {{ ($param['tipe'] ?? '') == 'text'     ? 'selected' : '' }}>Short Text</option>
                                <option value="textarea" {{ ($param['tipe'] ?? '') == 'textarea' ? 'selected' : '' }}>Text Area</option>
                                <option value="number"   {{ ($param['tipe'] ?? '') == 'number'   ? 'selected' : '' }}>Number</option>
                                <option value="date"     {{ ($param['tipe'] ?? '') == 'date'     ? 'selected' : '' }}>Date</option>
                            </select>
                        </td>
                        <td><input type="checkbox" name="custom_required[{{ $idx }}]" value="1" {{ ($param['wajib'] ?? false) ? 'checked' : '' }}></td>
                        <td style="text-align: center;">
                            <button type="button" class="ts-btn-icon text-red" onclick="this.closest('tr').remove()" style="display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 8px; transition: all 0.2s;">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                @endif
                
            </tbody>
        </table>
</div>
    </div>

    {{-- Dokumen yang Diperlukan --}}
    <div class="ts-card mt-4 mb-5">
        <h2 class="ts-card-title">Dokumen yang Diperlukan</h2>

        <div class="ts-doc-grid" id="docRequirementsGrid">
            {{-- Dokumen default --}}
            @foreach([
                'KTP'       => 'E-KTP Domisili',
                'KK'        => 'Kartu Keluarga',
                'Foto'      => 'Pas Foto 3x4',
                'Surat RT/RW' => 'Pengantar Resmi',
            ] as $val => $desc)
            <label class="ts-doc-item">
                <input type="checkbox" name="dokumen_wajib[]" value="{{ $val }}"
                       {{ in_array($val, $dokumenWajib) ? 'checked' : '' }}
                       style="margin-right:10px;">
                <div class="ts-doc-info">
                    <strong>{{ $val }}</strong>
                    <span>{{ $desc }}</span>
                </div>
            </label>
            @endforeach

            {{-- Dokumen custom (mode edit) --}}
            @foreach($customDocs as $cDoc)
            <label class="ts-doc-item">
                <input type="checkbox" name="dokumen_wajib[]" value="{{ $cDoc }}" checked style="margin-right:10px;">
                <div class="ts-doc-info">
                    <strong>{{ $cDoc }}</strong>
                    <span>Dokumen Tambahan</span>
                </div>
            </label>
            @endforeach
        </div>

        {{-- Tambah dokumen custom baru --}}
        <div style="margin-top: 32px; padding: 24px; background-color: #f8fafc; border-radius: 12px; border: 1.5px dashed #cbd5e1; box-sizing: border-box; width: 100%;">
            <p style="font-size: 14px; font-weight: 700; margin: 0 0 16px 0; color: #1e293b; letter-spacing: -0.2px; text-transform: uppercase; font-family: inherit;">Tambah Dokumen Lainnya</p>
            <div style="display: flex; gap: 16px; align-items: center; flex-wrap: wrap; width: 100%;">
                <input type="text" id="newDocName" class="ts-input" placeholder="Nama Dokumen (contoh: Akta Kelahiran)" style="flex: 1.2; min-width: 240px; padding: 12px 16px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; font-weight: 500;">
                <input type="text" id="newDocDesc" class="ts-input" placeholder="Deskripsi Singkat" style="flex: 1.8; min-width: 320px; padding: 12px 16px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; font-weight: 500;">
                <button type="button" class="ts-btn-outline" onclick="addDocumentRequirement()" style="min-width: 120px; justify-content: center; padding: 12px 20px; box-sizing: border-box; display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; height: 46px;">
                    <i class="fa-solid fa-plus"></i> Tambah
                </button>
            </div>
        </div>
    </div>

    <div class="ts-footer-actions">
        <a href="{{ route('admin.jenissurat') }}" class="ts-btn-text">Batal</a>
        <button type="submit" class="ts-btn-dark">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Jenis Surat' }}
        </button>
    </div>
</form>

<script>
    function addParameter() {
        const tbody = document.querySelector('#customParamTable tbody');
        const index = new Date().getTime(); // unique timestamp sebagai index
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="text" name="custom_keys[${index}]" class="ts-input" placeholder="contoh: keperluan_detail"></td>
            <td><input type="text" name="custom_labels[${index}]" class="ts-input" placeholder="Label Form"></td>
            <td>
                <select name="custom_types[${index}]" class="ts-input">
                    <option value="text">Short Text</option>
                    <option value="textarea">Text Area</option>
                    <option value="number">Number</option>
                    <option value="date">Date</option>
                </select>
            </td>
            <td><input type="checkbox" name="custom_required[${index}]" value="1"></td>
            <td style="text-align: center;">
                <button type="button" class="ts-btn-icon text-red" onclick="this.closest('tr').remove()" style="display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 8px; transition: all 0.2s;">
                    <i class="fa-regular fa-trash-can"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
    }

    function addDocumentRequirement() {
        const name = document.getElementById('newDocName').value.trim();
        const desc = document.getElementById('newDocDesc').value.trim();
        if (!name) return alert('Nama dokumen harus diisi');

        const grid = document.getElementById('docRequirementsGrid');
        const label = document.createElement('label');
        label.className = 'ts-doc-item';
        label.innerHTML = `
            <input type="checkbox" name="dokumen_wajib[]" value="${name}" checked style="margin-right:10px;">
            <div class="ts-doc-info">
                <strong>${name}</strong>
                <span>${desc || 'Dokumen Tambahan'}</span>
            </div>
        `;
        grid.appendChild(label);

        document.getElementById('newDocName').value = '';
        document.getElementById('newDocDesc').value = '';
    }
</script>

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
@if(session('success'))
    showToast('success', 'Berhasil!', '{{ addslashes(session('success')) }}');
@endif
@if(session('error'))
    showToast('error', 'Gagal!', '{{ addslashes(session('error')) }}');
@endif
</script>
@endsection
