<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik & Demografi - SAWARGA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/statistik.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    @include('website.component.navbar')

    <!-- ==================== HERO ==================== -->
    <section class="hero-stats">
        <div class="container hero-stats-container">
            <div class="hero-stats-content">
                <h1 class="hero-title">
                    Transparansi Data &<br>
                    Demografi Desa Bogares Lor
                </h1>
                <p class="hero-subtitle">
                    Menyajikan data kependudukan secara terbuka dan akurat guna mendukung perencanaan pembangunan desa yang partisipatif dan tepat sasaran.
                </p>
            </div>
            <div class="hero-stats-image">
                <img src="{{ asset('images/gambar.webp') }}" alt="Dashboard Data Statistik">
            </div>
        </div>
    </section>

    <!-- ==================== QUICK STATS ==================== -->
    <section class="quick-stats">
        <div class="container">
            <div class="quick-stats-grid">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                    <h3 class="stat-value">{{ number_format($total) }}</h3>
                    <p class="stat-label">Total Penduduk</p>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-house-user"></i></div>
                    <h3 class="stat-value">{{ number_format($totalKK) }}</h3>
                    <p class="stat-label">Kepala Keluarga</p>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-mars"></i></div>
                    <h3 class="stat-value">{{ number_format($laki) }}</h3>
                    <p class="stat-label">Laki-laki</p>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-venus"></i></div>
                    <h3 class="stat-value">{{ number_format($perempuan) }}</h3>
                    <p class="stat-label">Perempuan</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== DEMOGRAPHIC CHARTS ==================== -->
    <section class="charts-section">
        <div class="container">
            <div class="charts-grid-top">

                <!-- Distribusi Gender -->
                <div class="chart-box gender-box">
                    <h4 class="box-title">Distribusi Gender</h4>
                    <div class="donut-chart-container">
                        <div class="donut-chart" style="--laki: {{ $pctLaki }}" 
                             data-laki="{{ $pctLaki }}" 
                             data-perempuan="{{ $pctPerempuan }}"
                             onclick="handleDonutClick(event)"
                             onmousemove="handleDonutHover(event)" 
                             onmouseleave="resetDonutCenter(event)" id="donutChart">
                            <div class="donut-center" id="donutCenter">
                                @if($laki >= $perempuan)
                                    <h3 id="donutPct">{{ $pctLaki }}%</h3>
                                    <span id="donutLabel">LAKI-LAKI</span>
                                @else
                                    <h3 id="donutPct">{{ $pctPerempuan }}%</h3>
                                    <span id="donutLabel">PEREMPUAN</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="legend-inline">
                        <div class="legend-item" onmouseenter="showTooltip(event, '{{ $pctLaki }}% Laki-laki')" onmousemove="moveTooltip(event)" onmouseleave="hideTooltip()"><span class="dot dot-primary"></span> Laki-laki ({{ number_format($laki) }})</div>
                        <div class="legend-item" onmouseenter="showTooltip(event, '{{ $pctPerempuan }}% Perempuan')" onmousemove="moveTooltip(event)" onmouseleave="hideTooltip()"><span class="dot dot-light"></span> Perempuan ({{ number_format($perempuan) }})</div>
                    </div>
                </div>

                <!-- Piramida Kelompok Usia -->
                <div class="chart-box age-box">
                    <h4 class="box-title">Piramida Kelompok Usia</h4>
                    <div class="horizontal-bars">
                        @php
                        $usiaLabels = [
                            'balita' => '0–5 Tahun (Balita)',
                            'anak'   => '6–12 Tahun (SD)',
                            'remaja' => '13–18 Tahun (Remaja)',
                            'dewasa' => '19–59 Tahun (Produktif)',
                            'lansia' => '60+ Tahun (Lansia)',
                        ];
                        @endphp
                        @foreach($usiaLabels as $key => $label)
                        @php $jumlah = $usia[$key]; $pct = $maxUsia > 0 ? round($jumlah / $maxUsia * 100) : 0; @endphp
                        <div class="hbar-group" onclick="toggleTooltip(event, '{{ $label }}: {{ number_format($jumlah) }} Jiwa')" onmouseenter="showTooltip(event, '{{ $label }}: {{ number_format($jumlah) }} Jiwa')" onmousemove="moveTooltip(event)" onmouseleave="hideTooltip()">
                            <div class="hbar-label">
                                <span>{{ $label }}</span>
                                <span>{{ number_format($jumlah) }} Jiwa</span>
                            </div>
                            <div class="hbar-track">
                                <div class="hbar-fill fill-green"
                                     style="width: {{ $pct }}%;"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

            </div>

            <div class="charts-grid-bottom">
                <!-- Tingkat Pendidikan -->
                <div class="chart-box edu-box">
                    <h4 class="box-title">Tingkat Pendidikan Terakhir</h4>
                    @if($pendidikan->count() > 0)
                    <div class="bar-chart-container">
                        @foreach($pendidikan as $pd)
                        @php 
                            $pct = $maxPendidikan > 0 ? round($pd->jumlah / $maxPendidikan * 100) : 0; 
                            $pctVal = $total > 0 ? round($pd->jumlah / $total * 100, 1) : 0;
                        @endphp
                        <div class="bar-group" onclick="toggleTooltip(event, '{{ $pd->pendidikan }}: {{ number_format($pd->jumlah) }} Jiwa ({{ $pctVal }}%)')" onmouseenter="showTooltip(event, '{{ $pd->pendidikan }}: {{ number_format($pd->jumlah) }} Jiwa ({{ $pctVal }}%)')" onmousemove="moveTooltip(event)" onmouseleave="hideTooltip()">
                            <div class="bar" style="height: {{ max($pct, 5) }}%;"></div>
                            <span class="bar-label">{{ Str::limit($pd->pendidikan, 35) }}</span>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p style="color:#94a3b8;text-align:center;padding:2rem;">Belum ada data pendidikan.</p>
                    @endif
                </div>

                <!-- Jenis Pekerjaan Utama -->
                <div class="chart-box work-box">
                    <h4 class="box-title">Jenis Pekerjaan Utama</h4>
                    @php
                    $totalPekerjaan = $pekerjaanRaw->sum('jumlah');
                    $dotColors = ['dot-primary','dot-green','dot-lightgreen','dot-gray','dot-orange','dot-blue'];
                    @endphp
                    <ul class="work-list">
                        @forelse($pekerjaanRaw as $i => $p)
                        @php $pct = $totalPekerjaan > 0 ? round($p->jumlah / $totalPekerjaan * 100) : 0; @endphp
                        <li>
                            <div class="work-label">
                                {{ ucfirst($p->pekerjaan) }}
                            </div>
                            <span class="work-value">{{ $pct }}%</span>
                        </li>
                        @empty
                        <li style="color:#94a3b8;justify-content:center;">Belum ada data pekerjaan.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <!-- Distribusi Agama -->
            @if($agama->count() > 0)
            <div class="chart-box" style="margin-top:24px;">
                <h4 class="box-title">Distribusi Agama</h4>
                @php $totalAgama = $agama->sum('jumlah'); @endphp
                <div class="horizontal-bars">
                    @foreach($agama as $ag)
                    @php $pct = $totalAgama > 0 ? round($ag->jumlah / $totalAgama * 100) : 0; @endphp
                    <div class="hbar-group" onclick="toggleTooltip(event, '{{ $ag->agama }}: {{ number_format($ag->jumlah) }} Jiwa ({{ $pct }}%)')" onmouseenter="showTooltip(event, '{{ $ag->agama }}: {{ number_format($ag->jumlah) }} Jiwa ({{ $pct }}%)')" onmousemove="moveTooltip(event)" onmouseleave="hideTooltip()">
                        <div class="hbar-label">
                            <span>{{ $ag->agama }}</span>
                            <span>{{ number_format($ag->jumlah) }} Jiwa ({{ $pct }}%)</span>
                        </div>
                        <div class="hbar-track">
                            <div class="hbar-fill fill-green" style="width: {{ $pct }}%;"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </section>

    <!-- ==================== TABLE DATA RT/RW ==================== -->
    <section class="table-section">
        <div class="container">
            <div class="table-header-row">
                <div class="table-titles">
                    <h2 class="section-title">Data Berdasarkan RW</h2>
                    <p class="section-subtitle">Distribusi sebaran penduduk per wilayah administrasi.</p>
                </div>
            </div>
            <div class="table-responsive">
                <div class="overflow-x-auto w-full">
<table class="data-table min-w-[700px] md:min-w-[900px] w-full">
                    <thead>
                        <tr>
                            <th>Nama RW</th>
                            <th>Jumlah RT</th>
                            <th>Laki-laki</th>
                            <th>Perempuan</th>
                            <th>Total Jiwa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($perRw as $rw)
                        <tr>
                            <td><strong>RW {{ str_pad($rw->rw, 2, '0', STR_PAD_LEFT) }}</strong></td>
                            <td>{{ $rw->jumlah_rt }} RT</td>
                            <td>{{ number_format($rw->laki) }}</td>
                            <td>{{ number_format($rw->perempuan) }}</td>
                            <td class="text-green fw-bold">{{ number_format($rw->total) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align:center;color:#94a3b8;padding:2rem;">
                                Belum ada data wilayah.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
</div>
            </div>
        </div>
    </section>

    @include('website.component.footer')
    @include('website.component.chatbot')

    <div class="stat-tooltip" id="statTooltip"></div>

    <script>
    const tooltip = document.getElementById('statTooltip');
    let activeTooltipTarget = null;
    
    function showTooltip(event, text) {
        if (event.type === 'touchstart') return;
        if (activeTooltipTarget && activeTooltipTarget !== event.currentTarget) return;
        tooltip.textContent = text;
        tooltip.classList.add('active');
        moveTooltip(event);
    }

    function toggleTooltip(event, text) {
        event.stopPropagation();
        if (activeTooltipTarget === event.currentTarget) {
            hideTooltip(true);
            activeTooltipTarget = null;
        } else {
            activeTooltipTarget = event.currentTarget;
            tooltip.textContent = text;
            tooltip.classList.add('active');
            
            const rect = event.currentTarget.getBoundingClientRect();
            tooltip.style.left = (rect.left + rect.width / 2 + window.scrollX) + 'px';
            tooltip.style.top = (rect.top + window.scrollY) + 'px';
        }
    }

    function moveTooltip(event) {
        if (activeTooltipTarget) return;
        if (event.pageX && event.pageY) {
            tooltip.style.left = event.pageX + 'px';
            tooltip.style.top = event.pageY + 'px';
        }
    }

    function hideTooltip(force = false) {
        if (activeTooltipTarget && !force) return;
        tooltip.classList.remove('active');
    }

    document.addEventListener('click', function() {
        if (activeTooltipTarget) {
            hideTooltip(true);
            activeTooltipTarget = null;
        }
    });

    function handleDonutHover(event) {
        const rect = event.currentTarget.getBoundingClientRect();
        const centerX = rect.left + rect.width / 2;
        const centerY = rect.top + rect.height / 2;
        const dx = event.clientX - centerX;
        const dy = event.clientY - centerY;
        
        let angle = Math.atan2(dy, dx) * (180 / Math.PI);
        angle += 90;
        if (angle < 0) angle += 360;
        
        const pct = (angle / 360) * 100;
        const pctLaki = parseFloat(event.currentTarget.getAttribute('data-laki'));
        const pctPerempuan = parseFloat(event.currentTarget.getAttribute('data-perempuan'));
        
        const donutPct   = document.getElementById('donutPct');
        const donutLabel = document.getElementById('donutLabel');

        let tooltipText = '';
        if (pct <= pctLaki) {
            tooltipText = `${pctLaki}% Laki-laki`;
            if (donutPct) donutPct.textContent = pctLaki + '%';
            if (donutLabel) donutLabel.textContent = 'LAKI-LAKI';
        } else {
            tooltipText = `${pctPerempuan}% Perempuan`;
            if (donutPct) donutPct.textContent = pctPerempuan + '%';
            if (donutLabel) donutLabel.textContent = 'PEREMPUAN';
        }
        
        showTooltip(event, tooltipText);
    }

    function handleDonutClick(event) {
        event.stopPropagation();
        
        // Hide if already active
        if (activeTooltipTarget === event.currentTarget) {
            hideTooltip(true);
            activeTooltipTarget = null;
            return;
        }
        
        activeTooltipTarget = event.currentTarget;
        handleDonutHover(event);
        
        // Ensure tooltip stays active
        tooltip.classList.add('active');
        const rect = event.currentTarget.getBoundingClientRect();
        tooltip.style.left = event.pageX ? event.pageX + 'px' : (rect.left + rect.width / 2 + window.scrollX) + 'px';
        tooltip.style.top = event.pageY ? event.pageY + 'px' : (rect.top + window.scrollY) + 'px';
    }

    function resetDonutCenter(event) {
        hideTooltip();
        const pctLaki      = parseFloat(event.currentTarget.getAttribute('data-laki'));
        const pctPerempuan = parseFloat(event.currentTarget.getAttribute('data-perempuan'));
        const donutPct     = document.getElementById('donutPct');
        const donutLabel   = document.getElementById('donutLabel');
        if (pctLaki >= pctPerempuan) {
            if (donutPct)   donutPct.textContent   = pctLaki + '%';
            if (donutLabel) donutLabel.textContent = 'LAKI-LAKI';
        } else {
            if (donutPct)   donutPct.textContent   = pctPerempuan + '%';
            if (donutLabel) donutLabel.textContent = 'PEREMPUAN';
        }
    }
    </script>
</body>

</html>