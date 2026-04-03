@extends('layouts.peminjam')

@section('title','Peminjaman Alat')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Form Peminjaman Alat</h4>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card">
    <div class="card-body">

        <form action="{{ route('user.pinjam.store') }}" method="POST" class="row g-3">
            @csrf

            <div class="col-md-6">
                <label class="form-label">Pilih Alat</label>
                <select name="alat_id" class="form-select" required>
                    <option value="">-- Pilih Alat --</option>
                    @foreach($alat as $a)
                        <option value="{{ $a->id }}"
                            @if(isset($selected) && $selected == $a->id) selected @endif>
                            {{ $a->nama_alat }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Tanggal Pinjam</label>
                <input type="date" name="tgl_pinjam" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Tanggal Kembali</label>
                <input type="date" name="tgl_kembali_rencana" class="form-control" required>
            </div>



            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    Ajukan Peminjaman
                </button>
            </div>

        </form>

    </div>
</div>

@endsection