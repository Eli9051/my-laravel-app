@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Data Karyawan: {{ $data->name }}</div>

                <div class="card-body">
                    {{-- Form ini akan memanggil KaryawanController@update (method PUT) --}}
                    <form method="POST" action="{{ route('karyawan.update', $data->id) }}">
                        @csrf 
                        @method('PUT') 
                        {{-- Ini wajib untuk update resource --}}

                        {{-- Input Nama --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Karyawan</label>
                            {{-- Mengisi input dengan data lama: value="{{ $data->name }}" --}}
                            <input type="text" class="form-control" id="name" name="name" value="{{ $data->name }}" required>
                        </div>

                        {{-- Input Kelas --}}
                        <div class="mb-3">
                            <label for="kelas" class="form-label">Kelas</label>
                            <input type="text" class="form-control" id="kelas" name="kelas" value="{{ $data->kelas }}" required>
                        </div>
                        
                        {{-- Input Jabatan --}}
                        <div class="mb-3">
                            <label for="Jabatan" class="form-label">Jabatan</label>
                            <input type="text" class="form-control" id="Jabatan" name="Jabatan" value="{{ $data->Jabatan }}" required>
                        </div>

                        <button type="submit" class="btn btn-warning">Update Data</button>
                        <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection