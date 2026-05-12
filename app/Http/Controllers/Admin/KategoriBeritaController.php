<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriBerita;
use Illuminate\Http\Request;

class KategoriBeritaController extends Controller
{
    /**
     * Tampilkan semua kategori
     */
    public function index()
    {
        $kategori = KategoriBerita::all();
        return view('admin.kategori-berita.index', compact('kategori'));
    }

    /**
     * Form tambah kategori
     */
    public function create()
    {
        return view('admin.kategori-berita.create');
    }

    /**
     * Simpan kategori baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|unique:kategori_beritas,nama'
        ]);

        KategoriBerita::create($request->only('nama'));

        return redirect()->route('admin.kategori-berita.index')
                         ->with('success', 'Kategori berhasil ditambahkan');
    }

    /**
     * Form edit kategori
     */
    public function edit($id)
    {
        $kategori = KategoriBerita::findOrFail($id);
        return view('admin.kategori-berita.edit', compact('kategori'));
    }

    /**
     * Update kategori
     */
    public function update(Request $request, $id)
    {
        $kategori = KategoriBerita::findOrFail($id);

        $request->validate([
            'nama' => 'required|unique:kategori_beritas,nama,' . $kategori->id
        ]);

        $kategori->update($request->only('nama'));

        return redirect()->route('admin.kategori-berita.index')
                         ->with('success', 'Kategori berhasil diperbarui');
    }

    /**
     * Hapus kategori
     */
    public function destroy($id)
    {
        $kategori = KategoriBerita::findOrFail($id);
        $kategori->delete();

        return redirect()->route('admin.kategori-berita.index')
                         ->with('success', 'Kategori berhasil dihapus');
    }
}
