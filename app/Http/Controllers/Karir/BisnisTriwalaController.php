<?php

namespace App\Http\Controllers\Karir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;

class BisnisTriwalaController extends Controller
{
    public function index()
    {
        $recentPosts = Berita::latest()->take(2)->get();
        return view('karir.bisnis-triwala', compact('recentPosts'));
    }
}
