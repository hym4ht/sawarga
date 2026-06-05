<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMKM Saya - SAWARGA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard/umkmuser.css') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    @include('dashboard user.component user.navbaruser')

    {{-- ── TOAST SUCCESS ── --}}
    @if(session('success'))
        <div class="toast-pengaduan" id="toastPengaduanOk">
            <div class="toast-icon-wrap"><i class="fa-solid fa-circle-check"></i></div>
            <div class="toast-body-text">
                <strong>Berhasil!</strong>
                <span>{{ session('success') }}</span>
            </div>
            <button class="toast-close-btn" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
        </div>
    @endif

    {{-- ── MODAL KONFIRMASI HAPUS ── --}}
    <div class="modal-pengaduan-overlay" id="modalHapusPengaduan" onclick="tutupModalHapus()">
        <div class="modal-pengaduan-box" onclick="event.stopPropagation()">
            <div class="modal-pengaduan-icon">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h3>Hapus Produk?</h3>
            <p>
                Anda akan menghapus produk ini secara permanen.<br>
                Tindakan ini <strong>tidak dapat diurungkan</strong>.
            </p>
            <div class="modal-pengaduan-actions">
                <button class="btn-modal-batal" onclick="tutupModalHapus()">Batal</button>
                <form id="formHapusPengaduan" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-modal-hapus-konfirm">
                        <i class="fa-solid fa-trash-can"></i> Hapus Produk
                    </button>
                </form>
            </div>
        </div>
    </div>


    <main class="dash-main">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-5 w-full">

            {{-- Page Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h1 class="page-title">Katalog Produk UMKM</h1>
                </div>
                <a href="{{ route('user.umkm.tambah') }}" class="btn-tambah w-full sm:w-auto justify-center">
                    <i class="fa-solid fa-plus"></i> Tambah Produk Baru
                </a>
            </div>
            {{-- Table Container --}}
            <div class="table-container">

                {{-- Filter Bar --}}
                <div class="flex flex-col gap-4 mb-6">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 w-full">
                        <form method="GET" action="{{ route('user.umkm') }}"
                            class="flex flex-col sm:flex-row gap-2 flex-1 max-w-[950px] w-full">
                            {{-- Filter Kategori --}}
                            <div class="filter-box shrink-0 w-full sm:w-[180px]">
                                <select class="filter-select w-full" name="kategori" onchange="this.form.submit()">
                                    <option value="">Semua Kategori</option>
                                    @foreach($kategoris as $k)
                                        <option value="{{ $k->id }}" {{ request('kategori') == $k->id ? 'selected' : '' }}>
                                            {{ $k->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            {{-- Filter Status --}}
                            <div class="filter-box shrink-0 w-full sm:w-[160px]">
                                <select class="filter-select w-full" name="status" onchange="this.form.submit()">
                                    <option value="">Semua Status</option>
                                    <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>
                                        Terverifikasi</option>
                                    <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>
                                        Menunggu</option>
                                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak
                                    </option>
                                </select>
                            </div>
                            {{-- Search --}}
                            <div class="search-box flex-1 min-w-[160px]">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <input type="text" name="search" placeholder="Cari nama produk..."
                                    value="{{ request('search') }}">
                            </div>
                            {{-- Buttons --}}
                            <div class="flex gap-2 shrink-0">
                                <button type="submit" class="btn btn-primary"><i
                                        class="fa-solid fa-magnifying-glass"></i></button>
                                @if(request('search') || request('kategori') || request('status'))
                                    <a href="{{ route('user.umkm') }}" class="btn-reset-surat" title="Reset"><i
                                            class="fa-solid fa-xmark"></i></a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Table --}}
                <div class="table-responsive">
                    <table class="data-table">
                        <colgroup>
                            <col style="width:8%">
                            <col style="width:17%">
                            <col style="width:30%">
                            <col style="width:15%">
                            <col style="width:15%">
                            <col style="width:15%">
                        </colgroup>
                        <thead>
                            <tr>
                                <th class="text-center">NO</th>
                                <th class="text-center">TANGGAL</th>
                                <th class="text-center">NAMA PRODUK</th>
                                <th class="text-center">KATEGORI</th>
                                <th class="text-center">STATUS</th>
                                <th class="text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $bulanId = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                            @endphp
                            @forelse($products as $i => $product)
                                <tr>
                                    <td class="col-id text-center">
                                        {{ str_pad($products->firstItem() + $i, 2, '0', STR_PAD_LEFT) }}</td>
                                    <td class="col-date text-center">
                                        @php
                                            $tgl = $product->created_at;
                                            echo $tgl->format('d') . ' ' . $bulanId[(int) $tgl->format('n')] . ' ' . $tgl->format('Y');
                                        @endphp
                                    </td>
                                    <td class="col-produk text-center">
                                        <div class="prod-cell">
                                            <div class="prod-thumb-wrap">
                                                @if($product->gambar)
                                                    <img src="{{ asset('storage/' . $product->gambar) }}"
                                                        alt="{{ $product->nama_produk }}" class="prod-thumb">
                                                @else
                                                    <div class="prod-thumb-empty"><i class="fa-regular fa-image"></i></div>
                                                @endif
                                            </div>
                                            <span class="prod-name">{{ $product->nama_produk }}</span>
                                        </div>
                                    </td>
                                    <td class="col-kategori text-center">
                                        <span class="category-badge">{{ $product->kategori->nama ?? '-' }}</span>
                                    </td>
                                    <td class="col-status text-center">
                                        @if($product->status == 'disetujui')
                                            <span class="status status-success"><i class="fa-solid fa-circle"></i>
                                                Terverifikasi</span>
                                        @elseif($product->status == 'menunggu')
                                            <span class="status status-warning"><i class="fa-solid fa-circle"></i>
                                                Menunggu</span>
                                        @else
                                            <span class="status status-danger"><i class="fa-solid fa-circle"></i> Ditolak</span>
                                        @endif
                                    </td>
                                    <td class="col-actions text-center">
                                        <div class="inline-flex flex-row flex-nowrap gap-1.5 items-center justify-center">
                                            <a href="{{ route('user.umkm.edit', $product->id) }}"
                                                class="action-icon text-primary" title="Edit Produk">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <button type="button" class="action-icon text-red" title="Hapus Produk"
                                                onclick="bukaModalHapus('{{ route('user.umkm.destroy', $product->id) }}')">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="empty-state">
                                        <i class="fa-solid fa-box-open"></i>
                                        <p>Belum ada produk. <a href="{{ route('user.umkm.tambah') }}"
                                                class="link-primary">Tambah sekarang</a></p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div
                    class="flex flex-col sm:flex-row items-center justify-between gap-3 mt-5 pt-5 border-t border-slate-100">
                    <div class="footer-info">
                        Menampilkan {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }}
                        dari {{ $products->total() }} hasil
                    </div>
                    <div class="flex flex-wrap gap-1.5 justify-center">
                        {{-- Prev --}}
                        @if($products->onFirstPage())
                            <button class="page-btn" disabled><i class="fa-solid fa-chevron-left"></i></button>
                        @else
                            <a href="{{ $products->previousPageUrl() }}" class="page-btn"><i
                                    class="fa-solid fa-chevron-left"></i></a>
                        @endif

                        {{-- Pages --}}
                        @php
                            $currentPage = $products->currentPage();
                            $lastPage = $products->lastPage();
                        @endphp
                        @for($p = 1; $p <= $lastPage; $p++)
                            @if($p == 1 || $p == $lastPage || abs($p - $currentPage) <= 1)
                                <a href="{{ $products->url($p) }}"
                                    class="page-btn {{ $p == $currentPage ? 'active' : '' }}">{{ $p }}</a>
                            @elseif(abs($p - $currentPage) == 2)
                                <span class="page-btn pag-dots">…</span>
                            @endif
                        @endfor

                        {{-- Next --}}
                        @if($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}" class="page-btn"><i
                                    class="fa-solid fa-chevron-right"></i></a>
                        @else
                            <button class="page-btn" disabled><i class="fa-solid fa-chevron-right"></i></button>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </main>

    <script>
        // ── Toast auto-hide ──
        setTimeout(() => {
            const t = document.getElementById('toastPengaduanOk');
            if (t) { t.style.opacity = '0'; t.style.transform = 'translateX(40px)'; setTimeout(() => t.remove(), 400); }
        }, 5000);

        // ── Modal Hapus ──
        function bukaModalHapus(url) {
            document.getElementById('formHapusPengaduan').action = url;
            document.getElementById('modalHapusPengaduan').classList.add('show');
            document.body.style.overflow = 'hidden';
        }
        function tutupModalHapus() {
            document.getElementById('modalHapusPengaduan').classList.remove('show');
            document.body.style.overflow = '';
        }
    </script>
</body>

</html>