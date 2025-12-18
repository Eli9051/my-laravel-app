<?php

namespace App\Http\Controllers;

use App\Models\Cuti;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Wajib untuk mendapatkan ID user yang login

class CutiController extends Controller
{
    // Fungsi untuk menampilkan formulir (sudah dipanggil oleh route resource)
    public function create()
    {
        return view('cuti.create');
    }

    // Fungsi untuk memproses data dari formulir (saat tombol 'Ajukan Cuti' ditekan)
    public function store(Request $request)
    {
        // 1. Validasi Data
        $request->validate([
            'jenis_cuti' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai', // Tanggal selesai harus sesudah atau sama dengan mulai
            'alasan' => 'required|string|max:255',
        ]);

        // 2. Simpan Permintaan Cuti
        Cuti::create([
            'user_id' => Auth::id(), // <-- Kunci: Simpan ID karyawan yang sedang login
            'jenis_cuti' => $request->jenis_cuti,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'alasan' => $request->alasan,
            // Status akan default ke 'pending' dari database
        ]);

        // 3. Redirect ke halaman utama dengan pesan sukses
        return redirect()->route('cuti.index')->with('success', 'Permintaan Cuti Berhasil Diajukan. Menunggu persetujuan HRD.');
    }


    
    //Fungsi ini untuk persetujuan/penolakan HRD
    public function updateStatus(Request $request, Cuti $cuti)
    {
        //Lakukan validasi untuk memastikan status tidak tipu tipu(valid)
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);
        
        // Update status permintaan cuti
        $cuti->update([
            'status' => $request->status,
        ]);
        
        $action = $request->status == 'approved' ? 'disetujui' : 'ditolak';
        return redirect()->route('cuti.index')
            ->with('success', "Permintaan Cuti dari {$cuti->user->name} Berhasil {$action}.");
       
    }


    public function index()

    {
        if (Auth::user() === 'hr') {
            // Hrd melihat semua permintaan cuti
            $cuti_requests = Cuti::with('user')->latest()->get();
        } else {
            // Karyawan melihat permintaan cuti mereka sendiri
            $cuti_requests = Cuti::where('user_id', Auth::id())->with('user')->latest()->get();
        }

        return view('cuti.index', compact('cuti_requests'));
    }
        
    
    
}