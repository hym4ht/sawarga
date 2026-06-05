<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Penduduk;
use App\Models\JenisSurat;
use App\Models\PengajuanSurat;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class PengajuanSuratSeeder extends Seeder
{
    /**
     * Seeder data dummy Pengajuan Surat untuk pengujian fitur ekspor.
     * Menghasilkan 30 pengajuan tersebar di tanggal berbeda (hari ini,
     * minggu ini, bulan ini, dan beberapa bulan lalu) agar semua
     * mode filter (harian, mingguan, bulanan, tahunan) bisa diuji.
     */
    public function run(): void
    {
        // ── 1. PASTIKAN JENIS SURAT ADA ────────────────────────────
        $jenisList = [
            ['nama_surat' => 'Surat Keterangan Domisili',     'kode_surat' => 'SKD',  'urutan' => 1],
            ['nama_surat' => 'Surat Keterangan Tidak Mampu',  'kode_surat' => 'SKTM', 'urutan' => 2],
            ['nama_surat' => 'Surat Keterangan Usaha',        'kode_surat' => 'SKU',  'urutan' => 3],
            ['nama_surat' => 'Surat Pengantar KTP',           'kode_surat' => 'SKTP', 'urutan' => 4],
            ['nama_surat' => 'Surat Keterangan Lahir',        'kode_surat' => 'SKL',  'urutan' => 5],
        ];

        $jenisIds = [];
        foreach ($jenisList as $j) {
            $jenis = JenisSurat::firstOrCreate(
                ['kode_surat' => $j['kode_surat']],
                [
                    'nama_surat'       => $j['nama_surat'],
                    'kode_surat'       => $j['kode_surat'],
                    'template_path'    => null,
                    'dokumen_wajib'    => [],
                    'parameter_custom' => [],
                    'is_active'        => true,
                    'urutan'           => $j['urutan'],
                ]
            );
            $jenisIds[] = $jenis->id;
        }

        // ── 2. DATA WARGA DUMMY ─────────────────────────────────────
        $wargaData = [
            ['nama' => 'Budi Santoso',        'nik' => '3326011001020001', 'no_kk' => '3326011001020001', 'email' => 'budi.santoso@example.com'],
            ['nama' => 'Siti Rahayu',         'nik' => '3326012002030002', 'no_kk' => '3326012002030002', 'email' => 'siti.rahayu@example.com'],
            ['nama' => 'Ahmad Fauzi',         'nik' => '3326013003040003', 'no_kk' => '3326013003040003', 'email' => 'ahmad.fauzi@example.com'],
            ['nama' => 'Dewi Lestari',        'nik' => '3326014004050004', 'no_kk' => '3326014004050004', 'email' => 'dewi.lestari@example.com'],
            ['nama' => 'Rudi Hermawan',       'nik' => '3326015005060005', 'no_kk' => '3326015005060005', 'email' => 'rudi.hermawan@example.com'],
            ['nama' => 'Rina Wulandari',      'nik' => '3326016006070006', 'no_kk' => '3326016006070006', 'email' => 'rina.wulandari@example.com'],
            ['nama' => 'Eko Prasetyo',        'nik' => '3326017007080007', 'no_kk' => '3326017007080007', 'email' => 'eko.prasetyo@example.com'],
            ['nama' => 'Yuni Astuti',         'nik' => '3326018008090008', 'no_kk' => '3326018008090008', 'email' => 'yuni.astuti@example.com'],
            ['nama' => 'Hendra Gunawan',      'nik' => '3326019009100009', 'no_kk' => '3326019009100009', 'email' => 'hendra.gunawan@example.com'],
            ['nama' => 'Sri Mulyani',         'nik' => '3326010010110010', 'no_kk' => '3326010010110010', 'email' => 'sri.mulyani@example.com'],
        ];

        $userIds = [];
        foreach ($wargaData as $w) {
            $user = User::firstOrCreate(
                ['email' => $w['email']],
                [
                    'name'     => $w['nama'],
                    'email'    => $w['email'],
                    'password' => Hash::make('password123'),
                    'nik'      => $w['nik'],
                ]
            );

            Penduduk::firstOrCreate(
                ['nik' => $w['nik']],
                [
                    'user_id'          => $user->id,
                    'nik'              => $w['nik'],
                    'no_kk'            => $w['no_kk'],
                    'nama'             => $w['nama'],
                    'tempat_lahir'     => 'Tegal',
                    'tanggal_lahir'    => '1990-01-01',
                    'jenis_kelamin'    => 'Laki-laki',
                    'golongan_darah'   => 'O',
                    'agama'            => 'Islam',
                    'pendidikan'       => 'SMA',
                    'pekerjaan'        => 'Wiraswasta',
                    'status_perkawinan'=> 'Kawin',
                    'status_keluarga'  => 'Kepala Keluarga',
                    'alamat'           => 'Jl. Desa Bogares Lor No. ' . rand(1, 99),
                    'rt'               => str_pad(rand(1, 5), 2, '0', STR_PAD_LEFT),
                    'rw'               => str_pad(rand(1, 5), 2, '0', STR_PAD_LEFT),
                    'status'           => 'aktif',
                ]
            );

            $userIds[] = $user->id;
        }

        // ── 3. TANGGAL DUMMY (tersebar untuk uji semua mode filter) ─
        $now = Carbon::now();

        // Distribusi tanggal:
        // • 3 data hari ini         → uji filter Harian
        // • 5 data minggu ini       → uji filter Mingguan
        // • 8 data bulan ini        → uji filter Bulanan
        // • 8 data bulan lalu       → uji filter Bulanan bulan lalu
        // • 6 data 3 bulan lalu     → uji variasi
        $dates = [
            // Hari ini (3 data)
            $now->copy(),
            $now->copy()->subHours(2),
            $now->copy()->subHours(5),

            // Minggu ini — Senin s.d. kemarin (5 data)
            $now->copy()->startOfWeek()->addDays(0)->setTime(9, 0),
            $now->copy()->startOfWeek()->addDays(1)->setTime(10, 30),
            $now->copy()->startOfWeek()->addDays(2)->setTime(14, 0),
            $now->copy()->startOfWeek()->addDays(3)->setTime(11, 0),
            $now->copy()->startOfWeek()->addDays(4)->setTime(8, 30),

            // Bulan ini (8 data berbeda)
            $now->copy()->startOfMonth()->addDays(0)->setTime(9, 0),
            $now->copy()->startOfMonth()->addDays(2)->setTime(10, 0),
            $now->copy()->startOfMonth()->addDays(5)->setTime(11, 0),
            $now->copy()->startOfMonth()->addDays(7)->setTime(13, 0),
            $now->copy()->startOfMonth()->addDays(9)->setTime(15, 0),
            $now->copy()->startOfMonth()->addDays(12)->setTime(9, 30),
            $now->copy()->startOfMonth()->addDays(15)->setTime(10, 0),
            $now->copy()->startOfMonth()->addDays(17)->setTime(14, 0),

            // Bulan lalu (8 data)
            $now->copy()->subMonth()->startOfMonth()->addDays(1)->setTime(9, 0),
            $now->copy()->subMonth()->startOfMonth()->addDays(5)->setTime(11, 0),
            $now->copy()->subMonth()->startOfMonth()->addDays(10)->setTime(14, 0),
            $now->copy()->subMonth()->startOfMonth()->addDays(14)->setTime(9, 0),
            $now->copy()->subMonth()->startOfMonth()->addDays(18)->setTime(13, 0),
            $now->copy()->subMonth()->startOfMonth()->addDays(20)->setTime(15, 30),
            $now->copy()->subMonth()->startOfMonth()->addDays(24)->setTime(10, 0),
            $now->copy()->subMonth()->startOfMonth()->addDays(27)->setTime(11, 30),

            // 3 bulan lalu (6 data)
            $now->copy()->subMonths(3)->startOfMonth()->addDays(3)->setTime(9, 0),
            $now->copy()->subMonths(3)->startOfMonth()->addDays(8)->setTime(10, 0),
            $now->copy()->subMonths(3)->startOfMonth()->addDays(12)->setTime(14, 0),
            $now->copy()->subMonths(3)->startOfMonth()->addDays(16)->setTime(9, 0),
            $now->copy()->subMonths(3)->startOfMonth()->addDays(20)->setTime(11, 0),
            $now->copy()->subMonths(3)->startOfMonth()->addDays(25)->setTime(15, 0),
        ];

        $statuses     = ['Menunggu', 'Selesai', 'Selesai', 'Ditolak', 'Selesai'];
        $keperluans   = [
            'Untuk keperluan administrasi kependudukan.',
            'Untuk pengajuan bantuan sosial pemerintah.',
            'Untuk keperluan perbankan dan pinjaman usaha.',
            'Untuk keperluan pendaftaran sekolah anak.',
            'Untuk keperluan pengurusan BPJS Kesehatan.',
            'Untuk keperluan melamar pekerjaan.',
            'Untuk keperluan pembuatan rekening bank.',
            'Untuk keperluan izin usaha mikro.',
        ];

        foreach ($dates as $i => $tanggal) {
            $userId   = $userIds[$i % count($userIds)];
            $jenisId  = $jenisIds[$i % count($jenisIds)];
            $status   = $statuses[$i % count($statuses)];
            $keperluan = $keperluans[$i % count($keperluans)];

            // Buat nomor surat untuk yang sudah Selesai
            $nomorSurat = null;
            if ($status === 'Selesai') {
                $bulanRomawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'];
                $bln = $bulanRomawi[(int)$tanggal->format('n') - 1];
                $thn = $tanggal->format('Y');
                $no  = str_pad($i + 1, 3, '0', STR_PAD_LEFT);
                $kode = JenisSurat::find($jenisId)->kode_surat ?? 'SKD';
                $nomorSurat = "{$no}/{$kode}/Desa-BGL/{$bln}/{$thn}";
            }

            PengajuanSurat::create([
                'user_id'          => $userId,
                'jenis_surat_id'   => $jenisId,
                'nomor_surat'      => $nomorSurat,
                'keperluan'        => $keperluan,
                'data_custom'      => [],
                'dokumen_lampiran' => [],
                'status'           => $status,
                'file_hasil'       => null,
                'admin_id'         => null,
                'created_at'       => $tanggal,
                'updated_at'       => $tanggal,
            ]);
        }

        $this->command->info('✅ PengajuanSuratSeeder: 30 data dummy berhasil dibuat.');
        $this->command->info('   → 3 data: Hari ini');
        $this->command->info('   → 5 data: Minggu ini');
        $this->command->info('   → 8 data: Bulan ini (' . $now->translatedFormat('F Y') . ')');
        $this->command->info('   → 8 data: Bulan lalu (' . $now->subMonth()->translatedFormat('F Y') . ')');
        $this->command->info('   → 6 data: 3 bulan lalu');
    }
}
