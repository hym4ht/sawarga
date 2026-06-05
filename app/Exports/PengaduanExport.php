<?php

namespace App\Exports;

use App\Models\Pengaduan;
use App\Models\ProfilDesa;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PengaduanExport implements FromView, ShouldAutoSize, WithStyles
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function view(): View
    {
        // 1. Ambil data dengan relasi
        $query = Pengaduan::with(['user.penduduk', 'kategori', 'admin'])->latest();

        // 2. Filter standar
        if ($this->request->filled('search')) {
            $search = $this->request->search;
            $query->where(function ($q) use ($search) {
                $q->where('subjek', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($qUser) use ($search) {
                      $qUser->where('name', 'like', "%{$search}%");
                  });
            });
        }
        if ($this->request->filled('status') && $this->request->status != 'Semua Status') {
            $query->where('status', $this->request->status);
        }
        if ($this->request->filled('kategori') && $this->request->kategori != 'Semua Kategori') {
            $query->where('kategori_id', $this->request->kategori);
        }

        // 3. Filter periode ekspor
        $periode     = $this->request->input('periode_ekspor', '');
        $labelPeriode = '';
        $bulanId = [
            1=>'Januari', 2=>'Februari', 3=>'Maret', 4=>'April', 5=>'Mei', 6=>'Juni',
            7=>'Juli', 8=>'Agustus', 9=>'September', 10=>'Oktober', 11=>'November', 12=>'Desember'
        ];

        switch ($periode) {
            case 'harian':
                $tgl = $this->request->input('tgl_ekspor', date('Y-m-d'));
                $query->whereDate('created_at', $tgl);
                $parsedTgl = Carbon::parse($tgl);
                $labelPeriode = 'Tanggal ' . $parsedTgl->format('d') . ' ' . $bulanId[(int)$parsedTgl->format('n')] . ' ' . $parsedTgl->format('Y');
                break;

            case 'mingguan':
                $tglMinggu = $this->request->input('tgl_minggu_ekspor', date('Y-m-d'));
                $awalMinggu = Carbon::parse($tglMinggu)->startOfWeek(Carbon::MONDAY);
                $akhirMinggu = Carbon::parse($tglMinggu)->endOfWeek(Carbon::SUNDAY);
                $query->whereBetween('created_at', [$awalMinggu->startOfDay(), $akhirMinggu->endOfDay()]);
                $labelPeriode = 'Minggu ' . $awalMinggu->format('d') . ' – ' . $akhirMinggu->format('d') . ' ' . $bulanId[(int)$akhirMinggu->format('n')] . ' ' . $akhirMinggu->format('Y');
                break;

            case 'bulanan':
                $bulan = (int) $this->request->input('bulan_ekspor', date('m'));
                $tahunBulan = (int) $this->request->input('tahun_bulan_ekspor', date('Y'));
                $query->whereMonth('created_at', $bulan)->whereYear('created_at', $tahunBulan);
                $labelPeriode = $bulanId[$bulan] . ' ' . $tahunBulan;
                break;

            case 'tahunan':
                $tahun = (int) $this->request->input('tahun_ekspor', date('Y'));
                $query->whereYear('created_at', $tahun);
                $labelPeriode = 'Tahun ' . $tahun;
                break;

            default:
                $labelPeriode = 'Semua Data';
                break;
        }

        $pengaduans = $query->get();

        // 4. Info Kop & Tanda Tangan
        $profilDesa  = ProfilDesa::first();
        $kepalaDesaNama = $profilDesa->kepala_desa ?? 'Kepala Desa';
        $kepalaDesaNip  = $profilDesa->nip_kepala_desa ?? '';
        $namaDesa       = 'Desa Bogares Lor';
        $namaKecamatan  = 'Kec. Pangkah, Kab. Tegal';
        $tanggalCetak   = Carbon::now();
        $tanggalLaporan = $tanggalCetak->format('d') . ' ' . $bulanId[(int)$tanggalCetak->format('n')] . ' ' . $tanggalCetak->format('Y');
        $totalData      = $pengaduans->count();

        return view('dashboard admin.exports.pengaduan', compact(
            'pengaduans', 'labelPeriode', 'kepalaDesaNama', 'kepalaDesaNip',
            'namaDesa', 'namaKecamatan', 'tanggalLaporan', 'totalData'
        ));
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1    => ['font' => ['bold' => true, 'size' => 14]],
            2    => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }
}
