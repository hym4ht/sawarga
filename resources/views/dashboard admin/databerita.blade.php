@extends('dashboard admin/layouts/admin')

@php $activeMenu = 'databerita'; @endphp

@section('title', 'Daftar Artikel Berita')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/dashboard admin/databerita.css') }}?v={{ time() }}">

@endsection

@section('content')

    {{-- Page Header --}}
    <div class="db-page-header">
        <div>
            <h1 class="db-title">Daftar Artikel Berita</h1>
            <p class="db-subtitle">Manajemen konten berita dan informasi desa</p>
        </div>
        <a href="{{ route('admin.berita.tambah') }}" class="btn-add-news">
            <i class="fa-solid fa-plus"></i> Berita Baru
        </a>
    </div>

    {{-- Flash Toast --}}
    @if(session('success'))
    <div class="toast-pengaduan" id="toastBeritaOk">
        <div class="toast-icon-wrap"><i class="fa-solid fa-circle-check"></i></div>
        <div class="toast-body-text">
            <strong>Berhasil!</strong>
            <span>{{ session('success') }}</span>
        </div>
        <button class="toast-close-btn" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <script>
        setTimeout(() => {
            const t = document.getElementById('toastBeritaOk');
            if(t){ t.style.opacity = '0'; t.style.transform = 'translateX(40px)'; setTimeout(()=>t.remove(),400); }
        }, 5000);
    </script>
    @endif

    {{-- MODAL KONFIRMASI HAPUS --}}
    <div class="modal-pengaduan-overlay" id="modalHapusBerita" onclick="tutupModalHapus()">
        <div class="modal-pengaduan-box" onclick="event.stopPropagation()">
            <div class="modal-pengaduan-icon">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h3>Hapus Berita?</h3>
            <p>
                Anda akan menghapus berita ini.<br>
                Data akan dihapus permanen dari server.
            </p>
            <div class="modal-pengaduan-actions">
                <button class="btn-modal-batal" onclick="tutupModalHapus()">Batal</button>
                <form id="formHapusBerita" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-modal-hapus-konfirm">
                        <i class="fa-solid fa-trash-can"></i> Hapus Berita
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('admin.berita') }}" class="sawarga-filter-card">
        <div class="sawarga-filter-search-wrap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" placeholder="Cari judul berita..." value="{{ request('search') }}">
        </div>

        <div class="sawarga-filter-select-wrap">
            <select name="kategori">
                <option value="">Kategori</option>
                @foreach($kategoris as $k)
                    <option value="{{ $k->id }}" {{ request('kategori') == $k->id ? 'selected' : '' }}>
                        {{ $k->nama }}
                    </option>
                @endforeach
            </select>
            <i class="fa-solid fa-chevron-down sawarga-chevron"></i>
        </div>

        <div class="sawarga-filter-select-wrap">
            <select name="status">
                <option value="">Status</option>
                <option value="publik" {{ request('status') === 'publik' ? 'selected' : '' }}>Publik</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
            </select>
            <i class="fa-solid fa-chevron-down sawarga-chevron"></i>
        </div>

        <div class="sawarga-filter-actions">
            <button type="submit" class="sawarga-filter-btn-submit">
             Cari
            </button>
            <a href="{{ route('admin.berita') }}" class="sawarga-filter-btn-reset">
             Reset
            </a>
        </div>
    </form>

    {{-- Table Section --}}
    <div class="db-table-card">
        <div class="overflow-x-auto w-full">
<table class="db-table min-w-[900px] w-full">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>THUMBNAIL</th>
                    <th>JUDUL</th>
                    <th>KATEGORI</th>
                    <th>ESTIMASI</th>
                    <th>TANGGAL</th>
                    <th>PENULIS</th> 
                    <th>STATUS</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($beritas as $index => $b)
                    <tr>
                        <td class="td-no">{{ $beritas->firstItem() + $index }}</td>
                        <td class="td-thumb">
                            @if($b->foto)
                                <img src="{{ Storage::url($b->foto) }}" alt="{{ $b->judul }}">
                            @else
                                <div class="thumb-placeholder"><i class="fa-regular fa-image"></i></div>
                            @endif
                        </td>
                        <td class="td-judul">
                            <span title="{{ $b->judul }}">{{ Str::limit($b->judul, 55) }}</span>
                        </td>
                        <td class="td-kategori">
                            @if($b->kategori)
                                <span class="badge-kategori cat-dynamic">{{ strtoupper($b->kategori->nama) }}</span>
                            @else
                                <span class="badge-kategori cat-umum">UMUM</span>
                            @endif
                        </td>
                        <td class="td-tanggal">{{ $b->estimasi_baca }} Min</td>
                        <td class="td-tanggal">
                            {{ $b->published_at ? $b->published_at->translatedFormat('d F Y') : $b->created_at->translatedFormat('d F Y') }}
                        </td>

                        {{-- DATA ADMIN PEMBUAT BERITA --}}
                        <td style="font-size: 0.85rem; font-weight: 500; color: #475569;">
                            {{ $b->admin->username ?? $b->admin->nama_lengkap ?? 'Admin' }}
                        </td>

                        <td class="td-status">
                            @if($b->status === 'publik')
                                <span class="badge-status status-publik">PUBLIK</span>
                            @else
                                <span class="badge-status status-draft">DRAFT</span>
                            @endif
                        </td>
                        <td class="td-aksi">
                            <div class="td-aksi-inner">
                                {{-- Edit --}}
                                <a href="{{ route('admin.berita.edit', $b->id) }}" class="aksi-btn" title="Edit Berita">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                {{-- Toggle Status --}}
                                @if($b->status === 'draft')
                                    <form action="{{ route('admin.berita.update', $b->id) }}" method="POST" style="display:inline; margin:0;">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="judul" value="{{ $b->judul }}">
                                        <input type="hidden" name="konten" value="{{ $b->konten }}">
                                        <input type="hidden" name="estimasi_baca" value="{{ $b->estimasi_baca }}">
                                        <input type="hidden" name="kategori_id" value="{{ $b->kategori_id }}">
                                        <input type="hidden" name="status" value="publik">
                                        <button type="submit" class="aksi-btn" title="Publikasikan">
                                            <i class="fa-solid fa-globe"></i>
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.berita.update', $b->id) }}" method="POST" style="display:inline; margin:0;">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="judul" value="{{ $b->judul }}">
                                        <input type="hidden" name="konten" value="{{ $b->konten }}">
                                        <input type="hidden" name="estimasi_baca" value="{{ $b->estimasi_baca }}">
                                        <input type="hidden" name="kategori_id" value="{{ $b->kategori_id }}">
                                        <input type="hidden" name="status" value="draft">
                                        <button type="submit" class="aksi-btn" title="Kembalikan ke Draft">
                                            <i class="fa-regular fa-file"></i>
                                        </button>
                                    </form>
                                @endif
                                {{-- Delete --}}
                                <button type="button" class="aksi-btn aksi-delete" title="Hapus Berita"
                                    onclick="bukaModalHapus('{{ route('admin.berita.destroy', $b->id) }}')">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        {{-- Colspan diubah dari 8 menjadi 9 karena ada tambahan kolom PENULIS --}}
                        <td colspan="9" class="td-empty">
                            <i class="fa-regular fa-newspaper"></i>
                            <span>Belum ada berita. <a href="{{ route('admin.berita.tambah') }}">Tambah berita
                                    pertama</a></span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
</div>

        {{-- Pagination --}}
        {{ $beritas->links('vendor.pagination.sawarga') }}
    </div>

   

@endsection

@push('scripts')
<script>
    function bukaModalHapus(url) {
        document.getElementById('formHapusBerita').action = url;
        document.getElementById('modalHapusBerita').classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    function tutupModalHapus() {
        document.getElementById('modalHapusBerita').classList.remove('show');
        document.body.style.overflow = '';
    }
</script>
@endpush


