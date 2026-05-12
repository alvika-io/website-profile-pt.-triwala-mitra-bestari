<?php

namespace App\Http\Controllers\Layanan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;

class KonsultanLingkunganController extends Controller
{
    public function index()
    {
        $recentPosts = Berita::latest()->take(2)->get();
        return view('layanan.konsultan-lingkungan', compact('recentPosts'));
    }
}
