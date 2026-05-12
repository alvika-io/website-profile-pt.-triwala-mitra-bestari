<?php

namespace App\Http\Controllers\Csr;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;

class BeasiswaBagiAnakPetaniController extends Controller
{
   public function index()
    {
        $recentPosts = Berita::latest()->take(2)->get();
        return view('csr.beasiswa-anak-petani', compact('recentPosts'));
    }
}
