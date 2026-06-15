{{--
==================== FOOTER COMPONENT ====================
File : website/component/footer.blade.php--}}

{{-- Load Font Manrope dari Google Fonts --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

{{-- Load CSS Custom & Leaflet --}}
<link rel="stylesheet" href="{{ asset('css/footer.css') }}">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

{{-- Ambil Data Profil Desa dari Database --}}
@php $profil = App\Models\ProfilDesa::first(); @endphp

<footer class="footer">
    <div class="container">
        <div class="footer-grid">

            {{-- 1. Kolom Brand & Sosmed --}}
            <div class="footer-brand">
                <h3 class="footer-logo">SAWARGA</h3>
                <p class="footer-desc">
                    {{ $profil->deskripsi ?? 'Solusi terpadu untuk pelayanan publik desa yang mandiri, cerdas, dan transparan.' }}
                </p>
                <div class="social-links">
                    {{-- Sosmed hanya muncul jika admin mengisi linknya --}}
                    @if($profil && $profil->youtube)
                        <a href="{{ $profil->youtube }}" target="_blank" aria-label="YouTube"><i
                                class="fa-brands fa-youtube"></i></a>
                    @endif
                    @if($profil && $profil->facebook)
                        <a href="{{ $profil->facebook }}" target="_blank" aria-label="Facebook"><i
                                class="fa-brands fa-facebook-f"></i></a>
                    @endif
                    @if($profil && $profil->instagram)
                        <a href="{{ $profil->instagram }}" target="_blank" aria-label="Instagram"><i
                                class="fa-brands fa-instagram"></i></a>
                    @endif
                </div>
            </div>

            {{-- 2. Kolom Navigasi Cepat --}}
            <div class="footer-links">
                <h4>Navigasi</h4>
                <ul>
                    <li><a href="{{ url('/') }}">Beranda</a></li>
                    <li><a href="{{ url('/layanan-surat') }}">Layanan</a></li>
                    <li><a href="{{ url('/statistik') }}">Statistik</a></li>
                     <li><a href="{{ url('/umkm') }}">UMKM</a></li>
                    <li><a href="{{ url('/berita') }}">Berita</a></li>
                    <li><a href="{{ url('/galeri') }}">Galeri</a></li>
                </ul>
            </div>

            {{-- 3. Kolom Informasi Kontak --}}
            <div class="footer-contact">
                <h4>Kontak Kami</h4>
                <ul>
                    <li>
                        <i class="fa-solid fa-location-dot"></i>
                        <span>{{ $profil->alamat ?? 'Jl. Raya Desa No. 1, Kec. Digital, Kab. Inovasi' }}</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-phone"></i>
                        <span>{{ $profil->telepon ?? '+62 21 1234 5678' }}</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-envelope"></i>
                        <span>{{ $profil->email ?? 'kontak@sawarga.desa.id' }}</span>
                    </li>
                </ul>
            </div>

            {{-- 4. Kolom Peta Wilayah --}}
            <div class="footer-map">
                <h4>Peta Wilayah</h4>
                {{-- Container Peta (Ukurannya diatur di CSS, bukan di sini) --}}
                <div class="map-container" id="footerMap"></div>
            </div>

        </div>

        {{-- Baris Bawah: Copyright & System Status --}}
        <div class="footer-bottom">
            <p>© {{ date('Y') }} SAWARGA X Universitas Harkat Negeri. Melayani dengan integritas.</p>
            <div class="footer-system">
                <span class="dot-pulse"></span> SYSTEM OPERATIONAL
            </div>
        </div>
    </div>
</footer>

{{-- Script Peta Leaflet --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Ambil titik koordinat dari database
        var lat = {{ $profil->latitude ?? '-6.9892' }};
        var lng = {{ $profil->longitude ?? '109.1648' }};

        // Inisialisasi Peta
        var map = L.map('footerMap', {
            zoomControl: false, // Sembunyikan tombol + dan - agar rapi
            scrollWheelZoom: false // Mencegah peta ter-zoom saat scroll
        }).setView([lat, lng], 16);

        // Layer Peta Satelit Google Maps
        L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            attribution: '© Google Maps'
        }).addTo(map);

        // Marker Custom
        var customIcon = L.icon({
            iconUrl: 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/images/marker-icon.png',
            iconRetinaUrl: 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/images/marker-icon-2x.png',
            shadowUrl: 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34]
        });

        var marker = L.marker([lat, lng], { icon: customIcon }).addTo(map);

        // Desain Popup saat marker diklik (Teks gelap karena background popup putih)
        marker.bindPopup(
            "<div style='font-family:\"Manrope\", sans-serif; font-size:12px;'>" +
            "<b style='color:#0B132B;'>Balai Desa Bogares Lor</b><br>" +
            "<span style='color:#1C2541;'>{{ $profil->alamat ?? 'Pusat Informasi Desa' }}</span><br>" +
            "<a href='https://www.google.com/maps?q=" + lat + "," + lng + "' " +
            "target='_blank' style='color:#0AD18B; font-weight:700; margin-top:8px; display:inline-block; text-decoration:none;'>" +
            "<i class='fa-solid fa-map-location-dot'></i> Buka di Maps</a>" +
            "</div>"
        );
    });
</script>