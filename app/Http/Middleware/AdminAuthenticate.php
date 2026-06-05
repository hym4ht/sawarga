<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminAuthenticate
{
    /**
     * Cek apakah admin sudah login.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!$request->session()->get('admin_logged_in') || !$request->session()->has('admin_id')) {
            $request->session()->forget(['admin_logged_in', 'admin_id', 'admin_username', 'admin_role', 'admin_name']);
            return redirect()->route('admin.login')
                ->withErrors(['username' => 'Sesi login tidak valid atau telah kedaluwarsa. Silakan login kembali.']);
        }

        return $next($request);
    }
}
