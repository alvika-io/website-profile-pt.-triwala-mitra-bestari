<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GaleriFoto;

class GaleriFotoController extends Controller
{
    // Menampilkan semua foto
    public function index()
    {
        $fotos = GaleriFoto::latest()->get();
        return view('admin.galeri_foto.index', compact('fotos'));
    }

    // Form tambah foto
   public function create()
{
    $albums = \App\Models\Album::all(); // ambil semua album

    return view('admin.galeri_foto.create', compact('albums'));
}

// Simpan foto baru
public function store(Request $request)
{
    $request->validate([
        'album_id'  => 'required|exists:albums,id',
        'judul'     => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'foto'      => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $path = $request->file('foto')->store('galeri_foto', 'public');

    GaleriFoto::create([
        'album_id'   => $request->album_id,
        'judul'      => $request->judul,
        'path_foto'  => $path,
        'deskripsi'  => $request->deskripsi,
    ]);

    return redirect()->route('galeri_foto.index')->with('success', 'Foto berhasil ditambahkan.');
}


    // Form edit foto
    public function edit($id)
    {
        $foto = GaleriFoto::findOrFail($id);
        return view('admin.galeri_foto.edit', compact('foto'));
    }

    // Update foto
    public function update(Request $request, $id)
    {
        $foto = GaleriFoto::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $foto->judul = $request->judul;
        $foto->deskripsi = $request->deskripsi;

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('galeri_foto', 'public');
            $foto->path_foto = $path;
        }

        $foto->save();

        return redirect()->route('galeri_foto.index')->with('success', 'Foto berhasil diperbarui.');
    }

    // Hapus foto
    public function destroy($id)
    {
        $foto = GaleriFoto::findOrFail($id);
        $foto->delete();

        return redirect()->route('galeri_foto.index')->with('success', 'Foto berhasil dihapus.');
    }

    // Tampilkan detail foto
    public function show($id)
    {
        $foto = GaleriFoto::findOrFail($id);
        return view('admin.galeri_foto.show', compact('foto'));
    }
}
