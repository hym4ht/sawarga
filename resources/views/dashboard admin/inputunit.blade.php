@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'unitposyandu'; @endphp

@section('title', 'Input Unit Posyandu')

@section('css')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="{{ asset('css/dashboard admin/inputunit.css') }}?v={{ time() }}">
<style>
    .iu-map-preview { height: 250px; width: 100%; border-radius: 8px; z-index: 1; position: relative; }
</style>
@endsection

@section('content')

<div class="mb-4">
    <a href="{{ route('admin.unitposyandu') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-[#0B132B] text-sm font-semibold transition-colors duration-200" style="text-decoration: none;">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
    </a>
</div>
<div class="iu-page-header">
    <div>
        <h1 class="iu-title">Input Unit Baru</h1>
        <p class="iu-subtitle">Lengkapi detail unit posyandu untuk pendaftaran di sistem SAWARGA.</p>
    </div>
</div>

{{-- Form Card --}}
<form action="{{ isset($unit) ? route('admin.unitposyandu.update', $unit->id) : route('admin.unitposyandu.store') }}" method="POST">
    @csrf
    @if(isset($unit))
        @method('PUT')
    @endif
    
    <div class="iu-form-card">
        <div class="iu-form-grid">
            <!-- Left Column -->
            <div class="iu-col-left">
                <div class="iu-form-group">
                    <label>NAMA UNIT POSYANDU</label>
                    <input type="text" name="nama_unit" class="iu-input" placeholder="Contoh: Posyandu Melati I" value="{{ old('nama_unit', $unit->nama_unit ?? '') }}" required>
                </div>
                
                <div class="iu-form-group">
                    <label>ALAMAT LENGKAP</label>
                    <textarea name="alamat_lengkap" class="iu-textarea" placeholder="Masukkan alamat detail, RT/RW, dan patokan lokasi..." required>{{ old('alamat_lengkap', $unit->alamat_lengkap ?? '') }}</textarea>
                </div>
            </div>
            
            <!-- Right Column -->
            <div class="iu-col-right">
                <div class="iu-coord-row">
                    <div class="iu-form-group">
                        <label>LATITUDE</label>
                        <input type="text" id="latitude-input" name="latitude" class="iu-input" placeholder="-6.1751" value="{{ old('latitude', $unit->latitude ?? '') }}" required>
                    </div>
                    <div class="iu-form-group">
                        <label>LONGITUDE</label>
                        <input type="text" id="longitude-input" name="longitude" class="iu-input" placeholder="106.8272" value="{{ old('longitude', $unit->longitude ?? '') }}" required>
                    </div>
                </div>

                <div class="iu-form-group">
                    <label>PREVIEW LOKASI</label>
                    <div class="iu-map-preview" id="map-preview">
                        <div class="iu-gps-badge" style="position: absolute; bottom: 10px; left: 10px; z-index: 1000; background: white; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
                            <span class="iu-dot" style="display: inline-block; width: 8px; height: 8px; background: #0AD18B; border-radius: 50%; margin-right: 4px;"></span> LOKASI AKURAT
                        </div>
                    </div>
                    <p class="iu-map-note">Geser pin pada map untuk menyesuaikan titik koordinat secara manual.</p>
                </div>
            </div>
        </div>
        
    </div>
        
    <div class="iu-form-actions">
        <a href="{{ route('admin.unitposyandu') }}" class="btn-batal-text">Batal</a>
        <button type="submit" class="btn-simpan">
        {{ isset($unit) ? 'Update Unit' : 'Simpan Unit Baru' }}
        </button>
    </div>
</form>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var latInput = document.getElementById('latitude-input');
        var lngInput = document.getElementById('longitude-input');
        
        // Default coord (Pangkah, Tegal, Jawa Tengah)
        var defaultLat = latInput.value ? parseFloat(latInput.value) : -6.9892; 
        var defaultLng = lngInput.value ? parseFloat(lngInput.value) : 109.1648;

        var map = L.map('map-preview').setView([defaultLat, defaultLng], 14);

        // Menggunakan Google Maps Hybrid (Satelit + Label Jalan) agar memudahkan input lokasi
        L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            attribution: '&copy; Google Maps'
        }).addTo(map);

        var marker = L.marker([defaultLat, defaultLng], {draggable: true}).addTo(map);

        // Update inputs when marker is dragged
        marker.on('dragend', function (e) {
            var position = marker.getLatLng();
            latInput.value = position.lat.toFixed(6);
            lngInput.value = position.lng.toFixed(6);
        });

        // Update marker when map is clicked
        map.on('click', function(e) {
            marker.setLatLng(e.latlng);
            latInput.value = e.latlng.lat.toFixed(6);
            lngInput.value = e.latlng.lng.toFixed(6);
        });

        // Update map when inputs are typed
        function updateMarkerFromInput() {
            var lat = parseFloat(latInput.value);
            var lng = parseFloat(lngInput.value);
            if (!isNaN(lat) && !isNaN(lng)) {
                marker.setLatLng([lat, lng]);
                map.panTo([lat, lng]);
            }
        }

        latInput.addEventListener('input', updateMarkerFromInput);
        lngInput.addEventListener('input', updateMarkerFromInput);
    });
</script>

@endsection
