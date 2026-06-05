<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    /**
     * Tampilkan halaman login admin.
     */
    public function showLogin()
    {
        // Jika sudah login sebagai admin, langsung ke dashboard
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('dashboard admin/loginadmin');
    }

    /**
     * Proses login admin.
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $admin = \App\Models\Admin::where('username', $request->username)->first();

        if ($admin && \Illuminate\Support\Facades\Hash::check($request->password, $admin->password)) {
            $admin->update(['status' => 'online']);
            
            // Simpan session admin
            $request->session()->put('admin_logged_in', true);
            $request->session()->put('admin_id', $admin->id);
            $request->session()->put('admin_username', $admin->username);
            $request->session()->put('admin_role', $admin->role);
            $request->session()->put('admin_name', $admin->nama_lengkap);

            if ($request->boolean('remember')) {
                // Perpanjang session 1 hari
                $request->session()->put('admin_remember', true);
            }

            return redirect()->route('admin.dashboard');
        }

        return back()
            ->withInput($request->only('username'))
            ->withErrors(['username' => 'Username atau password salah. Silakan coba lagi.']);
    }

    /**
     * Proses logout admin.
     */
    public function logout(Request $request)
    {
        $admin = \App\Models\Admin::find(session('admin_id'));
        if ($admin) {
            $admin->update(['status' => 'offline']);
        }
        $request->session()->forget(['admin_logged_in', 'admin_id', 'admin_username', 'admin_role', 'admin_name', 'admin_remember']);
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}
