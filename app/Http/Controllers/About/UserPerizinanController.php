<?php

namespace App\Http\Controllers\About;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Perizinan;

class UserPerizinanController extends Controller
{
   public function index()
   {

     $perizinans = Perizinan::latest()->get();
       $recentPosts = Berita::latest()->take(2)->get();
       return view('about.user-perizinan', compact('recentPosts', 'perizinans'));
   }
}
