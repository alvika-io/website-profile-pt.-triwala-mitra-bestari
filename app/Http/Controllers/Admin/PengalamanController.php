<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengalaman;
use Illuminate\Http\Request;

class PengalamanController extends Controller
{
    // Tampilkan semua pengalaman
    public function index()
    {
        $pengalaman = Pengalaman::all();
        return view('admin.pengalaman.index', compact('pengalaman'));
    }

    // Form tambah
    public function create()
    {
        return view('admin.pengalaman.create');
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'deskripsi' => 'required|string',
            'kategori_tahun' => 'required|string|max:255',
        ]);

        Pengalaman::create([
            'deskripsi' => $request->deskripsi,
            'kategori_tahun' => $request->kategori_tahun,
        ]);

        return redirect()->route('pengalaman.index')->with('success', 'Pengalaman berhasil ditambahkan');
    }

    // Tampilkan detail
    public function show($id)
    {
        $pengalaman = Pengalaman::findOrFail($id);
        return view('admin.pengalaman.show', compact('pengalaman'));
    }

    // Form edit
    public function edit($id)
    {
        $pengalaman = Pengalaman::findOrFail($id);
        return view('admin.pengalaman.edit', compact('pengalaman'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $pengalaman = Pengalaman::findOrFail($id);

        $request->validate([
            'deskripsi' => 'required|string',
            'kategori_tahun' => 'required|string|max:255',
        ]);

        $pengalaman->update([
            'deskripsi' => $request->deskripsi,
            'kategori_tahun' => $request->kategori_tahun,
        ]);

        return redirect()->route('pengalaman.index')->with('success', 'Pengalaman berhasil diperbarui');
    }

    // Hapus data
    public function destroy($id)
    {
        $pengalaman = Pengalaman::findOrFail($id);
        $pengalaman->delete();

        return redirect()->route('pengalaman.index')->with('success', 'Pengalaman berhasil dihapus');
    }
}
