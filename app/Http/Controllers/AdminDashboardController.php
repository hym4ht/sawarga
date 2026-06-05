<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penduduk;
use App\Models\Pengaduan;
use App\Models\UmkmProduct;
use App\Models\PengajuanSurat;
use App\Models\Admin;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Cards
        $totalPenduduk = Penduduk::count();
        $kepalaKeluarga = Penduduk::where('status_keluarga', 'Kepala Keluarga')->count();
        $wargaAktif = Penduduk::where('status', 'aktif')->count();
        
        // Aduan Masuk (Baru / Menunggu)
        $aduanMasuk = Pengaduan::where('status', 'menunggu')->count();
        
        // Produk UMKM (Moderasi / Menunggu)
        $produkUmkm = UmkmProduct::where('status', 'menunggu')->count();
        
        // Surat Pending (Urgen / Menunggu)
        $suratPending = PengajuanSurat::where('status', 'menunggu')->count();

        // Chart: Statistik Pengajuan Surat (7 Hari Terakhir)
        $chartLabels = [];
        $chartData = [];
        $daysIndo = [
            'Sunday' => 'MIN', 'Monday' => 'SEN', 'Tuesday' => 'SEL', 
            'Wednesday' => 'RAB', 'Thursday' => 'KAM', 'Friday' => 'JUM', 'Saturday' => 'SAB'
        ];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $chartLabels[] = $daysIndo[$date->format('l')];
            $chartData[] = PengajuanSurat::whereDate('created_at', $date->format('Y-m-d'))->count();
        }

        // Chart: Distribusi Gender
        $lakiLaki = Penduduk::where('jenis_kelamin', 'Laki-laki')->count();
        $perempuan = Penduduk::where('jenis_kelamin', 'Perempuan')->count();
        $totalGender = $lakiLaki + $perempuan;
        
        $persenLaki = $totalGender > 0 ? round(($lakiLaki / $totalGender) * 100) : 0;
        $persenPerempuan = $totalGender > 0 ? round(($perempuan / $totalGender) * 100) : 0;

        return view('dashboard admin.dashboardadmin', compact(
            'totalPenduduk', 'kepalaKeluarga', 'wargaAktif',
            'aduanMasuk', 'produkUmkm', 'suratPending',
            'chartLabels', 'chartData',
            'lakiLaki', 'perempuan', 'persenLaki', 'persenPerempuan', 'totalGender'
        ));
    }

    // ── Manajemen Admin ──
    public function manajemenData()
    {
        if (session('admin_role') !== 'Super Admin') return abort(403);
        $admins = Admin::orderBy('id', 'asc')->paginate(10);
        return view('dashboard admin.dataadmin', ['activeMenu' => 'dataadmin', 'admins' => $admins]);
    }

    public function manajemenTambah()
    {
        if (session('admin_role') !== 'Super Admin') return abort(403);
        return view('dashboard admin.tambahadmin', ['activeMenu' => 'dataadmin']);
    }

    public function manajemenStore(Request $request)
    {
        if (session('admin_role') !== 'Super Admin') return abort(403);
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'username' => 'required|string|unique:admins,username',
            'password' => 'required|string|min:8',
            'role' => 'required|in:Super Admin,Operator'
        ]);

        Admin::create([
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => 'offline'
        ]);

        return redirect()->route('admin.manajemen.data')->with('success', 'Admin berhasil ditambahkan.');
    }

    public function manajemenEdit(Admin $admin)
    {
        if (session('admin_role') !== 'Super Admin') return abort(403);
        return view('dashboard admin.tambahadmin', ['activeMenu' => 'dataadmin', 'admin' => $admin]);
    }

    public function manajemenUpdate(Request $request, Admin $admin)
    {
        if (session('admin_role') !== 'Super Admin') return abort(403);
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'username' => 'required|string|unique:admins,username,'.$admin->id,
            'role' => 'required|in:Super Admin,Operator',
            'password' => 'nullable|string|min:8'
        ]);

        $data = [
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'role' => $request->role,
        ];
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $admin->update($data);
        return redirect()->route('admin.manajemen.data')->with('success', 'Admin berhasil diperbarui.');
    }

    public function manajemenReset(Admin $admin)
    {
        if (session('admin_role') !== 'Super Admin') return abort(403);
        $admin->update(['password' => Hash::make('sawarga123')]);
        return back()->with('success', 'Password berhasil direset menjadi: sawarga123');
    }

    public function manajemenDestroy(Admin $admin)
    {
        if (session('admin_role') !== 'Super Admin') return abort(403);
        if ($admin->id === session('admin_id')) {
            return back()->withErrors(['error' => 'Anda tidak dapat menghapus akun Anda sendiri.']);
        }
        $admin->delete();
        return back()->with('success', 'Admin berhasil dihapus.');
    }

    // ── Profil Admin ──
    public function profil()
    {
        $admin = Admin::find(session('admin_id'));
        return view('dashboard admin.profiladmin', ['activeMenu' => '', 'admin' => $admin]);
    }

    public function updateProfil(Request $request)
    {
        $admin = Admin::find(session('admin_id'));
        $request->validate([
            'username' => 'required|string|unique:admins,username,'.$admin->id,
            'no_hp' => 'nullable|string'
        ]);
        $admin->update([
            'username' => $request->username,
            'no_hp' => $request->no_hp
        ]);
        session(['admin_username' => $admin->username]);
        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $admin = Admin::find(session('admin_id'));
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed'
        ]);
        
        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini salah.']);
        }
        
        $admin->update(['password' => Hash::make($request->password)]);
        
        $admin->update(['status' => 'offline']);
        $request->session()->forget(['admin_logged_in', 'admin_id', 'admin_username', 'admin_role', 'admin_name', 'admin_remember']);
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Password berhasil diubah. Silakan login kembali.');
    }
}
