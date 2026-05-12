<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DataPelatihan;
use Illuminate\Http\Request;

class DataPelatihanController extends Controller
{
    public function index()
    {
        $dataPelatihan = DataPelatihan::latest()->get();
        return view('admin.data_pelatihans.index', compact('dataPelatihan'));
    }

    public function create()
    {
        return view('admin.data_pelatihans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required|string|max:4',
            'deskripsi' => 'required',
        ]);

        DataPelatihan::create($request->all());

        return redirect()->route('data_pelatihans.index')
                         ->with('success', 'Data pelatihan berhasil ditambahkan!');
    }

    public function edit(DataPelatihan $dataPelatihan)
    {
        return view('admin.data_pelatihans.edit', compact('dataPelatihan'));
    }

    public function update(Request $request, DataPelatihan $dataPelatihan)
    {
        $request->validate([
            'tahun' => 'required|string|max:4',
            'deskripsi' => 'required',
        ]);

        $dataPelatihan->update($request->all());

        return redirect()->route('data_pelatihans.index')
                         ->with('success', 'Data pelatihan berhasil diperbarui!');
    }

    public function destroy(DataPelatihan $dataPelatihan)
    {
        $dataPelatihan->delete();
        return redirect()->route('data_pelatihans.index')
                         ->with('success', 'Data pelatihan berhasil dihapus!');
    }
}
