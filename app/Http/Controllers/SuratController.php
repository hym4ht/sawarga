<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JenisSurat;
use App\Models\PengajuanSurat;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpWord\TemplateProcessor;
use PhpOffice\PhpWord\IOFactory as WordIOFactory;
use PhpOffice\PhpWord\Settings as WordSettings;
use Illuminate\Support\Facades\Auth;
use Dompdf\Dompdf;
use Dompdf\Options;

class SuratController extends Controller
{
    // ----- ADMIN: JENIS SURAT -----
    public function adminJenisIndex()
    {
        $jenisSurats = JenisSurat::orderBy('urutan')->paginate(10);
        return view('dashboard admin.jenissurat', compact('jenisSurats'));
    }

    public function adminJenisCreate()
    {
        // $jenisSurat tidak dikirim → view masuk mode Tambah ($isEdit = false)
        return view('dashboard admin.tambahsurat');
    }

    public function adminJenisStore(Request $request)
    {
        $request->validate([
            'nama_surat' => 'required|string|max:255',
            'kode_surat' => 'required|string|max:50',
            'template_surat' => 'required|mimes:docx|max:5120',
        ]);

        $templatePath = $request->file('template_surat')->store('templates', 'public');

        $parameterCustom = [];
        if ($request->has('custom_keys')) {
            foreach ($request->custom_keys as $index => $key) {
                if (!empty($key)) {
                    $parameterCustom[] = [
                        'key' => $key,
                        'label' => $request->custom_labels[$index] ?? '',
                        'tipe' => $request->custom_types[$index] ?? 'text',
                        'wajib' => isset($request->custom_required[$index]),
                    ];
                }
            }
        }

        JenisSurat::create([
            'nama_surat' => $request->nama_surat,
            'kode_surat' => $request->kode_surat,
            'deskripsi' => $request->deskripsi,
            'template_path' => $templatePath,
            'dokumen_wajib' => collect($request->dokumen_wajib)->filter()->values()->toArray(),
            'parameter_custom' => $parameterCustom,
            'is_active' => $request->has('is_active'),
            'urutan' => $request->urutan ?? 0,
        ]);

        return redirect()->route('admin.jenissurat')->with('success', 'Jenis Surat berhasil ditambahkan.');
    }

    public function adminJenisUpdateStatus(Request $request, $id)
    {
        $jenisSurat = JenisSurat::findOrFail($id);
        $jenisSurat->update(['is_active' => !$jenisSurat->is_active]);
        return back()->with('success', 'Status jenis surat berhasil diubah.');
    }

    public function adminJenisDestroy($id)
    {
        $jenisSurat = JenisSurat::findOrFail($id);
        if ($jenisSurat->template_path) {
            Storage::disk('public')->delete($jenisSurat->template_path);
        }
        $jenisSurat->delete();
        return back()->with('success', 'Jenis surat berhasil dihapus.');
    }

    public function adminJenisEdit($id)
    {
        $jenisSurat = JenisSurat::findOrFail($id);
        // Pakai view yang sama dengan tambahsurat; $jenisSurat → $isEdit = true
        return view('dashboard admin.tambahsurat', compact('jenisSurat'));
    }

    public function adminJenisUpdate(Request $request, $id)
    {
        $jenisSurat = JenisSurat::findOrFail($id);

        $request->validate([
            'nama_surat' => 'required|string|max:255',
            'kode_surat' => 'required|string|max:50',
            'template_surat' => 'nullable|mimes:docx|max:5120',
        ]);

        if ($request->hasFile('template_surat')) {
            if ($jenisSurat->template_path) {
                Storage::disk('public')->delete($jenisSurat->template_path);
            }
            $templatePath = $request->file('template_surat')->store('templates', 'public');
            $jenisSurat->template_path = $templatePath;
        }

        $parameterCustom = [];
        if ($request->has('custom_keys')) {
            foreach ($request->custom_keys as $index => $key) {
                if (!empty($key)) {
                    $parameterCustom[] = [
                        'key' => $key,
                        'label' => $request->custom_labels[$index] ?? '',
                        'tipe' => $request->custom_types[$index] ?? 'text',
                        'wajib' => isset($request->custom_required[$index]),
                    ];
                }
            }
        }

        $jenisSurat->update([
            'nama_surat' => $request->nama_surat,
            'kode_surat' => $request->kode_surat,
            'deskripsi' => $request->deskripsi,
            'dokumen_wajib' => collect($request->dokumen_wajib)->filter()->values()->toArray(),
            'parameter_custom' => $parameterCustom,
            'is_active' => $request->has('is_active'),
            'urutan' => $request->urutan ?? 0,
        ]);

        return redirect()->route('admin.jenissurat')->with('success', 'Jenis Surat berhasil diperbarui.');
    }

    // ----- ADMIN: DATA PENGAJUAN SURAT -----
    public function adminDataIndex(Request $request)
    {
        $query = PengajuanSurat::with(['user.penduduk', 'jenisSurat'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_surat', 'like', "%{$search}%")
                    ->orWhereHas('user.penduduk', function ($q2) use ($search) {
                        $q2->where('nama', 'like', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status') && $request->status != 'Semua Status') {
            $query->where('status', $request->status);
        }

        if ($request->filled('jenis_surat') && $request->jenis_surat != 'Semua Jenis') {
            $query->where('jenis_surat_id', $request->jenis_surat);
        }

        $pengajuans = $query->paginate(10)->withQueryString();
        $jenisSurats = JenisSurat::orderBy('nama_surat')->get();

        return view('dashboard admin.datasurat', compact('pengajuans', 'jenisSurats'));
    }

    // ----- ADMIN: EKSPOR DATA KE EXCEL (dengan library maatwebsite/excel) -----
    public function exportExcel(Request $request)
    {
        $periode = $request->input('periode_ekspor', '');
        $safePeriode = $periode ? '_' . preg_replace('/[^A-Za-z0-9]/', '_', $periode) : '';
        $fileName = 'Laporan_Pengajuan_Surat' . $safePeriode . '_' . date('d-m-Y') . '.xlsx';

        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\PengajuanSuratExport($request), $fileName);
    }

    // ----- ADMIN: EKSPOR DATA KE PDF (dengan filter periode) -----
    public function exportPdf(Request $request)
    {
        // 1. Ambil data dengan relasi
        $query = PengajuanSurat::with(['user.penduduk', 'jenisSurat', 'admin'])->latest();

        // 2. Filter standar
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_surat', 'like', "%{$search}%")
                    ->orWhereHas('user.penduduk', function ($q2) use ($search) {
                        $q2->where('nama', 'like', "%{$search}%");
                    });
            });
        }
        if ($request->filled('status') && $request->status != 'Semua Status') {
            $query->where('status', $request->status);
        }
        if ($request->filled('jenis_surat') && $request->jenis_surat != 'Semua Jenis') {
            $query->where('jenis_surat_id', $request->jenis_surat);
        }

        // 3. Filter periode
        $periode = $request->input('periode_ekspor', '');
        $labelPeriode = '';
        $bulanId = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        switch ($periode) {
            case 'harian':
                $tgl = $request->input('tgl_ekspor', date('Y-m-d'));
                $query->whereDate('created_at', $tgl);
                $parsedTgl = \Carbon\Carbon::parse($tgl);
                $labelPeriode = 'Tanggal ' . $parsedTgl->format('d') . ' ' . $bulanId[(int) $parsedTgl->format('n')] . ' ' . $parsedTgl->format('Y');
                break;
            case 'mingguan':
                $tglMinggu = $request->input('tgl_minggu_ekspor', date('Y-m-d'));
                $awalMinggu = \Carbon\Carbon::parse($tglMinggu)->startOfWeek(\Carbon\Carbon::MONDAY);
                $akhirMinggu = \Carbon\Carbon::parse($tglMinggu)->endOfWeek(\Carbon\Carbon::SUNDAY);
                $query->whereBetween('created_at', [$awalMinggu->startOfDay(), $akhirMinggu->endOfDay()]);
                $labelPeriode = 'Minggu ' . $awalMinggu->format('d') . ' – ' . $akhirMinggu->format('d') . ' ' . $bulanId[(int) $akhirMinggu->format('n')] . ' ' . $akhirMinggu->format('Y');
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

        $pengajuans = $query->get();

        // 4. Info desa
        $profilDesa = \App\Models\ProfilDesa::first();
        $kepalaDesaNama = $profilDesa->kepala_desa ?? 'Kepala Desa';
        $kepalaDesaNip = $profilDesa->nip_kepala_desa ?? '';
        $namaDesa = 'Desa Bogares Lor';
        $namaKecamatan = 'Kec. Pangkah, Kab. Tegal';
        $tanggalCetak = \Carbon\Carbon::now();
        $tanggalLaporan = $tanggalCetak->format('d') . ' ' . $bulanId[(int) $tanggalCetak->format('n')] . ' ' . $tanggalCetak->format('Y');
        $totalData = $pengajuans->count();

        // 5. Bangun HTML untuk Dompdf
        $html = '<!DOCTYPE html><html><head>';
        $html .= '<meta charset="UTF-8">';
        $html .= '<style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #1E293B; background: #fff; padding: 30px 60px; }

            /* KOP LAPORAN */
            .kop { text-align: center; border-bottom: 2px solid #0B132B; padding-bottom: 10px; margin-bottom: 14px; }
            .kop h1 { font-size: 14px; font-weight: bold; color: #0B132B; letter-spacing: 0.5px; margin-bottom: 2px; }
            .kop h2 { font-size: 11px; color: #334155; margin-bottom: 2px; }

            /* TABEL */
            table.main-table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
            table.main-table thead tr { background-color: #0B132B; color: #fff; }
            table.main-table thead th { padding: 5px 4px; font-size: 7.5px; font-weight: bold; text-align: left; border: 1px solid #1E3A5F; letter-spacing: 0.3px; }
            table.main-table tbody tr:nth-child(even)  { background-color: #F8FAFC; }
            table.main-table tbody tr:nth-child(odd)   { background-color: #FFFFFF; }
            table.main-table tbody td { padding: 4px; font-size: 7.5px; border: 1px solid #E2E8F0; vertical-align: middle; }

            /* STATUS */
            .status-selesai  { font-weight: bold; color: #065F46; }
            .status-menunggu { font-weight: bold; color: #92400E; }
            .status-ditolak  { font-weight: bold; color: #B91C1C; }

            /* TANDA TANGAN */
            .ttd-wrapper { text-align: right; margin-top: 28px; }
            .ttd-box { display: inline-block; text-align: center; width: 190px; }
            .ttd-box p { font-size: 9px; margin-bottom: 2px; }
            .ttd-box .ttd-space { height: 50px; }
            .ttd-box .ttd-nama { font-weight: bold; font-size: 9px; border-top: 1.5px solid #1E293B; padding-top: 4px; }
            .ttd-box .ttd-nip  { font-size: 8px; color: #475569; }

            /* FOOTER */
            .footer { margin-top: 12px; border-top: 1px solid #E2E8F0; padding-top: 6px; text-align: center; }
            .footer p { font-size: 7.5px; color: #94A3B8; }
        </style>';
        $html .= '</head><body>';

        // Kop surat
        $html .= '<div class="kop">';
        $html .= '<h1>LAPORAN DATA PENGAJUAN SURAT</h1>';
        $html .= '<h2>' . $namaDesa . ' &mdash; ' . $namaKecamatan . '</h2>';
        $html .= '</div>';

        // Info periode & total laporan
        $html .= '<table border="0" style="width: auto; margin-bottom: 12px; border: none; font-family: DejaVu Sans, sans-serif; font-size: 9px; line-height: 1.5; color: #1E293B;">';
        $html .= '<tr style="background: transparent;">';
        $html .= '<td style="width: 80px; border: none; padding: 2px 0; font-weight: bold; color: #475569;">Periode</td>';
        $html .= '<td style="width: 10px; border: none; padding: 2px 0; color: #475569;">:</td>';
        $html .= '<td style="border: none; padding: 2px 0; color: #1E293B;">' . $labelPeriode . '</td>';
        $html .= '</tr>';
        $html .= '<tr style="background: transparent;">';
        $html .= '<td style="width: 80px; border: none; padding: 2px 0; font-weight: bold; color: #475569;">Total Data</td>';
        $html .= '<td style="width: 10px; border: none; padding: 2px 0; color: #475569;">:</td>';
        $html .= '<td style="border: none; padding: 2px 0; color: #1E293B;">' . $totalData . ' surat</td>';
        $html .= '</tr>';
        $html .= '</table>';

        // Tabel
        $html .= '<table class="main-table">';
        $html .= '<thead><tr>';
        $html .= '<th style="width:4%; text-align:center;">NO</th>';
        $html .= '<th style="width:12%;">TANGGAL</th>';
        $html .= '<th style="width:16%;">NOMOR SURAT</th>';
        $html .= '<th style="width:18%;">NAMA WARGA</th>';
        $html .= '<th style="width:14%;">NIK</th>';
        $html .= '<th style="width:16%;">JENIS SURAT</th>';
        $html .= '<th style="width:10%; text-align:center;">STATUS</th>';
        $html .= '<th style="width:10%;">ADMIN</th>';
        $html .= '</tr></thead><tbody>';

        $no = 1;
        foreach ($pengajuans as $row) {
            $namaAdmin = $row->admin->username ?? $row->admin->nama_lengkap ?? '—';
            $statusClass = match ($row->status) {
                'Selesai' => 'status-selesai',
                'Ditolak' => 'status-ditolak',
                default => 'status-menunggu',
            };
            $html .= '<tr>';
            $html .= '<td style="text-align:center;">' . $no++ . '</td>';
            $html .= '<td>' . $row->created_at->format('d/m/Y H:i') . '</td>';
            $html .= '<td>' . ($row->nomor_surat ?? '—') . '</td>';
            $html .= '<td>' . ($row->user->penduduk->nama ?? $row->user->name) . '</td>';
            $html .= '<td>' . ($row->user->penduduk->nik ?? '—') . '</td>';
            $html .= '<td>' . ($row->jenisSurat->nama_surat ?? '—') . '</td>';
            $html .= '<td style="text-align:center;"><span class="' . $statusClass . '">' . strtoupper($row->status) . '</span></td>';
            $html .= '<td>' . $namaAdmin . '</td>';
            $html .= '</tr>';
        }

        if ($totalData === 0) {
            $html .= '<tr><td colspan="8" style="text-align:center; padding:16px; color:#94A3B8; font-style:italic;">Tidak ada data pada periode ini.</td></tr>';
        }

        $html .= '</tbody></table>';

        // Tanda tangan
        $html .= '<div class="ttd-wrapper"><div class="ttd-box">';
        $html .= '<p>' . $namaDesa . ', ' . $tanggalLaporan . '</p>';
        $html .= '<p>Kepala Desa,</p>';
        $html .= '<div class="ttd-space"></div>';
        $html .= '<div class="ttd-nama">' . $kepalaDesaNama . '</div>';
        if ($kepalaDesaNip) {
            $html .= '<div class="ttd-nip">NIP. ' . $kepalaDesaNip . '</div>';
        }
        $html .= '</div></div>';

        // Footer
        $html .= '<div class="footer"><p>Dokumen ini digenerate secara otomatis oleh Sistem SAWARGA &mdash; ' . $namaDesa . '</p></div>';
        $html .= '</body></html>';

        // 6. Render dengan Dompdf
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $safePeriode = $labelPeriode !== 'Semua Data' ? '_' . preg_replace('/[^A-Za-z0-9]/', '_', $labelPeriode) : '';
        $fileName = 'Laporan_Pengajuan_Surat' . $safePeriode . '_' . date('d-m-Y') . '.pdf';

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }

    public function adminDataShow($id)
    {
        $pengajuan = PengajuanSurat::with(['user.penduduk', 'jenisSurat'])->findOrFail($id);
        return view('dashboard admin.detailsuratadmin', compact('pengajuan'));
    }


    public function adminDataGenerate(Request $request, $id)
    {
        $pengajuan = PengajuanSurat::with(['user.penduduk', 'jenisSurat'])->findOrFail($id);
        $jenis = $pengajuan->jenisSurat;
        $penduduk = $pengajuan->user->penduduk;

        // 1. Buat nomor surat otomatis
        $bulanRomawi = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $bulan = $bulanRomawi[date('n') - 1];
        $tahun = date('Y');

        $count = PengajuanSurat::where('jenis_surat_id', $jenis->id)
            ->whereYear('created_at', $tahun)
            ->where('status', 'Selesai')
            ->count();
        $noUrut = str_pad($count + 1, 3, '0', STR_PAD_LEFT);
        $nomorSurat = "{$noUrut}/{$jenis->kode_surat}/Desa-BGL/{$bulan}/{$tahun}";

        // 2. Pastikan template ada
        $templatePath = storage_path('app/public/' . $jenis->template_path);
        if (!file_exists($templatePath)) {
            return back()->with('error', 'File template tidak ditemukan di server.');
        }

        // 3. Isi placeholder di template .docx
        $templateProcessor = new TemplateProcessor($templatePath);
        $templateProcessor->setValue('nomor_surat', $nomorSurat);
        $bulanId = [
            '',
            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        ];
        $tglLahir = '';
        if ($penduduk && $penduduk->tanggal_lahir) {
            $tl = \Carbon\Carbon::parse($penduduk->tanggal_lahir);
            $tglLahir = $tl->format('d') . ' ' . $bulanId[(int) $tl->format('n')] . ' ' . $tl->format('Y');
        }
        $tglHariIni = \Carbon\Carbon::now();
        $tanggalHariIni = $tglHariIni->format('d') . ' ' . $bulanId[(int) $tglHariIni->format('n')] . ' ' . $tglHariIni->format('Y');

        // ── DATA PENDUDUK UTAMA ──────────────────────────────────────────
        $templateProcessor->setValue('nama_lengkap', $penduduk->nama ?? '');
        $templateProcessor->setValue('nik', $penduduk->nik ?? '');
        $templateProcessor->setValue('no_kk', $penduduk->no_kk ?? '');
        $templateProcessor->setValue('tempat_lahir', $penduduk->tempat_lahir ?? '');
        $templateProcessor->setValue('tanggal_lahir', $tglLahir);
        $templateProcessor->setValue('jenis_kelamin', $penduduk->jenis_kelamin ?? '');
        $templateProcessor->setValue('golongan_darah', $penduduk->golongan_darah ?? '-');
        $templateProcessor->setValue('agama', $penduduk->agama ?? '');
        $templateProcessor->setValue('pendidikan', $penduduk->pendidikan ?? '');
        $templateProcessor->setValue('pekerjaan', $penduduk->pekerjaan ?? '');
        $templateProcessor->setValue('status_perkawinan', $penduduk->status_perkawinan ?? '');
        $templateProcessor->setValue('status_keluarga', $penduduk->status_keluarga ?? '');
        $templateProcessor->setValue('alamat', $penduduk->alamat ?? '');
        $templateProcessor->setValue('rt', $penduduk->rt ?? '');
        $templateProcessor->setValue('rw', $penduduk->rw ?? '');
        $templateProcessor->setValue('desa', $penduduk->desa ?? 'Bogares Lor');
        $templateProcessor->setValue('nama_desa', 'Bogares Lor');
        $templateProcessor->setValue('keperluan', $pengajuan->keperluan ?? '');
        $templateProcessor->setValue('tanggal_hari_ini', $tanggalHariIni);

        // ── DATA ANGGOTA KELUARGA TERHUBUNG (berdasarkan no_kk) ────────
        if ($penduduk && $penduduk->no_kk) {
            $anggotaKK = \App\Models\Penduduk::where('no_kk', $penduduk->no_kk)
                ->where('id', '!=', $penduduk->id)
                ->get();

            // Kepala Keluarga
            $kepalaKK = $anggotaKK->firstWhere('status_keluarga', 'Kepala Keluarga')
                ?? ($penduduk->status_keluarga === 'Kepala Keluarga' ? $penduduk : null);
            $templateProcessor->setValue('nama_kepala_kk', $kepalaKK->nama ?? '');
            $templateProcessor->setValue('nik_kepala_kk', $kepalaKK->nik ?? '');

            // Pasangan (Istri jika pemohon Kepala KK, atau Kepala KK jika pemohon Istri)
            $pasangan = null;
            if ($penduduk->status_keluarga === 'Kepala Keluarga') {
                $pasangan = $anggotaKK->firstWhere('status_keluarga', 'Istri')
                    ?? $anggotaKK->firstWhere('status_keluarga', 'Suami');
            } elseif (in_array($penduduk->status_keluarga, ['Istri', 'Suami'])) {
                $pasangan = $anggotaKK->firstWhere('status_keluarga', 'Kepala Keluarga');
            }
            $templateProcessor->setValue('nama_pasangan', $pasangan->nama ?? '');
            $templateProcessor->setValue('nik_pasangan', $pasangan->nik ?? '');
            $templateProcessor->setValue('tempat_lahir_pasangan', $pasangan->tempat_lahir ?? '');
            $templateProcessor->setValue('tanggal_lahir_pasangan', $pasangan && $pasangan->tanggal_lahir
                ? (\Carbon\Carbon::parse($pasangan->tanggal_lahir)->format('d') . ' ' .
                    $bulanId[(int) \Carbon\Carbon::parse($pasangan->tanggal_lahir)->format('n')] . ' ' .
                    \Carbon\Carbon::parse($pasangan->tanggal_lahir)->format('Y'))
                : '');
            $templateProcessor->setValue('pekerjaan_pasangan', $pasangan->pekerjaan ?? '');
            $templateProcessor->setValue('agama_pasangan', $pasangan->agama ?? '');

            // Anak-anak (anak_1, anak_2, dst. maks 10)
            $anak = $anggotaKK->filter(fn($a) => in_array($a->status_keluarga, ['Anak', 'Anak Kandung', 'Anak Tiri', 'Anak Angkat']))->values();
            for ($i = 1; $i <= 10; $i++) {
                $a = $anak[$i - 1] ?? null;
                $tglA = '';
                if ($a && $a->tanggal_lahir) {
                    $dA = \Carbon\Carbon::parse($a->tanggal_lahir);
                    $tglA = $dA->format('d') . ' ' . $bulanId[(int) $dA->format('n')] . ' ' . $dA->format('Y');
                }
                $templateProcessor->setValue("nama_anak_{$i}", $a->nama ?? '');
                $templateProcessor->setValue("nik_anak_{$i}", $a->nik ?? '');
                $templateProcessor->setValue("tanggal_lahir_anak_{$i}", $tglA);
                $templateProcessor->setValue("jenis_kelamin_anak_{$i}", $a->jenis_kelamin ?? '');
                $templateProcessor->setValue("pekerjaan_anak_{$i}", $a->pekerjaan ?? '');
            }
            $templateProcessor->setValue('jumlah_anak', $anak->count());

            // Seluruh anggota keluarga (anggota_1, anggota_2, dst. maks 20)
            $semuaAnggota = $anggotaKK->values();
            for ($i = 1; $i <= 20; $i++) {
                $m = $semuaAnggota[$i - 1] ?? null;
                $templateProcessor->setValue("nama_anggota_{$i}", $m->nama ?? '');
                $templateProcessor->setValue("nik_anggota_{$i}", $m->nik ?? '');
                $templateProcessor->setValue("hubungan_anggota_{$i}", $m->status_keluarga ?? '');
                $templateProcessor->setValue("jenis_kelamin_anggota_{$i}", $m->jenis_kelamin ?? '');
            }
            $templateProcessor->setValue('jumlah_anggota_kk', $anggotaKK->count() + 1);
        }

        // Parameter custom dari form
        foreach (($pengajuan->data_custom ?? []) as $key => $value) {
            $templateProcessor->setValue($key, $value);
        }

        // 4. Siapkan direktori output
        $safeNomor = preg_replace('/[^A-Za-z0-9\-]/', '_', $nomorSurat);
        $namaPenduduk = preg_replace('/[^A-Za-z0-9]/', '_', $penduduk->nama ?? 'Warga');
        $baseName = "Surat_{$safeNomor}_{$namaPenduduk}";

        $outputDir = storage_path('app/public/surat_hasil');
        if (!file_exists($outputDir)) {
            mkdir($outputDir, 0755, true);
        }

        // 5. Simpan .docx hasil fill (sebagai sumber utama yang rapih)
        $docxPath = $outputDir . '/' . $baseName . '.docx';
        $templateProcessor->saveAs($docxPath);

        // 6. Konversi ke PDF via ILovePDF API (jika .env diset)
        $ilovePdfPubKey = env('ILOVEPDF_PUBLIC_KEY');
        $ilovePdfSecKey = env('ILOVEPDF_SECRET_KEY');
        $fileHasil = 'surat_hasil/' . $baseName . '.docx'; // Default fallback

        if ($ilovePdfPubKey && $ilovePdfSecKey) {
            try {
                $ilovepdf = new \Ilovepdf\Ilovepdf($ilovePdfPubKey, $ilovePdfSecKey);
                $ilovepdf->verifySsl(false); // Fix Laragon SSL Cert issue

                $myTask = $ilovepdf->newTask('officepdf');
                $myTask->addFile($docxPath);
                $myTask->execute();
                $myTask->download($outputDir); // otomatis download ke folder surat_hasil

                $pdfPath = $outputDir . '/' . $baseName . '.pdf';
                if (file_exists($pdfPath)) {
                    $fileHasil = 'surat_hasil/' . $baseName . '.pdf';
                }
            } catch (\Exception $e) {
                Log::error('ILovePDF error: ' . $e->getMessage());
            }
        }

        // 7. Update database
        $pengajuan->update([
            'nomor_surat' => $nomorSurat,
            'status' => 'Selesai',
            'file_hasil' => $fileHasil,
            'admin_id' => session('admin_id'),
        ]);

        return back()->with('success', 'Surat berhasil digenerate dan tersedia untuk diunduh warga.');
    }



    public function adminDataReject(Request $request, $id)
    {
        $pengajuan = PengajuanSurat::findOrFail($id);
        $pengajuan->update([
            'status' => 'Ditolak',
            'admin_id' => session('admin_id')
        ]);
        return back()->with('success', 'Pengajuan surat ditolak.');
    }

    public function adminDataDestroy($id)
    {
        $pengajuan = PengajuanSurat::findOrFail($id);
        if ($pengajuan->file_hasil) {
            Storage::disk('public')->delete($pengajuan->file_hasil);
        }
        $pengajuan->delete();
        return back()->with('success', 'Data pengajuan berhasil dihapus.');
    }

    /**
     * Admin: unduh dokumen surat hasil — nama file disesuaikan dengan ekstensinya.
     */
    public function adminDownload($id)
    {
        $pengajuan = PengajuanSurat::with(['user.penduduk', 'jenisSurat'])->findOrFail($id);

        if (!$pengajuan->file_hasil) {
            return back()->with('error', 'File surat belum tersedia. Silakan generate terlebih dahulu.');
        }

        $filePath = storage_path('app/public/' . $pengajuan->file_hasil);

        // Jika file tidak ada, generate ulang file (PDF/DOCX) dari data
        if (!file_exists($filePath)) {
            $filePath = $this->generatePdfOrDocxFromData($pengajuan);
        }

        if (!file_exists($filePath)) {
            return back()->with('error', 'File tidak ditemukan. Silakan klik Generate Ulang.');
        }

        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $safeNomor = preg_replace('/[^A-Za-z0-9\-]/', '_', $pengajuan->nomor_surat ?? $id);
        $safeName = 'Surat_' . $safeNomor . '.' . $ext;

        $contentType = $ext === 'pdf' ? 'application/pdf' : 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
        $disposition = $ext === 'pdf' ? 'inline' : 'attachment';

        return response()->make(
            file_get_contents($filePath),
            200,
            [
                'Content-Type' => $contentType,
                'Content-Disposition' => $disposition . '; filename="' . $safeName . '"',
                'Content-Length' => filesize($filePath),
                'Cache-Control' => 'private, max-age=0, must-revalidate',
            ]
        );
    }

    /**
     * Generate PDF (jika ILovePDF aktif) atau DOCX dari data pengajuan secara langsung.
     * Mengembalikan absolute path ke file hasil.
     */
    private function generatePdfOrDocxFromData(PengajuanSurat $pengajuan): string
    {
        $penduduk = $pengajuan->user->penduduk ?? null;
        $jenis = $pengajuan->jenisSurat;
        $nomorSurat = $pengajuan->nomor_surat ?? $pengajuan->id;

        $templatePath = storage_path('app/public/' . $jenis->template_path);
        if (!file_exists($templatePath)) {
            return '';
        }

        $bulanId2 = [
            '',
            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        ];
        $tglLahir2 = '';
        if ($penduduk && $penduduk->tanggal_lahir) {
            $tl2 = \Carbon\Carbon::parse($penduduk->tanggal_lahir);
            $tglLahir2 = $tl2->format('d') . ' ' . $bulanId2[(int) $tl2->format('n')] . ' ' . $tl2->format('Y');
        }
        $tglHariIni2 = \Carbon\Carbon::now();
        $tanggalHariIni2 = $tglHariIni2->format('d') . ' ' . $bulanId2[(int) $tglHariIni2->format('n')] . ' ' . $tglHariIni2->format('Y');

        $templateProcessor = new TemplateProcessor($templatePath);

        // ── DATA PENDUDUK UTAMA ──────────────────────────────────────────
        $templateProcessor->setValue('nomor_surat', $nomorSurat);
        $templateProcessor->setValue('nama_lengkap', $penduduk->nama ?? '');
        $templateProcessor->setValue('nik', $penduduk->nik ?? '');
        $templateProcessor->setValue('no_kk', $penduduk->no_kk ?? '');
        $templateProcessor->setValue('tempat_lahir', $penduduk->tempat_lahir ?? '');
        $templateProcessor->setValue('tanggal_lahir', $tglLahir2);
        $templateProcessor->setValue('jenis_kelamin', $penduduk->jenis_kelamin ?? '');
        $templateProcessor->setValue('golongan_darah', $penduduk->golongan_darah ?? '-');
        $templateProcessor->setValue('agama', $penduduk->agama ?? '');
        $templateProcessor->setValue('pendidikan', $penduduk->pendidikan ?? '');
        $templateProcessor->setValue('pekerjaan', $penduduk->pekerjaan ?? '');
        $templateProcessor->setValue('status_perkawinan', $penduduk->status_perkawinan ?? '');
        $templateProcessor->setValue('status_keluarga', $penduduk->status_keluarga ?? '');
        $templateProcessor->setValue('alamat', $penduduk->alamat ?? '');
        $templateProcessor->setValue('rt', $penduduk->rt ?? '');
        $templateProcessor->setValue('rw', $penduduk->rw ?? '');
        $templateProcessor->setValue('desa', $penduduk->desa ?? 'Bogares Lor');
        $templateProcessor->setValue('nama_desa', 'Bogares Lor');
        $templateProcessor->setValue('keperluan', $pengajuan->keperluan ?? '');
        $templateProcessor->setValue('tanggal_hari_ini', $tanggalHariIni2);

        // ── DATA ANGGOTA KELUARGA TERHUBUNG (berdasarkan no_kk) ────────
        if ($penduduk && $penduduk->no_kk) {
            $anggotaKK2 = \App\Models\Penduduk::where('no_kk', $penduduk->no_kk)
                ->where('id', '!=', $penduduk->id)
                ->get();

            $kepalaKK2 = $anggotaKK2->firstWhere('status_keluarga', 'Kepala Keluarga')
                ?? ($penduduk->status_keluarga === 'Kepala Keluarga' ? $penduduk : null);
            $templateProcessor->setValue('nama_kepala_kk', $kepalaKK2->nama ?? '');
            $templateProcessor->setValue('nik_kepala_kk', $kepalaKK2->nik ?? '');

            $pasangan2 = null;
            if ($penduduk->status_keluarga === 'Kepala Keluarga') {
                $pasangan2 = $anggotaKK2->firstWhere('status_keluarga', 'Istri')
                    ?? $anggotaKK2->firstWhere('status_keluarga', 'Suami');
            } elseif (in_array($penduduk->status_keluarga, ['Istri', 'Suami'])) {
                $pasangan2 = $anggotaKK2->firstWhere('status_keluarga', 'Kepala Keluarga');
            }
            $tglLahirPasangan2 = '';
            if ($pasangan2 && $pasangan2->tanggal_lahir) {
                $dpas = \Carbon\Carbon::parse($pasangan2->tanggal_lahir);
                $tglLahirPasangan2 = $dpas->format('d') . ' ' . $bulanId2[(int) $dpas->format('n')] . ' ' . $dpas->format('Y');
            }
            $templateProcessor->setValue('nama_pasangan', $pasangan2->nama ?? '');
            $templateProcessor->setValue('nik_pasangan', $pasangan2->nik ?? '');
            $templateProcessor->setValue('tempat_lahir_pasangan', $pasangan2->tempat_lahir ?? '');
            $templateProcessor->setValue('tanggal_lahir_pasangan', $tglLahirPasangan2);
            $templateProcessor->setValue('pekerjaan_pasangan', $pasangan2->pekerjaan ?? '');
            $templateProcessor->setValue('agama_pasangan', $pasangan2->agama ?? '');

            $anak2 = $anggotaKK2->filter(fn($a) => in_array($a->status_keluarga, ['Anak', 'Anak Kandung', 'Anak Tiri', 'Anak Angkat']))->values();
            for ($i = 1; $i <= 10; $i++) {
                $a2 = $anak2[$i - 1] ?? null;
                $tglA2 = '';
                if ($a2 && $a2->tanggal_lahir) {
                    $dA2 = \Carbon\Carbon::parse($a2->tanggal_lahir);
                    $tglA2 = $dA2->format('d') . ' ' . $bulanId2[(int) $dA2->format('n')] . ' ' . $dA2->format('Y');
                }
                $templateProcessor->setValue("nama_anak_{$i}", $a2->nama ?? '');
                $templateProcessor->setValue("nik_anak_{$i}", $a2->nik ?? '');
                $templateProcessor->setValue("tanggal_lahir_anak_{$i}", $tglA2);
                $templateProcessor->setValue("jenis_kelamin_anak_{$i}", $a2->jenis_kelamin ?? '');
                $templateProcessor->setValue("pekerjaan_anak_{$i}", $a2->pekerjaan ?? '');
            }
            $templateProcessor->setValue('jumlah_anak', $anak2->count());

            $semuaAnggota2 = $anggotaKK2->values();
            for ($i = 1; $i <= 20; $i++) {
                $m2 = $semuaAnggota2[$i - 1] ?? null;
                $templateProcessor->setValue("nama_anggota_{$i}", $m2->nama ?? '');
                $templateProcessor->setValue("nik_anggota_{$i}", $m2->nik ?? '');
                $templateProcessor->setValue("hubungan_anggota_{$i}", $m2->status_keluarga ?? '');
                $templateProcessor->setValue("jenis_kelamin_anggota_{$i}", $m2->jenis_kelamin ?? '');
            }
            $templateProcessor->setValue('jumlah_anggota_kk', $anggotaKK2->count() + 1);
        }

        foreach (($pengajuan->data_custom ?? []) as $key => $value) {
            $templateProcessor->setValue($key, $value);
        }

        $safeNomor = preg_replace('/[^A-Za-z0-9\-]/', '_', $nomorSurat);
        $namaPenduduk = preg_replace('/[^A-Za-z0-9]/', '_', $penduduk->nama ?? 'Warga');
        $baseName = "Surat_{$safeNomor}_{$namaPenduduk}";

        $outputDir = storage_path('app/public/surat_hasil');
        if (!file_exists($outputDir))
            mkdir($outputDir, 0755, true);

        $docxPath = $outputDir . '/' . $baseName . '.docx';
        $templateProcessor->saveAs($docxPath);
        $finalPath = $docxPath;

        // Coba konversi via ILovePDF
        $ilovePdfPubKey = env('ILOVEPDF_PUBLIC_KEY');
        $ilovePdfSecKey = env('ILOVEPDF_SECRET_KEY');

        if ($ilovePdfPubKey && $ilovePdfSecKey) {
            try {
                $ilovepdf = new \Ilovepdf\Ilovepdf($ilovePdfPubKey, $ilovePdfSecKey);
                $ilovepdf->verifySsl(false); // Fix Laragon SSL Cert issue

                $myTask = $ilovepdf->newTask('officepdf');
                $myTask->addFile($docxPath);
                $myTask->execute();
                $myTask->download($outputDir);

                $pdfPath = $outputDir . '/' . $baseName . '.pdf';
                if (file_exists($pdfPath)) {
                    $finalPath = $pdfPath;
                }
            } catch (\Exception $e) {
                Log::error('ILovePDF error: ' . $e->getMessage());
            }
        }

        // Update file_hasil di DB
        if (file_exists($finalPath)) {
            $pengajuan->update(['file_hasil' => 'surat_hasil/' . basename($finalPath)]);
        }

        return $finalPath;
    }

    // ----- USER: LAYANAN SURAT -----
    public function userIndex(Request $request)
    {
        $query = PengajuanSurat::with('jenisSurat')
            ->where('user_id', Auth::id())
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_surat', 'like', "%{$search}%")
                    ->orWhereHas('jenisSurat', function ($q2) use ($search) {
                        $q2->where('nama_surat', 'like', "%{$search}%");
                    });
            });
        }

        // Untuk summary card — ambil SEMUA surat user (tanpa filter)
        $allPengajuans = PengajuanSurat::where('user_id', Auth::id())->get();

        $pengajuans = $query->paginate(10)->withQueryString();

        return view('dashboard user.surat', compact('pengajuans', 'allPengajuans'));
    }

    public function userCreate()
    {
        $jenisSurats = JenisSurat::where('is_active', true)->orderBy('urutan')->get();
        return view('dashboard user.buatsurat', compact('jenisSurats'));
    }

    public function userStore(Request $request)
    {
        $request->validate([
            'jenis_surat_id' => 'required|exists:jenis_surats,id',
            'keperluan' => 'required|string',
        ]);

        $jenis = JenisSurat::findOrFail($request->jenis_surat_id);

        $dokumenLampiran = [];
        if (is_array($jenis->dokumen_wajib)) {
            foreach ($jenis->dokumen_wajib as $dok) {
                $fileKey = 'dokumen_' . str_replace(' ', '_', strtolower($dok));
                if ($request->hasFile($fileKey)) {
                    $path = $request->file($fileKey)->store('lampiran_surat', 'public');
                    $dokumenLampiran[$dok] = $path;
                }
            }
        }

        $dataCustom = [];
        if (is_array($jenis->parameter_custom)) {
            foreach ($jenis->parameter_custom as $param) {
                $key = $param['key'] ?? '';
                if ($key && $request->has($key)) {
                    $dataCustom[$key] = $request->input($key);
                }
            }
        }

        PengajuanSurat::create([
            'user_id' => Auth::id(),
            'jenis_surat_id' => $jenis->id,
            'keperluan' => $request->keperluan,
            'data_custom' => $dataCustom,
            'dokumen_lampiran' => $dokumenLampiran,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('user.surat')->with('success', 'Pengajuan surat berhasil dikirim.');
    }

    public function userShow($id)
    {
        $pengajuan = PengajuanSurat::with(['jenisSurat', 'user.penduduk'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);
        return view('dashboard user.detailsurat', compact('pengajuan'));
    }

    /**
     * User: download surat hasil — otomatis mendeteksi PDF/DOCX.
     */
    public function userDownload($id)
    {
        $pengajuan = PengajuanSurat::with(['jenisSurat', 'user.penduduk'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        if (!$pengajuan->file_hasil) {
            return back()->with('error', 'File surat belum tersedia.');
        }

        $filePath = storage_path('app/public/' . $pengajuan->file_hasil);

        // Jika file tidak ada, generate dari data
        if (!file_exists($filePath)) {
            $filePath = $this->generatePdfOrDocxFromData($pengajuan);
        }

        if (!file_exists($filePath)) {
            return back()->with('error', 'File tidak ditemukan. Mohon hubungi admin.');
        }

        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $safeNomor = preg_replace('/[^A-Za-z0-9\-]/', '_', $pengajuan->nomor_surat ?? $id);
        $safeName = 'Surat_' . $safeNomor . '.' . $ext;

        $contentType = $ext === 'pdf' ? 'application/pdf' : 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
        $disposition = $ext === 'pdf' ? 'inline' : 'attachment';

        return response()->make(
            file_get_contents($filePath),
            200,
            [
                'Content-Type' => $contentType,
                'Content-Disposition' => $disposition . '; filename="' . $safeName . '"',
                'Content-Length' => filesize($filePath),
                'Cache-Control' => 'private, max-age=0, must-revalidate',
            ]
        );
    }

    public function userDestroy($id)
    {
        $pengajuan = PengajuanSurat::where('user_id', Auth::id())->findOrFail($id);

        if ($pengajuan->status !== 'Menunggu') {
            return back()->with('error', 'Hanya pengajuan dengan status Menunggu yang dapat dihapus.');
        }

        if ($pengajuan->file_hasil) {
            Storage::disk('public')->delete($pengajuan->file_hasil);
        }

        // Hapus juga lampiran jika ada
        if (is_array($pengajuan->dokumen_lampiran)) {
            foreach ($pengajuan->dokumen_lampiran as $path) {
                Storage::disk('public')->delete($path);
            }
        }

        $pengajuan->delete();
        return redirect()->route('user.surat')->with('success', 'Pengajuan surat berhasil dibatalkan.');
    }
}
