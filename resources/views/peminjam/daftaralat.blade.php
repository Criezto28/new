@extends('layouts.peminjam')

@section('title','Daftar Alat')

@section('content')

<div class="container mt-4">

    <h4 class="mb-4">Daftar Alat Tersedia</h4>

    <div class="row">
        @forelse($alat as $a)
        <div class="col-md-4 mb-4">
            <div class="card h-100">

                <div class="card-body">

                    <h5 class="card-title">{{ $a->nama_alat }}</h5>

                    <p class="text-muted">
                        {{ $a->deskripsi ?? 'Tidak ada deskripsi' }}
                    </p>

                    <p>
                        <strong>Stok:</strong> 
                        @if($a->stok > 0)
                            <span class="badge bg-success">{{ $a->stok }}</span>
                        @else
                            <span class="badge bg-danger">Habis</span>
                        @endif
                    </p>

                </div>

                <div class="card-footer bg-white border-0">

                    @if($a->stok > 0)
                    
                    @else
                        <button class="btn btn-secondary btn-sm w-100" disabled>
                            Tidak Tersedia
                        </button>
                    @endif

                </div>

            </div>
        </div>
        @empty
        <div class="col-12 text-center text-muted">
            Belum ada data alat.
        </div>
        @endforelse
    </div>

</div>

@endsection