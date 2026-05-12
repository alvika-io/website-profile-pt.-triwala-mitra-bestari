<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PerizinanController extends Controller
{
    /**
     * Display the perizinan page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Jika nanti mau kirim data ke view, bisa ditambahkan di array berikut
        $data = [
            'title' => 'Perizinan',
            // 'perizinanList' => Perizinan::all(), // contoh jika pakai model
        ];

        return view('about.perizinan', $data);
    }
}
