@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'datachatbot'; @endphp

@section('title', 'Pusat Data Tanya-Jawab')

@section('css')
<link rel="stylesheet" href="{{ asset('css/dashboard admin/datachatbot.css') }}">
@endsection

@section('content')

{{-- Page Header --}}
<div class="dc-page-header">
    <div class="header-text">
        <h1 class="dc-title">Pusat Data Tanya-Jawab</h1>
        <p class="dc-subtitle">Kelola basis pengetahuan cerdas untuk asisten digital SAWARGA.</p>
    </div>
    <div class="header-action">
        <a href="{{ route('admin.chatbot.input') }}">
            <button class="btn-add"><i class="fa-solid fa-plus"></i> Tambah Tanya-Jawab</button>
        </a>
    </div>
</div>

{{-- Table Card --}}
<div class="dc-table-card">
    <div class="dc-table-wrapper">
    <div class="overflow-x-auto w-full">
<table class="dc-table min-w-[900px] w-full">
        <thead>
            <tr>
                <th style="width: 5%; text-align: center;">NO</th>
                <th style="width: 30%; text-align: center;">PERTANYAAN UTAMA</th>
                <th style="width: 25%; text-align: center;">KATA KUNCI</th>
                <th style="width: 30%; text-align: center;">JAWABAN</th>
                <th style="width: 10%; text-align: center;">AKSI</th>
            </tr>
        </thead>
        <tbody>
            @forelse($chatbots as $index => $row)
            <tr>
                <td class="td-no" style="text-align: center;">{{ $chatbots->firstItem() + $index }}</td>
                <td class="td-pertanyaan" style="text-align: center;"><span style="font-weight:600; color:#1e293b;">{{ $row->pertanyaan_utama }}</span></td>
                <td class="td-keywords" style="text-align: center; vertical-align: middle;">
                    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 6px;">
                        @php
                            $keywords = array_filter(array_map('trim', explode(',', $row->kata_kunci)));
                        @endphp
                        @foreach($keywords as $keyword)
                            <span class="keyword-badge">{{ $keyword }}</span>
                        @endforeach
                    </div>
                </td>
                <td class="td-jawaban" style="text-align: center; color:#64748b; font-size:13px;">{{ Str::limit($row->jawaban, 50) }}</td>
                <td class="td-aksi" style="text-align: center;">
                    <div style="display:flex; justify-content:center; gap:8px;">
                        <a href="{{ route('admin.chatbot.edit', $row->id) }}" class="aksi-btn" title="Edit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <button type="button" class="aksi-btn aksi-delete" title="Hapus" onclick="bukaModalHapus('{{ route('admin.chatbot.destroy', $row->id) }}', '{{ addslashes($row->pertanyaan_utama) }}')">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center; padding: 48px 20px; color:#94a3b8;">
                    <i class="fa-regular fa-comments" style="font-size:3rem; display:block; margin-bottom:16px;"></i>
                    <p style="font-size:1.1rem; font-weight:600; color:#64748b; margin-bottom:8px;">Belum ada data pertanyaan.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
    </div>

    {{-- Pagination --}}
    @if($chatbots->hasPages())
        {{ $chatbots->links('vendor.pagination.sawarga') }}
    @else
        <div class="sawarga-pagination-wrapper">
            <div class="sawarga-pagination-info">Menampilkan {{ $chatbots->count() > 0 ? 1 : 0 }}-{{ $chatbots->count() }} dari {{ $chatbots->total() }} data</div>
            <div class="sawarga-pagination-links">
                <span class="page-link disabled"><i class="fa-solid fa-chevron-left"></i></span>
                <span class="page-link active">1</span>
                <span class="page-link disabled"><i class="fa-solid fa-chevron-right"></i></span>
            </div>
        </div>
    @endif
</div>

{{-- Toast Notification --}}
@if(session('success'))
<div class="toast-pengaduan" id="toastSuccess">
    <div class="toast-icon-wrap">
        <i class="fa-solid fa-check"></i>
    </div>
    <div class="toast-body-text">
        <strong>Berhasil!</strong>
        <span>{{ session('success') }}</span>
    </div>
    <button class="toast-close-btn" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
</div>
@endif

{{-- Modal Konfirmasi Hapus --}}
<div class="modal-pengaduan-overlay" id="modalHapusChatbot" onclick="tutupModalHapus()">
    <div class="modal-pengaduan-box" onclick="event.stopPropagation()">
        <div class="modal-pengaduan-icon">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h3>Hapus Pertanyaan?</h3>
        <p>Anda akan menghapus data pertanyaan "<strong id="hapusTitle"></strong>". Data ini akan dihapus permanen dari sistem.</p>
        <div class="modal-pengaduan-actions">
            <button class="btn-modal-batal" onclick="tutupModalHapus()">Batal</button>
            <form id="formHapusChatbot" method="POST" style="margin:0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-modal-hapus-konfirm">
                    <i class="fa-solid fa-trash-can"></i> Hapus Data
                </button>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function bukaModalHapus(url, title) {
        document.getElementById('formHapusChatbot').action = url;
        document.getElementById('hapusTitle').innerText = title;
        document.getElementById('modalHapusChatbot').classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function tutupModalHapus() {
        document.getElementById('modalHapusChatbot').classList.remove('show');
        document.body.style.overflow = '';
    }

    setTimeout(() => {
        const toast = document.getElementById('toastSuccess');
        if (toast) {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(40px)';
            setTimeout(() => toast.remove(), 400);
        }
    }, 4000);
</script>
@endpush


