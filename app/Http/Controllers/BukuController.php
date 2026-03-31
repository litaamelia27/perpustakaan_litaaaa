<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\KategoriBuku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::with('kategori');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('Judul', 'like', "%{$search}%")
                  ->orWhere('Penulis', 'like', "%{$search}%")
                  ->orWhere('Penerbit', 'like', "%{$search}%");
            });
        }

        // Filter by kategori
        if ($request->filled('kategori')) {
            $query->whereHas('kategori', function($q) use ($request) {
                $q->where('kategori_buku.KategoriID', $request->kategori);
            });
        }

        $buku = $query->latest()->paginate(12);
        $kategori = KategoriBuku::all();

        return view('buku.index', compact('buku', 'kategori'));
    }

    public function create()
    {
        $kategori = KategoriBuku::all();
        return view('buku.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'Judul' => 'required|string|max:255',
            'Penulis' => 'required|string|max:255',
            'Penerbit' => 'required|string|max:255',
            'TahunTerbit' => 'required|integer|min:1800|max:' . date('Y'),
            'Deskripsi' => 'nullable|string',
            'Stok' => 'required|integer|min:1',
            'Cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'kategori' => 'nullable|array',
            'kategori.*' => 'exists:kategori_buku,KategoriID',
        ]);

        if ($request->hasFile('Cover')) {
            $validated['Cover'] = $request->file('Cover')->store('covers', 'public');
        }

        $buku = Buku::create($validated);

        if ($request->has('kategori')) {
            $buku->kategori()->attach($request->kategori);
        }

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function show(Buku $buku)
    {
        $buku->load(['kategori', 'ulasan.user']);
        return view('buku.show', compact('buku'));
    }

    public function edit(Buku $buku)
    {
        $kategori = KategoriBuku::all();
        $bukuKategori = $buku->kategori->pluck('KategoriID')->toArray();
        return view('buku.edit', compact('buku', 'kategori', 'bukuKategori'));
    }

    public function update(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'Judul' => 'required|string|max:255',
            'Penulis' => 'required|string|max:255',
            'Penerbit' => 'required|string|max:255',
            'TahunTerbit' => 'required|integer|min:1800|max:' . date('Y'),
            'Deskripsi' => 'nullable|string',
            'Stok' => 'required|integer|min:1',
            'Cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'kategori' => 'nullable|array',
            'kategori.*' => 'exists:kategori_buku,KategoriID',
        ]);

        if ($request->hasFile('Cover')) {
            // Delete old cover
            if ($buku->Cover) {
                Storage::disk('public')->delete($buku->Cover);
            }
            $validated['Cover'] = $request->file('Cover')->store('covers', 'public');
        }

        $buku->update($validated);

        if ($request->has('kategori')) {
            $buku->kategori()->sync($request->kategori);
        } else {
            $buku->kategori()->detach();
        }

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->Cover) {
            Storage::disk('public')->delete($buku->Cover);
        }
        
        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus!');
    }
}
