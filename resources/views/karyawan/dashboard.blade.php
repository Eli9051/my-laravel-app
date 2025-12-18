@extends('layouts.hrms') {{-- Pindah ke layout baru --}}

@section('content_hrms')
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-calendar-check me-2"></i> Pengajuan Cuti</h5>
                <p class="card-text">Lihat status permohonan cuti Anda di sini.</p>
                <a href="{{ route('cuti.index') }}" class="btn btn-light btn-sm">Buka Status Cuti</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body">
                <h5 class="card-title fw-bold text-dark">Absensi Harian</h5>
                <hr>
                <div class="d-flex gap-2">
                    <a href="{{ route('absensi.checkin') }}" class="btn btn-lg btn-success w-50">CHECK IN</a>
                    <a href="{{ route('absensi.checkout') }}" class="btn btn-lg btn-danger w-50">CHECK OUT</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection