<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body onload="window.print()">

<h4 class="text-center">Laporan Peminjaman Alat</h4>

<table class="table table-bordered">
    <tr>
        <th>Nama</th>
        <th>Alat</th>
        <th>Tanggal Pinjam</th>
        <th>Tanggal Kembali</th>
        <th>Tanggal Kembali Real</th>
        <th>Status</th>
    </tr>

    @foreach($data as $row)
    <tr>
        <td>{{ $row->user->name }}</td>
        <td>{{ $row->alat->nama_alat }}</td>
        <td>{{ $row->tgl_pinjam }}</td>
        <td>{{ $row->tgl_kembali_rencana }}</td>
        <td>{{ $row->tgl_kembali_real }}</td>
        <td>{{ $row->status }}</td>
    </tr>
    @endforeach
</table>

</body>
</html>