<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur Organisasi - SAWARGA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- Main CSS for navbar & footer --}}
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    {{-- Specific CSS for this page --}}
    <link rel="stylesheet" href="{{ asset('css/detailstruktur.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    {{-- ==================== NAVBAR ==================== --}}
    @include('website.component.navbar')

    {{-- ==================== HERO SECTION ==================== --}}
    <section class="ds-hero">
        <div class="ds-hero-content">
            <h1 class="ds-hero-title">Struktur Organisasi Pemerintahan</h1>
            <p class="ds-hero-subtitle">Mengenal lebih dekat para perangkat desa yang bertugas melayani dan membangun kesejahteraan masyarakat Desa Bogares Lor.</p>
        </div>
    </section>

    {{-- ==================== MAIN CONTENT ==================== --}}
    <main class="ds-container">
        
        @if($kepala)
        {{-- KEPALA DESA SECTION --}}
        <div class="ds-kepala-wrapper">
            <div class="ds-card-kepala">
                <img src="{{ $kepala->foto ? Storage::url($kepala->foto) : 'https://i.pravatar.cc/150?img=11' }}" alt="{{ $kepala->nama }}" class="ds-avatar-kepala">
                <h2 class="ds-name-kepala">{{ $kepala->nama }}</h2>
                <div class="ds-title-kepala">{{ $kepala->jabatan }}</div>
            </div>
        </div>

        {{-- CONNECTOR (Only show if there are staffs) --}}
        @if($staffs->count() > 0)
        <div class="ds-connector-vertical"></div>
        <div class="ds-connector-horizontal"></div>
        <div class="ds-connector-vertical"></div>

        {{-- STAFF GRID SECTION --}}
        <div class="ds-staff-grid">
            @foreach($staffs as $staff)
            <div class="ds-card-staff">
                <img src="{{ $staff->foto ? Storage::url($staff->foto) : 'https://i.pravatar.cc/150?img=5' }}" alt="{{ $staff->nama }}" class="ds-avatar-staff">
                <div class="ds-info-staff">
                    <h3 class="ds-name-staff">{{ $staff->nama }}</h3>
                    <span class="ds-title-staff">{{ $staff->jabatan }}</span>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        @else
        {{-- EMPTY STATE --}}
        <div class="ds-empty">
            <i class="fa-solid fa-sitemap"></i>
            <h3>Data Belum Tersedia</h3>
            <p>Struktur organisasi perangkat desa belum ditambahkan oleh administrator.</p>
        </div>
        @endif

    </main>

    {{-- ==================== FOOTER ==================== --}}
    @include('website.component.footer')
    @include('website.component.chatbot')

</body>
</html>
