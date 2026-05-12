<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Layanan;
use App\Models\Kegiatan;   // ✅ Model Kegiatan
use App\Models\Slider;     // ✅ Model Slider
use App\Models\Pengalaman; // ✅ Model Pengalaman
use Illuminate\Support\Str; // ✅ Untuk limit teks
use Carbon\Carbon;         // ✅ Untuk format tanggal
use App\Models\Logo;


class MultipagesController extends Controller
{
    public function index_one()
    {
        return view('multiPages/index-one');
    }

    public function index_two()
    {
        return view('multiPages/index-two');
    }

    public function index_three()
    {
        return view('multiPages/index-three');
    }

    public function index_four()
    {
        return view('multiPages/index-four');
    }

   public function index_five()
{
    // Berita utama untuk section tertentu
    $berita = Berita::latest()->take(3)->get();

    // ✅ Recent Post di footer (2 berita terbaru)
    $recentPosts = Berita::latest()->take(2)->get();

    // Data lain
    $layanans = Layanan::latest()->take(6)->get();
    $kegiatans = Kegiatan::latest()->take(3)->get();
    $sliders = Slider::orderBy('created_at')->get();  
    $pengalaman = Pengalaman::with('images')->latest()->take(3)->get(); // ✅ Tambahkan query pengalaman
    $logos = Logo::latest()->get();

    return view('multiPages/index-five', compact(
        'berita',
        'recentPosts', // ✅ kirim recent post ke view
        'layanans',
        'kegiatans',
        'sliders',
        'pengalaman',
        'logos'
    ));
}


    public function index_six()
    {
        return view('multiPages/index-six');
    }

    public function index_seven()
    {
        return view('multiPages/index-seven');
    }

    public function index_eight()
    {
        return view('multiPages/index-eight');
    }
}
