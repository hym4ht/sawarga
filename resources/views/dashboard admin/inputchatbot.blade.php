@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'datachatbot'; @endphp

@section('title', 'Input Data Pengetahuan')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/dashboard admin/inputchatbot.css') }}">
@endsection

@section('content')

    {{-- Back Link --}}
    <a href="{{ route('admin.chatbot.data') }}" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> Kembali 
    </a>

    {{-- Page Header --}}
    <div class="ic-page-header">
        <h1 class="ic-title">{{ isset($chatbot) ? 'Edit Data Pengetahuan' : 'Input Data Pengetahuan' }}</h1>
        <p class="ic-subtitle">Tambahkan informasi terkini untuk membantu asisten digital memberikan jawaban yang lebih
            akurat dan relevan kepada warga desa.</p>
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

    {{-- Form Card --}}
    <form action="{{ isset($chatbot) ? route('admin.chatbot.update', $chatbot->id) : route('admin.chatbot.store') }}" method="POST">
        @csrf
        @if(isset($chatbot)) @method('PUT') @endif

        <div class="ic-card">

            {{-- Pertanyaan Utama --}}
            <div class="form-group">
                <label class="form-label">Pertanyaan Utama</label>
                <input type="text" name="pertanyaan_utama" class="form-input" placeholder="Contoh: Bagaimana cara mengurus surat pindah?" value="{{ old('pertanyaan_utama', $chatbot->pertanyaan_utama ?? '') }}" required>
            </div>

            {{-- Kata Kunci Terkait --}}
            <div class="form-group">
                <label class="form-label">Kata Kunci Terkait (Variasi)</label>
                <input type="text" name="kata_kunci" class="form-input" placeholder="pindah domisili, surat keterangan pindah, etc." value="{{ old('kata_kunci', $chatbot->kata_kunci ?? '') }}" required>
                <p class="form-helper">Pisahkan kata kunci dengan koma</p>
            </div>

            {{-- Jawaban Resmi Asisten --}}
            <div class="form-group">
                <label class="form-label">Jawaban Resmi Asisten</label>
                <textarea name="jawaban" class="form-textarea" rows="6"
                    placeholder="Tuliskan jawaban lengkap yang akan diberikan kepada warga..." required>{{ old('jawaban', $chatbot->jawaban ?? '') }}</textarea>
            </div>

        </div>

        {{-- Actions --}}
        <div class="form-actions">
            <a href="{{ route('admin.chatbot.data') }}" class="btn-cancel">Batal</a>
            <button type="submit" class="btn-save">{{ isset($chatbot) ? 'Simpan Perubahan' : 'Simpan' }}</button>
        </div>
    </form>

@endsection

@push('scripts')
    <script>
        function toggleAcc(id) {
            document.getElementById(id).classList.toggle('open');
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