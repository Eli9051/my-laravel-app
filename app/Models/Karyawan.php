<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Karyawan extends Model
{   
    protected $table = 'karyawans';
    
    protected $fillable = [
        'name', 
        'nomor_hp', // <-- PASTIKAN INI ADA
        'jabatan'   // <-- PASTIKAN INI ADA
    ];
}