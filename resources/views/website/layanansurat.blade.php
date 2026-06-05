<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Surat - SAWARGA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Using the specific CSS file as requested -->
    <link rel="stylesheet" href="{{ asset('css/layanan.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    {{-- ==================== NAVBAR ==================== --}}
    @include('website.component.navbar')

    <!-- ==================== HERO LAYANAN ==================== -->
    <section class="hero-layanan">
        <div class="container hero-layanan-container">
            <h1 class="hero-title">Katalog Layanan Surat Digital<br>Desa Bogares Lor</h1>
            <p class="hero-subtitle">
                Informasi persyaratan dan prosedur pengajuan surat secara mandiri.<br>
            </p>
            <div class="search-box">
                <i class="fa-solid fa-search"></i>
                <input type="text" id="searchInput" placeholder="Cari jenis surat (contoh: Domisili, SKU...)">
            </div>
        </div>
    </section>

    <!-- ==================== PROSEDUR PENGAJUAN ==================== -->
    <section class="prosedur">
        <div class="container">
            <h2 class="section-title text-center">Prosedur Pengajuan</h2>
            <div class="underline-center"></div>

            <div class="prosedur-steps">
                <!-- Step 1 -->
                <div class="step">
                    <div class="step-icon">
                        <i class="fa-solid fa-right-to-bracket"></i>
                    </div>
                    <h4 class="step-title">Login</h4>
                    <p class="step-desc">Masuk ke akun Anda.</p>
                </div>
                <div class="step-line"></div>
                <!-- Step 2 -->
                <div class="step">
                    <div class="step-icon">
                        <i class="fa-regular fa-file-lines"></i>
                    </div>
                    <h4 class="step-title">Pilih Surat</h4>
                    <p class="step-desc">Pilih jenis layanan yang dibutuhkan.</p>
                </div>
                <div class="step-line"></div>
                <!-- Step 3 -->
                <div class="step">
                    <div class="step-icon">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                    </div>
                    <h4 class="step-title">Upload Berkas</h4>
                    <p class="step-desc">Unggah dokumen persyaratan.</p>
                </div>
                <div class="step-line"></div>
                <!-- Step 4 -->
                <div class="step">
                    <div class="step-icon">
                        <i class="fa-regular fa-circle-check"></i>
                    </div>
                    <h4 class="step-title">Ambil Surat</h4>
                    <p class="step-desc">Surat diproses dan siap diambil.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== DAFTAR LAYANAN TERSEDIA ==================== -->
    <section class="daftar-layanan">
        <div class="container">
            <div class="text-center mb-50">
                <h2 class="section-title">Daftar Layanan Tersedia</h2>
                <p class="section-subtitle">Pilih jenis surat sesuai kebutuhan anda.</p>
            </div>

            <div class="layanan-grid">
                @php
                    $jenisSurats = \App\Models\JenisSurat::where('is_active', true)->orderBy('urutan')->paginate(6);
                @endphp
                @foreach($jenisSurats as $js)
                    <div class="layanan-card">
                        <div class="layanan-card-header">
                            <div class="icon-box"><i class="fa-solid fa-file-lines"></i></div>
                            <span class="badge">KODE: {{ $js->kode_surat }}</span>
                        </div>
                        <h3 class="card-title">{{ $js->nama_surat }}</h3>
                        <p class="card-desc">{{ Str::limit($js->deskripsi, 100) }}</p>
                        <div class="syarat">
                            <span class="syarat-title">PERSYARATAN:</span>
                            <ul>
                                @if(is_array($js->dokumen_wajib) && count($js->dokumen_wajib) > 0)
                                    @foreach($js->dokumen_wajib as $dok)
                                        <li><i class="fa-solid fa-circle-check text-green"></i> {{ $dok }}</li>
                                    @endforeach
                                @else
                                    <li><i class="fa-solid fa-circle-check text-green"></i> Mengisi form lengkap</li>
                                @endif
                            </ul>
                        </div>
                        @auth
                            <button class="btn btn-primary w-100"
                                onclick="window.location='{{ url('/user/surat/buat?jenis=') }}{{ $js->id }}'">Ajukan Surat</button>
                        @else
                            <button class="btn btn-primary w-100" onclick="showAuthModal()">Ajukan Surat</button>
                        @endauth
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="pagination-wrapper">
                <span class="pagination-info">Menampilkan {{ $jenisSurats->firstItem() ?? 0 }}-{{ $jenisSurats->lastItem() ?? 0 }} dari total {{ $jenisSurats->total() }} layanan</span>
                <div class="pagination">
                    {{-- Prev --}}
                    @if($jenisSurats->onFirstPage())
                        <button class="page-btn" disabled><i class="fa-solid fa-chevron-left"></i></button>
                    @else
                        <a href="{{ $jenisSurats->previousPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-left"></i></a>
                    @endif

                    {{-- Angka halaman --}}
                    @foreach($jenisSurats->getUrlRange(1, $jenisSurats->lastPage()) as $page => $url)
                        @if($page == $jenisSurats->currentPage())
                            <button class="page-btn active">{{ $page }}</button>
                        @else
                            <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                        @endif
                    @endforeach

                    {{-- Next --}}
                    @if($jenisSurats->hasMorePages())
                        <a href="{{ $jenisSurats->nextPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-right"></i></a>
                    @else
                        <button class="page-btn" disabled><i class="fa-solid fa-chevron-right"></i></button>
                    @endif
                </div>
            </div>
        </div>
    </section>
    {{-- ==================== FOOTER ==================== --}}
    @include('website.component.footer')
    @include('website.component.chatbot')

    @include('website.component.auth-modal')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('searchInput');
            const cards = document.querySelectorAll('.layanan-card');
            const paginationInfo = document.querySelector('.pagination-info');
            const totalCount = cards.length;

            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    const query = this.value.toLowerCase().trim();
                    let visibleCount = 0;

                    cards.forEach(card => {
                        const title = card.querySelector('.card-title').textContent.toLowerCase();
                        const desc = card.querySelector('.card-desc').textContent.toLowerCase();

                        if (title.includes(query) || desc.includes(query)) {
                            card.style.display = '';
                            visibleCount++;
                        } else {
                            card.style.display = 'none';
                        }
                    });

                    if (paginationInfo) {
                        if (query === '') {
                            paginationInfo.textContent = `Menampilkan ${totalCount} layanan tersedia`;
                        } else {
                            paginationInfo.textContent = `Menemukan ${visibleCount} dari ${totalCount} layanan`;
                        }
                    }
                });
            }
        });
    </script>
</body>

</html>