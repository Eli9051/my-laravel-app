<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'HRMS Politeknik BS') }}</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div id="app">
        {{-- NAVBAR DENGAN WARNA KHUSUS KAMPUS --}}
        <nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: #0b1a2b;">
            <div class="container">
                
                {{-- LOGO & NAMA KAMPUS --}}
                <a class="navbar-brand" href="{{ url('/') }}">
                    <img src="{{ asset('images/logo_poltek_bs.png') }}" 
                        alt="Logo Politeknik Bhakti Semesta" 
                        style="height: 40px; margin-right: 10px;">
                    <span class="fw-bold">HRMS Politeknik BS</span>
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    
                    <ul class="navbar-nav me-auto">
                        {{-- Link untuk melihat semua karyawan cuti mereka sendiri --}}
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('cuti.index') }}">Status Cuti Saya</a>
                        </li>
                        @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/') }}">Dashboard</a>
                        </li>
                        
                        {{-- Baris 54: Menu Dashboard yang sudah ada --}}
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">Dashboard</a>
                        </li>

                        {{-- TAMBAHKAN KODE INI DI SINI (Baris 57 ke bawah) --}}
                        <li class="nav-item">
                            <a class="nav-link text-info fw-bold" href="http://karyawan.elisa.test">
                                <i class="bi bi-person-badge me-1"></i> Portal HRMS
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-warning fw-bold" href="http://mahasiswa.elisa.test">
                                <i class="bi bi-mortarboard-fill me-1"></i> Portal Mahasiswa
                            </a>
                        </li>

                        {{-- HANYA UNTUK HRD (ROLE = HR) --}}
                        @if (Auth::user()->role === 'hr')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('karyawan.index') }}">Data Karyawan (HR)</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('mahasiswa.index') }}">Data Mahasiswa</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('cuti.index') }}">Daftar Cuti (HR)</a>
                            </li>
                            
                        {{-- Menu untuk SEMUA USER (HRD & KARYAWAN BIASA) --}}
                        @else
                            {{-- Tampilkan Ajukan Cuti untuk Karyawan Biasa --}}
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('cuti.create') }}">Ajukan Cuti</a>
                            </li>
                        @endif
                        
                        {{-- Link Ajukan Cuti harus ada untuk HRD juga, mari kita taruh di luar blok @if untuk simplifikasi sementara --}}
                        {{-- Jika Anda ingin HRD dan Karyawan punya akses ke Ajukan Cuti, pindahkan link ini ke luar blok @if/@else --}}
                        {{-- Namun, karena sudah ada di blok @if (untuk HR), kita akan memastikan Karyawan biasa juga melihatnya di blok @else --}}
                        
                        @endauth
                    </ul>
                    
                    <ul class="navbar-nav ms-auto">
                        
                        @guest
                            {{-- Tampilkan Login/Register jika belum login --}}
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            {{-- Tampilkan Nama User & Logout jika sudah login --}}
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>
    
    <footer style="background-color: #212529; color: #bbb; padding: 40px 0; margin-top: 50px;">
        <div class="container">
            <div class="row">
                
                <div class="col-md-6">
                    <img src="{{ asset('images/logo_poltek_bs.png') }}" alt="Logo BS" style="height: 50px;">
                    <h5 class="mt-3" style="color: white;">Informasi Kontak</h5>
                    <p>
                        Jl. Diponegoro No.165, Salatiga<br>
                        <i class="bi bi-telephone-fill me-1"></i> 0811-2687-088<br>
                        <i class="bi bi-envelope-fill me-1"></i> sekretariat@bhaktisemesta.ac.id
                    </p>
                </div>

                <div class="col-md-6 text-end text-md-start">
                    <h5 style="color: white;">Tautan Cepat</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" style="color: #bbb; text-decoration: none;">PMB 2026/2027</a></li>
                        <li><a href="#" style="color: #bbb; text-decoration: none;">Hubungi Kami</a></li>
                        <li><a href="{{ route('karyawan.index') }}" style="color: #bbb; text-decoration: none;">Portal HRMS</a></li>
                    </ul>
                </div>

            </div>
            <hr style="border-color: #444;">
            <div class="text-center">
                <small>&copy; {{ date('Y') }} Politeknik Bhakti Semesta Salatiga. All Rights Reserved.</small>
            </div>
        </div>
    </footer>
    </body>
</html>