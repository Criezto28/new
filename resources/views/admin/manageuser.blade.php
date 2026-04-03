@extends('layouts.admin')

@section('title', 'Manage User')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-people-fill me-2"></i>Manajemen User</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah User
        </button>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i>
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
    <ul class="mb-0">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>NAMA USER</th>
                        <th>EMAIL</th>
                        <th>ROLE</th>
                        <th style="width: 200px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($user as $p)
                    <tr>
                        <td class="px-4 fw-bold text-muted">{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $p->name }}</td>
                        <td>{{ $p->email }}</td>
                        <td>
                            @if($p->role == 'admin')
                            <span class="badge rounded-pill bg-danger-subtle text-danger px-3 border border-danger-subtle text-uppercase" style="font-size: 0.75rem;">Admin</span>
                            @elseif($p->role == 'petugas')
                            <span class="badge rounded-pill bg-success-subtle text-success px-3 border border-success-subtle text-uppercase" style="font-size: 0.75rem;">Petugas</span>
                            @else
                            <span class="badge rounded-pill bg-info-subtle text-info px-3 border border-info-subtle text-uppercase" style="font-size: 0.75rem;">Peminjam</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group shadow-sm">
                                <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $p->id }}" title="Edit User">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="{{ route('user.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus User">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- Modal Edit -->
                    <div class="modal fade" id="modalEdit{{ $p->id }}" tabindex="-1" aria-labelledby="modalEditLabel{{ $p->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header border-bottom-0">
                                    <h5 class="modal-title fw-bold" id="modalEditLabel{{ $p->id }}">
                                        <i class="bi bi-pencil-square me-2 text-warning"></i>Edit User
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('user.update', $p->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body py-4">
                                        <div class="mb-3">
                                            <label for="name{{ $p->id }}" class="form-label fw-semibold">Nama Lengkap</label>
                                            <input type="text" class="form-control bg-light border-0" id="name{{ $p->id }}" name="name" value="{{ $p->name}}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="email{{ $p->id }}" class="form-label fw-semibold">Alamat Email</label>
                                            <input type="email" class="form-control bg-light border-0" id="email{{ $p->id }}" name="email" value="{{ $p->email}}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="role{{ $p->id }}" class="form-label fw-semibold">Role / Hak Akses</label>
                                            <select class="form-select bg-light border-0" id="role{{ $p->id }}" name="role" required>
                                                <option value="admin" {{ $p->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                                <option value="petugas" {{ $p->role == 'petugas' ? 'selected' : '' }}>Petugas</option>
                                                <option value="peminjam" {{ $p->role == 'peminjam' ? 'selected' : '' }}>Peminjam</option>
                                            </select>
                                        </div>
                                        <div class="mb-0">
                                            <label for="password{{ $p->id }}" class="form-label fw-semibold">Password Baru <span class="text-muted fw-normal small">(Kosongkan jika tidak ingin diubah)</span></label>
                                            <input type="password" class="form-control bg-light border-0" id="password{{ $p->id }}" name="password" placeholder="Minimal 8 karakter">
                                        </div>
                                    </div>
                                    <div class="modal-footer border-top-0 pt-0">
                                        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary px-4 shadow-sm">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="text-muted">
                                <i class="bi bi-people mb-2 d-block fs-1"></i>
                                <p class="mb-0">Belum ada data user yang terdaftar.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title fw-bold" id="modalTambahLabel">
                    <i class="bi bi-person-plus-fill me-2 text-primary"></i>Tambah User Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('user.create') }}" method="POST">
                @csrf
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" class="form-control bg-light border-0" id="name" name="name" required placeholder="Masukkan nama lengkap">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Alamat Email</label>
                        <input type="email" class="form-control bg-light border-0" id="email" name="email" required placeholder="name@example.com">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password" class="form-control bg-light border-0" id="password" name="password" required placeholder="Minimal 8 karakter">
                    </div>
                    <div class="mb-0">
                        <label for="role" class="form-label fw-semibold">Role / Hak Akses</label>
                        <select class="form-select bg-light border-0" id="role" name="role" required>
                            <option value="" selected disabled>Pilih Role...</option>
                            <option value="petugas">Petugas</option>
                            <option value="peminjam">Peminjam</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 shadow-sm">Simpan User</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection