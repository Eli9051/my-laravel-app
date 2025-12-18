<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HRMS Portal | Politeknik BS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
        body { background-color: #f4f7f6; }
        .sidebar { min-height: 100vh; background: #0b1a2b; color: white; }
        .sidebar .nav-link { color: #cfd8dc; padding: 12px 20px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #1a2d42; color: #fff; border-left: 4px solid #3498db; }
        .main-content { padding: 25px; }
        .navbar-top { background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 d-none d-md-block sidebar px-0 shadow">
                <div class="text-center py-4 border-bottom border-secondary">
                    <img src="{{ asset('images/logo_poltek_bs.png') }}" style="height: 45px;">
                    <p class="mt-2 mb-0 fw-bold small">HRMS SYSTEM</p>
                </div>
                <div class="nav flex-column mt-2">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                    
                    <a class="nav-link {{ request()->routeIs('cuti.*') ? 'active' : '' }}" href="{{ route('cuti.index') }}">
                        <i class="bi bi-calendar2-check me-2"></i> Status Cuti
                    </a>
                    
                    @if(Auth::user()->role === 'hr')
                    <div class="px-3 mt-4 mb-1 text-muted small text-uppercase">Admin Only</div>
                    <a class="nav-link {{ request()->routeIs('karyawan.*') ? 'active' : '' }}" href="{{ route('karyawan.index') }}">
                        <i class="bi bi-people me-2"></i> Data Karyawan
                    </a>
                    @endif

                    <div class="mt-auto p-3">
                        <a href="http://mahasiswa.elisa.test" class="btn btn-outline-warning btn-sm w-100">
                            <i class="bi bi-arrow-left"></i> Ke Web Mahasiswa
                        </a>
                    </div>
                </div>
            </nav>

            <main class="col-md-10 ms-sm-auto main-content">
                <div class="navbar-top d-flex justify-content-between align-items-center p-3 rounded mb-4">
                    <h5 class="mb-0 fw-bold text-secondary">Portal Kepegawaian</h5>
                    <div class="dropdown">
                        <span class="me-2 text-muted small">Halo, {{ Auth::user()->name }}</span>
                        <button class="btn btn-sm btn-light border dropdown-toggle" data-bs-toggle="dropdown"></button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li>
                                <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                @yield('content_hrms')
            </main>
        </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
</body>
</html>