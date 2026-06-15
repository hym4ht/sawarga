<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Saya - SAWARGA Dashboard</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="{{ asset('css/dashboard/surat.css') }}?v={{ time() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <!-- Dashboard Navbar -->
    @include('dashboard user.component user.navbaruser')

    {{-- Toast Berhasil --}}
    @if(session('success'))
    <div class="toast-notif" id="toastOk">
        <div class="toast-notif-icon"><i class="fa-solid fa-circle-check"></i></div>
        <div class="toast-notif-body"><strong>Berhasil!</strong><span>{{ session('success') }}</span></div>
        <button onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
    </div>
    @endif

    <!-- Main Content -->
    <main class="dash-main">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-5 w-full">

            {{-- Page Header --}}
            <div class="page-header">
                <h1>Manajemen Surat Saya</h1>
                <p>Kini pengajuan surat jadi lebih praktis, cepat, dan transparan dalam satu genggaman digital. <br class="hidden sm:block"></p>
            </div>
            {{-- Table Section --}}
            <div class="table-container">

                {{-- Table Header: Judul + Filter --}}
                <div class="flex flex-col gap-4 mb-6">

                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 w-full">
                        {{-- Filter + Search Form --}}
                        <form method="GET" action="{{ route('user.surat') }}"
                              class="flex flex-col sm:flex-row gap-2 flex-1 max-w-[800px] w-full">
                            {{-- Filter Status --}}
                            <div class="filter-box shrink-0 w-full sm:w-[160px]">
                                <select class="filter-select w-full" name="status" onchange="this.form.submit()">
                                    <option value="">Semua Status</option>
                                    <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Diproses</option>
                                    <option value="Selesai"  {{ request('status') == 'Selesai'  ? 'selected' : '' }}>Selesai</option>
                                    <option value="Ditolak"  {{ request('status') == 'Ditolak'  ? 'selected' : '' }}>Ditolak</option>
                                </select>
                            </div>
                            {{-- Search --}}
                            <div class="search-box flex-1 min-w-[140px]">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <input type="text" name="search" placeholder="Cari surat..." value="{{ request('search') }}">
                            </div>
                            {{-- Buttons --}}
                            <div class="flex gap-2 shrink-0">
                                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i></button>
                                @if(request('search') || request('status'))
                                <a href="{{ route('user.surat') }}" class="btn-reset" title="Reset"><i class="fa-solid fa-xmark"></i></a>
                                @endif
                            </div>
                        </form>

                        {{-- Tombol Buat Surat --}}
                        <a href="{{ url('/user/surat/buat') }}" class="btn btn-primary w-full sm:w-auto shrink-0 self-start lg:self-center">
                            <i class="fa-solid fa-plus"></i> Buat Surat Baru
                        </a>
                    </div>
                </div>

                {{-- Table Wrapper --}}
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th width="8%">No</th>
                                <th width="35%">Jenis Surat</th>
                                <th width="20%">Tanggal</th>
                                <th width="20%">Status</th>
                                <th width="17%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pengajuans as $index => $row)
                            <tr>
                                <td class="col-id">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                                <td class="col-jenis">
                                    <span class="title">{{ $row->jenisSurat->nama_surat ?? '-' }}</span>
                                </td>
                                <td class="col-date">{{ $row->created_at->format('d-m-Y') }}</td>
                                    <td class="col-status">
                                        @if($row->status === 'Selesai')
                                            <span class="status success"><i class="fa-solid fa-circle"></i> Selesai</span>
                                        @elseif($row->status === 'Menunggu')
                                            <span class="status warning"><i class="fa-solid fa-circle"></i> Menunggu</span>
                                        @else
                                            <span class="status danger"><i class="fa-solid fa-circle"></i> Ditolak</span>
                                        @endif
                                    </td>
                                <td class="col-actions text-center">
                                    <div class="action-cell">
                                        <a href="{{ route('user.surat.detail', $row->id) }}" class="action-icon text-primary" title="Lihat Detail">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach

                            @if($pengajuans->isEmpty())
                            <tr>
                                <td colspan="5" class="empty-state">
                                    <i class="fa-regular fa-folder-open"></i><br>
                                    Belum ada pengajuan surat.
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3 mt-5 pt-5 border-t border-slate-100">
                    <div class="footer-info">
                        Menampilkan {{ $pengajuans->firstItem() ?? 0 }}–{{ $pengajuans->lastItem() ?? 0 }}
                        dari {{ $pengajuans->total() }} permohonan
                    </div>
                    <div class="flex flex-wrap gap-1.5 justify-center">
                        {{-- Prev --}}
                        @if($pengajuans->onFirstPage())
                            <button class="page-btn" disabled><i class="fa-solid fa-chevron-left"></i></button>
                        @else
                            <a href="{{ $pengajuans->previousPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-left"></i></a>
                        @endif

                        {{-- Halaman --}}
                        @for($i = 1; $i <= $pengajuans->lastPage(); $i++)
                            <a href="{{ $pengajuans->url($i) }}" class="page-btn {{ $pengajuans->currentPage() == $i ? 'active' : '' }}">{{ $i }}</a>
                        @endfor

                        {{-- Next --}}
                        @if($pengajuans->hasMorePages())
                            <a href="{{ $pengajuans->nextPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-right"></i></a>
                        @else
                            <button class="page-btn" disabled><i class="fa-solid fa-chevron-right"></i></button>
                        @endif
                    </div>
                </div>

            </div>

        </div>
    </main>


<script>
// Toast auto-hide
setTimeout(() => {
    const t = document.getElementById('toastOk');
    if (t) { t.style.opacity = '0'; t.style.transform = 'translateX(40px)'; setTimeout(() => t.remove(), 400); }
}, 4000);
</script>

</body>
</html>
