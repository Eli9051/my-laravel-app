<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            // Kunci Asing (Foreign Key) yang menghubungkan ke tabel 'users' (karyawan yang sedang login)
            $table->foreignId('user_id')->constrained('users'); 
            $table->timestamp('check_in')->nullable(); // Waktu Masuk
            $table->timestamp('check_out')->nullable(); // Waktu Keluar
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
