@extends('layouts.petugas')

@section('content')
<h4>Laporan Peminjaman</h4>

<a href="{{ route('petugas.laporan.cetak') }}" class="btn btn-primary mb-3">
    Cetak Laporan
</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Nama</th>
            <th>Alat</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Tanggal Kembali Real</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @foreach($data as $row)
        <tr>
            <td>{{ $row->user->name }}</td>
            <td>{{ $row->alat->nama_alat }}</td>

            <td>
                {{ \Carbon\Carbon::parse($row->tgl_pinjam)->format('d-m-Y') }}
            </td>

            <td>
                {{ $row->tgl_kembali_rencana 
                    ? \Carbon\Carbon::parse($row->tgl_kembali_rencana)->format('d-m-Y') 
                    : '-' }}
            </td>

            <td>
                {{ $row->tgl_kembali_real 
                    ? \Carbon\Carbon::parse($row->tgl_kembali_real)->format('d-m-Y') 
                    : '-' }}
            </td>

            <td>{{ ucfirst($row->status) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection