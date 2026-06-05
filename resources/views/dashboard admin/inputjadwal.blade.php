@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'jadwalposyandu'; @endphp

@section('title', 'Tambah Jadwal Posyandu')

@section('css')
<link rel="stylesheet" href="{{ asset('css/dashboard admin/inputjadwal.css') }}?v={{ time() }}">
@endsection

@section('content')

{{-- Top Header --}}
<div class="ij-header-flex" style="flex-direction: column; gap: 8px;">
    <a href="{{ url('/admin/posyandu/jadwal') }}" class="ij-back-btn" style="margin-top: 0;">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
    <h1 class="ij-title">{{ isset($jadwal) ? 'Edit Jadwal Posyandu' : 'Buat Jadwal Baru' }}</h1>
</div>

{{-- Main Card --}}
<form action="{{ isset($jadwal) ? route('admin.jadwalposyandu.update', $jadwal->id) : route('admin.jadwalposyandu.store') }}" method="POST">
    @csrf
    @if(isset($jadwal))
        @method('PUT')
    @endif

    <div class="ij-card">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <div class="ij-form-group">
            <label>JENIS LAYANAN</label>
            <input type="text" name="jenis_kegiatan" class="ij-input" placeholder="Contoh: Imunisasi Polio & Vitamin A" value="{{ old('jenis_kegiatan', $jadwal->jenis_kegiatan ?? '') }}" required>
        </div>

        <div class="ij-form-group">
            <label>TANGGAL PELAKSANAAN</label>
            <input type="date" name="tanggal" class="ij-input ij-date-input" value="{{ old('tanggal', $jadwal->tanggal ?? '') }}" required>
        </div>

        <div class="flex flex-col sm:flex-row gap-6">
            <div class="ij-form-group w-full">
                <label>JAM MULAI</label>
                <input type="time" name="waktu_mulai" class="ij-input ij-time-input" value="{{ old('waktu_mulai', $jadwal->waktu_mulai ?? '') }}" required>
            </div>
            <div class="ij-form-group w-full">
                <label>JAM SELESAI</label>
                <input type="time" name="waktu_selesai" class="ij-input ij-time-input" value="{{ old('waktu_selesai', $jadwal->waktu_selesai ?? '') }}" required>
            </div>
        </div>

        <div class="ij-form-group">
            <label>UNIT POSYANDU</label>
            <div class="ij-select-wrapper">
                <select name="unit_posyandu_id" class="ij-select" required>
                    <option value="" disabled {{ !isset($jadwal) ? 'selected' : '' }}>Pilih Unit Posyandu</option>
                    @foreach($units as $u)
                        <option value="{{ $u->id }}" {{ (old('unit_posyandu_id', $jadwal->unit_posyandu_id ?? '') == $u->id) ? 'selected' : '' }}>{{ $u->nama_unit }}</option>
                    @endforeach
                </select>
                <i class="fa-solid fa-chevron-down ij-select-icon"></i>
            </div>
        </div>

        </div> <!-- End of .ij-form -->
    </div> <!-- End of .ij-card -->

    <div class="flex flex-col-reverse sm:flex-row justify-start gap-4 pb-10" style="margin-top: 40px;">
        <a href="{{ url('/admin/posyandu/jadwal') }}" class="ij-btn-reset w-full sm:w-auto text-center">Batal</a>
        <button type="submit" class="ij-btn-submit w-full sm:w-auto text-center">{{ isset($jadwal) ? 'Update Jadwal Kegiatan' : 'Simpan Jadwal Kegiatan' }}</button>
    </div>

</form>
@endsection
