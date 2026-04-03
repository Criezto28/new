<?php
namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Alat;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['user','alat'])->get();
        $users = User::all();
        $alat = Alat::all();

        return view('admin.peminjaman', compact('peminjaman','users','alat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'alat_id' => 'required',
            'tgl_pinjam' => 'required|date',
            'tgl_kembali_rencana' => 'required|date',
        ]);

        $peminjaman = Peminjaman::create($request->all());

        // Log aktivitas
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Menambahkan Peminjaman',
            'model_type' => Peminjaman::class,
            'model_id' => $peminjaman->id,
            'description' => 'Alat: '.$peminjaman->alat_id.' | User: '.$peminjaman->user_id
        ]);

        return back()->with('success','Data berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $p = Peminjaman::findOrFail($id);
        $p->update($request->all());

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Mengupdate Peminjaman',
            'model_type' => Peminjaman::class,
            'model_id' => $p->id,
            'description' => 'Status: '.$p->status
        ]);

        return back()->with('success','Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $p = Peminjaman::findOrFail($id);
        Peminjaman::destroy($id);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Menghapus Peminjaman',
            'model_type' => Peminjaman::class,
            'model_id' => $id,
            'description' => 'Alat: '.$p->alat_id.' | User: '.$p->user_id
        ]);

        return back()->with('success','Data berhasil dihapus');
    }

    public function pengembalian()
    {
        $pengembalian = Peminjaman::with(['user','alat'])
            ->whereIn('status',['disetujui','kembali'])
            ->latest()->get();

        return view('admin.pengembalian', compact('pengembalian'));
    }

    public function kembali($id)
    {
        $p = Peminjaman::with('alat')->findOrFail($id);

        $p->update([
            'status' => 'kembali',
            'tgl_kembali_real' => now()
        ]);

        $p->alat->increment('stok');

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Melakukan pengembalian',
            'model_type' => Peminjaman::class,
            'model_id' => $p->id,
            'description' => 'Alat: '.$p->alat_id.' | User: '.$p->user_id
        ]);

        return back()->with('success','Pengembalian berhasil diproses');
    }

    public function setujui($id)
    {
        $p = Peminjaman::findOrFail($id);

        if ($p->status == 'menunggu') {
            $p->update([
                'status' => 'disetujui'
            ]);

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'Menyetujui Peminjaman',
                'model_type' => Peminjaman::class,
                'model_id' => $p->id,
                'description' => 'Alat: '.$p->alat_id.' | User: '.$p->user_id
            ]);
        }

        return back()->with('success','Peminjaman disetujui');
    }

    public function tolak($id)
    {
        $p = Peminjaman::findOrFail($id);

        if ($p->status == 'menunggu') {
            $p->update([
                'status' => 'ditolak'
            ]);

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'Menolak Peminjaman',
                'model_type' => Peminjaman::class,
                'model_id' => $p->id,
                'description' => 'Alat: '.$p->alat_id.' | User: '.$p->user_id
            ]);
        }

        return back()->with('success','Peminjaman ditolak');
    }

    
}