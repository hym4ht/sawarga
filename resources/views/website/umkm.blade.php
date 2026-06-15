<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMKM Desa - SAWARGA</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="{{ asset('css/umkm.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    {{-- ==================== NAVBAR ==================== --}}
    @include('website.component.navbar')

    <section class="hero-umkm" style="background-image: url('{{ asset('images/umkm1.webp') }}');">
        <div class="hero-overlay"></div>
        <div class="container hero-umkm-container">
            <h1 class="hero-title">
                Dukung Ekonomi Lokal,<br>
                Belanja Produk Desa Bogares Lor
            </h1>
            
            <form action="{{ route('website.umkm') }}" method="GET" class="search-box">
                <i class="fa-solid fa-search"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk, toko, atau kategori...">
                <button type="submit" class="btn-dark">Cari Produk</button>
            </form>
            
            <div class="hero-tags">
                <a href="{{ route('website.umkm', request()->except('kategori')) }}" 
                   class="tag {{ !request('kategori') ? 'active' : '' }}">
                   Semua
                </a>
                @foreach($kategoris as $kategori)
                <a href="{{ route('website.umkm', array_merge(request()->query(), ['kategori' => $kategori->id])) }}" 
                   class="tag {{ request('kategori') == $kategori->id ? 'active' : '' }}">
                   #{{ $kategori->nama }}
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="umkm-content">
        <div class="container">
            
            <main class="products-area">
                <div class="products-grid">
                    @forelse($products as $product)
                    <div class="product-card">
                        <div class="product-image">
                            <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_produk }}">
                            <div class="badges-top">
                                <span class="badge-category"><i class="fa-solid fa-tag"></i> {{ $product->kategori->nama ?? 'UMKM' }}</span>
                                @if($product->status == 'disetujui')
                                <span class="badge-verified"><i class="fa-solid fa-circle-check"></i> Terverifikasi</span>
                                @endif
                            </div>
                        </div>
                        <div class="product-info">
                            <h3 class="product-title">{{ $product->nama_produk }}</h3>
                            <p class="product-location"><i class="fa-solid fa-location-dot"></i> {{ $product->lokasi }}</p>
                            <h4 class="product-price">Rp {{ number_format($product->harga, 0, ',', '.') }}</h4>
                            
                            {{-- BAGIAN TOMBOL YANG SUDAH DIBERSIHKAN DARI INLINE STYLE --}}
                            <div class="product-actions">
                                <a href="{{ $product->wa_link }}" target="_blank" class="btn-action btn-whatsapp">
                                    <i class="fa-brands fa-whatsapp"></i> WhatsApp
                                </a>
                                <a href="{{ route('website.umkm.detail', $product->id) }}" class="btn-action btn-detail">
                                    Detail <i class="fa-solid fa-arrow-right fa-sm"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="empty-state">
                        <i class="fa-solid fa-store-slash"></i>
                        <h3>Belum ada produk UMKM yang tersedia.</h3>
                        <p>Produk UMKM desa akan segera hadir di sini.</p>
                    </div>
                    @endforelse
                </div>

                @if($products->hasPages())
                <div class="pagination-wrapper">
                    <span class="pagination-info">Menampilkan {{ $products->firstItem() }} - {{ $products->lastItem() }} dari {{ $products->total() }} produk</span>
                    <div class="pagination">
                        @if ($products->onFirstPage())
                            <button class="page-btn" disabled><i class="fa-solid fa-chevron-left"></i></button>
                        @else
                            <a href="{{ $products->previousPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-left"></i></a>
                        @endif

                        @foreach ($products->links()->elements as $element)
                            @if (is_string($element))
                                <span class="page-dots">{{ $element }}</span>
                            @endif

                            @if (is_array($element))
                                @foreach ($element as $page => $url)
                                    @if ($page == $products->currentPage())
                                        <button class="page-btn active">{{ $page }}</button>
                                    @else
                                        <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                                    @endif
                                @endforeach
                            @endif
                        @endforeach

                        @if ($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-right"></i></a>
                        @else
                            <button class="page-btn" disabled><i class="fa-solid fa-chevron-right"></i></button>
                        @endif
                    </div>
                </div>
                @endif
            </main>
        </div>
    </section>

    {{-- ==================== FOOTER ==================== --}}
    @include('website.component.footer')
    @include('website.component.chatbot')

</body>
</html>