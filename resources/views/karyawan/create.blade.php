@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Tambah Data Karyawan Baru</div>

                <div class="card-body">
                    {{-- Form ini akan memanggil KaryawanController@store (method POST) --}}
                    <form method="POST" action="{{ route('karyawan.store') }}">
                        @csrf 

                        {{-- Input Jabatan (KRITIS!) --}}
                        <div class="mb-3">
                            <label for="jabatan" class="form-label">Jabatan/Posisi</label>
                            <input type="text" class="form-control" id="jabatan" name="jabatan" required> 
                            {{-- PASTIKAN name="jabatan" (semua huruf kecil) --}}
                        </div>

                        {{-- Input Nomor HP --}}
                        <div class="mb-3">
                            <label for="nomor_hp" class="form-label">Nomor HP</label>
                            <input type="text" class="form-control" id="nomor_hp" name="nomor_hp" required> 
                            {{-- PASTIKAN name="nomor_hp" --}}
                        </div>

                        {{-- Input Nama --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Karyawan</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan Data</button>
                        
                        {{-- PERBAIKAN KRITIS: Mengarahkan ke daftar Karyawan --}}
                        <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection