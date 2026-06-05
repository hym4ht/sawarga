@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'chatbotsetting'; @endphp

@section('title', 'Chatbot Settings')

@section('css')
<link rel="stylesheet" href="{{ asset('css/dashboard admin/chatbotsetting.css') }}">
@endsection

@section('content')

{{-- Page Title (In this layout, we might just put it inside the content area) --}}
<div class="cs-page-header">
    <h1 class="cs-title">Chatbot Settings</h1>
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
    <button type="button" class="toast-close-btn" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
</div>
@endif

<div class="cs-card">
    <form action="{{ route('admin.chatbot.setting.update') }}" method="POST" id="chatbotForm">
        @csrf

        {{-- System Visibility --}}
        <div class="cs-section visibility-section">
            <div class="cs-section-info">
                <h2 class="cs-section-title" style="font-weight: 800;">Visibilitas Sistem</h2>
                <p class="cs-section-desc">Atur apakah chatbot bisa dilihat oleh pengunjung atau tidak.</p>
            </div>
            <div class="cs-toggle">
                <input type="checkbox" id="visibility-toggle" name="is_visible" {{ $setting->is_visible ? 'checked' : '' }}>
                <label for="visibility-toggle" class="toggle-slider"></label>
            </div>
        </div>

        {{-- Greeting Message --}}
        <div class="cs-section">
            <h2 class="cs-section-title uppercase" style="font-weight: 800; font-size: 14px;">Pesan Penyambut</h2>
            <textarea name="greeting_message" class="cs-textarea" rows="4">{{ $setting->greeting_message }}</textarea>
        </div>

        {{-- Quick Actions --}}
        <div class="cs-section">
            <div class="cs-section-header">
                <div>
                    <h2 class="cs-section-title uppercase" style="font-weight: 800; font-size: 14px;">QUICK ACTIONS</h2>
                </div>
            </div>

            <div class="qa-list">
                @php
                    $qaString = is_array($setting->quick_actions) ? implode(', ', $setting->quick_actions) : '';
                @endphp
                <input type="text" name="quick_actions" class="form-input" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" placeholder="Contoh: Cara Pendaftaran, Layanan Publik" value="{{ $qaString }}">
                <p style="font-size: 13px; color: #6b7280; margin-top: 8px;">Pisahkan tiap Quick Action dengan koma (,).</p>
            </div>
        </div>

    </form>
</div>

{{-- Footer Actions --}}
<div class="flex flex-col-reverse sm:flex-row justify-start gap-4 pb-10" style="margin-top: 32px;">
    <a href="{{ route('admin.chatbot.data') }}" class="btn-discard w-full sm:w-auto text-center" style="text-decoration:none;">Batal</a>
    <button type="submit" form="chatbotForm" class="btn-save w-full sm:w-auto text-center justify-center">Simpan Data</button>
</div>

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
