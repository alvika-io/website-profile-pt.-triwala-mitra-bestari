<?php

namespace App\Http\Controllers\Karir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\LowonganPekerjaan;

class LowonganKerjaController extends Controller
{
    public function index()
    
    {
           $lowongans = LowonganPekerjaan::latest()->paginate(6);
        $recentPosts = Berita::latest()->take(2)->get();
        return view('karir.lowongan-kerja', compact('recentPosts','lowongans'));
    }
}
