<?php

namespace App\Models;

// app/Models/Absensi.php
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $fillable = ['user_id', 'check_in', 'check_out'];

    // Relasi: Absensi ini milik satu User (Karyawan)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
