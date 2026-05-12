<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;

class PeraturanController extends Controller
{
 public function index()
    {
        $recentPosts = Berita::latest()->take(2)->get();
        return view('peraturan', compact('recentPosts'));
    }
}
