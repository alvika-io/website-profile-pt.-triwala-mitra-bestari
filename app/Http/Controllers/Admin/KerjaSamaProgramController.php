<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KerjaSamaProgram;
use Illuminate\Http\Request;

class KerjaSamaProgramController extends Controller
{
    public function index()
    {
        $data = KerjaSamaProgram::all();
        return view('admin.kerjasamaprograms.index', compact('data'));
    }

    public function create()
    {
        return view('admin.kerjasamaprograms.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'deskripsi' => 'required',
            'tahun' => 'required|digits:4',
        ]);

        KerjaSamaProgram::create($request->all());

        return redirect()->route('kerjasamaprograms.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $item = KerjaSamaProgram::findOrFail($id);
        return view('admin.kerjasamaprograms.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'deskripsi' => 'required',
            'tahun' => 'required|digits:4',
        ]);

        $item = KerjaSamaProgram::findOrFail($id);
        $item->update($request->all());

        return redirect()->route('kerjasamaprograms.index')->with('success', 'Data berhasil diupdate!');
    }

    public function destroy($id)
    {
        $item = KerjaSamaProgram::findOrFail($id);
        $item->delete();

        return redirect()->route('kerjasamaprograms.index')->with('success', 'Data berhasil dihapus!');
    }
}