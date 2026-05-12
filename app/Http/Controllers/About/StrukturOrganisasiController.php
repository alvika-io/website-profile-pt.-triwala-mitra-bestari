<?php

namespace App\Http\Controllers\About;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;

class StrukturOrganisasiController extends Controller
{
 public function index()
    {
        $recentPosts = Berita::latest()->take(2)->get();
        return view('about.struktur-organisasi', compact('recentPosts'));
    }
}
