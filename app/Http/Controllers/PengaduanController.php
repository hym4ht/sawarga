<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    // ══════════════════════════════════════════════════════════
    //  USER AREA
    // ══════════════════════════════════════════════════════════

    /** Form + riwayat pengaduan milik user yang login */
    public function index()
    {
        $kategoris = Kategori::byType('pengaduan')->get();
        $riwayat = Pengaduan::with('kategori')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(5);

        return view('dashboard user.pengaduan', compact('kategoris', 'riwayat'));
    }

    /** Simpan pengaduan baru */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subjek' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'subjek.required' => 'Subjek laporan wajib diisi.',
            'kategori_id.required' => 'Pilih kategori pengaduan.',
            'deskripsi.required' => 'Deskripsi detail wajib diisi.',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('pengaduan', 'public');
        }

        Pengaduan::create([
            'user_id' => Auth::id(),
            'kategori_id' => $validated['kategori_id'],
            'kode_laporan' => Pengaduan::generateKode(),
            'subjek' => $validated['subjek'],
            'deskripsi' => $validated['deskripsi'],
            'foto' => $fotoPath,
            'status' => 'menunggu',
        ]);

        return redirect()->route('user.pengaduan')
            ->with('success', 'Laporan berhasil dikirim! Kami akan segera menindaklanjuti.');
    }

    /** Form edit pengaduan (hanya status menunggu) */
    public function edit(Pengaduan $pengaduan)
    {
        abort_if($pengaduan->user_id !== Auth::id(), 403);
        abort_if($pengaduan->status !== 'menunggu', 403, 'Laporan yang sudah diproses tidak dapat diedit.');

        $kategoris = Kategori::byType('pengaduan')->get();
        return view('dashboard user.editpengaduan', compact('pengaduan', 'kategoris'));
    }

    /** Update pengaduan */
    public function update(Request $request, Pengaduan $pengaduan)
    {
        abort_if($pengaduan->user_id !== Auth::id(), 403);
        abort_if($pengaduan->status !== 'menunggu', 403, 'Laporan yang sudah diproses tidak dapat diedit.');

        $validated = $request->validate([
            'subjek' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        if ($request->hasFile('foto')) {
            if ($pengaduan->foto) {
                Storage::disk('public')->delete($pengaduan->foto);
            }
            $validated['foto'] = $request->file('foto')->store('pengaduan', 'public');
        }

        $pengaduan->update($validated);

        return redirect()->route('user.pengaduan')
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    /** Hapus pengaduan (hanya status menunggu) */
    public function destroy(Pengaduan $pengaduan)
    {
        abort_if($pengaduan->user_id !== Auth::id(), 403);
        abort_if($pengaduan->status !== 'menunggu', 403, 'Laporan yang sudah diproses tidak dapat dihapus.');

        if ($pengaduan->foto) {
            Storage::disk('public')->delete($pengaduan->foto);
        }
        $pengaduan->delete();

        return redirect()->route('user.pengaduan')
            ->with('success', 'Laporan berhasil dihapus.');
    }

    // ══════════════════════════════════════════════════════════
    //  ADMIN AREA
    // ══════════════════════════════════════════════════════════

    /** Daftar semua pengaduan untuk admin */
    public function adminIndex(Request $request)
    {
        $query = Pengaduan::with(['user', 'kategori'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }
        if ($request->filled('search')) {
            $query->where('subjek', 'like', '%' . $request->search . '%');
        }

        $pengaduans = $query->paginate(10)->withQueryString();
        $kategoris = Kategori::byType('pengaduan')->get();

        return view('dashboard admin.datapengaduan', compact('pengaduans', 'kategoris'));
    }
    // ----- ADMIN: EKSPOR DATA KE EXCEL (dengan library maatwebsite/excel) -----
    public function exportExcel(Request $request)
    {
        $periode = $request->input('periode_ekspor', '');
        $safePeriode = $periode ? '_' . preg_replace('/[^A-Za-z0-9]/', '_', $periode) : '';
        $fileName = 'Laporan_Pengaduan_SAWARGA' . $safePeriode . '_' . date('d-m-Y') . '.xlsx';

        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\PengaduanExport($request), $fileName);
    }

    // ----- ADMIN: EKSPOR DATA KE PDF (dengan filter periode) -----
    public function exportPdf(Request $request)
    {
        // 1. Ambil data dengan relasi
        $query = \App\Models\Pengaduan::with(['user.penduduk', 'kategori', 'admin'])->latest();

        // 2. Filter standar
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('subjek', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($qUser) use ($search) {
                      $qUser->where('name', 'like', "%{$search}%");
                  });
            });
        }
        if ($request->filled('status') && $request->status != 'Semua Status') {
            $query->where('status', $request->status);
        }
        if ($request->filled('kategori') && $request->kategori != 'Semua Kategori') {
            $query->where('kategori_id', $request->kategori);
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

        $pengaduans = $query->get();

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
                <h2>LAPORAN DATA PENGADUAN MASYARAKAT</h2>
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
                        <td><b>Total Laporan</b></td>
                        <td>:</td>
                        <td>" . $pengaduans->count() . "</td>
                    </tr>
                </table>
            </div>

            <table class='data-tabel'>
                <thead>
                    <tr>
                        <th style='text-align:center; width:25px;'>NO</th>
                        <th style='width:60px;'>TGL PENGADUAN</th>
                        <th style='width:80px;'>NAMA PELAPOR</th>
                        <th style='width:80px;'>KATEGORI</th>
                        <th style='width:100px;'>SUBJEK</th>
                        <th style='width:50px; text-align:center;'>STATUS</th>
                        <th style='width:80px;'>ADMIN PEMROSES</th>
                    </tr>
                </thead>
                <tbody>
        ";

        $no = 1;
        foreach ($pengaduans as $row) {
            $namaAdmin = $row->admin->username ?? $row->admin->nama_lengkap ?? '-';
            
            // Konversi status ke class CSS
            $statusClass = match($row->status) {
                'selesai'  => 'status-selesai',
                'ditolak'  => 'status-ditolak',
                'diproses' => 'status-diproses',
                default    => 'status-menunggu',
            };

            $html .= "<tr>";
            $html .= "<td style='text-align:center;'>" . $no++ . "</td>";
            $html .= "<td>" . $row->created_at->format('d/m/Y') . "</td>";
            $html .= "<td>" . ($row->user->name ?? '-') . "</td>";
            $html .= "<td>" . ($row->kategori->nama ?? '-') . "</td>";
            $html .= "<td>" . ($row->subjek ?? '-') . "</td>";
            $html .= "<td style='text-align:center;' class='{$statusClass}'>" . strtoupper($row->status) . "</td>";
            $html .= "<td>" . $namaAdmin . "</td>";
            $html .= "</tr>";
        }

        if ($pengaduans->isEmpty()) {
            $html .= "<tr><td colspan='7' style='text-align:center; padding:15px;'>Tidak ada laporan pengaduan pada periode ini.</td></tr>";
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
        $fileName = 'Laporan_Pengaduan_SAWARGA' . $safePeriode . '_' . date('d-m-Y') . '.pdf';

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }

    /** Detail pengaduan untuk admin */
    public function adminShow(Pengaduan $pengaduan)
    {
        $pengaduan->load(['user.penduduk', 'kategori']);
        return view('dashboard admin.detailpengaduan', compact('pengaduan'));
    }

    /** Update status + toggle publik oleh admin */
    public function adminUpdate(Request $request, Pengaduan $pengaduan)
    {
        $validated = $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai,ditolak',
            'catatan_admin' => 'nullable|string|max:1000',
        ]);

        $validated['admin_id'] = session('admin_id');

        $pengaduan->update($validated);

        return redirect()->route('admin.pengaduan.detail', $pengaduan)
            ->with('success', 'Status pengaduan berhasil diperbarui.');
    }

    /** Toggle tampil_publik via AJAX/form */
    public function togglePublik(Pengaduan $pengaduan)
    {
        if (!$pengaduan->tampil_publik) {
            $count = Pengaduan::where('tampil_publik', true)->count();
            if ($count >= 3) {
                return response()->json(['error' => 'Maksimal hanya 3 laporan yang bisa ditampilkan di publik.'], 400);
            }
        }
        $pengaduan->update(['tampil_publik' => !$pengaduan->tampil_publik]);
        return response()->json(['tampil_publik' => $pengaduan->tampil_publik]);
    }

    /** Hapus pengaduan oleh admin */
    public function adminDestroy(Pengaduan $pengaduan)
    {
        if ($pengaduan->foto) {
            Storage::disk('public')->delete($pengaduan->foto);
        }
        $pengaduan->delete();

        return redirect()->route('admin.pengaduan')
            ->with('success', 'Pengaduan berhasil dihapus.');
    }


    // ══════════════════════════════════════════════════════════
    //  PUBLIC / GUEST
    // ══════════════════════════════════════════════════════════

    /** Halaman publik layanan pengaduan */
    public function publicIndex()
    {
        $laporanPublik = Pengaduan::with('kategori')
            ->tampilPublik()
            ->latest()
            ->take(6)
            ->get();

        $stats = [
            'total' => Pengaduan::count(),
            'selesai' => Pengaduan::where('status', 'selesai')->count(),
            'diproses' => Pengaduan::where('status', 'diproses')->count(),
        ];

        return view('website.interaksi layanan.layananpengaduan', compact('laporanPublik', 'stats'));
    }
}
