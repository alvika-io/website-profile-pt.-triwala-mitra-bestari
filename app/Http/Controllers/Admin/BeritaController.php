<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\KategoriBerita;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::with('kategori')->latest()->get();
        return view('admin.berita.index', compact('beritas'));
    }

    public function create()
    {
        $kategori = KategoriBerita::all();
        return view('admin.berita.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'subjudul' => 'nullable|string|max:255',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'gambar_tambahan.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'konten' => 'required',
            'tanggal' => 'required|date',
            'kategori_id' => 'required|exists:kategori_beritas,id',
            'tags' => 'nullable|string|max:255', // tambahkan validasi tags
        ]);

        // Simpan cover
        $coverPath = null;
        if ($request->hasFile('cover')) {
            $cover = $request->file('cover');
            $filename = Str::random(20) . '.' . $cover->getClientOriginalExtension();
            $cover->storeAs('public/berita', $filename);
            $coverPath = 'berita/' . $filename;
        }

        // Simpan gambar tambahan
        $gambarTambahan = [];
        if ($request->hasFile('gambar_tambahan')) {
            foreach ($request->file('gambar_tambahan') as $gambar) {
                $gambarName = Str::random(20) . '.' . $gambar->getClientOriginalExtension();
                $gambar->storeAs('public/berita', $gambarName);
                $gambarTambahan[] = 'berita/' . $gambarName;
            }
        }

        Berita::create([
            'judul' => $request->judul,
            'subjudul' => $request->subjudul,
            'cover' => $coverPath,
            'gambar_tambahan' => json_encode($gambarTambahan),
            'konten' => $request->konten,
            'tanggal' => $request->tanggal,
            'kategori_id' => $request->kategori_id,
            'tags' => $request->tags, // simpan tags
        ]);

        return redirect()->route('berita.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $berita = Berita::findOrFail($id);
        $berita->gambar_tambahan = json_decode($berita->gambar_tambahan, true) ?? [];
        $kategori = KategoriBerita::all();
        return view('admin.berita.edit', compact('berita', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'subjudul' => 'nullable|string|max:255',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'gambar_tambahan.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'konten' => 'required',
            'tanggal' => 'required|date',
            'kategori_id' => 'required|exists:kategori_beritas,id',
            'tags' => 'nullable|string|max:255', // validasi tags
        ]);

        // Update cover
        if ($request->hasFile('cover')) {
            if ($berita->cover && Storage::exists('public/' . $berita->cover)) {
                Storage::delete('public/' . $berita->cover);
            }

            $cover = $request->file('cover');
            $filename = Str::random(20) . '.' . $cover->getClientOriginalExtension();
            $cover->storeAs('public/berita', $filename);
            $berita->cover = 'berita/' . $filename;
        }

        // Update gambar tambahan
        if ($request->hasFile('gambar_tambahan')) {
            if ($berita->gambar_tambahan) {
                $oldGambar = json_decode($berita->gambar_tambahan, true);
                foreach ($oldGambar as $gambar) {
                    if (Storage::exists('public/' . $gambar)) {
                        Storage::delete('public/' . $gambar);
                    }
                }
            }

            $gambarTambahan = [];
            foreach ($request->file('gambar_tambahan') as $gambar) {
                $gambarName = Str::random(20) . '.' . $gambar->getClientOriginalExtension();
                $gambar->storeAs('public/berita', $gambarName);
                $gambarTambahan[] = 'berita/' . $gambarName;
            }

            $berita->gambar_tambahan = json_encode($gambarTambahan);
        }

        $berita->judul = $request->judul;
        $berita->subjudul = $request->subjudul;
        $berita->konten = $request->konten;
        $berita->tanggal = $request->tanggal;
        $berita->kategori_id = $request->kategori_id;
        $berita->tags = $request->tags; // update tags
        $berita->save();

        return redirect()->route('berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function show($id)
    {
        $berita = Berita::with('kategori')->findOrFail($id);
        $gambarTambahan = json_decode($berita->gambar_tambahan, true) ?? [];
        return view('admin.berita.show', compact('berita', 'gambarTambahan'));
    }

    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);

        if ($berita->cover && Storage::exists('public/' . $berita->cover)) {
            Storage::delete('public/' . $berita->cover);
        }

        if ($berita->gambar_tambahan) {
            $gambarTambahan = json_decode($berita->gambar_tambahan, true);
            foreach ($gambarTambahan as $gambar) {
                if (Storage::exists('public/' . $gambar)) {
                    Storage::delete('public/' . $gambar);
                }
            }
        }

        $berita->delete();

        return redirect()->route('berita.index')->with('success', 'Berita berhasil dihapus.');
    }
}
