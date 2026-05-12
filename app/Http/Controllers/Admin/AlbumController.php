<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Album;

class AlbumController extends Controller
{
    /**
     * Tampilkan semua album
     */
    public function index()
    {
        $albums = Album::with([
            'fotos' => function ($q) {
                $q->latest()->take(1); // ambil foto terbaru
            },
            'videos' => function ($q) {
                $q->latest()->take(1); // ambil video terbaru
            }
        ])->latest()->get();

        return view('admin.albums.index', compact('albums'));
    }

    /**
     * Form tambah album
     */
    public function create()
    {
        return view('admin.albums.create');
    }

    /**
     * Simpan album baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'  => 'required|string|max:255',
            'tahun' => 'required|digits:4|integer|min:1900|max:' . (date('Y') + 1),
        ]);

        Album::create($validated);

        return redirect()->route('albums.index')->with('success', 'Album berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail album beserta foto dan video
     */
    public function show(Album $album)
    {
        // Ambil semua foto dan video dari relasi
        $fotos = $album->fotos()->latest()->get();
        $videos = $album->videos()->latest()->get();

        // Convert link YouTube ke embed
        foreach ($videos as $video) {
            $url = $video->link_video ?? ''; // <-- pakai field yang benar

            if (strpos($url, 'youtube.com') !== false || strpos($url, 'youtu.be') !== false) {
                // regex fleksibel untuk berbagai format link
                if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $matches)) {
                    $video->embed_url = "https://www.youtube.com/embed/" . $matches[1];
                } else {
                    $video->embed_url = $url; // fallback kalau gagal parsing
                }
            } else {
                // fallback kalau file lokal (mp4)
                $video->embed_url = asset('storage/' . $url);
            }
        }

        return view('admin.albums.show', compact('album', 'fotos', 'videos'));
    }

    /**
     * Form edit album
     */
    public function edit(Album $album)
    {
        return view('admin.albums.edit', compact('album'));
    }

    /**
     * Update album
     */
    public function update(Request $request, Album $album)
    {
        $validated = $request->validate([
            'nama'  => 'required|string|max:255',
            'tahun' => 'required|digits:4|integer|min:1900|max:' . (date('Y') + 1),
        ]);

        $album->update($validated);

        return redirect()->route('albums.index')->with('success', 'Album berhasil diupdate!');
    }

    /**
     * Hapus album
     */
    public function destroy(Album $album)
    {
        $album->delete();
        return redirect()->route('albums.index')->with('success', 'Album berhasil dihapus!');
    }
}
