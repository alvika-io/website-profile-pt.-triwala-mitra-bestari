<?php

namespace App\Http\Controllers\About;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Pamflet;
use Carbon\Carbon;

class PelatihanController extends Controller
{
    public function index()
    {
        // Ambil 2 berita terbaru
        $recentPosts = Berita::latest()->take(2)->get();

        // Ambil semua pamflet yang masih aktif (belum lewat tanggal berakhir)
        $pamflets = Pamflet::where('tanggal_berakhir', '>=', Carbon::now())
            ->latest()
            ->paginate(8);

        // Kirim ke view
        return view('about.pelatihan', compact('recentPosts', 'pamflets'));
    }
}
