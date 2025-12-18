@extends('layouts.hrms')

@section('content_hrms')
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card border-0 shadow-sm p-4" style="background: linear-gradient(to right, #0b1a2b, #1a2d42); color: white;">
            <h3>Selamat Datang di Portal HRMS Poltek BS</h3>
            <p>Kelola data kehadiran dan pengajuan cuti Anda dengan mudah di satu tempat.</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body d-flex align-items-center">
                <div class="bg-primary text-white p-3 rounded-circle me-3"><i class="bi bi-calendar-range fs-4"></i></div>
                <div>
                    <h6 class="text-muted mb-0">Total Cuti Anda</h6>
                    <h4 class="fw-bold mb-0">12 Hari</h4>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection