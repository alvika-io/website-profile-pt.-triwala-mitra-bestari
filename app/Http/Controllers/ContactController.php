<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Berita;

class ContactController extends Controller
{
    

    public function send(Request $request)
    {
        // Validasi input
        $request->validate([
            'name'    => 'required',
            'email'   => 'required|email',
            'subject' => 'required',
            'message' => 'required',
        ]);

        // Kirim email langsung tanpa view
        Mail::raw("Nama: {$request->name}\nEmail: {$request->email}\nTelepon: {$request->phone}\nPesan: {$request->message}", function ($mail) use ($request) {
            $mail->to('alvikariza5@gmail.com') // ganti dengan email tujuanmu
                 ->subject($request->subject);
        });

        // Balikin ke halaman contact dengan pesan sukses
        return back()->with('success', 'Pesan berhasil dikirim!');
    }
}
