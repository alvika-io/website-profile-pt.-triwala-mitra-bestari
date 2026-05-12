<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GaleriVideo;
use App\Models\Album;

class GaleriVideoController extends Controller
{
    /**
     * Tampilkan semua data video
     */
    public function index()
    {
        $videos = GaleriVideo::with('album')->latest()->get(); // ikut ambil album
        return view('admin.galeri_video.index', compact('videos'));
    }

    /**
     * Tampilkan form tambah video
     */
    public function create()
    {
        $albums = Album::all();
        return view('admin.galeri_video.create', compact('albums'));
    }

    /**
     * Simpan video baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'album_id'   => 'required|exists:albums,id',
            'judul'      => 'required|string|max:255',
            'link_video' => 'required|url',
            'deskripsi'  => 'nullable|string'
        ]);

        GaleriVideo::create($validated);

        return redirect()->route('galeri_video.index')->with('success', 'Video berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail video
     */
    public function show(GaleriVideo $galeri_video)
    {
        return view('admin.galeri_video.show', compact('galeri_video'));
    }

    /**
     * Tampilkan form edit video
     */
    public function edit(GaleriVideo $galeri_video)
    {
        $albums = Album::all();
        return view('admin.galeri_video.edit', compact('galeri_video', 'albums'));
    }

    /**
     * Update video
     */
    public function update(Request $request, GaleriVideo $galeri_video)
    {
        $validated = $request->validate([
            'album_id'   => 'required|exists:albums,id',
            'judul'      => 'required|string|max:255',
            'link_video' => 'required|url',
            'deskripsi'  => 'nullable|string'
        ]);

        $galeri_video->update($validated);

        return redirect()->route('galeri_video.index')->with('success', 'Video berhasil diperbarui!');
    }

    /**
     * Hapus video
     */
    public function destroy(GaleriVideo $galeri_video)
    {
        $galeri_video->delete();

        return redirect()->route('galeri_video.index')->with('success', 'Video berhasil dihapus!');
    }
}
