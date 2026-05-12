<?php

namespace App\Http\Controllers\About;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\KerjaSamaProgram;

class KerjaSamaKegiatanController extends Controller
{
    public function index()
    {
        $recentPosts = Berita::latest()->take(2)->get();
           $data = KerjaSamaProgram::all();
        return view('about.kerja-sama-kegiatan', compact('recentPosts', 'data'));
    }
}
