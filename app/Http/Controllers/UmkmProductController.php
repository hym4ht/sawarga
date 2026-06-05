<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UmkmProductController extends Controller
{
    // ==========================================
    // WEBSITE UMKM
    // ==========================================
    public function publicIndex(Request $request)
    {
        $kategoris = \App\Models\Kategori::byType('umkm')->get();

        $query = \App\Models\UmkmProduct::with(['user.penduduk', 'kategori'])
            ->where('status', 'disetujui');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                    ->orWhereHas('kategori', function ($qCat) use ($search) {
                        $qCat->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        $products = $query->latest()->paginate(12);

        return view('website.umkm', compact('products', 'kategoris'));
    }

    public function publicShow($id)
    {
        $product = \App\Models\UmkmProduct::with(['user.penduduk', 'kategori'])
            ->where('status', 'disetujui')
            ->findOrFail($id);

        // --- TAMBAHIN KODE INI DI SINI ---
        // Ambil 4 produk lain yang statusnya disetujui, selain produk yang sedang dibuka
        $related_products = \App\Models\UmkmProduct::with('kategori')
            ->where('status', 'disetujui')
            ->where('id', '!=', $id)
            ->inRandomOrder()
            ->take(4)
            ->get();
        // ---------------------------------

        // Jangan lupa variabel 'related_products' ditambahin ke dalam compact()
        return view('website.detailumkm', compact('product', 'related_products'));
    }
    // ==========================================
    // DASHBOARD USER UMKM
    // ==========================================
    public function userIndex(Request $request)
    {
        $kategoris = \App\Models\Kategori::byType('umkm')->get();

        $query = \App\Models\UmkmProduct::with('kategori')
            ->where('user_id', auth()->id());

        if ($request->filled('search')) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $products = $query->latest()->paginate(5);
        $totalProduk = \App\Models\UmkmProduct::where('user_id', auth()->id())->count();
        $totalDisetujui = \App\Models\UmkmProduct::where('user_id', auth()->id())->where('status', 'disetujui')->count();
        $totalMenunggu = \App\Models\UmkmProduct::where('user_id', auth()->id())->where('status', 'menunggu')->count();

        return view('dashboard user.umkmuser', compact('products', 'kategoris', 'totalProduk', 'totalDisetujui', 'totalMenunggu'));
    }

    public function create()
    {
        $kategoris = \App\Models\Kategori::byType('umkm')->get();
        return view('dashboard user.tambahproduk', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'no_whatsapp' => 'required|string|max:20',
            'harga' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $gambarPath = $request->file('gambar')->store('umkm', 'public');

        \App\Models\UmkmProduct::create([
            'user_id' => auth()->id(),
            'nama_produk' => $request->nama_produk,
            'kategori_id' => $request->kategori_id,
            'no_whatsapp' => $request->no_whatsapp,
            'harga' => $request->harga,
            'stock' => $request->stock,
            'lokasi' => $request->lokasi,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambarPath,
            'status' => 'menunggu', // default
        ]);

        return redirect()->route('user.umkm')->with('success', 'Produk berhasil ditambahkan dan menunggu persetujuan admin.');
    }

    public function showDetail($id)
    {
        $product = \App\Models\UmkmProduct::with('kategori')->where('user_id', auth()->id())->findOrFail($id);
        return view('dashboard user.detailproduk', compact('product'));
    }

    public function edit($id)
    {
        $product = \App\Models\UmkmProduct::where('user_id', auth()->id())->findOrFail($id);
        $kategoris = \App\Models\Kategori::byType('umkm')->get();
        return view('dashboard user.tambahproduk', compact('product', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $product = \App\Models\UmkmProduct::where('user_id', auth()->id())->findOrFail($id);

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'no_whatsapp' => 'required|string|max:20',
            'harga' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            if ($product->gambar && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->gambar)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($product->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('umkm', 'public');
        }

        // Jika diedit, mungkin statusnya harus kembali ke menunggu atau tetap
        $data['status'] = 'menunggu';

        $product->update($data);

        return redirect()->route('user.umkm')->with('success', 'Produk berhasil diupdate dan menunggu persetujuan kembali.');
    }

    public function destroy($id)
    {
        $product = \App\Models\UmkmProduct::where('user_id', auth()->id())->findOrFail($id);

        if ($product->gambar && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->gambar)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($product->gambar);
        }

        $product->delete();

        return redirect()->route('user.umkm')->with('success', 'Produk berhasil dihapus.');
    }

    // ==========================================
    // DASHBOARD ADMIN UMKM
    // ==========================================
    public function adminIndex(Request $request)
    {
        $kategoris = \App\Models\Kategori::byType('umkm')->get();

        $query = \App\Models\UmkmProduct::with(['user.penduduk', 'kategori']);

        if ($request->filled('search')) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $products = $query->latest()->paginate(10);
        $totalProduk = \App\Models\UmkmProduct::count();
        $totalMenunggu = \App\Models\UmkmProduct::where('status', 'menunggu')->count();
        $totalDisetujui = \App\Models\UmkmProduct::where('status', 'disetujui')->count();

        return view('dashboard admin.dataumkm', compact('products', 'kategoris', 'totalProduk', 'totalMenunggu', 'totalDisetujui'));
    }

    // ----- ADMIN: EKSPOR DATA UMKM (XLS) -----
    // ----- ADMIN: EKSPOR DATA KE EXCEL (dengan library maatwebsite/excel) -----
    public function exportExcel(Request $request)
    {
        $periode = $request->input('periode_ekspor', '');
        $safePeriode = $periode ? '_' . preg_replace('/[^A-Za-z0-9]/', '_', $periode) : '';
        $fileName = 'Laporan_UMKM_SAWARGA' . $safePeriode . '_' . date('d-m-Y') . '.xlsx';

        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\UmkmExport($request), $fileName);
    }

    // ----- ADMIN: EKSPOR DATA KE PDF (dengan filter periode) -----
    public function exportPdf(Request $request)
    {
        // 1. Ambil data
        $query = \App\Models\UmkmProduct::with(['user.penduduk', 'kategori', 'admin'])->latest();

        // 2. Filter standar
        if ($request->filled('search')) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('kategori') && $request->kategori != 'Semua Kategori') {
            $query->where('kategori_id', $request->kategori);
        }
        if ($request->filled('status') && $request->status != 'Semua Status') {
            $query->where('status', $request->status);
        }

        // 3. Filter periode ekspor
        $periode     = $request->input('periode_ekspor', '');
        $labelPeriode = '';
        $bulanId = [
            1=>'Januari', 2=>'Februari', 3=>'Maret', 4=>'April', 5=>'Mei', 6=>'Juni',
            7=>'Juli', 8=>'Agustus', 9=>'September', 10=>'Oktober', 11=>'November', 12=>'Desember'
        ];

        switch ($periode) {
            case 'harian':
                $tgl = $request->input('tgl_ekspor', date('Y-m-d'));
                $query->whereDate('created_at', $tgl);
                $parsedTgl = \Carbon\Carbon::parse($tgl);
                $labelPeriode = 'Tanggal ' . $parsedTgl->format('d') . ' ' . $bulanId[(int)$parsedTgl->format('n')] . ' ' . $parsedTgl->format('Y');
                break;
            case 'mingguan':
                $tglMinggu = $request->input('tgl_minggu_ekspor', date('Y-m-d'));
                $awalMinggu = \Carbon\Carbon::parse($tglMinggu)->startOfWeek(\Carbon\Carbon::MONDAY);
                $akhirMinggu = \Carbon\Carbon::parse($tglMinggu)->endOfWeek(\Carbon\Carbon::SUNDAY);
                $query->whereBetween('created_at', [$awalMinggu->startOfDay(), $akhirMinggu->endOfDay()]);
                $labelPeriode = 'Minggu ' . $awalMinggu->format('d') . ' - ' . $akhirMinggu->format('d') . ' ' . $bulanId[(int)$akhirMinggu->format('n')] . ' ' . $akhirMinggu->format('Y');
                break;
            case 'bulanan':
                $bulan = (int) $request->input('bulan_ekspor', date('m'));
                $tahunBulan = (int) $request->input('tahun_bulan_ekspor', date('Y'));
                $query->whereMonth('created_at', $bulan)->whereYear('created_at', $tahunBulan);
                $labelPeriode = $bulanId[$bulan] . ' ' . $tahunBulan;
                break;
            case 'tahunan':
                $tahun = (int) $request->input('tahun_ekspor', date('Y'));
                $query->whereYear('created_at', $tahun);
                $labelPeriode = 'Tahun ' . $tahun;
                break;
            default:
                $labelPeriode = 'Semua Data';
                break;
        }

        $products = $query->get();

        // 4. Info Kop & Tanda Tangan
        $profilDesa  = \App\Models\ProfilDesa::first();
        $kepalaDesaNama = $profilDesa->kepala_desa ?? 'Kepala Desa';
        $kepalaDesaNip  = $profilDesa->nip_kepala_desa ?? '';
        $namaDesa       = 'Desa Bogares Lor';
        $namaKecamatan  = 'Kec. Pangkah, Kab. Tegal';
        $tanggalCetak   = \Carbon\Carbon::now();
        $tanggalLaporan = $tanggalCetak->format('d') . ' ' . $bulanId[(int)$tanggalCetak->format('n')] . ' ' . $tanggalCetak->format('Y');

        $html = "
        <html>
        <head>
            <style>
            @page { margin: 30px; }
            body { font-family: Arial, sans-serif; font-size: 10px; color: #1E293B; }
            
            /* KOP SURAT / HEADER */
            .kop-surat { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #0B132B; padding-bottom: 10px; }
            .kop-surat h2 { margin: 0 0 5px 0; font-size: 16px; color: #0B132B; }
            .kop-surat p { margin: 0; font-size: 11px; color: #475569; }
            
            /* INFO PERIODE */
            .info-periode { margin-bottom: 15px; font-size: 10px; color: #334155; }
            .info-periode table { width: 100%; }
            .info-periode td { padding: 2px; }
            
            /* TABEL */
            table.data-tabel { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
            table.data-tabel thead tr { background-color: #0B132B; color: #fff; }
            table.data-tabel thead th { padding: 6px 5px; font-size: 8px; font-weight: bold; text-align: left; border: 1px solid #1E3A5F; letter-spacing: 0.3px; }
            table.data-tabel tbody tr:nth-child(even) { background-color: #F8FAFC; }
            table.data-tabel tbody tr:nth-child(odd) { background-color: #FFFFFF; }
            table.data-tabel tbody td { padding: 5px 5px; font-size: 8px; border: 1px solid #E2E8F0; vertical-align: middle; }

            /* STATUS — teks berwarna tanpa background badge */
            .status-selesai  { font-weight: bold; color: #065F46; }
            .status-menunggu { font-weight: bold; color: #92400E; }
            .status-ditolak  { font-weight: bold; color: #B91C1C; }
            .status-diproses { font-weight: bold; color: #1D4ED8; }

            /* TANDA TANGAN */
            .ttd-wrapper { text-align: right; margin-top: 30px; }
            .ttd-box { display: inline-block; text-align: center; width: 200px; }
            .ttd-box p { font-size: 9px; margin-bottom: 2px; }
            .ttd-box .ttd-space { height: 55px; }
            </style>
        </head>
        <body>
            <div class='kop-surat'>
                <h2>LAPORAN DATA PRODUK UMKM</h2>
                <p><b>{$namaDesa} &ndash; {$namaKecamatan}</b></p>
            </div>

            <div class='info-periode'>
                <table>
                    <tr>
                        <td width='80'><b>Periode</b></td>
                        <td width='10'>:</td>
                        <td>{$labelPeriode}</td>
                    </tr>
                    <tr>
                        <td><b>Total Produk</b></td>
                        <td>:</td>
                        <td>" . $products->count() . "</td>
                    </tr>
                </table>
            </div>

            <table class='data-tabel'>
                <thead>
                    <tr>
                        <th style='text-align:center; width:25px;'>NO</th>
                        <th style='width:60px;'>TGL DAFTAR</th>
                        <th style='width:80px;'>NAMA PENJUAL</th>
                        <th style='width:90px;'>NAMA PRODUK</th>
                        <th style='width:60px;'>KATEGORI</th>
                        <th style='width:60px;'>HARGA</th>
                        <th style='width:50px; text-align:center;'>STATUS</th>
                        <th style='width:80px;'>ADMIN PEMROSES</th>
                    </tr>
                </thead>
                <tbody>
        ";

        $no = 1;
        foreach ($products as $row) {
            $namaAdmin = $row->admin->username ?? $row->admin->nama_lengkap ?? '-';
            
            // Konversi status ke class CSS
            $statusClass = match($row->status) {
                'disetujui' => 'status-selesai',
                'ditolak'  => 'status-ditolak',
                default    => 'status-menunggu',
            };

            $html .= "<tr>";
            $html .= "<td style='text-align:center;'>" . $no++ . "</td>";
            $html .= "<td>" . $row->created_at->format('d/m/Y') . "</td>";
            $html .= "<td>" . ($row->user->name ?? '-') . "</td>";
            $html .= "<td>" . ($row->nama_produk ?? '-') . "</td>";
            $html .= "<td>" . ($row->kategori->nama ?? '-') . "</td>";
            $html .= "<td>Rp " . number_format($row->harga ?? 0, 0, ',', '.') . "</td>";
            $html .= "<td style='text-align:center;' class='{$statusClass}'>" . strtoupper($row->status) . "</td>";
            $html .= "<td>" . $namaAdmin . "</td>";
            $html .= "</tr>";
        }

        if ($products->isEmpty()) {
            $html .= "<tr><td colspan='8' style='text-align:center; padding:15px;'>Tidak ada produk UMKM pada periode ini.</td></tr>";
        }

        $html .= "
                </tbody>
            </table>

            <div class='ttd-wrapper'>
                <div class='ttd-box'>
                    <p>{$namaDesa}, {$tanggalLaporan}</p>
                    <p>Kepala Desa,</p>
                    <div class='ttd-space'></div>
                    <p style='font-weight:bold; text-decoration:underline;'>{$kepalaDesaNama}</p>
                    " . ($kepalaDesaNip ? "<p>NIP. {$kepalaDesaNip}</p>" : "") . "
                </div>
            </div>
        </body>
        </html>
        ";

        $options = new \Dompdf\Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Arial');

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $safePeriode = $periode ? '_' . preg_replace('/[^A-Za-z0-9]/', '_', $labelPeriode) : '';
        $fileName = 'Laporan_UMKM_SAWARGA' . $safePeriode . '_' . date('d-m-Y') . '.pdf';

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }

    public function adminShow($id)
    {
        $product = \App\Models\UmkmProduct::with(['user.penduduk', 'kategori'])->findOrFail($id);
        return view('dashboard admin.lihatumkm', compact('product'));
    }

    public function adminUpdateStatus(Request $request, $id)
    {
        $product = \App\Models\UmkmProduct::findOrFail($id);
        $request->validate([
            'status' => 'required|in:menunggu,disetujui,ditolak'
        ]);
        $product->update([
            'status' => $request->status,
            'admin_id' => session('admin_id')
        ]);
        return redirect()->route('admin.umkm.detail', $id)->with('success', 'Status produk berhasil diperbarui.');
    }

    public function adminDestroy($id)
    {
        $product = \App\Models\UmkmProduct::findOrFail($id);

        if ($product->gambar && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->gambar)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($product->gambar);
        }

        $product->delete();

        return redirect()->route('admin.umkm')->with('success', 'Produk berhasil dihapus.');
    }
}
