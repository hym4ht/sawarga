<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($product) ? 'Edit Produk' : 'Tambah Produk Baru' }} - SAWARGA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard/tambahproduk.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    @include('dashboard user.component user.navbaruser')

    <main class="dash-main">

        <div class="page-header">
            @if(isset($product))
            <a href="{{ url('/user/umkm') }}" class="back-link">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke UMKM
            </a>
            <h1>Edit Produk</h1>
            @else
            <a href="{{ url('/user/umkm') }}" class="back-link">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke UMKM
            </a>
            <h1>Tambah Produk Baru</h1>
            @endif
        </div>

        @if($errors->any())
        <div class="alert-danger">
            <i class="fa-solid fa-circle-exclamation"></i>
            <ul style="margin:0; padding-left:1rem;">
                @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- CREATE or EDIT form --}}
        @if(isset($product))
        <form id="produkForm" action="{{ route('user.umkm.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="form-card">
            @csrf @method('PUT')
        @else
        <form id="produkForm" action="{{ route('user.umkm.store') }}" method="POST" enctype="multipart/form-data" class="form-card">
            @csrf
        @endif

            <!-- Section 1: Informasi Dasar -->
            <div class="form-section">
                <div class="section-header">
                    <h2>Informasi Dasar</h2>
                </div>

                <div class="form-row flex flex-col md:flex-row gap-4 md:gap-6 w-full">
                    <div class="form-group">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-input"
                               placeholder="Contoh: Keripik Tempe Organik" required
                               value="{{ old('nama_produk', $product->nama_produk ?? '') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kategori Produk</label>
                        <select name="kategori_id" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($kategoris ?? [] as $k)
                            <option value="{{ $k->id }}"
                                {{ old('kategori_id', $product->kategori_id ?? '') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Nomor WhatsApp</label>
                    <div class="input-group">
                        <span class="input-prefix">+62</span>
                        <input type="text" name="no_whatsapp" class="form-input"
                               placeholder="812xxxx" required
                               value="{{ old('no_whatsapp', $product->no_whatsapp ?? '') }}">
                    </div>
                    <span class="form-hint">Nomor ini akan digunakan calon pembeli untuk menghubungi Anda.</span>
                </div>
            </div>

            <!-- Section 2: Harga & Stok -->
            <div class="form-section">
                <div class="section-header">
                    <h2>Harga & Stok</h2>
                </div>

                <div class="form-row flex flex-col md:flex-row gap-4 md:gap-6 w-full">
                    <div class="form-group">
                        <label class="form-label">Harga Produk</label>
                        <div class="input-group">
                            <span class="input-prefix">Rp</span>
                            <input type="number" name="harga" class="form-input"
                                   placeholder="0" required
                                   value="{{ old('harga', $product->harga ?? '') }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Stok Tersedia</label>
                        <input type="number" name="stock" class="form-input"
                               placeholder="Contoh: 50" required
                               value="{{ old('stock', $product->stock ?? '') }}">
                    </div>
                </div>
            </div>

            <!-- Section 3: Lokasi & Deskripsi -->
            <div class="form-section">
                <div class="section-header">
                    <h2>Lokasi & Deskripsi</h2>
                </div>

                <div class="form-group" style="margin-bottom: 24px;">
                    <label class="form-label">Lokasi Produksi</label>
                    <input type="text" name="lokasi" class="form-input"
                           placeholder="RT 04 / RW 02" required
                           value="{{ old('lokasi', $product->lokasi ?? '') }}">
                    <div style="clear: both;"></div>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi Produk</label>
                    <textarea name="deskripsi" class="custom-textarea"
                              placeholder="Ceritakan keunikan produk Anda, bahan yang digunakan, dan manfaatnya..."
                              required>{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>
                </div>
            </div>

            <!-- Section 4: Foto Produk -->
            <div class="form-section">
                <div class="section-header">
                    <h2>Foto Produk</h2>
                </div>

                @if(isset($product) && $product->gambar)
                <div class="current-photo-wrap">
                    <img src="{{ asset('storage/' . $product->gambar) }}" alt="Foto saat ini" class="current-photo">
                    <p class="form-hint" style="margin-top:8px;">Foto saat ini. Upload baru untuk mengganti.</p>
                </div>
                @endif

                <div class="upload-dropzone" style="position: relative; overflow: hidden; min-height: 200px; display: flex; align-items: center; justify-content: center; flex-direction: column;">
                    <img id="imagePreview" src="" alt="Preview" style="display: none; position: absolute; width: 100%; height: 100%; object-fit: cover; top: 0; left: 0; z-index: 1;">
                    <div id="uploadContent" style="position: relative; z-index: 2; pointer-events: none; background: rgba(255,255,255,0.85); padding: 20px; border-radius: 8px; text-align: center;">
                        <div class="upload-icon-large"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                        <span class="upload-title" style="display:block;">
                            {{ isset($product) ? 'Upload foto baru (opsional)' : 'Pilih foto produk' }}
                        </span>
                        <span class="form-hint" style="display:block;">Format JPG, PNG (Maks 2MB)</span>
                    </div>
                    <input type="file" id="gambarInput" name="gambar"
                           accept="image/*"
                           {{ isset($product) ? '' : 'required' }}
                           style="position: absolute; width: 100%; height: 100%; top: 0; left: 0; opacity: 0; cursor: pointer; z-index: 3;">
                </div>
            </div>{{-- end section 4 --}}

        </form>{{-- close form, button ada di luar --}}

    </main>

    {{-- Tombol di luar main container --}}
    <div class="form-actions-outer max-w-[900px] mx-auto px-4 sm:px-5 pb-10">
        <a href="{{ url('/user/umkm') }}" class="btn-batal-white">Batal</a>
        <button type="submit" form="{{ isset($product) ? 'produkForm' : 'produkForm' }}" class="btn-solid">
            {{ isset($product) ? 'Simpan Perubahan' : 'Simpan Produk' }}
        </button>
    </div>


<script>
    document.getElementById('gambarInput').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const preview = document.getElementById('imagePreview');
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    });
</script>

</body>
</html>
