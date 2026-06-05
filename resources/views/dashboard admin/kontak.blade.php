@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'kontak'; @endphp

@section('title', 'Kontak')

@section('css')
<link rel="stylesheet" href="{{ asset('css/dashboard admin/kontak.css') }}">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endsection

@section('content')

{{-- ── TOAST CONTAINER ── --}}
<div id="toast-container"></div>

<div class="konten-page-header">
    <h1 class="konten-page-title">Manajemen Footer & Kontak</h1>
    <p class="konten-page-subtitle">Atur tampilan footer dan informasi publik desa Anda dalam satu tempat.</p>
</div>

<form action="{{ route('admin.konten.kontak.update') }}" method="POST">
    @csrf @method('PUT')

    <div class="kontak-layout">
        <div class="kontak-main">
            {{-- Profil Footer & Kontak --}}
            <div class="admin-card">
                <div class="card-header-bar">
                    <div class="bar-accent"></div>
                    <h2>Profil Footer & Kontak</h2>
                </div>
                
                <div class="form-group mb-4">
                    <label>Deskripsi Singkat SAWARGA</label>
                    <textarea name="deskripsi" class="input-gray" rows="3" placeholder="Sawarga adalah platform ekosistem digital desa...">{{ $profil->deskripsi }}</textarea>
                </div>

                <div class="form-row-3">
                    <div class="form-group">
                        <label>Alamat Lengkap</label>
                        <input type="text" name="alamat" class="input-gray" value="{{ $profil->alamat }}" placeholder="Jl. Raya Desa No. 42...">
                    </div>
                    <div class="form-group">
                        <label>Nomor Telepon Resmi</label>
                        <input type="text" name="telepon" class="input-gray" value="{{ $profil->telepon }}" placeholder="+62 812-3456-7890">
                    </div>
                    <div class="form-group">
                        <label>Email Resmi Desa</label>
                        <input type="email" name="email" class="input-gray" value="{{ $profil->email }}" placeholder="kontak@sawarga.desa.id">
                    </div>
                </div>

                <button type="submit" class="btn-save mt-3">Simpan</button>
            </div>

            {{-- Integrasi Peta --}}
            <div class="admin-card">
                <div class="card-header-bar d-flex justify-between">
                    <div class="d-flex align-center gap-12">
                        <div class="bar-accent-blue"></div>
                        <h2>Integrasi Peta</h2>
                    </div>
                </div>

                <div class="form-row-2 mb-4">
                    <div class="form-group">
                        <label>Latitude</label>
                        <input type="text" name="latitude" id="latInput" class="input-gray" value="{{ $profil->latitude ?? '-6.9892' }}">
                    </div>
                    <div class="form-group">
                        <label>Longitude</label>
                        <input type="text" name="longitude" id="lngInput" class="input-gray" value="{{ $profil->longitude ?? '109.1648' }}">
                    </div>
                </div>

                <div class="map-preview" id="mapPreview"></div>
                <div class="map-label">LIVE PREVIEW AREA<br>Map viewport scaled to 100% width</div>

                <button type="submit" class="btn-save mt-4">Simpan</button>
            </div>
        </div>

        <div class="kontak-sidebar">
            {{-- Media Sosial --}}
            <div class="admin-card">
                <div class="card-header-bar">
                    <div class="bar-accent-green"></div>
                    <h2>Media Sosial</h2>
                </div>

                <div class="form-group mb-4">
                    <label>URL INSTAGRAM</label>
                    <div class="input-with-icon">
                        <i class="fa-brands fa-instagram"></i>
                        <input type="text" name="instagram" class="input-gray" value="{{ $profil->instagram }}" placeholder="https://instagram.com/...">
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label>URL FACEBOOK</label>
                    <div class="input-with-icon">
                        <i class="fa-brands fa-facebook-f"></i>
                        <input type="text" name="facebook" class="input-gray" value="{{ $profil->facebook }}" placeholder="https://facebook.com/...">
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label>URL YOUTUBE</label>
                    <div class="input-with-icon">
                        <i class="fa-brands fa-youtube"></i>
                        <input type="text" name="youtube" class="input-gray" value="{{ $profil->youtube }}" placeholder="https://youtube.com/...">
                    </div>
                </div>

                <button type="submit" class="btn-save w-100 mt-3" style="justify-content: center;">Simpan</button>
            </div>

            {{-- Informasi Kepala Desa (untuk dokumen & laporan) --}}
            <div class="admin-card" style="margin-top: 20px;">
                <div class="card-header-bar">
                    <div class="bar-accent"></div>
                    <h2>Informasi Kepala Desa</h2>
                </div>

                <p style="font-size:12.5px; color:#64748B; margin-bottom:16px; line-height:1.5;">
                    Data ini digunakan secara otomatis pada <strong>ekspor laporan</strong> sebagai tanda tangan.
                </p>

                <div class="form-group mb-4">
                    <label>Nama Kepala Desa</label>
                    <input type="text" name="kepala_desa" class="input-gray"
                           value="{{ $profil->kepala_desa }}"
                           placeholder="Contoh: Budi Santoso, S.IP">
                </div>

                <div class="form-group mb-4">
                    <label>NIP (Opsional)</label>
                    <input type="text" name="nip_kepala_desa" class="input-gray"
                           value="{{ $profil->nip_kepala_desa }}"
                           placeholder="Kosongkan jika tidak ada NIP">
                </div>

                <button type="submit" class="btn-save w-100" style="justify-content: center;">Simpan</button>
            </div>
        </div>
    </div>
</form>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var lat = parseFloat(document.getElementById('latInput').value) || -6.9892;
        var lng = parseFloat(document.getElementById('lngInput').value) || 109.1648;

        var map = L.map('mapPreview').setView([lat, lng], 15);

        // Tile layer Google Maps Hybrid (Satelit + Label)
        L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            attribution: '&copy; Google Maps'
        }).addTo(map);

        var marker = L.marker([lat, lng], {draggable: true}).addTo(map);

        marker.on('dragend', function(e) {
            var position = marker.getLatLng();
            document.getElementById('latInput').value = position.lat;
            document.getElementById('lngInput').value = position.lng;
        });

        // Update map when inputs change
        document.getElementById('latInput').addEventListener('change', updateMap);
        document.getElementById('lngInput').addEventListener('change', updateMap);

        function updateMap() {
            var newLat = parseFloat(document.getElementById('latInput').value) || -6.9892;
            var newLng = parseFloat(document.getElementById('lngInput').value) || 109.1648;
            var newPos = new L.LatLng(newLat, newLng);
            marker.setLatLng(newPos);
            map.panTo(newPos);
        }
    });
</script>

<script>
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
            '<button class="toast-close" onclick="dismissToast(this.parentElement)">\u00d7</button>';
        document.getElementById('toast-container').appendChild(el);
        setTimeout(function() { dismissToast(el); }, duration);
    }
    function dismissToast(el) {
        if (!el || !el.parentElement) return;
        el.classList.add('toast-out');
        setTimeout(function() { if (el.parentElement) el.parentElement.removeChild(el); }, 300);
    }

    // Tampilkan toast dari session Laravel
    @if(session('success'))
        showToast('success', 'Berhasil!', '{{ addslashes(session('success')) }}');
    @endif
    @if(session('error'))
        showToast('error', 'Gagal!', '{{ addslashes(session('error')) }}');
    @endif
</script>
@endsection
