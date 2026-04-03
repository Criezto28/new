@extends('layouts.admin')

@section('title', 'Data Pengembalian')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Pengembalian</h4>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama User</th>
                        <th>Nama Alat</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali Rencana</th>
                        <th>Tgl Kembali Real</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pengembalian as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-bold">{{ $item->user->name }}</td>
                        <td>
                            <span class="badge bg-secondary">
                                {{ $item->alat->nama_alat }}
                            </span>
                        </td>
                        <td>{{ $item->tgl_pinjam }}</td>
                        <td>{{ $item->tgl_kembali_rencana }}</td>
                        <td>{{ $item->tgl_kembali_real ?? '-' }}</td>

                        <td>
                            @if($item->status == 'disetujui')
                                <span class="badge bg-success">Disetujui</span>
                            @elseif($item->status == 'kembali')
                                <span class="badge bg-primary">Dikembalikan</span>
                            @endif
                        </td>

                        <td class="text-center">
                            <form action="{{ route('peminjaman.destroy', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Yakin hapus data?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            Belum ada data pengembalian
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>
</div>

@endsection