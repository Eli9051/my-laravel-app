@php
    // Logika deteksi: Apakah dibuka di karyawan.elisa.test?
    $isKaryawan = str_contains(request()->getHost(), 'karyawan');
    
    // Pilih baju: Jika karyawan pakai hrms_login, jika bukan pakai app
    $layout = $isKaryawan ? 'layouts.hrms_login' : 'layouts.app';
@endphp

@extends($layout)

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow border-0">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        @if(!$isKaryawan)
                            <img src="{{ asset('images/logo_poltek_bs.png') }}" style="width: 80px;">
                            <h5 class="mt-2">LOGIN MAHASISWA</h5>
                        @endif
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form method="POST" action="{{ url('/proseslogin') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-muted small uppercase fw-bold">Alamat Email</label>
                            <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small uppercase fw-bold">Kata Sandi</label>
                            <input id="password" type="password" class="form-control" name="password" required>
                        </div>

                        <button type="submit" class="btn {{ $isKaryawan ? 'btn-dark' : 'btn-primary' }} w-100 py-2">
                            Masuk Sekarang
                        </button>
                        
                        <div class="text-center mt-3">
                            <a class="btn btn-link text-decoration-none small" href="{{ route('register') }}">
                                Belum punya akun? Daftar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection