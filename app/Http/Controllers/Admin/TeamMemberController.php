<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TeamMember;

class TeamMemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil semua Experts
        $experts = TeamMember::where('kategori', 'Experts')->get();

        // Ambil semua Technical Team
        $technicalTeam = TeamMember::where('kategori', 'Technical Team')->get();

        // Ambil semua data sekaligus untuk filter "All"
        $allMembers = TeamMember::all();

        // Kirim ketiga variabel ke view
        return view('admin.team.index', compact('experts', 'technicalTeam', 'allMembers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.team.create');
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
            'kategori' => 'required|in:Experts,Technical Team',
        ]);

        TeamMember::create($request->all());

        return redirect()->route('team-members.index')->with('success', 'Data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $member = TeamMember::findOrFail($id);
        return view('admin.team.show', compact('member'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $member = TeamMember::findOrFail($id);
        return view('admin.team.edit', compact('member'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'keahlian' => 'required|string|max:255',
            'pengalaman' => 'required|string',
            'kategori' => 'required|in:Experts,Technical Team',
        ]);

        $member = TeamMember::findOrFail($id);
        $member->update($request->all());

        return redirect()->route('team-members.index')->with('success', 'Data berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $member = TeamMember::findOrFail($id);
        $member->delete();

        return redirect()->route('team-members.index')->with('success', 'Data berhasil dihapus!');
    }
}
