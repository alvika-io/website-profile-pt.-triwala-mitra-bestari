<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\KategoriBerita;

class HomeController extends Controller
{    
    public function about()
    {
        return view('about');
    }

    public function blog_col_1()
    {
        return view('blog-col-1');
    }

    public function blog_col_2()
    {
        return view('blog-col-2');
    }

    public function blog_details_2()
    {
        return view('blog-details-2');
    }

public function blog_details($slug)
{
    $berita = Berita::where('slug', $slug)->firstOrFail();
    $recentPosts = Berita::latest()->take(5)->get();
     $categories = KategoriBerita::take(3)->get(); // ✅ ambil 3 kategori
      $tags = Berita::pluck('tags')
        ->filter() // hapus null / kosong
        ->flatMap(fn($tags) => explode(',', $tags)) // ubah string jadi array
        ->map(fn($tag) => trim($tag)) // hilangkan spasi
        ->countBy() // hitung jumlah kemunculan
        ->sortDesc() // urut dari paling sering
        ->take(6) // ambil 6 paling populer
        ->keys(); // ambil hanya nama tagnya

        

    return view('blog-details', compact('berita', 'recentPosts','categories', 'tags'));
}



public function blog(Request $request)
{
    $recentPosts = Berita::latest()->take(2)->get();

    // 🔍 Jika ada pencarian
    if ($request->has('search') && !empty($request->search)) {
        $keyword = $request->search;
        $berita = Berita::where('judul', 'like', "%{$keyword}%")
            ->orWhere('subjudul', 'like', "%{$keyword}%")
            ->orWhere('konten', 'like', "%{$keyword}%")
            ->orWhere('tags', 'like', "%{$keyword}%")
            ->latest()
            ->get();
    } else {
        $berita = Berita::latest()->take(6)->get();
    }

    $tags = Berita::pluck('tags')
        ->filter() // hapus null / kosong
        ->flatMap(fn($tags) => explode(',', $tags)) // ubah string jadi array
        ->map(fn($tag) => trim($tag)) // hilangkan spasi
        ->countBy() // hitung jumlah kemunculan
        ->sortDesc() // urut dari paling sering
        ->take(6) // ambil 6 paling populer
        ->keys(); // ambil hanya nama tagnya

    return view('blog', compact('berita', 'recentPosts', 'tags'));
}


    public function byCategory($slug)
{
    $kategori = KategoriBerita::where('slug', $slug)->firstOrFail();
    $beritas = Berita::where('kategori_id', $kategori->id)->latest()->get();

    return view('blog.blog-category', compact('kategori', 'beritas'));
}


    public function contact()
    {
        $recentPosts = Berita::latest()->take(2)->get();
        return view('contact', compact('recentPosts'));
    }

    public function index()
    {
        return view('index');
    }

    public function service_details()
    {
        return view('service-details');
    }

    public function service()
    {
        return view('service');
    }

    public function team_details()
    {
        return view('team-details');
    }
}
