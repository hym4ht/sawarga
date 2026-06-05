<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail UMKM - SAWARGA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/detailumkm.css') }}?v={{ time() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="umkm-body">

    @include('website.component.navbar')

    <main class="detail-main container" style="margin-top: 32px; margin-bottom: 40px;">

        <div class="breadcrumb-container" style="font-size: 14px; font-family: 'Plus Jakarta Sans', sans-serif;">
            <a href="{{ url('/umkm') }}" style="color: #64748b; text-decoration: none; font-weight: 500; transition: color 0.2s;" onmouseover="this.style.color='#0f172a'" onmouseout="this.style.color='#64748b'">UMKM</a>
            <span style="margin: 0 8px; color: #94a3b8;">›</span>
            <span style="color: #0f172a; font-weight: 600;">{{ Str::limit($product->nama_produk, 40) }}</span>
        </div>

        <section class="product-spotlight">
            <div class="spotlight-image">
                @if($product->gambar)
                    <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_produk }}">
                @else
                    <div class="img-placeholder"><i class="fa-regular fa-image"></i></div>
                @endif
            </div>

            <div class="spotlight-content">
                <div class="product-header">
                    <span class="badge-kategori"><i class="fa-solid fa-tag"></i> {{ strtoupper($product->kategori->nama ?? 'UMKM') }}</span>
                    <h1 class="product-title">{{ $product->nama_produk }}</h1>
                    <p class="product-seller">Oleh: <strong>{{ $product->user->name ?? 'UMKM Desa' }}</strong></p>
                </div>

                <div class="price-box">
                    <span class="price-label">Harga Produk</span>
                    <div class="price-value">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <div>
                            <div class="info-label">STOK</div>
                            <div class="info-value">{{ $product->stock }} unit</div>
                        </div>
                    </div>
                    <div class="info-item">
                        <div>
                            <div class="info-label">WHATSAPP</div>
                            <div class="info-value">{{ $product->no_whatsapp }}</div>
                        </div>
                    </div>
                    <div class="info-item full-width">
                        <div>
                            <div class="info-label">LOKASI PRODUKSI</div>
                            <div class="info-value">{{ $product->lokasi }}</div>
                        </div>
                    </div>
                </div>

                <a href="{{ $product->wa_link }}" class="btn-whatsapp" target="_blank">
                    <i class="fa-brands fa-whatsapp fa-lg"></i> Hubungi Penjual
                </a>
            </div>
        </section>

        <section class="business-description">
            <div class="description-card">
                <h2 class="section-title">Deskripsi Produk</h2>
                <p>{{ $product->deskripsi }}</p>
            </div>
        </section>

        {{-- Terdaftar info --}}
        <div style="display:flex; align-items:center; gap:8px; font-size:13px; color:#64748b; padding-top:8px;">
            <i class="fa-solid fa-clock-rotate-left"></i>
            <span>Terdaftar pada {{ $product->created_at->format('d F Y') }}</span>
        </div>

        @if(isset($related_products) && $related_products->count() > 0)
            <section class="related-umkm">
                <h2 class="section-title">Produk UMKM Lainnya</h2>
                <div class="related-grid">
                    @foreach($related_products as $rel)
                        <a href="{{ route('website.umkm.detail', $rel->id) }}" class="related-card">
                            <div class="related-image">
                                <img src="{{ asset('storage/' . $rel->gambar) }}" alt="{{ $rel->nama_produk }}">
                                <span class="related-badge">{{ $rel->kategori->nama ?? 'UMKM' }}</span>
                            </div>
                            <div class="related-info">
                                <h3 class="related-title">{{ $rel->nama_produk }}</h3>
                                <p class="related-location"><i class="fa-solid fa-location-dot"></i> {{ $rel->lokasi }}</p>
                                <div class="related-price">Rp {{ number_format($rel->harga, 0, ',', '.') }}</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

    </main>

    @include('website.component.chatbot')
    @include('website.component.footer')

</body>

</html>