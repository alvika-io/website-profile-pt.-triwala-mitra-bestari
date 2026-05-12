<?php

namespace App\Http\Controllers\About;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;

class PengalamanPerusahaanController extends Controller
{
    public function index()
    {
        $recentPosts = Berita::latest()->take(2)->get();
        return view('about.pengalaman-perusahaan', compact('recentPosts'));
    }
}
