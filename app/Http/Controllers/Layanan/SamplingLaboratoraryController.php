<?php

namespace App\Http\Controllers\Layanan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;

class SamplingLaboratoraryController extends Controller
{
   public function index()
    {
        $recentPosts = Berita::latest()->take(2)->get();
        return view('layanan.sampling-laboratorary', compact('recentPosts'));
    }
}
