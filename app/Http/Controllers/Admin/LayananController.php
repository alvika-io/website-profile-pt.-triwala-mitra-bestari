<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::all();
        return view('admin.layanan.index', compact('layanans'));
    }

    public function create()
    {
        return view('admin.layanan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi_singkat' => 'required|string',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $coverPath = $request->hasFile('cover')
            ? $request->file('cover')->store('layanan', 'public')
            : null;

        Layanan::create([
            'judul' => $request->judul,
            'deskripsi_singkat' => $request->deskripsi_singkat,
            'cover' => $coverPath,
        ]);

        return redirect()->route('layanans.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $layanan = Layanan::findOrFail($id);
        return view('admin.layanan.show', compact('layanan'));
    }

    public function edit($id)
    {
        $layanan = Layanan::findOrFail($id);
        return view('admin.layanan.edit', compact('layanan'));
    }

    public function update(Request $request, $id)
    {
        $layanan = Layanan::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi_singkat' => 'required|string',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('cover')) {
            if ($layanan->cover) {
                Storage::disk('public')->delete($layanan->cover);
            }
            $coverPath = $request->file('cover')->store('layanan', 'public');
        } else {
            $coverPath = $layanan->cover;
        }

        $layanan->update([
            'judul' => $request->judul,
            'deskripsi_singkat' => $request->deskripsi_singkat,
            'cover' => $coverPath,
        ]);

        return redirect()->route('layanans.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $layanan = Layanan::findOrFail($id);

        if ($layanan->cover) {
            Storage::disk('public')->delete($layanan->cover);
        }

        $layanan->delete();

        return redirect()->route('layanans.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
