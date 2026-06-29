<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::withCount('arsips')->paginate(8);
        return view('kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategoris,nama_kategori',
            'deskripsi'     => 'nullable|string',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi',
            'nama_kategori.unique'   => 'Nama kategori sudah digunakan',
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi'     => $request->deskripsi,
            'has_program'   => $request->has('has_program') ? 1 : 0,
            'has_instansi'  => $request->has('has_instansi') ? 1 : 0,
        ]);

        return redirect()->route('kategori.index')
                         ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);

        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategoris,nama_kategori,'.$id,
            'deskripsi'     => 'nullable|string',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi',
            'nama_kategori.unique'   => 'Nama kategori sudah digunakan',
        ]);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi'     => $request->deskripsi,
            'has_program'   => $request->has('has_program') ? 1 : 0,
            'has_instansi'  => $request->has('has_instansi') ? 1 : 0,
        ]);

        return redirect()->route('kategori.index')
                         ->with('success', 'Kategori berhasil diperbarui');
    }

    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);

        // Hanya cek arsip yang AKTIF (belum soft-deleted)
        $jumlahArsipAktif = \App\Models\Arsip::where('kategori_id', $id)->count();

        if ($jumlahArsipAktif > 0) {
            return redirect()->route('kategori.index')
                             ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki '
                                 . $jumlahArsipAktif . ' arsip aktif.');
        }

        // Hapus permanen arsip yang sudah soft-deleted dulu sebelum hapus kategori
        \App\Models\Arsip::withTrashed()
                         ->where('kategori_id', $id)
                         ->forceDelete();

        $kategori->delete();

        return redirect()->route('kategori.index')
                         ->with('success', 'Kategori berhasil dihapus');
    }

    public function apiShow($id)
    {
        $kategori = Kategori::findOrFail($id);
        return response()->json([
            'has_program'  => $kategori->has_program,
            'has_instansi' => $kategori->has_instansi,
        ]);
    }
}