@extends('layouts.petugas')

@section('content')
<h4>Data Peminjaman Menunggu Persetujuan</h4>

<table class="table table-bordered">
    <tr>
        <th>Nama</th>
        <th>Alat</th>
        <th>Tanggal Pinjam</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $row)
    <tr>
        <td>{{ $row->user->name }}</td>
        <td>{{ $row->alat->nama_alat }}</td>
        <td>{{ $row->tgl_pinjam }}</td>
        <td>
            <form action="{{ route('petugas.setujui',$row->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('PUT')
                <button class="btn btn-success btn-sm">Setujui</button>
            </form>

            <form action="{{ route('petugas.tolak',$row->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('PUT')
                <button class="btn btn-danger btn-sm">Tolak</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection