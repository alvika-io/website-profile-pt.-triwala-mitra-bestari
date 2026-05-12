<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

// Import semua model yang dipakai
use App\Models\Berita;
use App\Models\Layanan;
use App\Models\Kegiatan;
use App\Models\Slider;
use App\Models\Pengalaman;
use App\Models\Logo;
use App\Models\GaleriVideo;
use App\Models\GaleriFoto;
use App\Models\TeamMember;
use App\Models\AssociateExpert;
use App\Models\Perizinan;
use App\Models\User;
use App\Models\KategoriBerita;
use App\Models\Album;
use App\Models\LowonganPekerjaan;
use App\Models\KerjaSamaProgram;
use App\Models\DataPelatihan;
use App\Models\Pamflet; // ✅ Tambahkan model Pamflet

class DashboardNewController extends Controller
{
    public function index()
    {
        $data = [
            'total_berita' => Berita::count(),
            'total_layanan' => Layanan::count(),
            'total_kegiatan' => Kegiatan::count(),
            'total_slider' => Slider::count(),
            'total_pengalaman' => Pengalaman::count(),
            'total_logo' => Logo::count(),
            'total_video' => GaleriVideo::count(),
            'total_foto' => GaleriFoto::count(),
            'total_kategori' => KategoriBerita::count(),
            'total_album' => Album::count(),
            'total_lowongan' => LowonganPekerjaan::count(),

            'total_kerjasama_program' => KerjaSamaProgram::count(),
            'total_pelatihan' => DataPelatihan::count(),

            // ✅ Tambahan baru
            'total_pamflet' => Pamflet::count(),

            'total_logo_universitas' => Logo::where('kategori', 'Universitas')->count(),
            'total_logo_pemerintah' => Logo::where('kategori', 'Pemerintah')->count(),
            'total_logo_pelatihan' => Logo::where('kategori', 'Pelatihan')->count(),
            'total_logo_perusahaan' => Logo::where('kategori', 'Perusahaan')->count(),

            'total_team' => TeamMember::count(),
            'total_team_experts' => TeamMember::where('kategori', 'Experts')->count(),
            'total_team_technical' => TeamMember::where('kategori', 'Technical Team')->count(),

            'total_associate_experts' => AssociateExpert::count(),
            'total_perizinan' => Perizinan::count(),
            'total_admin' => User::count(),
        ];

        return view('admin.dashboard-new', $data);
    }

    // ================= CRUD ALBUM ================= //
    public function albumIndex()
    {
        $albums = Album::all();
        return view('admin.album.index', compact('albums'));
    }

    public function albumCreate()
    {
        return view('admin.album.create');
    }

    public function albumStore(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tahun' => 'required|integer',
        ]);

        Album::create($request->only(['nama', 'tahun']));
        return redirect()->route('admin.album.index')->with('success', 'Album berhasil ditambahkan.');
    }

    public function albumEdit($id)
    {
        $album = Album::findOrFail($id);
        return view('admin.album.edit', compact('album'));
    }

    public function albumUpdate(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tahun' => 'required|integer',
        ]);

        $album = Album::findOrFail($id);
        $album->update($request->only(['nama', 'tahun']));

        return redirect()->route('admin.album.index')->with('success', 'Album berhasil diperbarui.');
    }

    public function albumDestroy($id)
    {
        $album = Album::findOrFail($id);
        $album->delete();

        return redirect()->route('admin.album.index')->with('success', 'Album berhasil dihapus.');
    }

    public function albumShow($id)
    {
        $album = Album::findOrFail($id);
        return view('admin.album.show', compact('album'));
    }
}
