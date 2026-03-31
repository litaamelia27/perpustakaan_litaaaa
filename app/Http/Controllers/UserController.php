<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('Username', 'like', "%{$search}%")
                  ->orWhere('NamaLengkap', 'like', "%{$search}%")
                  ->orWhere('Email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->where('Role', $request->role);
        }

        $users = $query->latest()->paginate(15);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'Username' => 'required|string|max:255|unique:users,Username',
            'Email' => 'required|string|email|max:255|unique:users,Email',
            'Password' => 'required|string|min:8',
            'NamaLengkap' => 'required|string|max:255',
            'Alamat' => 'nullable|string',
            'Role' => 'required|in:administrator,petugas,peminjam',
        ]);

        $validated['Password'] = Hash::make($validated['Password']);

        User::create($validated);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan!');
    }

    public function show(User $user)
    {
        $user->load(['peminjaman.buku', 'koleksiPribadi.buku']);
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'Username' => 'required|string|max:255|unique:users,Username,' . $user->UserID . ',UserID',
            'Email' => 'required|string|email|max:255|unique:users,Email,' . $user->UserID . ',UserID',
            'Password' => 'nullable|string|min:8',
            'NamaLengkap' => 'required|string|max:255',
            'Alamat' => 'nullable|string',
            'Role' => 'required|in:administrator,petugas,peminjam',
        ]);

        if ($request->filled('Password')) {
            $validated['Password'] = Hash::make($validated['Password']);
        } else {
            unset($validated['Password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui!');
    }

    public function destroy(User $user)
    {
        if ($user->UserID === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri!');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus!');
    }
}
