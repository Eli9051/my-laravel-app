@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Formulir Permintaan Cuti</div>

                <div class="card-body">
                    {{-- Form ini akan memanggil CutiController@store (method POST) --}}
                    <form method="POST" action="{{ route('cuti.store') }}">
                        @csrf 

                        {{-- Input Jenis Cuti --}}
                        <div class="mb-3">
                            <label for="jenis_cuti" class="form-label">Jenis Cuti</label>
                            <select class="form-control" id="jenis_cuti" name="jenis_cuti" required>
                                <option value="Tahunan">Cuti Tahunan</option>
                                <option value="Sakit">Cuti Sakit</option>
                                <option value="Penting">Cuti Alasan Penting</option>
                            </select>
                        </div>
                        
                        {{-- Input Tanggal Mulai --}}
                        <div class="mb-3">
                            <label for="tanggal_mulai" class="form-label">Tanggal Mulai Cuti</label>
                            <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" required>
                        </div>

                        {{-- Input Tanggal Selesai --}}
                        <div class="mb-3">
                            <label for="tanggal_selesai" class="form-label">Tanggal Selesai Cuti</label>
                            <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" required>
                        </div>

                        {{-- Input Alasan --}}
                        <div class="mb-3">
                            <label for="alasan" class="form-label">Alasan Cuti</label>
                            <textarea class="form-control" id="alasan" name="alasan" rows="3" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Ajukan Cuti</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection