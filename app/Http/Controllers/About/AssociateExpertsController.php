<?php

namespace App\Http\Controllers\About;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\AssociateExpert;

class AssociateExpertsController extends Controller
{
    public function index()
    {
        $experts = AssociateExpert::all(); // ambil data expert dari DB
        $recentPosts = Berita::latest()->take(2)->get();

        return view('about.associate-experts', compact('experts', 'recentPosts'));
    }
}
