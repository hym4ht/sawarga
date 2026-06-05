<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita & Informasi - SAWARGA</title>
    <meta name="description" content="Portal berita dan informasi resmi Desa Sawarga. Temukan berita terbaru seputar pembangunan, kesehatan, pendidikan, ekonomi, dan sosial desa.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/berita.css') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    {{-- ==================== NAVBAR ==================== --}}
    @include('website.component.navbar')

    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Portal Berita & Informasi<br>Desa Bogares Lor</h1>
            <p class="page-subtitle">Pusat informasi resmi <br>Masyarakat Desa Bogares Lor</p>
        </div>
    </section>

    <section class="toolbar-section">
        <div class="container toolbar-container">
            <div class="berita-tabs">
                <a href="{{ route('berita.index') }}"
                   class="tab-btn {{ !request('kategori') ? 'active' : '' }}">Semua</a>
                @foreach($kategoris as $k)
                <a href="{{ route('berita.index', ['kategori' => $k->id]) }}"
                   class="tab-btn {{ request('kategori') == $k->id ? 'active' : '' }}">
                   {{ ucfirst($k->nama) }}
                </a>
                @endforeach
            </div>
            <form method="GET" action="{{ route('berita.index') }}" class="berita-search">
                @if(request('kategori'))
                    <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                @endif
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" placeholder="Cari berita..."
                       value="{{ request('search') }}">
            </form>
        </div>
    </section>

    <section class="berita-section">
        <div class="container">
            <div class="news-grid" id="newsGrid">

                @forelse($beritas as $berita)
                <article class="news-card" data-category="{{ optional($berita->kategori)->slug }}">
                    <div class="news-image">
                        @if($berita->foto)
                            <img src="{{ Storage::url($berita->foto) }}" alt="{{ $berita->judul }}">
                        @else
                            <img src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=700&q=80"
                                 alt="{{ $berita->judul }}">
                        @endif
                        <span class="cat-badge">{{ strtoupper(optional($berita->kategori)->nama ?? 'UMUM') }}</span>
                    </div>
                    
                    <div class="news-info">
                        {{-- Meta: Jam & Tanggal --}}
                        <div class="news-meta">
                            <span class="news-meta-item">
                                <i class="fa-regular fa-clock"></i> 
                                <span>{{ $berita->estimasi_baca }} menit baca</span>
                            </span>
                            <span class="news-meta-item">
                                <i class="fa-regular fa-calendar"></i>
                                <span>
                                    {{ $berita->published_at ? $berita->published_at->translatedFormat('d M Y') : $berita->created_at->translatedFormat('d M Y') }}
                                </span>
                            </span>
                        </div>

                        <h3 class="news-title">{{ $berita->judul }}</h3>
                        <p class="news-excerpt">{{ Str::limit(strip_tags($berita->konten), 120) }}</p>
                        
                        {{-- Tombol Read More --}}
                        <div class="news-action">
                            <a href="{{ route('berita.show', $berita->slug) }}" class="news-readmore">
                                Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </article>
                @empty
                <div class="empty-state">
                    <i class="fa-regular fa-newspaper"></i>
                    <h3>Belum ada berita</h3>
                    <p>Belum ada berita yang dipublikasikan saat ini. Silakan kunjungi kembali nanti.</p>
                </div>
                @endforelse

            </div>

            @if($beritas->hasPages())
            <div class="load-more-area">
                {{ $beritas->withQueryString()->links() }}
            </div>
            @endif
        </div>
    </section>

    {{-- ==================== FOOTER ==================== --}}
    @include('website.component.footer')
    @include('website.component.chatbot')
</body>

</html>