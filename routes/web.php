<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PetugasePeminjamanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserPeminjamanController;
use Illuminate\Support\Facades\Route;


Route::get('/', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->middleware(['auth','role:admin'])->group(function () {
    Route::get('/', function () {
        return view('admin.index');
        });
    
    Route::put('/peminjaman/{id}/setujui', [PeminjamanController::class,'setujui'])
    ->name('peminjaman.setujui');

    Route::put('/peminjaman/{id}/kembalikan', [PeminjamanController::class,'kembalikan'])
    ->name('peminjaman.kembalikan');



    Route::get('/kategori', [KategoriController::class, 'index']);
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::delete('/admin/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');
    Route::put('/kategori/{id}', [KategoriController::class, 'update'])->name('kategori.update');

    
    Route::get('/alat', [AlatController::class, 'index'])->name('alat.index');
    Route::post('/alat', [AlatController::class, 'store'])->name('alat.store');
    Route::put('/alat/{id}', [AlatController::class, 'update'])->name('alat.update');
    Route::delete('/alat/{id}', [AlatController::class, 'destroy'])->name('alat.destroy');


    Route::get('/manageuser', [UserController::class, 'index']);
    Route::post('/manageuser', [UserController::class, 'create'])->name('user.create');
    Route::put('/manageuser/{id}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/manageuser/{id}', [UserController::class, 'destroy'])->name('user.destroy');


    Route::get('/peminjaman', [PeminjamanController::class,'index'])->name('peminjaman.index');
    Route::post('/peminjaman', [PeminjamanController::class,'store'])->name('peminjaman.store');
    Route::put('/peminjaman/{id}', [PeminjamanController::class,'update'])->name('peminjaman.update');
    Route::delete('/peminjaman/{id}', [PeminjamanController::class,'destroy'])->name('peminjaman.destroy');
    Route::put('peminjaman/{id}/setujui',[PeminjamanController::class,'setujui'])->name('peminjaman.setujui');
    Route::put('peminjaman/{id}/tolak',[PeminjamanController::class,'tolak'])->name('peminjaman.tolak');

    Route::get('pengembalian', [PeminjamanController::class,'pengembalian'])->name('pengembalian.index');
    Route::put('pengembalian/{id}', [PeminjamanController::class,'kembali'])->name('pengembalian.kembali');
    Route::delete('pengembalian/{id}', [PeminjamanController::class,'destroy'])->name('pengembalian.destroy');

    Route::get('/log_aktivitas', [AdminController::class, 'logAktivitas'])->name('admin.log');
});


Route::prefix('petugas')->middleware(['auth','role:petugas'])->group(function () {

    Route::get('/', function () {
        return view('petugas.index');
    });

    Route::get('/peminjaman', [PetugasController::class, 'indexPeminjaman'])->name('petugas.peminjaman');

    Route::put('/peminjaman/{id}/setujui', [PetugasController::class, 'setujui'])->name('petugas.setujui');

    Route::put('/peminjaman/{id}/tolak', [PetugasController::class, 'tolak'])->name('petugas.tolak');

    Route::get('/pengembalian', [PetugasController::class, 'pengembalian'])->name('petugas.pengembalian');

    Route::get('/laporan', [PetugasController::class, 'laporan'])->name('petugas.laporan');

    Route::get('/laporan/cetak', [PetugasController::class, 'cetak'])->name('petugas.laporan.cetak');

});
Route::prefix('peminjam')->middleware(['auth','role:peminjam'])->group(function () {

    Route::get('/', function () {
        return view('peminjam.index');
    });

     Route::get('/pinjam', [UserPeminjamanController::class,'pinjamForm'])->name('user.pinjam');
    Route::post('/pinjam', [UserPeminjamanController::class,'store'])->name('user.pinjam.store');

    Route::get('/pinjaman', [UserPeminjamanController::class,'daftarPinjaman'])->name('user.pinjaman.index');
    // halaman daftar pengembalian
    Route::get('pengembalian', [UserPeminjamanController::class, 'pengembalianPeminjam'])
        ->name('pengembalian.index');

    // proses kembalikan alat
    Route::put('pengembalian/{id}/kembalikan', [UserPeminjamanController::class, 'kembalikan'])
        ->name('pengembalian.kembalikan');
    Route::get('/daftaralat', [AlatController::class,'daftarPeminjam'])->name('peminjam.daftaralat');
});

    