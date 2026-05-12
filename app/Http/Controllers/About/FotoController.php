<?php

namespace App\Http\Controllers\About;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Album;


class FotoController extends Controller
{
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
        $recentPosts = Berita::latest()->take(2)->get();
        return view('about.foto', compact('recentPosts', 'albums'));
    }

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
            $recentPosts = Berita::latest()->take(2)->get();

       return view('about.albums.show', compact('album', 'fotos', 'videos', 'recentPosts'));

    }
}
