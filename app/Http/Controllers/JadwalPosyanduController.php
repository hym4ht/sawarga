<?php

namespace App\Http\Controllers;

use App\Models\JadwalPosyandu;
use App\Models\UnitPosyandu;
use Illuminate\Http\Request;

class JadwalPosyanduController extends Controller
{
    public function index(Request $request)
    {
        $query = JadwalPosyandu::with('unitPosyandu');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('jenis_kegiatan', 'like', "%{$search}%")
                  ->orWhere('tanggal', 'like', "%{$search}%")
                  ->orWhereHas('unitPosyandu', function($qUnit) use ($search) {
                      $qUnit->where('nama_unit', 'like', "%{$search}%");
                  });
            });
        }

        // Handle Status
        if ($request->filled('status')) {
            $status = $request->status;
            $now = \Carbon\Carbon::now('Asia/Jakarta');
            $dateNow = $now->toDateString();
            $timeNow = $now->toTimeString();

            if ($status === 'mendatang') {
                $query->where(function($q) use ($dateNow, $timeNow) {
                    $q->where('tanggal', '>', $dateNow)
                      ->orWhere(function($q2) use ($dateNow, $timeNow) {
                          $q2->where('tanggal', '=', $dateNow)->where('waktu_mulai', '>', $timeNow);
                      });
                });
            } elseif ($status === 'berlangsung') {
                $query->where('tanggal', '=', $dateNow)
                      ->where('waktu_mulai', '<=', $timeNow)
                      ->where('waktu_selesai', '>=', $timeNow);
            } elseif ($status === 'selesai') {
                $query->where(function($q) use ($dateNow, $timeNow) {
                    $q->where('tanggal', '<', $dateNow)
                      ->orWhere(function($q2) use ($dateNow, $timeNow) {
                          $q2->where('tanggal', '=', $dateNow)->where('waktu_selesai', '<', $timeNow);
                      });
                });
            }
        }

        $jadwals = $query->orderBy('tanggal', 'desc')->paginate(10)->withQueryString();
        return view('dashboard admin.jadwalposyandu', compact('jadwals'));
    }

    public function exportExcel(Request $request)
    {
        $query = JadwalPosyandu::with('unitPosyandu');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('jenis_kegiatan', 'like', "%{$search}%")
                  ->orWhere('tanggal', 'like', "%{$search}%")
                  ->orWhereHas('unitPosyandu', function($qUnit) use ($search) {
                      $qUnit->where('nama_unit', 'like', "%{$search}%");
                  });
            });
        }

        // Handle Status
        if ($request->filled('status')) {
            $status = $request->status;
            $now = \Carbon\Carbon::now('Asia/Jakarta');
            $dateNow = $now->toDateString();
            $timeNow = $now->toTimeString();

            if ($status === 'mendatang') {
                $query->where(function($q) use ($dateNow, $timeNow) {
                    $q->where('tanggal', '>', $dateNow)
                      ->orWhere(function($q2) use ($dateNow, $timeNow) {
                          $q2->where('tanggal', '=', $dateNow)->where('waktu_mulai', '>', $timeNow);
                      });
                });
            } elseif ($status === 'berlangsung') {
                $query->where('tanggal', '=', $dateNow)
                      ->where('waktu_mulai', '<=', $timeNow)
                      ->where('waktu_selesai', '>=', $timeNow);
            } elseif ($status === 'selesai') {
                $query->where(function($q) use ($dateNow, $timeNow) {
                    $q->where('tanggal', '<', $dateNow)
                      ->orWhere(function($q2) use ($dateNow, $timeNow) {
                          $q2->where('tanggal', '=', $dateNow)->where('waktu_selesai', '<', $timeNow);
                      });
                });
            }
        }

        $jadwals = $query->orderBy('tanggal', 'desc')->get();

        $fileName = 'Jadwal_Posyandu_SAWARGA_' . date('d-m-Y') . '.xls';

        $headers = [
            "Content-type" => "application/vnd.ms-excel",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function () use ($jadwals) {
            echo "<html>";
            echo "<head><meta http-equiv='Content-Type' content='text/html; charset=utf-8' /></head>";
            echo "<body>";
            echo "<table border='1' cellpadding='5' cellspacing='0'>";
            echo "<thead>";
            echo "<tr style='background-color: #1D6F42; color: #ffffff; font-weight: bold; text-align: center;'>";
            echo "<th>NO</th>";
            echo "<th>JENIS LAYANAN</th>";
            echo "<th>TANGGAL</th>";
            echo "<th>WAKTU</th>";
            echo "<th>UNIT POSYANDU</th>";
            echo "<th>STATUS</th>";
            echo "</tr>";
            echo "</thead>";
            echo "<tbody>";

            $no = 1;
            foreach ($jadwals as $j) {
                // Kalkulasi status secara real-time
                $now   = \Carbon\Carbon::now('Asia/Jakarta');
                $start = \Carbon\Carbon::parse($j->tanggal . ' ' . $j->waktu_mulai, 'Asia/Jakarta');
                $end   = \Carbon\Carbon::parse($j->tanggal . ' ' . $j->waktu_selesai, 'Asia/Jakarta');

                if ($now->lessThan($start)) {
                    $statusStr = 'MENDATANG';
                } elseif ($now->between($start, $end)) {
                    $statusStr = 'BERLANGSUNG';
                } else {
                    $statusStr = 'SELESAI';
                }

                echo "<tr>";
                echo "<td style='text-align: center;'>" . $no++ . "</td>";
                echo "<td>" . strtoupper($j->jenis_kegiatan) . "</td>";
                echo "<td style='text-align: center;'>" . \Carbon\Carbon::parse($j->tanggal)->format('d/m/Y') . "</td>";
                echo "<td style='text-align: center;'>" . \Carbon\Carbon::parse($j->waktu_mulai)->format('H:i') . " - " . \Carbon\Carbon::parse($j->waktu_selesai)->format('H:i') . "</td>";
                echo "<td>" . ($j->unitPosyandu->nama_unit ?? 'Unit Terhapus') . "</td>";
                echo "<td style='text-align: center; font-weight: bold;'>" . $statusStr . "</td>";
                echo "</tr>";
            }
            echo "</tbody>";
            echo "</table>";
            echo "</body>";
            echo "</html>";
        };

        return response()->stream($callback, 200, $headers);
    }

    public function create()
    {
        $units = UnitPosyandu::all();
        return view('dashboard admin.inputjadwal', compact('units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'unit_posyandu_id' => 'required|exists:unit_posyandus,id',
            'jenis_kegiatan' => 'required|string',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
        ]);

        JadwalPosyandu::create($request->all());
        return redirect()->route('admin.jadwalposyandu')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $jadwal = JadwalPosyandu::findOrFail($id);
        $units = UnitPosyandu::all();
        return view('dashboard admin.inputjadwal', compact('jadwal', 'units'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'unit_posyandu_id' => 'required|exists:unit_posyandus,id',
            'jenis_kegiatan' => 'required|string',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
        ]);

        $jadwal = JadwalPosyandu::findOrFail($id);
        $jadwal->update($request->all());
        return redirect()->route('admin.jadwalposyandu')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $jadwal = JadwalPosyandu::findOrFail($id);
        $jadwal->delete();
        return redirect()->route('admin.jadwalposyandu')->with('success', 'Jadwal berhasil dihapus.');
    }
}
