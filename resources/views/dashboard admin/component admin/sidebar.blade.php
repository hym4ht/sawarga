{{--
==================== ADMIN SIDEBAR COMPONENT ====================
File : dashboard admin/component admin/sidebar.blade.php
Disertakan ke halaman admin via: @include('dashboard admin.component admin.sidebar')
CSS : public/css/dashboard admin/sidebar.css (di-load otomatis di sini)
Active : Atur class 'active' via $activeMenu yang dioper dari halaman
Contoh: @include('...sidebar', ['activeMenu' => 'dashboard'])
PENTING : Hanya berisi <aside> sidebar saja.
    Top Header Bar ada di halaman induk, di dalam .main-wrapper
    --}}

    <link rel="stylesheet" href="{{ asset('css/dashboard admin/sidebar.css') }}">

    <!-- ===================== SIDEBAR ===================== -->
    <aside class="sidebar" id="sidebar">

        <!-- Logo -->
        <div class="sidebar-logo">
            <div class="logo-text">
                <span class="logo-name">SAWARGA</span>
                <span class="logo-sub">Dashboard Admin</span>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="sidebar-nav">

            <a href="{{ url('/admin/dashboard') }}"
                class="nav-item {{ ($activeMenu ?? '') === 'dashboard' ? 'active' : '' }}" id="nav-dashboard">
                <span class="nav-icon"><i class="fa-solid fa-table-columns"></i></span>
                <span class="nav-label">Dashboard</span>
                <span class="nav-active-bar"></span>
            </a>

            {{-- ── Accordion: Manajemen Konten ── --}}
            @if(session('admin_role') === 'Super Admin')
            @php $kontenOpen = in_array($activeMenu ?? '', ['beranda', 'kontak']); @endphp
            <div class="nav-accordion {{ $kontenOpen ? 'open' : '' }}" id="acc-konten">
                <button class="nav-item nav-acc-toggle {{ $kontenOpen ? 'active' : '' }}"
                    onclick="toggleAcc('acc-konten')">
                    <span class="nav-icon"><i class="fa-solid fa-layer-group"></i></span>
                    <span class="nav-label">Manajemen Konten</span>
                    <span class="nav-chevron"><i class="fa-solid fa-chevron-down"></i></span>
                </button>
                <div class="nav-sub">
                    <a href="{{ route('admin.konten.beranda') }}"
                        class="nav-sub-item {{ ($activeMenu ?? '') === 'beranda' ? 'active' : '' }}">
                        Beranda
                    </a>
                    <a href="{{ route('admin.konten.kontak') }}"
                        class="nav-sub-item {{ ($activeMenu ?? '') === 'kontak' ? 'active' : '' }}">
                        Kontak
                    </a>
                </div>
            </div>
            @endif

            {{-- ── Accordion: Layanan Surat ── --}}
            @php $suratOpen = in_array($activeMenu ?? '', ['datasurat', 'jenissurat']); @endphp
            <div class="nav-accordion {{ $suratOpen ? 'open' : '' }}" id="acc-surat">
                <button class="nav-item nav-acc-toggle {{ $suratOpen ? 'active' : '' }}"
                    onclick="toggleAcc('acc-surat')">
                    <span class="nav-icon"><i class="fa-regular fa-file-lines"></i></span>
                    <span class="nav-label">Layanan Surat</span>
                    <span class="nav-chevron"><i class="fa-solid fa-chevron-down"></i></span>
                </button>
                <div class="nav-sub">
                    <a href="{{ url('/admin/surat/data') }}"
                        class="nav-sub-item {{ ($activeMenu ?? '') === 'datasurat' ? 'active' : '' }}">
                        Data Pengajuan
                    </a>
                    <a href="{{ url('/admin/surat/jenis') }}"
                        class="nav-sub-item {{ ($activeMenu ?? '') === 'jenissurat' ? 'active' : '' }}">
                        Jenis Surat
                    </a>
                </div>
            </div>

            <a href="{{ url('/admin/pengaduan') }}"
                class="nav-item {{ ($activeMenu ?? '') === 'pengaduan' ? 'active' : '' }}" id="nav-pengaduan">
                <span class="nav-icon"><i class="fa-solid fa-bullhorn"></i></span>
                <span class="nav-label">Pengaduan</span>
                <span class="nav-active-bar"></span>
            </a>

            {{-- ── Accordion: Posyandu ── --}}
            @php $posyanduOpen = in_array($activeMenu ?? '', ['jadwalposyandu', 'unitposyandu']); @endphp
            <div class="nav-accordion {{ $posyanduOpen ? 'open' : '' }}" id="acc-posyandu">
                <button class="nav-item nav-acc-toggle {{ $posyanduOpen ? 'active' : '' }}"
                    onclick="toggleAcc('acc-posyandu')">
                    <span class="nav-icon"><i class="fa-solid fa-kit-medical"></i></span>
                    <span class="nav-label">Posyandu</span>
                    <span class="nav-chevron"><i class="fa-solid fa-chevron-down"></i></span>
                </button>
                <div class="nav-sub">
                    <a href="{{ url('/admin/posyandu/jadwal') }}"
                        class="nav-sub-item {{ ($activeMenu ?? '') === 'jadwalposyandu' ? 'active' : '' }}">
                        Jadwal Kegiatan
                    </a>
                    <a href="{{ url('/admin/posyandu/unit') }}"
                        class="nav-sub-item {{ ($activeMenu ?? '') === 'unitposyandu' ? 'active' : '' }}">
                        Unit Posyandu
                    </a>
                </div>
            </div>

            {{-- ── Accordion: Statistik (Data Penduduk) ── --}}
            @php $statistikOpen = in_array($activeMenu ?? '', ['penduduk', 'penduduk_tambah']); @endphp
            <div class="nav-accordion {{ $statistikOpen ? 'open' : '' }}" id="acc-statistik">
                <button class="nav-item nav-acc-toggle {{ $statistikOpen ? 'active' : '' }}"
                    onclick="toggleAcc('acc-statistik')">
                    <span class="nav-icon"><i class="fa-solid fa-users-viewfinder"></i></span>
                    <span class="nav-label">Statistik</span>
                    <span class="nav-chevron"><i class="fa-solid fa-chevron-down"></i></span>
                </button>
                <div class="nav-sub">
                    <a href="{{ url('/admin/penduduk') }}"
                        class="nav-sub-item {{ ($activeMenu ?? '') === 'penduduk' ? 'active' : '' }}">
                        Data Penduduk
                    </a>
                    <a href="{{ url('/admin/penduduk/tambah') }}"
                        class="nav-sub-item {{ ($activeMenu ?? '') === 'penduduk_tambah' ? 'active' : '' }}">
                        Tambah Penduduk
                    </a>
                </div>
            </div>

            <a href="{{ url('/admin/umkm') }}" class="nav-item {{ ($activeMenu ?? '') === 'umkm' ? 'active' : '' }}"
                id="nav-umkm">
                <span class="nav-icon"><i class="fa-solid fa-store"></i></span>
                <span class="nav-label">UMKM</span>
                <span class="nav-active-bar"></span>
            </a>

            <a href="{{ url('/admin/berita') }}"
                class="nav-item {{ in_array($activeMenu ?? '', ['berita', 'databerita']) ? 'active' : '' }}"
                id="nav-berita">
                <span class="nav-icon"><i class="fa-regular fa-newspaper"></i></span>
                <span class="nav-label">Berita</span>
                <span class="nav-active-bar"></span>
            </a>

            @if(session('admin_role') === 'Super Admin')
            <a href="{{ url('/admin/galeri') }}" class="nav-item {{ ($activeMenu ?? '') === 'galeri' ? 'active' : '' }}"
                id="nav-galeri">
                <span class="nav-icon"><i class="fa-regular fa-image"></i></span>
                <span class="nav-label">Galeri</span>
                <span class="nav-active-bar"></span>
            </a>
            @endif

            {{-- ── Accordion: Chatbot ── --}}
            @if(session('admin_role') === 'Super Admin')
            @php $chatbotOpen = in_array($activeMenu ?? '', ['datachatbot', 'chatbotsetting']); @endphp
            <div class="nav-accordion {{ $chatbotOpen ? 'open' : '' }}" id="acc-chatbot">
                <button class="nav-item nav-acc-toggle {{ $chatbotOpen ? 'active' : '' }}"
                    onclick="toggleAcc('acc-chatbot')">
                    <span class="nav-icon"><i class="fa-solid fa-robot"></i></span>
                    <span class="nav-label">Chatbot</span>
                    <span class="nav-chevron"><i class="fa-solid fa-chevron-down"></i></span>
                </button>
                <div class="nav-sub">
                    <a href="{{ url('/admin/chatbot/data') }}"
                        class="nav-sub-item {{ ($activeMenu ?? '') === 'datachatbot' ? 'active' : '' }}">
                        Data Chatbot
                    </a>
                    <a href="{{ url('/admin/chatbot/setting') }}"
                        class="nav-sub-item {{ ($activeMenu ?? '') === 'chatbotsetting' ? 'active' : '' }}">
                        Setting Chatbot
                    </a>
                </div>
            </div>

            <a href="{{ url('/admin/kategori') }}"
                class="nav-item {{ ($activeMenu ?? '') === 'kategori' ? 'active' : '' }}" id="nav-kategori">
                <span class="nav-icon"><i class="fa-solid fa-border-all"></i></span>
                <span class="nav-label">Kategori</span>
                <span class="nav-active-bar"></span>
            </a>

            {{-- ── Manajemen Admin ── --}}
            <a href="{{ route('admin.manajemen.data') }}"
                class="nav-item {{ in_array($activeMenu ?? '', ['dataadmin', 'tambahadmin']) ? 'active' : '' }}" id="nav-admin">
                <span class="nav-icon"><i class="fa-solid fa-user-shield"></i></span>
                <span class="nav-label">Manajemen Admin</span>
                <span class="nav-active-bar"></span>
            </a>
            @endif

        </nav>

    </aside>