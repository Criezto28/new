@extends('layouts.admin')

@section('title','Log Aktivitas')

@section('content')
<div class="container mt-4">
    <h4>Log Aktivitas</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Aktivitas</th>
                    <th>Deskripsi</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $log->user->name ?? '-' }}</td>
                    <td>{{ $log->aktivitas }}</td>
                    <td>{{ $log->deskripsi ?? '-' }}</td>
                    <td>{{ $log->created_at->format('d-m-Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada aktivitas</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>


</div>
@endsection