<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LowonganPekerjaan;
use Illuminate\Http\Request;

class LowonganPekerjaanController extends Controller
{
    /**
     * Tampilkan semua lowongan pekerjaan.
     */
    public function index()
    {
        $lowongans = LowonganPekerjaan::latest()->paginate(10);
        return view('admin.lowongan-pekerjaan.index', compact('lowongans'));
    }

    /**
     * Tampilkan form tambah lowongan pekerjaan.
     */
    public function create()
    {
        return view('admin.lowongan-pekerjaan.create');
    }

    /**
     * Simpan lowongan pekerjaan baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required',
            'persyaratan' => 'required',
            'jenis_pekerjaan' => 'required|in:Paruh Waktu,Waktu Penuh',
            'posisi' => 'required|string|max:255',
        ]);

        LowonganPekerjaan::create($request->all());

        return redirect()->route('lowongan-pekerjaan.index')
                         ->with('success', 'Lowongan berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail lowongan pekerjaan.
     */
    public function show($id)
    {
        $lowongan = LowonganPekerjaan::findOrFail($id);
        return view('admin.lowongan-pekerjaan.show', compact('lowongan'));
    }

    /**
     * Tampilkan form edit lowongan pekerjaan.
     */
    public function edit($id)
    {
        $lowongan = LowonganPekerjaan::findOrFail($id);
        return view('admin.lowongan-pekerjaan.edit', compact('lowongan'));
    }

    /**
     * Update data lowongan pekerjaan.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required',
            'persyaratan' => 'required',
            'jenis_pekerjaan' => 'required|in:Paruh Waktu,Waktu Penuh',
            'posisi' => 'required|string|max:255',
        ]);

        $lowongan = LowonganPekerjaan::findOrFail($id);
        $lowongan->update($request->all());

        return redirect()->route('lowongan-pekerjaan.index')
                         ->with('success', 'Lowongan berhasil diperbarui.');
    }

    /**
     * Hapus lowongan pekerjaan.
     */
    public function destroy($id)
    {
        $lowongan = LowonganPekerjaan::findOrFail($id);
        $lowongan->delete();

        return redirect()->route('lowongan-pekerjaan.index')
                         ->with('success', 'Lowongan berhasil dihapus.');
    }
}
