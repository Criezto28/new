@extends('layouts.petugas')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Monitoring Pengembalian</h4>
</div>

<div class="card">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                
                <thead class="table-dark">
                    <tr>
                        <th>Nama</th>
                        <th>Alat</th>
                        <th>Status</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Tanggal Kembali Real</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($data as $row)
                    <tr>
                        <td class="fw-semibold">{{ $row->user->name }}</td>
                        <td>
                            <span class="badge bg-secondary">
                                {{ $row->alat->nama_alat }}
                            </span>
                        </td>

                        <td>
                            @if($row->status == 'dikembalikan' || $row->status == 'disetujui')
                                <span class="badge bg-success">
                                    {{ ucfirst($row->status) }}
                                </span>
                            @else
                                <span class="badge bg-warning text-dark">
                                    {{ ucfirst($row->status) }}
                                </span>
                            @endif
                        </td>

                        <td>{{ $row->tgl_pinjam }}</td>
                        <td>{{ $row->tgl_kembali_rencana }}</td>
                        <td>{{ $row->tgl_kembali_real ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">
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