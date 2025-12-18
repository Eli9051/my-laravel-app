<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon; // Digunakan untuk mendapatkan waktu saat ini

class AbsensiController extends Controller
{
    public function checkIn()
    {
        // 1. Cek apakah user sudah pernah check-in hari ini (dan belum check-out)
        $today = Carbon::today();
        $absensi = Absensi::where('user_id', Auth::id())
                          ->whereDate('check_in', $today)
                          ->whereNull('check_out') // Cari yang belum check-out
                          ->first();

        // Jika user belum check-in hari ini
        if (!$absensi) {
            Absensi::create([
                'user_id' => Auth::id(), // ID karyawan yang login
                'check_in' => Carbon::now(), // Catat waktu check-in
            ]);

            return redirect()->route('dashboard')->with('success', 'Check-In Berhasil! Selamat Bekerja.');
        }

        return redirect()->route('dashboard')->with('error', 'Anda sudah Check-In hari ini.');
    }

    public function checkOut()
    {
        // 1. Cari record check-in hari ini yang belum check-out
        $today = Carbon::today();
        $absensi = Absensi::where('user_id', Auth::id())
                          ->whereDate('check_in', $today)
                          ->whereNull('check_out')
                          ->first();

        // Jika record check-in ditemukan
        if ($absensi) {
            $absensi->update([
                'check_out' => Carbon::now(), // Catat waktu check-out
            ]);

            return redirect()->route('dashboard')->with('success', 'Check-Out Berhasil! Sampai jumpa besok.');
        }

        return redirect()->route('dashboard')->with('error', 'Anda belum Check-In hari ini.');
    }
}