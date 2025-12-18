<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;

class AuthController extends Controller
{
    // ------------------------------------------------------------------
    // 1. TAMPILAN (VIEWS)
    // ------------------------------------------------------------------

    // Menampilkan halaman Register
    public function showRegister()
    {
        return view("auth.register");
    }

    // ------------------------------------------------------------------
    // 2. PROSES REGISTER
    // ------------------------------------------------------------------
    public function register(Request $request)
    {
        // Validasi Data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'nim' => 'required|string|max:15',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Buat user baru (Default role bisa kamu sesuaikan)
        $user = User::create([
            'name' => $request->name,
            'nim' => $request->nim,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'karyawan', // Atau sesuaikan logika pendaftaranmu
        ]);

        // Auto login setelah register
        Auth::login($user);

        // Setelah daftar, langsung arahkan berdasarkan role
        return $this->redirectByUserRole($user);
    }

    // ------------------------------------------------------------------
    // 3. PROSES LOGIN (VERSI PINTAR & SERU)
    // ------------------------------------------------------------------
    public function proseslogin(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        // 1. Ambil data user
        $user = Auth::user();
        
        // 2. Bersihkan session lama & buat baru agar tidak 'nyangkut' di domain lama
        $request->session()->regenerate();

        // 3. Lempar ke 'Gedung' yang tepat dengan URL absolut
        if ($user->role === 'hr' || $user->role === 'karyawan') {
            return redirect()->away('http://karyawan.elisa.test');
        }

        // Jika Mahasiswa, paksa ke domain mahasiswa
        return redirect()->away('http://mahasiswa.elisa.test');
    }

    return redirect()->to('http://elisa.test')->with('error', 'Email atau Password Salah..');
}

    /**
     * Fungsi Pembantu untuk mengarahkan User ke Subdomain yang tepat
     */
    private function redirectByUserRole($user)
    {
        // Jika dia HR atau Karyawan, arahkan ke Gedung HRMS (Hitam/Profesional)
        if ($user->role === 'hr' || $user->role === 'karyawan') {
            return redirect()->to('http://karyawan.elisa.test');
        }

        // Jika dia Mahasiswa, arahkan ke Gedung Akademik (Biru Kampus)
        return redirect()->to('http://mahasiswa.elisa.test');
    }

    // ------------------------------------------------------------------
    // 4. LOGOUT
    // ------------------------------------------------------------------
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Balik ke halaman login utama
        return redirect('http://elisa.test')->with('success', 'Berhasil Keluar');
    }
}