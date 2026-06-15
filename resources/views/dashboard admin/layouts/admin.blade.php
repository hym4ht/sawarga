<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - SAWARGA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- Base admin CSS (layout, stat cards, dll) --}}
    <link rel="stylesheet" href="{{ asset('css/dashboard admin/dashboardadmin.css') }}">

    {{-- Tailwind CSS & Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Page-specific CSS --}}
    @yield('css')
</head>

<body>

    <div class="admin-layout">

        {{-- ===== SIDEBAR (shared component) ===== --}}
        @include('dashboard admin/component admin/sidebar', ['activeMenu' => $activeMenu ?? ''])

        {{-- ===== MAIN WRAPPER ===== --}}
        <div class="main-wrapper">

            {{-- ===== TOP HEADER (shared) ===== --}}
            <header class="top-header">
                {{-- Hamburger toggle (mobile only) --}}
                <button class="btn-sidebar-toggle" id="btnSidebarToggle" title="Menu" aria-label="Buka Sidebar">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="header-actions">
                    <div class="header-profile" style="position: relative; user-select: none;">
                        <div onclick="toggleProfileDropdown(event)" class="header-profile-trigger"
                            style="display: flex; align-items: center; gap: 12px; cursor: pointer; padding: 4px 4px 4px 16px; border-radius: 50px; border: 1.5px solid #0f172a; background-color: #ffffff; transition: all 0.2s; box-shadow: 0 4px 12px rgba(15,23,42,0.05);"
                            onmouseover="this.style.boxShadow='0 6px 16px rgba(15,23,42,0.1)'"
                            onmouseout="this.style.boxShadow='0 4px 12px rgba(15,23,42,0.05)'">
                            <span
                                style="font-weight: 700; font-size: 14px; color: #0f172a;">{{ explode(' ', session('admin_name', 'Admin'))[0] }}</span>
                            <div class="header-avatar"
                                style="margin: 0; border: none; width: 36px; height: 36px; border-radius: 50%; background-color: #0f172a; color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 16px;">
                                {{ strtoupper(substr(session('admin_name', 'Admin'), 0, 1)) }}
                            </div>
                        </div>

                        {{-- Dropdown --}}
                        <div id="profileDropdown"
                            style="display: none; position: absolute; top: calc(100% + 10px); right: 0; background: #fff; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1); border: 1px solid #e2e8f0; border-radius: 12px; width: 220px; z-index: 100; overflow: hidden;">
                            <a href="{{ route('admin.profil') }}"
                                style="display: flex; align-items: center; padding: 14px 16px; color: #1e293b; text-decoration: none; border-bottom: 1px solid #f1f5f9; transition: background 0.2s;"
                                onmouseover="this.style.background='#f8fafc'"
                                onmouseout="this.style.background='transparent'">
                                <i class="fa-regular fa-user"
                                    style="margin-right: 12px; font-size: 16px; width: 20px; text-align: center; color: #1e293b;"></i>
                                <span style="font-weight: 500; font-size: 15px;">Informasi Profil</span>
                            </a>
                            <form method="POST" action="{{ route('admin.logout') }}" style="margin: 0;">
                                @csrf
                                <button type="submit"
                                    style="display: flex; align-items: center; width: 100%; padding: 14px 16px; color: #dc2626; background: transparent; border: none; cursor: pointer; text-align: left; transition: background 0.2s;"
                                    onmouseover="this.style.background='#fef2f2'"
                                    onmouseout="this.style.background='transparent'">
                                    <i class="fa-solid fa-arrow-right-from-bracket"
                                        style="margin-right: 12px; font-size: 16px; width: 20px; text-align: center;"></i>
                                    <span style="font-weight: 500; font-size: 15px;">Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            {{-- ===== PAGE CONTENT (diisi oleh masing-masing halaman) ===== --}}
            <main class="page-body">
                @yield('content')
            </main>

        </div>{{-- /main-wrapper --}}

    </div>{{-- /admin-layout --}}

    {{-- Sidebar overlay (mobile) --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- Page-specific scripts --}}
    @stack('scripts')

    <script>
        // ── Mobile Sidebar Toggle ──
        (function () {
            var sidebar = document.getElementById('sidebar');
            var overlay = document.getElementById('sidebarOverlay');
            var btnOpen = document.getElementById('btnSidebarToggle');

            function openSidebar() {
                sidebar.classList.add('open');
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
            function closeSidebar() {
                sidebar.classList.remove('open');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }

            if (btnOpen) btnOpen.addEventListener('click', openSidebar);
            if (overlay) overlay.addEventListener('click', closeSidebar);

            // Close on ESC
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeSidebar();
            });

            // On resize: if ≥769 → close mobile sidebar cleanly
            window.addEventListener('resize', function () {
                if (window.innerWidth >= 769) closeSidebar();
            });
        })();

        // ── Sidebar accordion toggle (global for all admin pages) ──
        function toggleAcc(id) {
            document.getElementById(id).classList.toggle('open');
        }

        // ── Profile Dropdown toggle ──
        function toggleProfileDropdown(e) {
            if (e) e.stopPropagation();
            var dropdown = document.getElementById('profileDropdown');
            if (dropdown.style.display === 'none' || dropdown.style.display === '') {
                dropdown.style.display = 'block';
            } else {
                dropdown.style.display = 'none';
            }
        }

        // Tutup dropdown saat klik di luar
        window.addEventListener('click', function (e) {
            var profile = document.querySelector('.header-profile');
            if (profile && !profile.contains(e.target)) {
                var dropdown = document.getElementById('profileDropdown');
                if (dropdown) dropdown.style.display = 'none';
            }
        });
    </script>

</body>

</html>