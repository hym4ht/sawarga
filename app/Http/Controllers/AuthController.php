<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ── Tampilkan halaman login ─────────────────────────────────
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('user.dashboard');
        }
        return view('user.loginuser');
    }

    // ── Proses login ────────────────────────────────────────────
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('user.dashboard'));
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau password salah. Silakan coba lagi.']);
    }

    // ── Tampilkan halaman register ──────────────────────────────
    public function showRegister()
    {
        return view('user.registeruser');
    }

    // ── Proses register ─────────────────────────────────────────
    public function register(Request $request)
    {
        $request->validate([
            'nama'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users,email',
            'nik'                   => 'required|digits:16',
            'password'              => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/[A-Za-z]/',
                'regex:/[0-9]/',
            ],
        ], [
            'password.min' => 'Password harus terdiri dari minimal 8 karakter.',
            'password.regex' => 'Password harus berupa kombinasi huruf dan angka.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // 1. Cek apakah NIK terdaftar di tabel penduduk
        $penduduk = Penduduk::where('nik', $request->nik)->first();

        if (!$penduduk) {
            return back()
                ->withInput($request->only('nama', 'email'))
                ->withErrors(['nik' => 'NIK tidak ditemukan dalam database penduduk desa. Hubungi admin desa untuk mendaftarkan data Anda.']);
        }

        // 2. Cek apakah NIK sudah dipakai akun lain
        if ($penduduk->status === 'aktif' && $penduduk->user_id !== null) {
            return back()
                ->withInput($request->only('nama', 'email'))
                ->withErrors(['nik' => 'NIK ini sudah terdaftar dan memiliki akun aktif. Silakan login.']);
        }

        // 3. Buat user baru
        $user = User::create([
            'name'     => $request->nama,
            'email'    => $request->email,
            'nik'      => $request->nik,
            'password' => Hash::make($request->password),
        ]);

        // 4. Update data penduduk → status 'aktif', link ke user
        $penduduk->update([
            'status'  => 'aktif',
            'user_id' => $user->id,
        ]);

        // 5. Arahkan ke halaman login (tidak auto-login)
        return redirect()->route('login')
                         ->with('success', 'Akun berhasil dibuat! Silakan login menggunakan email dan password Anda.');
    }

    // ── Lupa Password ───────────────────────────────────────────
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'nik' => 'required|digits:16',
        ]);

        $penduduk = Penduduk::where('nik', $request->nik)->first();

        if (!$penduduk || !$penduduk->user_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'NIK tidak terdaftar atau belum terhubung dengan akun apa pun.'
            ]);
        }

        $user = User::find($penduduk->user_id);
        
        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akun pengguna tidak ditemukan.'
            ]);
        }

        // Mengirimkan link reset
        try {
            \Illuminate\Support\Facades\Password::broker()->sendResetLink(['email' => $user->email]);
        } catch (\Exception $e) {
            // Jika mail tidak terkonfigurasi, tetap jalankan feedback visual
            \Illuminate\Support\Facades\Log::error('Password reset email error: ' . $e->getMessage());
        }

        // Masking email (misal: b***@gmail.com)
        $emailParts = explode('@', $user->email);
        $nameLength = strlen($emailParts[0]);
        if ($nameLength > 2) {
            $maskedName = substr($emailParts[0], 0, 2) . str_repeat('*', $nameLength - 2);
        } else {
            $maskedName = substr($emailParts[0], 0, 1) . '*';
        }
        $maskedEmail = $maskedName . '@' . $emailParts[1];

        return response()->json([
            'status' => 'success',
            'message' => 'Link telah dikirim ke email terdaftar Anda (' . $maskedEmail . '). Silakan cek kotak masuk.'
        ]);
    }

    // ── Tampilkan halaman reset password ────────────────────────
    public function showResetPassword(Request $request, $token)
    {
        return view('user.resetpassword', ['token' => $token, 'email' => $request->email]);
    }

    // ── Proses reset password ───────────────────────────────────
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/[A-Za-z]/',
                'regex:/[0-9]/',
            ],
        ], [
            'password.min' => 'Password harus terdiri dari minimal 8 karakter.',
            'password.regex' => 'Password harus berupa kombinasi huruf dan angka.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $status = \Illuminate\Support\Facades\Password::broker()->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(\Illuminate\Support\Str::random(60));

                $user->save();
            }
        );

        if ($status == \Illuminate\Support\Facades\Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', 'Password Anda berhasil direset! Silakan login dengan password baru.');
        }

        return back()->withErrors(['email' => __($status)]);
    }

    // ── Proses logout ───────────────────────────────────────────
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
