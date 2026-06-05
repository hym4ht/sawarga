<?php

namespace App\Exports;

use App\Models\PengajuanSurat;
use App\Models\ProfilDesa;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PengajuanSuratExport implements FromView, ShouldAutoSize, WithStyles
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function view(): View
    {
        $query = PengajuanSurat::with(['user.penduduk', 'jenisSurat', 'admin'])->latest();

        // 2. Filter standar
        if ($this->request->filled('search')) {
            $search = $this->request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_surat', 'like', "%{$search}%")
                    ->orWhereHas('user.penduduk', function ($q2) use ($search) {
                        $q2->where('nama', 'like', "%{$search}%");
                    });
            });
        }
        if ($this->request->filled('status') && $this->request->status != 'Semua Status') {
            $query->where('status', $this->request->status);
        }
        if ($this->request->filled('jenis_surat') && $this->request->jenis_surat != 'Semua Jenis') {
            $query->where('jenis_surat_id', $this->request->jenis_surat);
        }

        // 3. Filter periode
        $periode      = $this->request->input('periode_ekspor', '');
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
                $tglMinggu   = $this->request->input('tgl_minggu_ekspor', date('Y-m-d'));
                $awalMinggu  = Carbon::parse($tglMinggu)->startOfWeek(Carbon::MONDAY);
                $akhirMinggu = Carbon::parse($tglMinggu)->endOfWeek(Carbon::SUNDAY);
                $query->whereBetween('created_at', [$awalMinggu->startOfDay(), $akhirMinggu->endOfDay()]);
                $labelPeriode = 'Minggu ' . $awalMinggu->format('d') . ' – ' . $akhirMinggu->format('d') . ' ' . $bulanId[(int)$akhirMinggu->format('n')] . ' ' . $akhirMinggu->format('Y');
                break;
            case 'bulanan':
                $bulan      = (int) $this->request->input('bulan_ekspor', date('m'));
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

        $pengajuans = $query->get();

        // 4. Info desa
        $profilDesa     = ProfilDesa::first();
        $kepalaDesaNama = $profilDesa->kepala_desa     ?? 'Kepala Desa';
        $kepalaDesaNip  = $profilDesa->nip_kepala_desa ?? '';
        $namaDesa       = 'Desa Bogares Lor';
        $namaKecamatan  = 'Kec. Pangkah, Kab. Tegal';
        $tanggalCetak   = Carbon::now();
        $tanggalLaporan = $tanggalCetak->format('d') . ' ' . $bulanId[(int)$tanggalCetak->format('n')] . ' ' . $tanggalCetak->format('Y');

        return view('dashboard admin.exports.pengajuan_surat', compact(
            'pengajuans',
            'labelPeriode',
            'namaDesa',
            'namaKecamatan',
            'tanggalLaporan',
            'kepalaDesaNama',
            'kepalaDesaNip'
        ));
    }

    public function styles(Worksheet $sheet)
    {
        // Styling tambahan jika diperlukan (auto size dan view sudah cukup menangani sebagian besar styling)
        // Kita biarkan kosong agar mengambil dari HTML inline style saja
        return [];
    }
}
