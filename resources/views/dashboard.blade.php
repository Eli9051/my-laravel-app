@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>
    
    {{-- Tampilkan pesan success/error dari Controller --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card my-4">
        <div class="card-header">Fitur HRMS</div>
        <div class="card-body">
            
            <h3>Absensi Harian</h3>
            <p>Klik tombol ini untuk mencatat waktu masuk atau keluar Anda.</p>
            
            {{-- Form Check-In --}}
            <form method="POST" action="{{ route('absensi.checkin') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-primary btn-lg me-2">CHECK IN</button>
            </form>
            
            {{-- Form Check-Out --}}
            <form method="POST" action="{{ route('absensi.checkout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-warning btn-lg">CHECK OUT</button>
            </form>
    </div>
</div>
@endsection