<?php

namespace App\Http\Controllers\About;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\TeamMember; // ✅ tambahin model TeamMember

class ExpertsController extends Controller
{
    public function index()
    {
        // Data berita terbaru
        $recentPosts = Berita::latest()->take(2)->get();

        // Data tim berdasarkan kategori
        $experts = TeamMember::where('kategori', 'Experts')->get();
        $technicalTeam = TeamMember::where('kategori', 'Technical Team')->get();

        // Kirim semua ke view
        return view('about.experts', compact('recentPosts', 'experts', 'technicalTeam'));
    }
}
