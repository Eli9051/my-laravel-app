<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckKaryawanRole
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Jika BELUM LOGIN, lempar ke halaman login utama
        if (!Auth::check()) {
            return redirect()->away('http://elisa.test');
        }

        // 2. Jika SUDAH LOGIN tapi dia MAHASISWA, tendang ke portal mahasiswa
        if (Auth::user()->role !== 'hr' && Auth::user()->role !== 'karyawan') {
            return redirect()->away('http://mahasiswa.elisa.test');
        }

        // 3. Jika dia Karyawan/HR, silakan masuk
        return $next($request);
    }
}