<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserAdminController extends Controller
{
    public function index()
    {
        $admins = User::where('role', 'admin')->get();
        return view('admin.user-admins.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.user-admins.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
        ]);

        return redirect()->route('user-admins.index')->with('success', 'Admin berhasil ditambahkan');
    }

    public function edit(User $userAdmin)
    {
        return view('admin.user-admins.edit', compact('userAdmin'));
    }

    public function update(Request $request, User $userAdmin)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $userAdmin->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        $userAdmin->name = $request->name;
        $userAdmin->email = $request->email;

        if ($request->filled('password')) {
            $userAdmin->password = Hash::make($request->password);
        }

        $userAdmin->role = 'admin';
        $userAdmin->save();

        return redirect()->route('user-admins.index')->with('success', 'Admin berhasil diperbarui');
    }

    public function destroy(User $userAdmin)
    {
        $userAdmin->delete();
        return redirect()->route('user-admins.index')->with('success', 'Admin berhasil dihapus');
    }
}
