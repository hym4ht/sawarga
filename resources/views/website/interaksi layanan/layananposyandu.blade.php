<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Posyandu - SAWARGA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="{{ asset('css/posyandu.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    {{-- ==================== NAVBAR ==================== --}}
    @include('website.component.navbar')

    
    <!-- ==================== HERO LAYANAN ==================== -->
    <section class="hero-posyandu">
        <div class="container hero-container">
            <div class="hero-content">
                <h1 class="hero-title">
                    Layanan Posyandu<br>
                    Digital Desa Bogares Lor
                </h1>
                <p class="hero-subtitle">
                    Pantau tumbuh kembang bayi dan balita, imunisasi, secara rutin. Informasi jadwal, lokasi, dan data
                    gizi kesehatan tersedia langsung di sini secara transparan.
                </p>
            </div>
        </div>
    </section>

    <section class="jadwal-section" id="jadwal">
        <div class="container">
            {{-- Judul otomatis ikut bulan berjalan --}}
            <h2 class="section-title">Jadwal Posyandu – {{ $bulanSekarang }}</h2>
            <p class="section-subtitle">Jadwal rutin kegiatan Posyandu untuk memantau tumbuh
                kembang anak, imunisasi, dan memastikan pelayanan optimal.</p>

            <div class="table-wrapper">
                <div class="overflow-x-auto w-full">
<table class="jadwal-table min-w-[700px] md:min-w-[900px] w-full">
                    <thead>
                        <tr>
                            <th>TANGGAL</th>
                            <th>WAKTU</th>
                            <th>LOKASI</th>
                            <th>JENIS KEGIATAN</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwals as $j)
                            <tr class="{{ $j->status_class === 'status-berjalan' ? 'row-berlangsung' : '' }}">
                                <td>
                                    <strong>{{ \Carbon\Carbon::parse($j->tanggal)->locale('id')->isoFormat('D MMM YYYY') }}</strong>
                                </td>
                                <td>
                                    <span class="waktu-text">
                                        <i class="fa-regular fa-clock"></i>
                                        {{ \Carbon\Carbon::parse($j->waktu_mulai)->format('H:i') }}
                                        – {{ \Carbon\Carbon::parse($j->waktu_selesai)->format('H:i') }}
                                    </span>
                                </td>
                                <td>
                                    <strong>{{ $j->unitPosyandu->nama_unit ?? 'Unit Terhapus' }}</strong>
                                    <small>{{ $j->unitPosyandu->alamat_lengkap ?? '' }}</small>
                                </td>
                                <td>
                                    <span class="kegiatan-badge {{ $j->kegiatan_class }}">{{ $j->jenis_kegiatan }}</span>
                                </td>
                                <td>
                                    <span class="status-badge {{ $j->status_class }}">
                                        @if($j->status_class === 'status-berjalan')
                                            <span class="pulse-dot"></span>
                                        @endif
                                        {{ $j->status_text }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="jadwal-empty">
                                    <i class="fa-regular fa-calendar-xmark"></i>
                                    <span>Belum ada jadwal kegiatan posyandu bulan ini.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
</div>
            </div>
        </div>
    </section>

    <section class="cakupan-section">
        <div class="container">
            <div class="cakupan-label-container">
                <div class="cakupan-label">FITUR LAYANAN KAMI</div>
                <h2 class="section-title">Cakupan Kesehatan Terpadu</h2>
            </div>

            <div class="cakupan-grid">
                <div class="cakupan-card">
                    <div class="cakupan-icon"><i class="fa-solid fa-weight-scale"></i></div>
                    <h4>Penimbangan & Pengukuran</h4>
                    <p>Pemantauan status gizi balita secara berkala setiap bulan, dengan alat standar ukur yang akurat.
                    </p>
                </div>
                <div class="cakupan-card">
                    <div class="cakupan-icon"><i class="fa-solid fa-syringe"></i></div>
                    <h4>Imunisasi Dasar</h4>
                    <p>Layanan imunisasi lengkap untuk menunjang kekebalan penyakit pada balita.</p>
                </div>
                <div class="cakupan-card">
                    <div class="cakupan-icon"><i class="fa-solid fa-person-pregnant"></i></div>
                    <h4>Kesehatan Ibu Hamil</h4>
                    <p>Pemeriksaan rutin, pemberian vitamin, serta bimbingan kesehatan selama masa kehamilan.</p>
                </div>
                <div class="cakupan-card">
                    <div class="cakupan-icon"><i class="fa-solid fa-bowl-food"></i></div>
                    <h4>Pemberian Makanan Tambahan</h4>
                    <p>Program pemenuhan gizi untuk membantu mencegah stunting pada balita.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="sebaran-section">
        <div class="container">
            <h2 class="section-title">Sebaran Lokasi Posyandu</h2>

            <div class="sebaran-layout">
                <div class="peta-box" id="map-posyandu">
                    <div class="peta-badge" style="z-index: 1000;">
                        <i class="fa-solid fa-location-dot"></i>
                        {{ $units->count() }} Unit Posyandu
                    </div>
                </div>

                <div class="unit-list" style="max-height: 400px; overflow-y: auto;">
                    <h3>Daftar Unit Posyandu</h3>
                    @foreach($units as $u)
                        @php
                            // Cek apakah unit ini punya jadwal yang sedang berjalan hari ini
                            $jadwalAktif = collect($jadwals)->where('unit_posyandu_id', $u->id)->where('status_class', 'status-berjalan')->first();
                            $statusColor = $jadwalAktif ? '#0AD18B' : '#94a3b8'; // Hijau jika buka, Abu-abu jika tutup
                            $statusText = $jadwalAktif ? 'Buka Hari Ini' : 'Tutup';
                        @endphp
                        <div class="unit-item unit-item-clickable" data-lat="{{ $u->latitude }}"
                            data-lng="{{ $u->longitude }}" data-name="{{ $u->nama_unit }}"
                            onclick="focusMap({{ $u->latitude }}, {{ $u->longitude }}, '{{ addslashes($u->nama_unit) }}')">
                            
                            <div class="unit-icon" style="background: {{ $jadwalAktif ? '#d1fae5' : '#f1f5f9' }}; color: {{ $statusColor }}; border: 1px solid {{ $jadwalAktif ? '#a7f3d0' : '#e2e8f0' }};">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            
                            <div class="unit-info">
                                <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                                    <strong>{{ $u->nama_unit }}</strong>
                                    <span style="font-size: 11px; padding: 2px 8px; border-radius: 12px; font-weight: 600; background: {{ $jadwalAktif ? '#d1fae5' : '#f1f5f9' }}; color: {{ $statusColor }}; border: 1px solid {{ $jadwalAktif ? '#a7f3d0' : '#e2e8f0' }}; white-space: nowrap;">
                                        {{ $statusText }}
                                    </span>
                                </div>
                                <span style="display: block; margin-top: 4px;">{{ $u->alamat_lengkap }}</span>
                                @if($u->keterangan)
                                    <small
                                        style="color: var(--text-muted); font-style: italic; display: block; margin-top: 4px;">
                                        {{ $u->keterangan }}
                                    </small>
                                @endif

                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ==================== FOOTER ==================== --}}
    @include('website.component.footer')
    @include('website.component.chatbot')

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        var map;
        var markersMap = {}; // Menyimpan marker per unit

        document.addEventListener("DOMContentLoaded", function () {

            @if($units->count() > 0)
                var firstLat = {{ $units->first()->latitude }};
                var firstLng = {{ $units->first()->longitude }};
            @else
                    var firstLat = -6.9892;
                var firstLng = 109.1648;
            @endif

            // Inisialisasi peta dengan zoom 14 (level cukup dekat)
            map = L.map('map-posyandu', {
                zoomControl: true,
                scrollWheelZoom: false
            }).setView([firstLat, firstLng], 14);

            // Tile layer Google Maps Hybrid (Satelit + Label) — terlihat rumah dan jalan dari atas
            L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
                maxZoom: 20,
                attribution: '© Google Maps'
            }).addTo(map);

            // Custom icon
            var customIcon = L.icon({
                iconUrl: 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/images/marker-icon.png',
                iconRetinaUrl: 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/images/marker-icon-2x.png',
                shadowUrl: 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            });

            var bounds = [];

            @foreach($units as $u)
                @if($u->latitude && $u->longitude)
                    (function () {
                        @php
                            $isBuka = collect($jadwals)->where('unit_posyandu_id', $u->id)->where('status_class', 'status-berjalan')->first();
                            $statusHtml = $isBuka ? "<span style='color:#0AD18B;font-weight:700;'>Buka Hari Ini</span><br>" : "<span style='color:#94a3b8;font-weight:600;'>Tutup</span><br>";
                        @endphp
                        var marker = L.marker([{{ $u->latitude }}, {{ $u->longitude }}], { icon: customIcon }).addTo(map);
                        marker.bindPopup(
                            "<b>{{ $u->nama_unit }}</b><br>" +
                            "{!! $statusHtml !!}" +
                            "<span style='font-size: 12px;'>{{ $u->alamat_lengkap }}</span><br>" +
                            "<a href='https://www.google.com/maps?q={{ $u->latitude }},{{ $u->longitude }}' " +
                            "target='_blank' style='color:#0AD18B;font-weight:700;margin-top:8px;display:inline-block; font-size: 13px;'>" +
                            "<i class='fa-solid fa-map-location-dot'></i> Petunjuk Arah</a>"
                        );
                        markersMap[{{ $u->id }}] = marker;
                        bounds.push([{{ $u->latitude }}, {{ $u->longitude }}]);
                    })();
                @endif
            @endforeach

            // Fit bounds HANYA jika lebih dari 1 unit,
            if (bounds.length > 1) {
                map.fitBounds(bounds, { padding: [40, 40] });
            }
            // Jika hanya 1 unit, tetap di setView zoom 15
            else if (bounds.length === 1) {
                map.setView(bounds[0], 15);
            }
        });

        /**
         * focusMap — dipanggil saat user klik item di daftar unit
         * Zoom IN ke lokasi yang dipilih, buka popup-nya
         */
        function focusMap(lat, lng, unitId) {
            if (!map) return;

            // Fly ke lokasi dengan animasi smooth
            map.flyTo([lat, lng], 17, {
                animate: true,
                duration: 1.2
            });

            // Cari dan buka popup marker yang sesuai
            map.eachLayer(function (layer) {
                if (layer instanceof L.Marker) {
                    var pos = layer.getLatLng();
                    if (Math.abs(pos.lat - lat) < 0.0001 && Math.abs(pos.lng - lng) < 0.0001) {
                        setTimeout(function () {
                            layer.openPopup();
                        }, 1300);
                    }
                }
            });

            // Highlight item yang aktif
            document.querySelectorAll('.unit-item-clickable').forEach(function (el) {
                el.classList.remove('unit-item-active');
            });
            event.currentTarget && event.currentTarget.classList.add('unit-item-active');
        }
    </script>
</body>

</html>