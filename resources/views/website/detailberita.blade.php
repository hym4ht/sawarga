<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $berita->judul }} - SAWARGA</title>
    <meta name="description" content="{{ Str::limit(strip_tags($berita->konten), 160) }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/detailberita.css') }}">
    
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    @include('website.component.navbar')

<div class="breadcrumb-container">
        <a href="{{ route('berita.index') }}">Berita</a>
        <span style="margin: 0 8px;">›</span>
        <span style="color: #0f172a; font-weight: 600;">{{ Str::limit($berita->judul, 40) }}</span>
    </div>

    <main class="article-wrapper">
        <article class="article-content">
            <span class="badge" style="background-color: #0B132B; color: #ffffff; padding: 6px 12px; border-radius: 6px; font-size: 0.85rem; font-weight: 700; margin-bottom: 15px; display: inline-block;">
                {{ strtoupper(optional($berita->kategori)->nama ?? 'UMUM') }}
            </span>

            <h1 class="article-title" style="font-size: 2.2rem; font-weight: 800; color: #0f172a; margin-bottom: 20px; line-height: 1.3;">
                {{ $berita->judul }}
            </h1>

            <div class="article-meta" style="display: flex; gap: 20px; margin-bottom: 25px; color: #64748b; font-size: 0.95rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 20px;">
                <span style="display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-pen-nib" style="color: #0B132B;"></i> 
                    {{ $berita->admin->username ?? $berita->admin->nama_lengkap ?? 'Admin Desa' }}
                </span>
                <span style="display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-regular fa-calendar" style="color: #0B132B;"></i>
                    {{ $berita->published_at ? $berita->published_at->translatedFormat('d F Y') : $berita->created_at->translatedFormat('d F Y') }}
                </span>
                <span style="display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-regular fa-clock" style="color: #0B132B;"></i> 
                    {{ $berita->estimasi_baca }} Menit Baca
                </span>
            </div>

            @if($berita->foto)
            <figure class="article-figure">
                <img src="{{ Storage::url($berita->foto) }}" alt="{{ $berita->judul }}">
            </figure>
            @endif

            <div class="article-body prose" style="line-height: 1.8; color: #334155; font-size: 1.05rem;">
                {!! $berita->konten !!}
            </div>

            <div class="article-share" style="margin-top: 40px; padding-top: 25px; border-top: 1px solid #e2e8f0;">
                <p style="font-weight: 700; margin-bottom: 15px; color: #0f172a;">Bagikan Berita Ini</p>
                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <a href="https://wa.me/?text={{ urlencode($berita->judul . ' - ' . url()->current()) }}"
                       target="_blank" style="display: inline-flex; align-items: center; gap: 8px; background: #25D366; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600;">
                        <i class="fa-brands fa-whatsapp"></i> WhatsApp
                    </a>
                    <button onclick="copyLink()" style="display: inline-flex; align-items: center; gap: 8px; background: #f1f5f9; color: #475569; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer;">
                        <i class="fa-solid fa-link"></i>
                        <span id="copyBtnText">Salin Link</span>
                    </button>
                </div>
            </div>

            {{-- Tombol Kembali yang dikembalikan --}}
            <a href="{{ route('berita.index') }}" class="back-link-btn">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Seluruh Berita
            </a>

        </article>

        @if($related->count() > 0)
        <section class="related-section" style="margin-top: 60px;">
            <h2 style="margin-bottom: 20px; font-size: 1.5rem; font-weight: 800; color: #0f172a;">Berita Terkait</h2>
            <div class="related-grid">
                @foreach($related as $r)
                <a href="{{ route('berita.show', $r->slug) }}" class="related-card">
                    <div style="aspect-ratio: 16/9; overflow: hidden; position: relative;">
                        @if($r->foto)
                            <img src="{{ Storage::url($r->foto) }}" alt="{{ $r->judul }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <div style="display: flex; align-items: center; justify-content: center; height: 100%; background: #f1f5f9; color: #cbd5e1;"><i class="fa-regular fa-image" style="font-size: 2rem;"></i></div>
                        @endif
                    </div>
                    <div style="padding: 16px; display: flex; flex-direction: column; flex-grow: 1;">
                        <span style="font-size: 0.8rem; color: #64748b; margin-bottom: 8px; display: inline-flex; align-items: center; gap: 4px;">
                            <i class="fa-regular fa-calendar"></i> {{ $r->created_at->translatedFormat('d M Y') }}
                        </span>
                        <h3 style="font-size: 1.05rem; font-weight: 700; color: #0f172a; margin-bottom: 12px; line-height: 1.4;">{{ Str::limit($r->judul, 60) }}</h3>
                        <span style="margin-top: auto; color: #0B132B; font-weight: 600; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 6px;">
                            Baca Selengkapnya <i class="fa-solid fa-arrow-right fa-xs"></i>
                        </span>
                    </div>
                </a>
                @endforeach
            </div>
        </section>
        @endif
    </main>

    @include('website.component.footer')

    <script>
        function copyLink() {
            navigator.clipboard.writeText(window.location.href).then(function () {
                const btn = document.getElementById('copyBtnText');
                btn.textContent = 'Tersalin!';
                setTimeout(function () { btn.textContent = 'Salin Link'; }, 2000);
            });
        }
    </script>
</body>
</html>