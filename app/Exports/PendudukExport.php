<?php

namespace App\Exports;

use App\Models\Penduduk;
use App\Models\ProfilDesa;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PendudukExport implements FromView, ShouldAutoSize, WithStyles
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function view(): View
    {
        $query = Penduduk::query();

        // Filter standar dari form pencarian
        if ($this->request->filled('search')) {
            $search = $this->request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%");
            });
        }
        if ($this->request->filled('rt'))     $query->where('rt', $this->request->rt);
        if ($this->request->filled('rw'))     $query->where('rw', $this->request->rw);
        if ($this->request->filled('status')) $query->where('status', $this->request->status);

        // Filter ekspor
        $filterEkspor = $this->request->input('filter_ekspor', '');
        $labelFilter  = 'Semua Data';

        if ($filterEkspor === 'wilayah') {
            if ($this->request->filled('rt_ekspor')) $query->where('rt', $this->request->rt_ekspor);
            if ($this->request->filled('rw_ekspor')) $query->where('rw', $this->request->rw_ekspor);
            $rtLabel = $this->request->filled('rt_ekspor') ? 'RT ' . str_pad($this->request->rt_ekspor, 3, '0', STR_PAD_LEFT) : 'Semua RT';
            $rwLabel = $this->request->filled('rw_ekspor') ? 'RW ' . str_pad($this->request->rw_ekspor, 2, '0', STR_PAD_LEFT) : 'Semua RW';
            $labelFilter = "Wilayah {$rtLabel} / {$rwLabel}";
        } elseif ($filterEkspor === 'usia') {
            $usia = $this->request->input('usia_ekspor', 'dewasa');
            $now  = Carbon::now();
            $labelUsia = [
                'balita'  => 'Balita (0-5 Tahun)',
                'anak'    => 'Anak-anak (6-12 Tahun)',
                'remaja'  => 'Remaja (13-17 Tahun)',
                'dewasa'  => 'Dewasa (18-59 Tahun)',
                'lansia'  => 'Lansia (60+ Tahun)',
            ];
            $labelFilter = $labelUsia[$usia] ?? 'Semua Usia';
            switch ($usia) {
                case 'balita': $query->whereDate('tanggal_lahir', '>=', $now->copy()->subYears(5)->toDateString()); break;
                case 'anak':   $query->whereDate('tanggal_lahir', '<', $now->copy()->subYears(5)->toDateString())->whereDate('tanggal_lahir', '>=', $now->copy()->subYears(12)->toDateString()); break;
                case 'remaja': $query->whereDate('tanggal_lahir', '<', $now->copy()->subYears(12)->toDateString())->whereDate('tanggal_lahir', '>=', $now->copy()->subYears(18)->toDateString()); break;
                case 'dewasa': $query->whereDate('tanggal_lahir', '<', $now->copy()->subYears(18)->toDateString())->whereDate('tanggal_lahir', '>=', $now->copy()->subYears(59)->toDateString()); break;
                case 'lansia': $query->whereDate('tanggal_lahir', '<', $now->copy()->subYears(59)->toDateString()); break;
            }
        }

        $penduduks = $query->orderBy('rt')->orderBy('rw')->orderBy('nama')->get();

        // Info kop
        $profilDesa     = ProfilDesa::first();
        $kepalaDesaNama = $profilDesa->kepala_desa ?? 'Kepala Desa';
        $kepalaDesaNip  = $profilDesa->nip_kepala_desa ?? '';
        $namaDesa       = 'Desa Bogares Lor';
        $namaKecamatan  = 'Kec. Pangkah, Kab. Tegal';
        $tglCetak       = Carbon::now();
        $bulanId = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
        $tanggalLaporan = $tglCetak->format('d') . ' ' . $bulanId[(int)$tglCetak->format('n')] . ' ' . $tglCetak->format('Y');
        $totalData      = $penduduks->count();

        return view('dashboard admin.exports.penduduk', compact(
            'penduduks', 'labelFilter', 'kepalaDesaNama', 'kepalaDesaNip',
            'namaDesa', 'namaKecamatan', 'tanggalLaporan', 'totalData'
        ));
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            2 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }
}
