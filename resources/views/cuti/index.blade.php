@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar Permintaan Cuti</h1>
    
    <a href="{{ route('cuti.create') }}" class="btn btn-primary mb-3">Ajukan Cuti Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Karyawan</th>
                <th>Jenis</th>
                <th>Periode</th>
                <th>Alasan</th>
                <th class="text-center">Status</th>
                {{-- Hanya tampilkan kolom Aksi jika user adalah HR --}}
                @if (Auth::user()->role == 'hr')
                    <th>Aksi (HRD)</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($cuti_requests as $cuti)
            <tr>
                <td>{{ $cuti->user->name }}</td> 
                <td>{{ $cuti->jenis_cuti }}</td>
                <td>{{ $cuti->tanggal_mulai }} s/d {{ $cuti->tanggal_selesai }}</td>
                <td>{{ $cuti->alasan }}</td>
                
                {{-- Kolom Status --}}
                <td class="text-center">
                    <span class="badge bg-{{ $cuti->status == 'approved' ? 'success' : ($cuti->status == 'rejected' ? 'danger' : 'warning') }}">
                        {{ strtoupper($cuti->status) }}
                    </span>
                </td>

                {{-- Kolom Aksi hanya untuk HR --}}
                @if (Auth::user()->role == 'hr')
                <td>
                    @if ($cuti->status == 'pending')
                        {{-- Tombol Approve --}}
                        <form method="POST" action="{{ route('cuti.update.status', $cuti) }}" class="d-inline">
                            @csrf
                            <input type="hidden" name="status" value="approved">
                            <button type="submit" class="btn btn-sm btn-success">Approve</button>
                        </form>

                        {{-- Tombol Reject --}}
                        <form method="POST" action="{{ route('cuti.update.status', $cuti) }}" class="d-inline">
                            @csrf
                            <input type="hidden" name="status" value="rejected">
                            <button type="submit" class="btn btn-sm btn-danger">Reject</button>
                        </form>
                    @else
                        <span class="text-muted small">Selesai Diproses</span>
                    @endif
                </td>
                @endif
            </tr>
            @empty
            <tr>
                {{-- Colspan menyesuaikan: 6 kolom untuk HR, 5 untuk Karyawan --}}
                <td colspan="{{ Auth::user()->role == 'hr' ? 6 : 5 }}" class="text-center">Belum ada permintaan cuti.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection