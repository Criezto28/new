@extends('layouts.petugas')

@section('title', 'Dashboard')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Dashboard Petugas</h4>
    </div>

    <span class="badge bg-dark p-2">
        Selamat Datang, {{ Auth::user()->name }}
    </span>
</div>

<div class="card">
    <div class="card-body">

        <div class="alert alert-primary mb-0">
            <strong>Info:</strong> Halaman dashboard petugas digunakan untuk mengelola data peminjaman dan pengembalian alat.
        </div>

    </div>
</div>

@endsection