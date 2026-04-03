@extends('layouts.peminjam')

@section('title','Pengembalian Alat')

@section('content')
<div class="container mt-4">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <h4 class="mb-3">Daftar Alat yang Bisa Dikembalikan</h4>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Alat</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali Rencana</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengembalian as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->alat->nama_alat }}</td>
                    <td>{{ $p->tgl_pinjam }}</td>
                    <td>{{ $p->tgl_kembali_rencana }}</td>
                    <td>
                        @if($p->status == 'disetujui')
                            <span class="badge bg-success text-white">
                                Disetujui
                            </span>
                        @elseif($p->status == 'kembali' || $p->status == 'dikembalikan')
                            <span class="badge bg-success text-white">
                                Dikembalikan
                            </span>
                        @else
                            <span class="badge bg-warning text-dark">
                                {{ ucfirst($p->status) }}
                            </span>
                        @endif
                    </td>
                    <td>
                        @if($p->status == 'disetujui')
                        <form action="{{ route('pengembalian.kembalikan', $p->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <button class="btn btn-primary btn-sm"
                                onclick="return confirm('Kembalikan alat ini?')">
                                Kembalikan
                            </button>
                        </form>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">
                        Tidak ada alat untuk dikembalikan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection