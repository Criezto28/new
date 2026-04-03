<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Http\Request;

class AlatController extends Controller
{
        public function index()
    {
        $alat = Alat::with('kategori')->get();
        $kategori = Kategori::all();   // ← WAJIB ADA

        return view('admin.alat', compact('alat','kategori'));
    }
        public function store(Request $request)
        {
        $request->validate([
            'kategori_id' => 'required',
            'nama_alat' => 'required',
            'deskripsi' => 'required',
            'stok' => 'required|numeric'
        ]);

        Alat::create($request->all());
        

        return redirect()->route('alat.index')
            ->with('success', 'Data alat berhasil ditambahkan');
    }

    public function edit($id)
    {
        $alat = Alat::findOrFail($id);
        $kategori = Kategori::all();
        return view('alat.edit', compact('alat','kategori'));
    }

    public function update(Request $request, $id)
    {
        $alat = Alat::findOrFail($id);

        $alat->update($request->all());

        return redirect()->route('alat.index')
            ->with('success', 'Data alat berhasil diupdate');
    }

    public function destroy($id)
    {
        Alat::destroy($id);

        return redirect()->route('alat.index')
            ->with('success', 'Data alat berhasil dihapus');
    }

    public function daftarPeminjam()
{
    $alat = \App\Models\Alat::all(); // ambil dari admin

    return view('peminjam.daftaralat', compact('alat'));
}
}
