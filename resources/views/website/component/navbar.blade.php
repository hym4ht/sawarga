{{--
    ======================================================================
    FILE: website/component/navbar.blade.php
    PERBAIKAN: 
    - Avatar/profil dikeluarkan dari navbar-collapse → berada di luar
      dropdown hamburger, selalu terlihat di sebelah kiri tombol hamburger.
    - Menu navigasi tetap di tengah desktop.
    - Hamburger hanya membuka menu nav links, bukan profil.
    ======================================================================
--}}

<link rel="stylesheet" href="{{ asset('css/navbar.css') }}?v={{ time() }}">

<nav class="navbar sticky top-0 z-[1000] bg-[#f8fafc]/85 backdrop-blur-md border-b border-[#e2e8f0]/80 shadow-[0_4px_30px_rgba(11,19,43,0.03)]">
    <div class="container navbar-container">

        {{-- 1. Logo SAWARGA (Kiri) --}}
        <div class="navbar-logo">
            <a href="{{ url('/') }}">SAWARGA</a>
        </div>

        {{-- 2. Nav Links + Actions (Desktop: flex, Mobile: collapse) --}}
        <div class="navbar-collapse" id="navbarCollapse">
            {{-- Daftar Menu Navigasi (Tengah di Desktop) --}}
            <ul class="navbar-nav">
                <li>
                    <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Beranda</a>
                </li>

                {{-- Dropdown Layanan --}}
                <li class="nav-item-dropdown" id="layananDropdownItem">
                    <a href="#" id="layananToggle" onclick="toggleLayananDropdown(event)"
                       class="{{ (request()->is('layanan-surat') || request()->is('layanan/*')) ? 'active' : '' }}">
                        Layanan&nbsp;<i class="fa-solid fa-chevron-down fa-xs" id="layananChevron"></i>
                    </a>

                    <div class="dropdown-menu" id="layananDropdown">
                        <a href="{{ url('/layanan-surat') }}" class="dropdown-item {{ request()->is('layanan-surat') ? 'dropdown-item-active' : '' }}">
                            <div class="dropdown-item-icon {{ request()->is('layanan-surat') ? 'icon-active' : '' }}">
                                <i class="fa-regular fa-file-lines"></i>
                            </div>
                            <span>Layanan Surat</span>
                        </a>

                        <a href="{{ url('/layanan/pengaduan') }}" class="dropdown-item {{ request()->is('layanan/pengaduan') ? 'dropdown-item-active' : '' }}">
                            <div class="dropdown-item-icon {{ request()->is('layanan/pengaduan') ? 'icon-active' : '' }}">
                                <i class="fa-solid fa-bullhorn"></i>
                            </div>
                            <span>Pengaduan</span>
                        </a>

                        <a href="{{ url('/layanan/posyandu') }}" class="dropdown-item {{ request()->is('layanan/posyandu') ? 'dropdown-item-active' : '' }}">
                            <div class="dropdown-item-icon {{ request()->is('layanan/posyandu') ? 'icon-active' : '' }}">
                                <i class="fa-solid fa-kit-medical"></i>
                            </div>
                            <span>Posyandu</span>
                        </a>
                    </div>
                </li>

                <li>
                    <a href="{{ url('/statistik') }}" class="{{ request()->is('statistik') ? 'active' : '' }}">Statistik</a>
                </li>
                <li>
                    <a href="{{ url('/umkm') }}" class="{{ request()->is('umkm') ? 'active' : '' }}">UMKM</a>
                </li>
                <li>
                    <a href="{{ url('/berita') }}" class="{{ request()->is('berita') ? 'active' : '' }}">Berita</a>
                </li>
                <li>
                    <a href="{{ url('/galeri') }}" class="{{ request()->is('galeri') ? 'active' : '' }}">Galeri</a>
                </li>
            </ul>
        </div>

        {{-- 3. Bagian kanan: Profil/Login + Hamburger --}}
        {{-- Avatar & Login SELALU tampil (tidak masuk ke dalam collapse) --}}
        <div class="navbar-right-fixed">

            @auth
                {{-- Avatar Profil (selalu tampil di kanan, di samping hamburger) --}}
                <div class="profile-wrapper" id="profileWrapper">
                    <button class="profile-trigger" id="profileTrigger" onclick="toggleProfileDropdown(event)" aria-label="Menu Profil">
                        <span class="profile-name">{{ explode(' ', Auth::user()->name)[0] }}</span>
                        <div class="profile-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                    </button>

                    <div class="profile-dropdown" id="profileDropdown">
                        <div class="profile-dropdown-header">
                            <span class="pd-greeting">Selamat datang,</span>
                            <strong class="pd-name">{{ Auth::user()->name }}</strong>{{-- nama lengkap di dropdown header --}}
                        </div>
                        <div class="profile-dropdown-divider"></div>

                        <a href="{{ route('user.dashboard') }}" class="pd-item">
                            <i class="fa-solid fa-house"></i>
                            <span>Dashboard</span>
                        </a>
                        <a href="{{ url('/user/profile') }}" class="pd-item">
                            <i class="fa-regular fa-user"></i>
                            <span>Profil</span>
                        </a>

                        <div class="profile-dropdown-divider"></div>

                        <form action="{{ route('logout') }}" method="POST" id="logoutForm">
                            @csrf
                            <button type="submit" class="pd-item pd-item-logout">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            @else
                {{-- Tombol Masuk (belum login) --}}
                <a href="{{ url('/login') }}" class="btn btn-primary btn-masuk">Masuk</a>
            @endauth

            {{-- Tombol Hamburger (hanya muncul di mobile, di sebelah kanan profil/login) --}}
            <button class="mobile-menu-toggle" id="mobileMenuToggle" onclick="toggleMobileMenu()" aria-label="Buka Menu">
                <i class="fa-solid fa-bars"></i>
            </button>

        </div>

    </div>
</nav>

{{-- ==================== SCRIPT JAVASCRIPT ==================== --}}
<script>
    /* ── 1. Toggle Hamburger Menu (Responsif) ── */
    function toggleMobileMenu() {
        var collapse = document.getElementById('navbarCollapse');
        var toggleIcon = document.querySelector('#mobileMenuToggle i');
        
        collapse.classList.toggle('active');
        
        if(collapse.classList.contains('active')) {
            toggleIcon.classList.remove('fa-bars');
            toggleIcon.classList.add('fa-xmark');
        } else {
            toggleIcon.classList.remove('fa-xmark');
            toggleIcon.classList.add('fa-bars');
        }
    }

    /* ── 2. Toggle Layanan Dropdown ── */
    function toggleLayananDropdown(e) {
        e.preventDefault();
        var dropdown = document.getElementById('layananDropdown');
        var chevron  = document.getElementById('layananChevron');
        var isOpen   = dropdown.classList.contains('open');
        
        dropdown.classList.remove('open');
        chevron.style.transform = 'rotate(0deg)';
        
        if (!isOpen) {
            dropdown.classList.add('open');
            chevron.style.transform = 'rotate(180deg)';
        }
    }

    /* ── 3. Toggle Profile Dropdown ── */
    function toggleProfileDropdown(e) {
        e.stopPropagation();
        var dropdown = document.getElementById('profileDropdown');
        if (dropdown) dropdown.classList.toggle('open');
    }

    /* ── 4. Tutup Dropdown jika klik di luar area ── */
    document.addEventListener('click', function (e) {
        // Layanan
        var layananItem = document.getElementById('layananDropdownItem');
        if (layananItem && !layananItem.contains(e.target)) {
            var ld = document.getElementById('layananDropdown');
            var lc = document.getElementById('layananChevron');
            if (ld) ld.classList.remove('open');
            if (lc) lc.style.transform = 'rotate(0deg)';
        }
        
        // Profile
        var profileWrapper = document.getElementById('profileWrapper');
        if (profileWrapper && !profileWrapper.contains(e.target)) {
            var pd = document.getElementById('profileDropdown');
            if (pd) pd.classList.remove('open');
        }
    });
</script>