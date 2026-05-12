<?php

namespace App\Http\Controllers\About;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Logo;

class KlienController extends Controller
{
   public function index()
    {
           $logos = Logo::latest()->get();
        $recentPosts = Berita::latest()->take(2)->get();
        return view('about.klien', compact('recentPosts', 'logos'));
    }
}
