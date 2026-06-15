<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PendudukController extends Controller
{
    // ── Admin: Daftar penduduk ──────────────────────────────────
    public function index(Request $request)
    {
        $query = Penduduk::with('user')->latest();

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($qb) use ($q) {
                $qb->where('nama', 'like', "%$q%")
                    ->orWhere('nik', 'like', "%$q%")
                    ->orWhere('alamat', 'like', "%$q%");
            });
        }

        if ($request->filled('rt')) {
            $query->where('rt', $request->rt);
        }

        if ($request->filled('rw')) {
            $query->where('rw', $request->rw);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $penduduks = $query->paginate(10)->withQueryString();

        // Untuk dropdown filter
        $rts = Penduduk::select('rt')->distinct()->orderBy('rt')->pluck('rt');
        $rws = Penduduk::select('rw')->distinct()->orderBy('rw')->pluck('rw');

        // Statistik singkat untuk header
        $stats = [
            'total' => Penduduk::count(),
            'aktif' => Penduduk::where('status', 'aktif')->count(),
            'pending' => Penduduk::where('status', 'pending')->count(),
            'laki' => Penduduk::where('jenis_kelamin', 'Laki-laki')->count(),
            'perempuan' => Penduduk::where('jenis_kelamin', 'Perempuan')->count(),
        ];

        return view('dashboard admin.datapenduduk', compact('penduduks', 'rts', 'rws', 'stats'));
    }
    // ----- ADMIN: EKSPOR DATA PENDUDUK KE EXCEL -----
    public function exportExcel(Request $request)
    {
        $fileName = 'Laporan_Data_Penduduk_SAWARGA_' . date('d-m-Y') . '.xlsx';
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\PendudukExport($request), $fileName);
    }

    // ----- ADMIN: EKSPOR DATA PENDUDUK KE PDF -----
    public function exportPdf(Request $request)
    {
        $query = \App\Models\Penduduk::query();

        // Filter standar dari form pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%");
            });
        }
        if ($request->filled('rt')) $query->where('rt', $request->rt);
        if ($request->filled('rw')) $query->where('rw', $request->rw);
        if ($request->filled('status')) $query->where('status', $request->status);

        // Filter ekpsor: wilayah (rt_ekspor / rw_ekspor)
        $filterEkspor = $request->input('filter_ekspor', '');
        $labelFilter  = 'Semua Data';

        if ($filterEkspor === 'wilayah') {
            if ($request->filled('rt_ekspor')) $query->where('rt', $request->rt_ekspor);
            if ($request->filled('rw_ekspor')) $query->where('rw', $request->rw_ekspor);
            $rtLabel = $request->filled('rt_ekspor') ? 'RT ' . str_pad($request->rt_ekspor, 3, '0', STR_PAD_LEFT) : 'Semua RT';
            $rwLabel = $request->filled('rw_ekspor') ? 'RW ' . str_pad($request->rw_ekspor, 2, '0', STR_PAD_LEFT) : 'Semua RW';
            $labelFilter = "Wilayah {$rtLabel} / {$rwLabel}";
        } elseif ($filterEkspor === 'usia') {
            $usia = $request->input('usia_ekspor', 'dewasa');
            $now  = \Carbon\Carbon::now();
            $labelUsia = ['balita'=>'Balita (0-5 Tahun)','anak'=>'Anak-anak (6-12 Tahun)','remaja'=>'Remaja (13-17 Tahun)','dewasa'=>'Dewasa (18-59 Tahun)','lansia'=>'Lansia (60+ Tahun)'];
            $labelFilter = $labelUsia[$usia] ?? 'Semua Usia';
            switch ($usia) {
                case 'balita':  $query->whereDate('tanggal_lahir', '>=', $now->copy()->subYears(5)->toDateString()); break;
                case 'anak':    $query->whereDate('tanggal_lahir', '<', $now->copy()->subYears(5)->toDateString())->whereDate('tanggal_lahir', '>=', $now->copy()->subYears(12)->toDateString()); break;
                case 'remaja':  $query->whereDate('tanggal_lahir', '<', $now->copy()->subYears(12)->toDateString())->whereDate('tanggal_lahir', '>=', $now->copy()->subYears(18)->toDateString()); break;
                case 'dewasa':  $query->whereDate('tanggal_lahir', '<', $now->copy()->subYears(18)->toDateString())->whereDate('tanggal_lahir', '>=', $now->copy()->subYears(59)->toDateString()); break;
                case 'lansia':  $query->whereDate('tanggal_lahir', '<', $now->copy()->subYears(59)->toDateString()); break;
            }
        }

        $penduduks = $query->orderBy('rt')->orderBy('rw')->orderBy('nama')->get();

        // Kop & Tanda Tangan
        $profilDesa     = \App\Models\ProfilDesa::first();
        $kepalaDesaNama = $profilDesa->kepala_desa ?? 'Kepala Desa';
        $kepalaDesaNip  = $profilDesa->nip_kepala_desa ?? '';
        $namaDesa       = 'Desa Bogares Lor';
        $namaKecamatan  = 'Kec. Pangkah, Kab. Tegal';
        $bulanId = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
        $tglCetak = \Carbon\Carbon::now();
        $tanggalLaporan = $tglCetak->format('d') . ' ' . $bulanId[(int)$tglCetak->format('n')] . ' ' . $tglCetak->format('Y');

        $html = "
        <html><head><style>
            @page { margin: 25px; }
            body { font-family: Arial, sans-serif; font-size: 9px; color: #1E293B; }
            .kop { text-align: center; border-bottom: 2px solid #0B132B; padding-bottom: 10px; margin-bottom: 14px; }
            .kop h2 { margin: 0 0 4px 0; font-size: 14px; color: #0B132B; }
            .kop p  { margin: 0; font-size: 10px; color: #475569; }
            .info-tbl { width: 100%; margin-bottom: 12px; font-size: 9px; }
            .info-tbl td { padding: 2px; }
            table.dt { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
            table.dt thead tr { background-color: #0B132B; color: #fff; }
            table.dt thead th { padding: 5px 4px; font-size: 7.5px; font-weight: bold; text-align: left; border: 1px solid #1E3A5F; }
            table.dt tbody tr:nth-child(even) { background-color: #F8FAFC; }
            table.dt tbody td { padding: 4px; font-size: 7.5px; border: 1px solid #E2E8F0; }
            .ttd { text-align: right; margin-top: 28px; }
            .ttd-box { display: inline-block; text-align: center; width: 190px; font-size: 9px; }
            .ttd-space { height: 50px; }
        </style></head>
        <body>
            <div class='kop'>
                <h2>LAPORAN DATA PENDUDUK</h2>
                <p><b>{$namaDesa} &ndash; {$namaKecamatan}</b></p>
            </div>
            <table class='info-tbl'>
                <tr><td width='80'><b>Filter</b></td><td width='10'>:</td><td>{$labelFilter}</td></tr>
                <tr><td><b>Total Data</b></td><td>:</td><td>" . $penduduks->count() . " Orang</td></tr>
            </table>
            <table class='dt'>
                <thead>
                    <tr>
                        <th style='width:22px; text-align:center;'>NO</th>
                        <th style='width:95px;'>NIK</th>
                        <th style='width:100px;'>NAMA LENGKAP</th>
                        <th style='width:20px; text-align:center;'>JK</th>
                        <th style='width:80px;'>TTL</th>
                        <th style='width:90px;'>ALAMAT</th>
                        <th style='width:30px; text-align:center;'>RT/RW</th>
                        <th style='width:50px;'>PEKERJAAN</th>
                        <th style='width:40px; text-align:center;'>STATUS</th>
                    </tr>
                </thead>
                <tbody>
        ";

        $no = 1;
        foreach ($penduduks as $p) {
            $statusText  = strtoupper($p->status ?? '-');
            $statusColor = $p->status === 'aktif' ? 'color:#065F46; font-weight:bold;' : 'color:#92400E; font-weight:bold;';
            $html .= "<tr>";
            $html .= "<td style='text-align:center;'>{$no}</td>";
            $html .= "<td style='font-size:7px;'>" . ($p->nik ?? '-') . "</td>";
            $html .= "<td style='font-weight:bold;'>" . strtoupper($p->nama ?? '-') . "</td>";
            $html .= "<td style='text-align:center;'>" . ($p->jenis_kelamin === 'Laki-laki' ? 'L' : 'P') . "</td>";
            $html .= "<td>" . ($p->tempat_lahir ?? '-') . ", " . ($p->tanggal_lahir ? $p->tanggal_lahir->format('d/m/Y') : '-') . "</td>";
            $html .= "<td>" . ($p->alamat ?? '-') . "</td>";
            $html .= "<td style='text-align:center;'>" . str_pad($p->rt, 3, '0', STR_PAD_LEFT) . "/" . str_pad($p->rw, 2, '0', STR_PAD_LEFT) . "</td>";
            $html .= "<td>" . ($p->pekerjaan ?? '-') . "</td>";
            $html .= "<td style='text-align:center; {$statusColor}'>{$statusText}</td>";
            $html .= "</tr>";
            $no++;
        }
        if ($penduduks->isEmpty()) {
            $html .= "<tr><td colspan='9' style='text-align:center; padding:14px;'>Tidak ada data penduduk dengan filter ini.</td></tr>";
        }

        $html .= "
                </tbody>
            </table>
            <div class='ttd'>
                <div class='ttd-box'>
                    <p>{$namaDesa}, {$tanggalLaporan}</p>
                    <p>Kepala Desa,</p>
                    <div class='ttd-space'></div>
                    <p style='font-weight:bold; text-decoration:underline;'>{$kepalaDesaNama}</p>
                    " . ($kepalaDesaNip ? "<p>NIP. {$kepalaDesaNip}</p>" : "") . "
                </div>
            </div>
        </body></html>";

        $options = new \Dompdf\Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Arial');

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $safeFilter = preg_replace('/[^A-Za-z0-9]/', '_', $labelFilter);
        $fileName = "Laporan_Penduduk_{$safeFilter}_" . date('d-m-Y') . '.pdf';

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }
    // ── Admin: Form tambah ──────────────────────────────────────
    public function create()
    {
        return view('dashboard admin.inputpenduduk');
    }

    // ── Admin: Simpan penduduk baru ─────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|digits:16|unique:penduduks,nik',
            'nama' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'golongan_darah' => 'required|in:A,B,AB,O,Tidak Tahu',
            'no_kk' => 'required|digits:16',
            'status_keluarga' => 'required|string',
            'alamat' => 'required|string',
            'rt' => 'required|string|max:10',
            'rw' => 'required|string|max:10',
            'agama' => 'required|string',
            'pendidikan' => 'required|string',
            'pekerjaan' => 'required|string|max:100',
            'status_perkawinan' => 'required|string',
            'no_hp' => 'nullable|string|max:20',
        ]);

        Penduduk::create($request->only([
            'nik',
            'nama',
            'tempat_lahir',
            'tanggal_lahir',
            'jenis_kelamin',
            'golongan_darah',
            'no_kk',
            'status_keluarga',
            'alamat',
            'rt',
            'rw',
            'agama',
            'pendidikan',
            'pekerjaan',
            'status_perkawinan',
            'no_hp',
        ]));

        return redirect()->route('admin.penduduk')
            ->with('success', 'Data penduduk berhasil ditambahkan.');
    }

    // ── Admin: Form edit ────────────────────────────────────────
    public function edit($id)
    {
        $penduduk = Penduduk::with('user')->findOrFail($id);
        return view('dashboard admin.inputpenduduk', compact('penduduk'));
    }

    // ── Admin: Update ───────────────────────────────────────────
    public function update(Request $request, $id)
    {
        $penduduk = Penduduk::findOrFail($id);

        $request->validate([
            'nik' => 'required|digits:16|unique:penduduks,nik,' . $id,
            'nama' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'golongan_darah' => 'required|in:A,B,AB,O,Tidak Tahu',
            'no_kk' => 'required|digits:16',
            'status_keluarga' => 'required|string',
            'alamat' => 'required|string',
            'rt' => 'required|string|max:10',
            'rw' => 'required|string|max:10',
            'agama' => 'required|string',
            'pendidikan' => 'required|string',
            'pekerjaan' => 'required|string|max:100',
            'status_perkawinan' => 'required|string',
            'no_hp' => 'nullable|string|max:20',
        ]);

        $penduduk->update($request->only([
            'nik',
            'nama',
            'tempat_lahir',
            'tanggal_lahir',
            'jenis_kelamin',
            'golongan_darah',
            'no_kk',
            'status_keluarga',
            'alamat',
            'rt',
            'rw',
            'agama',
            'pendidikan',
            'pekerjaan',
            'status_perkawinan',
            'no_hp',
        ]));

        return redirect()->route('admin.penduduk')
            ->with('success', 'Data penduduk berhasil diperbarui.');
    }

    // ── Admin: Hapus ────────────────────────────────────────────
    public function destroy($id)
    {
        $penduduk = Penduduk::findOrFail($id);

        // Jika linked ke user, lepas dulu status aktif
        if ($penduduk->user) {
            $penduduk->user->update(['nik' => null]);
        }

        $penduduk->delete();

        return redirect()->route('admin.penduduk')
            ->with('success', 'Data penduduk berhasil dihapus.');
    }

    // ── Admin: Detail Kartu Keluarga ────────────────────────────
    public function detailKK($noKk)
    {
        $anggota = Penduduk::with('user')
            ->where('no_kk', $noKk)
            ->orderByRaw("FIELD(status_keluarga, 'Kepala Keluarga') DESC")
            ->get();

        if ($anggota->isEmpty()) {
            return redirect()->route('admin.penduduk')
                ->with('error', 'Data Kartu Keluarga tidak ditemukan.');
        }

        return view('dashboard admin.detailKK', compact('anggota', 'noKk'));
    }

    // ── Guest: Statistik ────────────────────────────────────────
    public function statistik()
    {
        $total = Penduduk::count();
        $totalKK = Penduduk::where('status_keluarga', 'Kepala Keluarga')->count();
        $laki = Penduduk::where('jenis_kelamin', 'Laki-laki')->count();
        $perempuan = Penduduk::where('jenis_kelamin', 'Perempuan')->count();

        $pctLaki = $total > 0 ? round($laki / $total * 100) : 0;
        $pctPerempuan = $total > 0 ? 100 - $pctLaki : 0;

        $now = now();
        $usia = [
            'balita' => Penduduk::whereDate('tanggal_lahir', '>=', $now->copy()->subYears(5))->count(),
            'anak' => Penduduk::whereDate('tanggal_lahir', '<', $now->copy()->subYears(5))
                ->whereDate('tanggal_lahir', '>=', $now->copy()->subYears(12))->count(),
            'remaja' => Penduduk::whereDate('tanggal_lahir', '<', $now->copy()->subYears(12))
                ->whereDate('tanggal_lahir', '>=', $now->copy()->subYears(18))->count(),
            'dewasa' => Penduduk::whereDate('tanggal_lahir', '<', $now->copy()->subYears(18))
                ->whereDate('tanggal_lahir', '>=', $now->copy()->subYears(59))->count(),
            'lansia' => Penduduk::whereDate('tanggal_lahir', '<', $now->copy()->subYears(59))->count(),
        ];
        $maxUsia = max(array_values($usia)) ?: 1;

        $rawPendidikan = Penduduk::selectRaw('pendidikan, COUNT(*) as jumlah')
            ->groupBy('pendidikan')->get();

        $pendidikanMap = [];
        foreach ($rawPendidikan as $pd) {
            $label = trim($pd->pendidikan);
            $upperLabel = strtoupper($label);
            if (str_contains($upperLabel, 'TIDAK') || str_contains($upperLabel, 'BELUM SEKOLAH')) {
                $cleanLabel = 'TIDAK / BELUM SEKOLAH';
            } elseif (str_contains($upperLabel, 'BELUM TAMAT SD') || str_contains($upperLabel, 'BELUM TAMAT SEKOLAH DASAR')) {
                $cleanLabel = 'BELUM TAMAT SD / SEDERAJAT';
            } elseif (str_contains($upperLabel, 'TAMAT SD') || str_contains($upperLabel, 'SEKOLAH DASAR') || str_contains($upperLabel, 'SD / SEDERAJAT')) {
                $cleanLabel = 'TAMAT SD / SEDERAJAT';
            } elseif (str_contains($upperLabel, 'SMP') || str_contains($upperLabel, 'SLTP') || str_contains($upperLabel, 'MENENGAH PERTAMA')) {
                $cleanLabel = 'SLTP / SEDERAJAT';
            } elseif (str_contains($upperLabel, 'SMA') || str_contains($upperLabel, 'SMK') || str_contains($upperLabel, 'SLTA') || (str_contains($upperLabel, 'SEDERAJAT') && (str_contains($upperLabel, 'ATAS') || str_contains($upperLabel, 'SMA')))) {
                $cleanLabel = 'SLTA / SEDERAJAT';
            } elseif (str_contains($upperLabel, 'D1') || str_contains($upperLabel, 'D2') || str_contains($upperLabel, 'DIPLOMA I / II')) {
                $cleanLabel = 'DIPLOMA I / II';
            } elseif (str_contains($upperLabel, 'D3') || str_contains($upperLabel, 'DIPLOMA III') || str_contains($upperLabel, 'AKADEMI') || str_contains($upperLabel, 'S.MUDA')) {
                $cleanLabel = 'AKADEMI / DIPLOMA III / S.MUDA';
            } elseif (str_contains($upperLabel, 'S1') || str_contains($upperLabel, 'STRATA I') || str_contains($upperLabel, 'D4') || str_contains($upperLabel, 'DIPLOMA IV') || str_contains($upperLabel, 'SARJANA')) {
                $cleanLabel = 'DIPLOMA IV / STRATA I';
            } elseif (str_contains($upperLabel, 'S2') || str_contains($upperLabel, 'STRATA II')) {
                $cleanLabel = 'STRATA II';
            } elseif (str_contains($upperLabel, 'S3') || str_contains($upperLabel, 'STRATA III')) {
                $cleanLabel = 'STRATA III';
            } else {
                $cleanLabel = $label ?: 'Lainnya';
            }

            if (!isset($pendidikanMap[$cleanLabel])) {
                $pendidikanMap[$cleanLabel] = 0;
            }
            $pendidikanMap[$cleanLabel] += $pd->jumlah;
        }

        $pendidikan = collect();
        foreach ($pendidikanMap as $name => $jumlah) {
            $pendidikan->push((object)[
                'pendidikan' => $name,
                'jumlah' => $jumlah
            ]);
        }
        $pendidikan = $pendidikan->sortByDesc('jumlah')->values();
        $maxPendidikan = $pendidikan->max('jumlah') ?: 1;

        $pekerjaanRaw = Penduduk::selectRaw('pekerjaan, COUNT(*) as jumlah')
            ->groupBy('pekerjaan')->orderByDesc('jumlah')->limit(6)->get();

        $agama = Penduduk::selectRaw('agama, COUNT(*) as jumlah')
            ->groupBy('agama')->orderByDesc('jumlah')->get();

        $perRw = Penduduk::selectRaw('rw,
                    COUNT(*) as total,
                    SUM(CASE WHEN jenis_kelamin="Laki-laki" THEN 1 ELSE 0 END) as laki,
                    SUM(CASE WHEN jenis_kelamin="Perempuan" THEN 1 ELSE 0 END) as perempuan,
                    COUNT(DISTINCT rt) as jumlah_rt')
            ->groupBy('rw')->orderBy('rw')->get();

        return view('website.statistik', compact(
            'total',
            'totalKK',
            'laki',
            'perempuan',
            'pctLaki',
            'pctPerempuan',
            'usia',
            'maxUsia',
            'pendidikan',
            'maxPendidikan',
            'pekerjaanRaw',
            'agama',
            'perRw'
        ));
    }

    // ── User: Halaman profil (auto-fill dari data penduduk) ─────
    public function profile()
    {
        $user = auth()->user();
        $penduduk = $user->penduduk;
        return view('dashboard user.profile', compact('user', 'penduduk'));
    }

    // ── User: Update profil (termasuk email) ──────
    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        $penduduk = $user->penduduk;

        $request->validate([
            'email'             => 'required|email|unique:users,email,' . $user->id,
            'no_hp'             => 'nullable|string|max:20',
            'golongan_darah'    => 'nullable|string|max:10',
        ]);

        // Update email di tabel users
        $user->update(['email' => $request->email]);

        // Update profil di tabel penduduks
        if ($penduduk) {
            $penduduk->update($request->only([
                'no_hp',
                'golongan_darah',
            ]));
        }

        return back()->with('success', 'Profil dan email berhasil diperbarui.');
    }

    // ── User: Buat surat (auto-fill dari data penduduk) ─────────
    public function buatSurat()
    {
        $user = auth()->user();
        $penduduk = $user->penduduk;
        return view('dashboard user.buatsurat', compact('user', 'penduduk'));
    }

    // ── User: Dashboard utama ────────────────────────────────────
    public function dashboard()
    {
        $user = auth()->user();
        $penduduk = $user->penduduk;

        $totalSurat = \App\Models\PengajuanSurat::where('user_id', $user->id)->count();
        $totalPengaduan = \App\Models\Pengaduan::where('user_id', $user->id)
            ->whereIn('status', ['menunggu', 'diproses'])->count();
        $totalUmkm = \App\Models\UmkmProduct::where('user_id', $user->id)->count();

        return view('dashboard user.dashboard', compact('user', 'penduduk', 'totalSurat', 'totalPengaduan', 'totalUmkm'));
    }

    // ── User: Informasi Akun ─────────────────────────────────────
    public function informasiakun()
    {
        $user = auth()->user();
        $penduduk = $user->penduduk;
        return view('dashboard user.informasiakun', compact('user', 'penduduk'));
    }

    // ── User: Update Password ────────────────────────────────────
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/[A-Za-z]/',
                'regex:/[0-9]/',
            ],
        ], [
            'password.min' => 'Password baru harus terdiri dari minimal 8 karakter.',
            'password.regex' => 'Password baru harus berupa kombinasi huruf dan angka.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak cocok dengan data kami.']);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Password berhasil diperbarui. Silakan login kembali dengan password baru Anda.');
    }
}
