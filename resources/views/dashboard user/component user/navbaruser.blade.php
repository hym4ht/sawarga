{{-- 
    ======================================================================
    FILE: navbaruser.blade.php (Atau nama file komponen navbar user kamu)
    KETERANGAN: 
    - Menambahkan tombol mobile-toggle (Hamburger) untuk HP.
    - Mengelompokkan tombol user dan hamburger agar rapi di kanan.
    - Semua fitur link & pengecekan active tetap utuh.
    ======================================================================
--}}

<link rel="stylesheet" href="{{ asset('css/user/navbaruser.css') }}?v={{ time() }}">

<nav class="dash-navbar sticky top-0 z-[1000] bg-white/85 backdrop-blur-md border-b border-[#e2e8f0]/80 shadow-[0_4px_30px_rgba(11,19,43,0.03)] w-full">
    <div class="dash-nav-container mx-auto max-w-[1200px] w-full px-8 md:px-16 lg:px-24">
        
        {{-- 1. Logo --}}
        <div class="dash-logo">
            <a href="{{ url('/') }}">SAWARGA</a>
        </div>

        {{-- 2. Menu Navigasi Tengah (Akan tersembunyi di HP) --}}
        <ul class="dash-nav-links" id="dashNavLinks">
            <li><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Beranda</a></li>
            <li><a href="{{ url('/user/dashboard') }}" class="{{ request()->is('user/dashboard') ? 'active' : '' }}">Dashboard</a></li>
            <li><a href="{{ url('/user/surat') }}" class="{{ request()->is('user/surat') || request()->is('user/buatsurat') || request()->is('user/detailsurat/*') ? 'active' : '' }}">Surat Saya</a></li>
            <li><a href="{{ url('/user/pengaduan') }}" class="{{ request()->is('user/pengaduan') ? 'active' : '' }}">Pengaduan</a></li>
            <li><a href="{{ url('/user/umkm') }}" class="{{ request()->is('user/umkm') || request()->is('user/umkm/*') ? 'active' : '' }}">UMKM</a></li>
        </ul>

        {{-- 3. Aksi Kanan (User Profil & Tombol Hamburger HP) --}}
        <div class="dash-right-actions">
            
            {{-- Dropdown Profil User --}}
            <div class="dash-user-wrapper">
                <div class="dash-user" onclick="toggleUserDropdown(event)">
                    <div class="user-name">{{ explode(' ', Auth::user()->name ?? 'Budi Santoso')[0] }}</div>
                    <div class="user-avatar-text">{{ strtoupper(substr(Auth::user()->name ?? 'User', 0, 1)) }}</div>
                </div>
                <div class="user-dropdown" id="userDropdown">
                    <a href="{{ url('/user/profile') }}" class="dropdown-item">
                        <i class="fa-regular fa-user"></i> Profile
                    </a>
                    <div class="dropdown-divider"></div>
                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="dropdown-item text-red" style="width: 100%; border: none; background: none; text-align: left; cursor: pointer;">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i> Log Out
                        </button>
                    </form>
                </div>
            </div>

            {{-- Tombol Hamburger Khusus Layar HP --}}
            <button class="dash-mobile-toggle" id="dashMobileToggle" onclick="toggleDashMenu()" aria-label="Menu Navigasi">
                <i class="fa-solid fa-bars"></i>
            </button>

        </div>
    </div>
</nav>

{{-- ==================== SCRIPT JAVASCRIPT ==================== --}}
<script>
    /* ── Toggle Menu Navigasi di Layar HP ── */
    function toggleDashMenu() {
        var menu = document.getElementById('dashNavLinks');
        var icon = document.querySelector('#dashMobileToggle i');
        
        menu.classList.toggle('active');
        
        // Ganti ikon garis tiga jadi silang saat menu terbuka
        if(menu.classList.contains('active')) {
            icon.classList.remove('fa-bars');
            icon.classList.add('fa-xmark');
        } else {
            icon.classList.remove('fa-xmark');
            icon.classList.add('fa-bars');
        }
    }

    /* ── Toggle Dropdown User Profil ── */
    function toggleUserDropdown(event) {
        event.stopPropagation(); // Mencegah bentrok dengan klik di luar
        var dropdown = document.getElementById('userDropdown');
        if (dropdown) dropdown.classList.toggle('show');
    }

    /* ── Menutup menu jika klik di sembarang tempat ── */
    window.onclick = function (event) {
        // Tutup User Dropdown
        if (!event.target.closest('.dash-user-wrapper')) {
            var dropdowns = document.getElementsByClassName("user-dropdown");
            for (var i = 0; i < dropdowns.length; i++) {
                var openDropdown = dropdowns[i];
                if (openDropdown.classList.contains('show')) {
                    openDropdown.classList.remove('show');
                }
            }
        }
        
        // Tutup Hamburger Menu jika klik di luar area navbar
        if (!event.target.closest('.dash-navbar')) {
            var menu = document.getElementById('dashNavLinks');
            var icon = document.querySelector('#dashMobileToggle i');
            if (menu && menu.classList.contains('active')) {
                menu.classList.remove('active');
                icon.classList.remove('fa-xmark');
                icon.classList.add('fa-bars');
            }
        }
    }
</script>