@extends('layouts.peminjam')

@section('title','Ajukan Peminjaman')

@section('content')
<div class="container mt-4">

    <h4>📦 Ajukan Peminjaman</h4>

    <form action="{{ route('peminjam.store') }}" method="POST">
        @csrf

        {{-- Pilih Alat --}}
        <div class="mb-3">
            <label class="form-label">Pilih Alat</label>
            <select name="alat_id" class="form-control" required>
                <option value="">-- Pilih Alat --</option>
                @foreach($alat as $a)
                    <option value="{{ $a->id }}">
                        {{ $a->nama_alat }} (Stok: {{ $a->stok }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Tanggal Pinjam --}}
        <div class="mb-3">
            <label class="form-label">Tanggal Pinjam</label>
            <input type="date" name="tgl_pinjam" class="form-control" required>
        </div>

        {{-- Tanggal Kembali --}}
        <div class="mb-3">
            <label class="form-label">Tanggal Rencana Kembali</label>
            <input type="date" name="tgl_kembali_rencana" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">
            Ajukan Peminjaman
        </button>

    </form>
</div>
@endsection