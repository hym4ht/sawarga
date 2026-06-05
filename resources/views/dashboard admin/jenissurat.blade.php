@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'jenissurat'; @endphp

@section('title', 'Jenis Surat')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/dashboard admin/jenissurat.css') }}">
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
        <h3 id="confirmTitle">Hapus Jenis Surat?</h3>
        <p id="confirmDesc">Anda akan menghapus jenis surat ini. Tindakan ini tidak dapat dibatalkan.</p>
        <div class="confirm-btns">
            <button class="btn-confirm-cancel" onclick="closeConfirm()">Batal</button>
            <button class="btn-confirm-delete" id="confirmDeleteBtn">
                <i class="fa-solid fa-trash-can"></i> Hapus
            </button>
        </div>
    </div>
</div>

    {{-- Page Header --}}
    <div class="js-page-header">
        <div>
            <h1 class="js-title">Jenis Surat</h1>
            <p class="js-subtitle">Manajemen template dan persyaratan dokumen administrasi desa.</p>
        </div>
        <button class="btn-tambah-jenis" onclick="window.location.href='{{ url('/admin/surat/tambah') }}'">
            <i class="fa-solid fa-plus"></i> Tambah Jenis Surat
        </button>
    </div>

    {{-- Summary Cards --}}
    <div class="js-summary-row">
        <div class="js-summary-card card-total">
            <div class="js-summary-content">
                <span class="summary-label">TOTAL JENIS</span>
                <span class="summary-value">{{ $jenisSurats->total() }}</span>
            </div>
            <div class="js-summary-icon-wrap icon-total">
                <i class="fa-solid fa-file-lines"></i>
            </div>
        </div>
        <div class="js-summary-card card-aktif">
            <div class="js-summary-content">
                <span class="summary-label">SURAT AKTIF</span>
                <span class="summary-value">{{ $jenisSurats->where('is_active', true)->count() }}</span>
            </div>
            <div class="js-summary-icon-wrap icon-aktif">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="js-table-card">
        <div class="overflow-x-auto w-full">
<table class="js-table min-w-[900px] w-full">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>NAMA SURAT</th>
                    <th>KODE</th>
                    <th>TEMPLATE</th>
                    <th>DOKUMEN WAJIB</th>
                    <th>STATUS</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jenisSurats as $index => $j)
                    <tr>
                        <td class="td-no">{{ str_pad($jenisSurats->firstItem() + $index, 2, '0', STR_PAD_LEFT) }}</td>
                        <td class="td-nama">
                            <span class="jenis-nama">{{ $j->nama_surat }}</span>
                            <span class="jenis-desc">{{ $j->deskripsi }}</span>
                        </td>
                        <td class="td-kode"><span class="kode-tag">{{ $j->kode_surat }}</span></td>
                        <td class="td-template">
                            @if($j->template_path)
                            <span class="word-template-badge">
                            WORD TEMPLATE
                            </span>
                            @else
                            -
                            @endif
                        </td>
                        <td class="td-dokumen">
                            @if(is_array($j->dokumen_wajib))
                                @foreach($j->dokumen_wajib as $dok)
                                    <span class="dok-tag">{{ $dok }}</span>
                                @endforeach
                            @endif
                        </td>
                        <td class="td-status-toggle">
                            <form action="{{ route('admin.surat.jenis.updateStatus', $j->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <label class="toggle-switch">
                                    <input type="checkbox" onchange="this.form.submit()" {{ $j->is_active ? 'checked' : '' }}>
                                    <span class="toggle-slider"></span>
                                </label>
                            </form>
                        </td>
                        <td class="td-aksi">
                            <div class="td-aksi-inner">
                                <a href="{{ route('admin.surat.jenis.edit', $j->id) }}" class="aksi-btn" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>

                                {{-- Form hapus via modal kustom --}}
                                <form id="form-hapus-jenis-{{ $j->id }}"
                                      action="{{ route('admin.surat.jenis.destroy', $j->id) }}"
                                      method="POST" style="display:none;">
                                    @csrf @method('DELETE')
                                </form>
                                <button type="button" class="aksi-btn aksi-delete" title="Hapus"
                                    onclick="openConfirmJenis(
                                        'Hapus Jenis Surat?',
                                        'Anda akan menghapus jenis surat <strong>{{ addslashes($j->nama_surat) }}</strong>. Semua template dan data terkait akan hilang.',
                                        'form-hapus-jenis-{{ $j->id }}'
                                    )">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
</div>

        {{-- Pagination --}}
        @if($jenisSurats->hasPages())
            {{ $jenisSurats->links('vendor.pagination.sawarga') }}
        @else
            <div class="sawarga-pagination-wrapper">
                <div class="sawarga-pagination-info">Menampilkan {{ $jenisSurats->count() > 0 ? 1 : 0 }}-{{ $jenisSurats->count() }} dari {{ $jenisSurats->total() }} jenis surat</div>
                <div class="sawarga-pagination-links">
                    <span class="page-link disabled"><i class="fa-solid fa-chevron-left"></i></span>
                    <span class="page-link active">1</span>
                    <span class="page-link disabled"><i class="fa-solid fa-chevron-right"></i></span>
                </div>
            </div>
        @endif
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

    // ── MODAL KONFIRMASI HAPUS ──
    var _pendingFormId = null;
    function openConfirmJenis(title, desc, formId) {
        _pendingFormId = formId;
        document.getElementById('confirmTitle').innerText = title;
        document.getElementById('confirmDesc').innerHTML = desc;
        document.getElementById('confirmDeleteModal').classList.add('show');
    }
    function closeConfirm() {
        _pendingFormId = null;
        document.getElementById('confirmDeleteModal').classList.remove('show');
    }
    document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        if (_pendingFormId) document.getElementById(_pendingFormId).submit();
    });
    document.getElementById('confirmDeleteModal').addEventListener('click', function(e) {
        if (e.target === this) closeConfirm();
    });

    // ── Session toast ──
    @if(session('success'))
        showToast('success', 'Berhasil!', '{{ addslashes(session('success')) }}');
    @endif
    @if(session('error'))
        showToast('error', 'Gagal!', '{{ addslashes(session('error')) }}');
    @endif
</script>
@endpush

