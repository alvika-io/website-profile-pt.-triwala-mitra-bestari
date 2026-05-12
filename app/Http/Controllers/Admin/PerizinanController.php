<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perizinan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route as RouteFacade;

class PerizinanController extends Controller
{
    /**
     * Helper untuk menentukan nama route index yang valid:
     * - admin.perizinan.index  (jika group pakai ->as('admin.'))
     * - perizinan.index        (jika tidak)
     */
    private function indexRouteName(): string
    {
        return RouteFacade::has('admin.perizinan.index')
            ? 'admin.perizinan.index'
            : 'perizinan.index';
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $perizinans = Perizinan::latest()->get();
        return view('admin.perizinan.index', compact('perizinans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.perizinan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_kbli' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        Perizinan::create($validated);

        return redirect()->route($this->indexRouteName())
            ->with('success', 'Data perizinan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Perizinan $perizinan)
    {
        return view('admin.perizinan.show', compact('perizinan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Perizinan $perizinan)
    {
        return view('admin.perizinan.edit', compact('perizinan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Perizinan $perizinan)
    {
        $validated = $request->validate([
            'kode_kbli' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $perizinan->update($validated);

        return redirect()->route($this->indexRouteName())
            ->with('success', 'Data perizinan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Perizinan $perizinan)
    {
        $perizinan->delete();

        return redirect()->route($this->indexRouteName())
            ->with('success', 'Data perizinan berhasil dihapus.');
    }
}
