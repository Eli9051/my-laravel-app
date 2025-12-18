<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// <-- IMPORT YANG BENAR:
use Illuminate\Database\Eloquent\Relations\BelongsTo; 
// use Illuminate\Database\Eloquent\Relations\HasMany; // Tambahkan jika perlu relasi lain

class Cuti extends Model
{
    protected $fillable = ['user_id', 'jenis_cuti', 'tanggal_mulai', 'tanggal_selesai', 'alasan', 'status'];

    // PERBAIKAN: Tipe return harus BelongsTo dari Illuminate\Database\Eloquent\Relations
    public function user(): BelongsTo 
    {
        return $this->belongsTo(User::class);
    }
}