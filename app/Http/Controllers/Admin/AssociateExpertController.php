<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AssociateExpert;

class AssociateExpertController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $experts = AssociateExpert::all();
        return view('admin.associate_experts.index', compact('experts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.associate_experts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'keahlian' => 'required|string|max:255',
            'pengalaman' => 'required|string',
        ]);

        AssociateExpert::create($request->all());

        return redirect()->route('associate-experts.index')
                         ->with('success', 'Data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(AssociateExpert $associateExpert)
    {
        return view('admin.associate_experts.show', compact('associateExpert'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AssociateExpert $associateExpert)
    {
        return view('admin.associate_experts.edit', compact('associateExpert'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AssociateExpert $associateExpert)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'keahlian' => 'required|string|max:255',
            'pengalaman' => 'required|string',
        ]);

        $associateExpert->update($request->all());

        return redirect()->route('associate-experts.index')
                         ->with('success', 'Data berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AssociateExpert $associateExpert)
    {
        $associateExpert->delete();

        return redirect()->route('associate-experts.index')
                         ->with('success', 'Data berhasil dihapus!');
    }
}
