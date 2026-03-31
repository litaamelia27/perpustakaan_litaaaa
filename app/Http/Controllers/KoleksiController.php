<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\KoleksiPribadi;
use App\Models\UlasanBuku;
use Illuminate\Http\Request;

class KoleksiController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $koleksi = KoleksiPribadi::where('UserID', $user->UserID)
            ->with('buku.kategori')
            ->latest()
            ->get();

        return view('koleksi.index', compact('koleksi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'BukuID' => 'required|exists:buku,BukuID',
        ]);

        $user = auth()->user();

        // Check if already in collection
        $existing = KoleksiPribadi::where('UserID', $user->UserID)
            ->where('BukuID', $validated['BukuID'])
            ->first();

        if ($existing) {
            return back()->with('error', 'Buku sudah ada di koleksi Anda!');
        }

        KoleksiPribadi::create([
            'UserID' => $user->UserID,
            'BukuID' => $validated['BukuID'],
        ]);

        return back()->with('success', 'Buku berhasil ditambahkan ke koleksi!');
    }

    public function destroy(KoleksiPribadi $koleksi)
    {
        $user = auth()->user();

        if ($koleksi->UserID !== $user->UserID) {
            abort(403);
        }

        $koleksi->delete();

        return back()->with('success', 'Buku berhasil dihapus dari koleksi!');
    }

    // Ulasan
    public function storeUlasan(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'Ulasan' => 'required|string|max:1000',
            'Rating' => 'required|integer|min:1|max:5',
        ]);

        $user = auth()->user();

        // Restriction: Only users who have borrowed and returned the book can review
        if (!$user->hasReturnedBook($buku->BukuID)) {
            return back()->with('error', 'Anda harus meminjam dan mengembalikan buku ini terlebih dahulu sebelum memberikan ulasan.');
        }

        // Check if already reviewed
        $existing = UlasanBuku::where('UserID', $user->UserID)
            ->where('BukuID', $buku->BukuID)
            ->first();

        if ($existing) {
            $existing->update($validated);
            return back()->with('success', 'Ulasan berhasil diperbarui!');
        }

        UlasanBuku::create([
            'UserID' => $user->UserID,
            'BukuID' => $buku->BukuID,
            'Ulasan' => $validated['Ulasan'],
            'Rating' => $validated['Rating'],
        ]);

        return back()->with('success', 'Ulasan berhasil ditambahkan!');
    }

    public function destroyUlasan(UlasanBuku $ulasan)
    {
        $user = auth()->user();

        if ($ulasan->UserID !== $user->UserID && !$user->isAdmin()) {
            abort(403);
        }

        $ulasan->delete();

        return back()->with('success', 'Ulasan berhasil dihapus!');
    }
}
