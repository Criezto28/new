<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use Carbon\Carbon;

class PetugasController extends Controller
{

    public function indexPeminjaman()
    {
        $data = Peminjaman::with('user','alat')
                ->where('status','menunggu')
                ->get();

        return view('petugas.peminjaman', compact('data'));
    }

    public function setujui($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->status = 'disetujui';
        $peminjaman->save();


        $alat = Alat::find($peminjaman->alat_id);
        if($alat && $alat->stok > 0){
            $alat->stok -= 1;
            $alat->save();
        }

        return back()->with('success','Peminjaman disetujui');
    }


    public function tolak($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->status = 'ditolak';
        $peminjaman->save();

        return back()->with('success','Peminjaman ditolak');
    }


    public function dikembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->status = 'dikembalikan';
        $peminjaman->tgl_kembali_real = Carbon::now(); // FIX: pakai kolom ini
        $peminjaman->save();


        $alat = Alat::find($peminjaman->alat_id);
        if($alat){
            $alat->stok += 1;
            $alat->save();
        }

        return back()->with('success','Alat berhasil dikembalikan');
    }

    public function pengembalian()
    {
        $data = Peminjaman::with('user','alat')
                ->whereIn('status', ['disetujui','dikembalikan'])
                ->get();

        return view('petugas.pengembalian', compact('data'));
    }


    public function laporan()
    {
        $data = Peminjaman::with('user','alat')->get();
        return view('petugas.laporan', compact('data'));
    }

    // =========================
    // CETAK LAPORAN
    // =========================
    public function cetak()
    {
        $data = Peminjaman::with('user','alat')->get();
        return view('petugas.cetak', compact('data'));
    }
}