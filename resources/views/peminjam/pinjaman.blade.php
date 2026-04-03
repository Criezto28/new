@extends('layouts.peminjam')

@section('title','Daftar Pinjaman Saya')

@section('content')

<div class="container mt-4">

    <div class="mb-3">
        <h4>Daftar Pinjaman Saya</h4>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Alat</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Tgl Kembali Real</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($peminjaman as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $p->alat->nama_alat }}</td>
                            <td>{{ $p->tgl_pinjam }}</td>
                            <td>{{ $p->tgl_kembali_rencana }}</td>
                            <td>{{ $p->tgl_kembali_real }}</td>

                            <td>
                                @if($p->status == 'menunggu')
                                    <span class="badge bg-warning text-dark">Menunggu</span>

                                @elseif($p->status == 'dipinjam')
                                    <span class="badge bg-primary">Dipinjam</span>

                                @elseif($p->status == 'ditolak')
                                    <span class="badge bg-danger">Ditolak</span>

                                @elseif($p->status == 'dikembalikan')
                                    <span class="badge bg-success">Dikembalikan</span>

                                @else
                                    <span class="badge bg-secondary">
                                        {{ ucfirst($p->status) }}
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                @if($p->status == 'dipinjam')
                                <form action="{{ route('peminjam.kembalikan',$p->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-sm btn-primary"
                                        onclick="return confirm('Yakin alat sudah dikembalikan?')">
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
                            <td colspan="6" class="text-center text-muted">
                                Belum ada data pinjaman.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection