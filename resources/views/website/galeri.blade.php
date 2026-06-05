<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri - SAWARGA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/galeri.css') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    {{-- ==================== NAVBAR ==================== --}}
    @include('website.component.navbar')

    <!-- ==================== HERO GALERI ==================== -->
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Portal Galeri & Dokumentasi<br>Desa Bogares Lor</h1>
            <p class="page-subtitle">Pusat dokumentasi pembangunan, budaya, dan <br>kehidupan sosial masyarakat Desa
                Bogares Lor yang terekam secara abadi.</p>
        </div>
    </section>

    <!-- ==================== GALERI DESA SECTION ==================== -->
    <section class="galeri-section">
        <div class="container">


            <!-- Filter Kategori Tabs -->
            <div class="galeri-filter-tabs">
                <a href="{{ url('/galeri') }}" class="filter-tab {{ !request('kategori') ? 'active' : '' }}">
                    Semua
                </a>
                @foreach($kategoris as $k)
                    <a href="{{ url('/galeri') }}?kategori={{ $k->id }}"
                        class="filter-tab {{ request('kategori') == $k->id ? 'active' : '' }}">
                        {{ $k->nama }}
                    </a>
                @endforeach
            </div>

            <!-- Gallery Grid -->
            @if($galeris->count() > 0)
                <div class="gallery-grid">
                    @foreach($galeris as $g)
                        <div class="gallery-card"
                            onclick="openLightbox('{{ asset('storage/' . $g->foto) }}', '{{ addslashes($g->judul) }}')">
                            <img src="{{ asset('storage/' . $g->foto) }}" alt="{{ $g->judul }}" loading="lazy">
                            @if($g->kategori)
                                <span class="cat-badge">{{ strtoupper($g->kategori->nama) }}</span>
                            @endif
                            <div class="card-overlay">
                                <h3 class="card-title">{{ strtoupper($g->judul) }}</h3>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="galeri-empty">
                    <i class="fa-regular fa-image"></i>
                    <p style="font-size:1.1rem; font-weight:600; margin-bottom:8px;">Belum ada foto untuk kategori ini.</p>
                    <p>Admin sedang menyiapkan dokumentasi terbaru. Pantau terus!</p>
                </div>
            @endif

            <!-- Pagination -->
            @if($galeris->hasPages())
                <div class="pagination-wrapper" style="margin-top:40px;">
                    {{ $galeris->links() }}
                </div>
            @endif

        </div>
    </section>

    {{-- ==================== FOOTER ==================== --}}
    @include('website.component.footer')
    @include('website.component.chatbot')

    <!-- Lightbox -->
    <div class="lightbox-overlay" id="lightboxOverlay" onclick="closeLightbox(event)">
        <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
        <img class="lightbox-img" id="lightboxImg" src="" alt="">
        <div class="lightbox-caption" id="lightboxCaption"></div>
    </div>

    <script>
        function openLightbox(src, caption) {
            document.getElementById('lightboxImg').src = src;
            document.getElementById('lightboxCaption').textContent = caption;
            document.getElementById('lightboxOverlay').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        function closeLightbox(e) {
            if (!e || e.target === document.getElementById('lightboxOverlay') || e.target.classList.contains('lightbox-close')) {
                document.getElementById('lightboxOverlay').classList.remove('active');
                document.getElementById('lightboxImg').src = '';
                document.body.style.overflow = '';
            }
        }
        // ESC key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeLightbox({ target: document.getElementById('lightboxOverlay') });
        });
    </script>

</body>

</html>