@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'dashboard'; @endphp

@section('title', 'Dashboard Admin')

{{-- ===== PAGE CONTENT ===== --}}
@section('content')

    {{-- Greeting + Date Row --}}
    <div class="greeting-row">
        <div class="greeting-text">
            <h1 class="greeting-title">Halo, <span class="text-green">{{ ucfirst(session('admin_username')) }}!</span></h1>
            <p class="greeting-subtitle">Ini adalah ringkasan <strong>Command Center</strong> Desa Bogares Lor hari ini.</p>
        </div>
        <div class="date-card">
            <i class="fa-regular fa-calendar-days date-icon"></i>
            <div class="date-info">
                <span class="date-day" id="currentDate"></span>
                <span class="date-time text-green" id="currentTime"></span>
            </div>
        </div>
    </div>

    {{-- Stat Cards Grid --}}
    <div class="stats-grid">

        {{-- Card 1: Populasi --}}
        <div class="stat-card">
            <div class="stat-card-top">
                <div class="stat-icon-wrap icon-blue"><i class="fa-solid fa-users"></i></div>
                <span class="stat-badge badge-navy">POPULASI</span>
            </div>
            <div class="stat-value">{{ number_format($totalPenduduk, 0, ',', '.') }}</div>
            <div class="stat-label">Total Penduduk</div>
            <a href="{{ route('admin.penduduk') }}" class="stat-link">LIHAT DETAIL <i class="fa-solid fa-arrow-right fa-xs"></i></a>
        </div>

        {{-- Card 2: KK --}}
        <div class="stat-card">
            <div class="stat-card-top">
                <div class="stat-icon-wrap icon-yellow"><i class="fa-solid fa-people-roof"></i></div>
                <span class="stat-badge badge-yellow">KK</span>
            </div>
            <div class="stat-value">{{ number_format($kepalaKeluarga, 0, ',', '.') }}</div>
            <div class="stat-label">Kepala Keluarga</div>
            <a href="{{ route('admin.penduduk') }}" class="stat-link">LIHAT DETAIL <i class="fa-solid fa-arrow-right fa-xs"></i></a>
        </div>

        {{-- Card 3: Warga Hari Ini --}}
        <div class="stat-card">
            <div class="stat-card-top">
                <div class="stat-icon-wrap icon-green"><i class="fa-solid fa-user-check"></i></div>
                <span class="stat-badge badge-darkgreen-pill">AKTIF</span>
            </div>
            <div class="stat-value">{{ number_format($wargaAktif, 0, ',', '.') }}</div>
            <div class="stat-label">Warga Hari Ini</div>
            <a href="{{ route('admin.penduduk') }}?status=aktif" class="stat-link">LIHAT DETAIL <i class="fa-solid fa-arrow-right fa-xs"></i></a>
        </div>

        {{-- Card 4: Aduan --}}
        <div class="stat-card">
            <div class="stat-card-top">
                <div class="stat-icon-wrap icon-indigo"><i class="fa-regular fa-comment-dots"></i></div>
                <span class="stat-badge badge-green-pill">BARU</span>
            </div>
            <div class="stat-value">{{ number_format($aduanMasuk, 0, ',', '.') }}</div>
            <div class="stat-label">Aduan Masuk</div>
            <a href="{{ route('admin.pengaduan') }}?status=menunggu" class="stat-link">LIHAT DETAIL <i class="fa-solid fa-arrow-right fa-xs"></i></a>
        </div>

        {{-- Card 5: Produk UMKM --}}
        <div class="stat-card">
            <div class="stat-card-top">
                <div class="stat-icon-wrap icon-purple"><i class="fa-solid fa-store"></i></div>
                <span class="stat-badge badge-gray-pill">MODERASI</span>
            </div>
            <div class="stat-value">{{ number_format($produkUmkm, 0, ',', '.') }}</div>
            <div class="stat-label">Produk UMKM</div>
            <a href="{{ route('admin.umkm') }}?status=menunggu" class="stat-link">LIHAT DETAIL <i class="fa-solid fa-arrow-right fa-xs"></i></a>
        </div>

        {{-- Card 6: Surat Pending --}}
        <div class="stat-card">
            <div class="stat-card-top">
                <div class="stat-icon-wrap icon-red"><i class="fa-regular fa-file-lines"></i></div>
                <span class="stat-badge badge-red-pill">URGEN</span>
            </div>
            <div class="stat-value">{{ number_format($suratPending, 0, ',', '.') }}</div>
            <div class="stat-label">Surat Pending</div>
            <a href="{{ route('admin.datasurat') }}?status=Menunggu" class="stat-link">LIHAT DETAIL <i class="fa-solid fa-arrow-right fa-xs"></i></a>
        </div>

    </div>

    {{-- Activity Chart --}}
    <div class="chart-card">
        <div class="chart-header">
            <div>
                <h3 class="chart-title">Tren Aktivitas Warga</h3>
                <p class="chart-subtitle">Interaksi platform dalam 7 hari terakhir</p>
            </div>
            <div class="chart-legend">
                <span class="legend-dot"></span>
                <span class="legend-label">Volume</span>
            </div>
        </div>
        <div class="chart-body">
            <canvas id="activityChart" height="100"></canvas>
        </div>
        <div class="chart-x-labels">
            @foreach($chartLabels as $label)
                <span>{{ $label }}</span>
            @endforeach
        </div>
    </div>



@endsection

{{-- ===== PAGE SCRIPTS ===== --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Live Clock
    function updateClock() {
        var now = new Date();
        var days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        var months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        document.getElementById('currentDate').textContent =
            days[now.getDay()] + ', ' + now.getDate() + ' ' + months[now.getMonth()] + ' ' + now.getFullYear();
        document.getElementById('currentTime').textContent =
            String(now.getHours()).padStart(2,'0') + ':' + String(now.getMinutes()).padStart(2,'0') + ' WIB';
    }
    updateClock();
    setInterval(updateClock, 1000);

    // Activity Chart
    var ctx = document.getElementById('activityChart').getContext('2d');
    var gradient = ctx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(10, 209, 139, 0.15)');
    gradient.addColorStop(1, 'rgba(10, 209, 139, 0.00)');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                label: 'Volume',
                data: {!! json_encode($chartData) !!},
                borderColor: '#0B8A56', borderWidth: 3,
                backgroundColor: gradient, tension: 0.5, fill: true,
                pointRadius: 0, pointHoverRadius: 6,
                pointHoverBackgroundColor: '#0B8A56',
                pointHoverBorderColor: '#fff', pointHoverBorderWidth: 2,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: true,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: { backgroundColor: '#0B132B', titleColor: '#fff', bodyColor: 'rgba(255,255,255,0.8)', padding: 12, cornerRadius: 10, displayColors: false }
            },
            scales: {
                x: { display: false, grid: { display: false } },
                y: { display: false, grid: { display: false }, beginAtZero: true }
            }
        }
    });
    // Gender Chart
    var ctxGender = document.getElementById('genderChart').getContext('2d');
    new Chart(ctxGender, {
        type: 'doughnut',
        data: {
            labels: ['Laki-laki', 'Perempuan'],
            datasets: [{
                data: [{{ $lakiLaki }}, {{ $perempuan }}],
                backgroundColor: ['#0B132B', '#B2CCF5'],
                borderWidth: 0,
                cutout: '75%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { backgroundColor: '#0B132B', titleColor: '#fff', bodyColor: 'rgba(255,255,255,0.8)', padding: 12, cornerRadius: 10 }
            }
        }
    });
</script>
@endpush
