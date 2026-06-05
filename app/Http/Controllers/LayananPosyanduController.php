<?php

namespace App\Http\Controllers;

use App\Models\UnitPosyandu;
use App\Models\JadwalPosyandu;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LayananPosyanduController extends Controller
{
    public function index()
    {
        $units = UnitPosyandu::all();

        // Gunakan timezone WIB agar status jadwal akurat
        $now = Carbon::now('Asia/Jakarta');

        $allJadwals = JadwalPosyandu::with('unitPosyandu')
            ->orderBy('tanggal', 'asc')
            ->orderBy('waktu_mulai', 'asc')
            ->get();

        $jadwals = [];
        foreach ($allJadwals as $jadwal) {
            // Parse waktu dengan timezone WIB
            $startDateTime = Carbon::parse(
                $jadwal->tanggal . ' ' . $jadwal->waktu_mulai,
                'Asia/Jakarta'
            );
            $endDateTime = Carbon::parse(
                $jadwal->tanggal . ' ' . $jadwal->waktu_selesai,
                'Asia/Jakarta'
            );

            // Arsipkan jadwal yang sudah lewat lebih dari 6 jam
            $archiveTime = $endDateTime->copy()->addHours(6);
            if ($now->greaterThan($archiveTime)) {
                continue; // Lewati jadwal yang sudah lama selesai
            }

            // Hitung status secara akurat
            if ($now->lessThan($startDateTime)) {
                $jadwal->status_text  = 'Mendatang';
                $jadwal->status_class = 'status-menunggu';
            } elseif ($now->between($startDateTime, $endDateTime)) {
                $jadwal->status_text  = 'Sedang Berlangsung';
                $jadwal->status_class = 'status-berjalan';
            } else {
                $jadwal->status_text  = 'Selesai';
                $jadwal->status_class = 'status-selesai';
            }

            // Warna badge jenis kegiatan
            $kegiatan = strtolower($jadwal->jenis_kegiatan);
            if (str_contains($kegiatan, 'terpadu')) {
                $jadwal->kegiatan_class = 'keg-blue';
            } elseif (str_contains($kegiatan, 'imunisasi') || str_contains($kegiatan, 'dasar')) {
                $jadwal->kegiatan_class = 'keg-gray';
            } else {
                $jadwal->kegiatan_class = 'keg-green';
            }

            $jadwals[] = $jadwal;
        }

        // Nama bulan saat ini dalam Bahasa Indonesia
        $bulanId = [
            1  => 'Januari', 2  => 'Februari', 3  => 'Maret',
            4  => 'April',   5  => 'Mei',       6  => 'Juni',
            7  => 'Juli',    8  => 'Agustus',   9  => 'September',
            10 => 'Oktober', 11 => 'November',  12 => 'Desember',
        ];
        $bulanSekarang = $bulanId[$now->month] . ' ' . $now->year;

        return view('website.interaksi layanan.layananposyandu', compact('units', 'jadwals', 'bulanSekarang'));
    }
}
