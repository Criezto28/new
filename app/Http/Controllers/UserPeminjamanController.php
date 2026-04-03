<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserPeminjamanController extends Controller
{
    // Form pinjam alat
    public function pinjamForm()
    {
        $alat = Alat::where('stok','>',0)->get();
        return view('peminjam.pinjam', compact('alat'));
    }

    // Simpan pengajuan pinjam
    public function store(Request $request)
    {
        $request->validate([
            'alat_id' => 'required',
            'tgl_pinjam' => 'required|date',
            'tgl_kembali_rencana' => 'required|date'
        ]);

        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat_id' => $request->alat_id,
            'tgl_pinjam' => $request->tgl_pinjam,
            'tgl_kembali_rencana' => $request->tgl_kembali_rencana,
            'status' => 'menunggu'
        ]);

        return back()->with('success','Permintaan peminjaman berhasil dikirim');
    }

    // Daftar pinjaman milik user
    public function daftarPinjaman()
    {
        $peminjaman = Peminjaman::with('alat')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('peminjam.pinjaman', compact('peminjaman'));
    }

    // Daftar alat yang bisa dikembalikan
    public function pengembalianPeminjam()
    {
        $pengembalian = Peminjaman::with('alat')
            ->where('user_id', Auth::id())
            ->where('status', 'disetujui')
            ->latest()
            ->get();

        return view('peminjam.pengembalian', compact('pengembalian'));
    }

    // Proses pengembalian alat
    public function kembalikan($id)
    {
        $p = Peminjaman::with('alat')->findOrFail($id);

        if ($p->user_id !== Auth::id()) {
            abort(403, "Anda tidak berhak mengembalikan alat ini");
        }

        $p->update([
            'status' => 'kembali',
            'tgl_kembali_real' => now()
        ]);

        // tambah stok 1 (tanpa jumlah)
        $p->alat->increment('stok');

        return back()->with('success','Pengembalian berhasil diproses');
    }
}