<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Logo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LogoController extends Controller
{
    /**
     * Menampilkan daftar logo
     */
    public function index()
    {
        $logos = Logo::latest()->get();
        return view('admin.logos.index', compact('logos'));
    }

    /**
     * Form tambah logo
     */
    public function create()
    {
        return view('admin.logos.create');
    }

    /**
     * Simpan logo baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|mimes:png,jpg,jpeg,svg',
            'link' => 'required|url',
            'kategori' => 'required|string|max:255', // tambahkan validasi kategori
        ]);

        $path = $request->file('logo')->store('logos', 'public');

        Logo::create([
            'logo' => $path,
            'link' => $request->link,
            'kategori' => $request->kategori, // simpan kategori
        ]);

        return redirect()->route('admin.logos.index')->with('success', 'Logo berhasil ditambahkan');
    }

    /**
     * Tampilkan detail logo
     */
    public function show(Logo $logo)
    {
        return view('admin.logos.show', compact('logo'));
    }

    /**
     * Form edit logo
     */
    public function edit(Logo $logo)
    {
        return view('admin.logos.edit', compact('logo'));
    }

    /**
     * Update logo
     */
    public function update(Request $request, Logo $logo)
    {
        $request->validate([
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,svg',
            'link' => 'required|url',
            'kategori' => 'required|string|max:255', // validasi kategori
        ]);

        $data = [
            'link' => $request->link,
            'kategori' => $request->kategori // update kategori
        ];

        if ($request->hasFile('logo')) {
            if ($logo->logo && Storage::disk('public')->exists($logo->logo)) {
                Storage::disk('public')->delete($logo->logo);
            }
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $logo->update($data);

        return redirect()->route('admin.logos.index')->with('success', 'Logo berhasil diperbarui');
    }

    /**
     * Hapus logo
     */
    public function destroy(Logo $logo)
    {
        if ($logo->logo && Storage::disk('public')->exists($logo->logo)) {
            Storage::disk('public')->delete($logo->logo);
        }

        $logo->delete();

        return redirect()->route('admin.logos.index')->with('success', 'Logo berhasil dihapus');
    }
}
