@extends('layouts.peminjam')

@section('title', 'Dashboard')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">Dashboard Peminjam</h3>
        <small class="text-muted">Halaman utama peminjam</small>
    </div>

    <span class="badge bg-dark p-2">
        Selamat Datang, {{ Auth::user()->name }}
    </span>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        
        <p class="card-text">
            Silakan gunakan menu di samping untuk melakukan peminjaman alat, melihat riwayat, dan lainnya.
        </p>
    </div>
</div>

@endsection