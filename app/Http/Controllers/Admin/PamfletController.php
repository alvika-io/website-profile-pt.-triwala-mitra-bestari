<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pamflet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PamfletController extends Controller
{
    public function index()
    {
        $pamflets = Pamflet::latest()->get();
        return view('admin.pamflets.index', compact('pamflets'));
    }

    public function create()
    {
        return view('admin.pamflets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_berakhir' => 'required|date',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('pamflets', 'public');
        }

        Pamflet::create($data);

        return redirect()->route('admin.pamflets.index')->with('success', 'Pamflet berhasil ditambahkan');
    }

    public function show(Pamflet $pamflet)
    {
        return view('admin.pamflets.show', compact('pamflet'));
    }

    public function edit(Pamflet $pamflet)
    {
        return view('admin.pamflets.edit', compact('pamflet'));
    }

    public function update(Request $request, Pamflet $pamflet)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_berakhir' => 'required|date',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            if ($pamflet->gambar) {
                Storage::disk('public')->delete($pamflet->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('pamflets', 'public');
        }

        $pamflet->update($data);

        return redirect()->route('admin.pamflets.index')->with('success', 'Pamflet berhasil diupdate');
    }

    public function destroy(Pamflet $pamflet)
    {
        if ($pamflet->gambar) {
            Storage::disk('public')->delete($pamflet->gambar);
        }

        $pamflet->delete();

        return redirect()->route('admin.pamflets.index')->with('success', 'Pamflet berhasil dihapus');
    }
}
