<?php

namespace App\Http\Controllers;

use App\Models\Karyawan; // <-- K: Huruf besar
use Illuminate\Http\Request;
// use App\Http\Controllers\Controller; // <-- Baris ini tidak perlu diimpor lagi

class KaryawanController extends Controller // <-- K: Huruf besar
{
    /**
     * Konstruktor: Terapkan middleware 'auth' untuk semua method.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Tampilkan semua data Karyawan
    public function index()
    {
        $data = Karyawan::all(); // <-- K: Huruf besar
        return view('karyawan.index', compact('data'));
    }

    // Tampilkan formulir untuk membuat Karyawan baru
    public function create()
    {
        return view('karyawan.create');
    }

    // Simpan data Karyawan baru ke database (CREATE)
    public function store(Request $request)
    {
        // 1. Validasi Data
        $validatedData = $request->validate([
            'name'     => 'required|max:255',
            // Pastikan Anda sudah menjalankan migrasi untuk kolom 'nomor_hp' dan 'jabatan'
            'nomor_hp' => 'required|numeric|unique:karyawans', 
            'jabatan'  => 'required',
        ]);

        // 2. Simpan ke Database
        Karyawan::create($validatedData); // <-- K: Huruf besar (menggunakan $validatedData yang aman)

        // 3. Redirect ke halaman index
        return redirect()->route('karyawan.index')->with('success', 'Data Karyawan berhasil ditambahkan!');
    }


    // Tampilkan formulir untuk mengedit Karyawan
    public function edit($id)
    {
        $data = Karyawan::find($id); // <-- K: Huruf besar
        // Tambahkan cek jika data tidak ditemukan
        if (!$data) {
            abort(404); 
        }
        return view('karyawan.edit', compact('data'));
    }

    // Perbarui data Karyawan di database (UPDATE)
    public function update(Request $request, $id)
    {
        // 1. Cari data yang akan diupdate
        $karyawan = Karyawan::findOrFail($id); // <-- K: Huruf besar (findOrFail untuk error 404 jika tidak ketemu)

        // 2. Validasi Data (Nomor HP harus unik, kecuali untuk data ini sendiri)
        $validatedData = $request->validate([
            'name'     => 'required|max:255',
            'nomor_hp' => 'required|numeric|unique:karyawan,nomor_hp,' . $id,
            'jabatan'  => 'required', 
        ]);

        // 3. Update dan Redirect
        $karyawan->update($validatedData); 
        return redirect()->route('karyawan.index')->with('success', 'Data Karyawan berhasil diperbarui!');
    }

    // Hapus data Karyawan dari database (DELETE)
    public function destroy($id)
    {
        Karyawan::findOrFail($id)->delete(); // <-- K: Huruf besar
        return redirect()->route('karyawan.index')->with('success', 'Data Karyawan berhasil dihapus!');
    }
}