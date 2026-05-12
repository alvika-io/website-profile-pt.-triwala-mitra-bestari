<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::all();
        return view('admin.slider.index', compact('sliders'));
    }

    public function create()
    {
        return view('admin.slider.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'gambar'   => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'judul'    => 'required|string|max:255',
            'subjudul' => 'required|string', // tanpa batas karakter
        ]);

        $gambar = $request->file('gambar')->store('slider', 'public');

        Slider::create([
            'gambar'   => $gambar,
            'judul'    => $request->judul,
            'subjudul' => $request->subjudul,
        ]);

        return redirect()->route('slider.index')->with('success', 'Data slider berhasil ditambahkan!');
    }

    public function show($id)
    {
        $slider = Slider::findOrFail($id);
        return view('admin.slider.show', compact('slider'));
    }

    public function edit($id)
    {
        $slider = Slider::findOrFail($id);
        return view('admin.slider.edit', compact('slider'));
    }

    public function update(Request $request, $id)
    {
        $slider = Slider::findOrFail($id);

        $request->validate([
            'judul'    => 'required|string|max:255',
            'subjudul' => 'required|string', // tanpa batas karakter
            'gambar'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($slider->gambar && Storage::disk('public')->exists($slider->gambar)) {
                Storage::disk('public')->delete($slider->gambar);
            }
            $gambar = $request->file('gambar')->store('slider', 'public');
            $slider->gambar = $gambar;
        }

        $slider->judul    = $request->judul;
        $slider->subjudul = $request->subjudul;
        $slider->save();

        return redirect()->route('slider.index')->with('success', 'Data slider berhasil diupdate!');
    }

    public function destroy($id)
    {
        $slider = Slider::findOrFail($id);

        if ($slider->gambar && Storage::disk('public')->exists($slider->gambar)) {
            Storage::disk('public')->delete($slider->gambar);
        }

        $slider->delete();

        return redirect()->route('slider.index')->with('success', 'Data slider berhasil dihapus!');
    }
}
