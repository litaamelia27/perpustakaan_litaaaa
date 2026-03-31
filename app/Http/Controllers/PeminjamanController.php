<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Peminjaman::with(['user', 'buku']);

        // Jika peminjam, hanya tampilkan peminjaman sendiri
        if ($user->isPeminjam()) {
            $query->where('UserID', $user->UserID);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('StatusPeminjaman', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('buku', function($q) use ($search) {
                $q->where('Judul', 'like', "%{$search}%");
            })->orWhereHas('user', function($q) use ($search) {
                $q->where('NamaLengkap', 'like', "%{$search}%")
                  ->orWhere('Username', 'like', "%{$search}%");
            });
        }

        $peminjaman = $query->latest()->paginate(15);

        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $buku = Buku::where('Stok', '>', 0)->get();
        $users = User::where('Role', 'peminjam')->get();
        return view('peminjaman.create', compact('buku', 'users'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'BukuID' => 'required|exists:buku,BukuID',
            'UserID' => $user->canManageBooks() ? 'required|exists:users,UserID' : 'nullable',
        ]);

        $buku = Buku::findOrFail($validated['BukuID']);

        // Check availability
        if (!$buku->isAvailable()) {
            return back()->with('error', 'Buku tidak tersedia untuk dipinjam!');
        }

        // Check if user already has this book borrowed
        $existingLoan = Peminjaman::where('BukuID', $validated['BukuID'])
            ->where('UserID', $user->isPeminjam() ? $user->UserID : $validated['UserID'])
            ->where('StatusPeminjaman', 'dipinjam')
            ->first();

        if ($existingLoan) {
            return back()->with('error', 'Buku ini sudah dipinjam oleh pengguna!');
        }

        Peminjaman::create([
            'BukuID' => $validated['BukuID'],
            'UserID' => $user->isPeminjam() ? $user->UserID : $validated['UserID'],
            'TanggalPeminjaman' => now(),
            'StatusPeminjaman' => 'dipinjam',
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dicatat!');
    }

    public function show(Peminjaman $peminjaman)
    {
        $user = auth()->user();
        
        // Check access
        if ($user->isPeminjam() && $peminjaman->UserID !== $user->UserID) {
            abort(403);
        }

        $peminjaman->load(['user', 'buku']);
        return view('peminjaman.show', compact('peminjaman'));
    }

    public function print(Peminjaman $peminjaman)
    {
        $user = auth()->user();
        
        // Check access
        if ($user->isPeminjam() && $peminjaman->UserID !== $user->UserID) {
            abort(403);
        }

        $peminjaman->load(['user', 'buku']);
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('peminjaman.print', compact('peminjaman'));
        return $pdf->stream('bukti_peminjaman_' . $peminjaman->PeminjamanID . '.pdf');
    }

    public function returnBook(Peminjaman $peminjaman)
    {
        $user = auth()->user();
        
        // This is now used as approveReturn
        if (!$user->canManageBooks()) {
            abort(403);
        }

        if ($peminjaman->StatusPeminjaman !== 'menunggu_pengembalian' && $peminjaman->StatusPeminjaman !== 'dipinjam') {
            return back()->with('error', 'Buku tidak dapat dikembalikan pada status ini!');
        }

        // Check if late
        $status = $peminjaman->isDue() ? 'terlambat' : 'dikembalikan';

        $peminjaman->update([
            'TanggalPengembalian' => now(),
            'StatusPeminjaman' => $status,
        ]);

        $message = $status === 'terlambat' 
            ? 'Pengembalian disetujui, namun terlambat dikembalikan!' 
            : 'Pengembalian buku berhasil disetujui!';

        return redirect()->back()->with('success', $message);
    }

    public function approveBorrow(Peminjaman $peminjaman)
    {
        $user = auth()->user();
        if (!$user->canManageBooks()) {
            abort(403);
        }

        if ($peminjaman->StatusPeminjaman !== 'menunggu_persetujuan') {
            return back()->with('error', 'Peminjaman tidak dalam status menunggu persetujuan.');
        }

        // Re-check availability in case someone else borrowed it
        if (!$peminjaman->buku->isAvailable()) {
            return back()->with('error', 'Buku sudah tidak tersedia!');
        }

        $peminjaman->update([
            'StatusPeminjaman' => 'dipinjam',
            'TanggalPeminjaman' => now(),
        ]);

        return redirect()->back()->with('success', 'Peminjaman berhasil disetujui!');
    }

    public function rejectBorrow(Peminjaman $peminjaman)
    {
        $user = auth()->user();
        if (!$user->canManageBooks()) {
            abort(403);
        }

        if ($peminjaman->StatusPeminjaman !== 'menunggu_persetujuan') {
            return back()->with('error', 'Peminjaman tidak dalam status menunggu persetujuan.');
        }

        $peminjaman->update([
            'StatusPeminjaman' => 'ditolak',
        ]);

        return redirect()->back()->with('success', 'Peminjaman berhasil ditolak!');
    }

    public function requestReturnUser(Peminjaman $peminjaman)
    {
        $user = auth()->user();
        
        if ($user->isPeminjam() && $peminjaman->UserID !== $user->UserID) {
            abort(403);
        }

        if ($peminjaman->StatusPeminjaman !== 'dipinjam') {
            return back()->with('error', 'Buku tidak dalam status dipinjam.');
        }

        $peminjaman->update([
            'StatusPeminjaman' => 'menunggu_pengembalian',
        ]);

        return redirect()->back()->with('success', 'Berhasil mengajukan pengembalian buku!');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        $user = auth()->user();
        
        if (!$user->canManageBooks()) {
            abort(403);
        }

        $peminjaman->delete();

        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil dihapus!');
    }

    public function createUser()
    {
        $buku = Buku::whereRaw('Stok > (SELECT COUNT(*) FROM peminjaman WHERE peminjaman.BukuID = buku.BukuID AND StatusPeminjaman = "dipinjam")')->get();
        return view('peminjaman.create-user', compact('buku'));
    }

    public function storeUser(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'BukuID' => 'required|exists:buku,BukuID',
        ]);

        $buku = Buku::findOrFail($validated['BukuID']);

        // Check availability
        if (!$buku->isAvailable()) {
            return back()->with('error', 'Buku tidak tersedia untuk dipinjam!');
        }

        // Check if user already has this book borrowed or pending
        $existingLoan = Peminjaman::where('BukuID', $validated['BukuID'])
            ->where('UserID', $user->UserID)
            ->whereIn('StatusPeminjaman', ['dipinjam', 'menunggu_persetujuan', 'menunggu_pengembalian'])
            ->first();

        if ($existingLoan) {
            return back()->with('error', 'Anda sudah meminjam buku ini atau sedang dalam pengajuan!');
        }

        Peminjaman::create([
            'BukuID' => $validated['BukuID'],
            'UserID' => $user->UserID,
            'TanggalPeminjaman' => now(),
            'StatusPeminjaman' => 'menunggu_persetujuan', // Status is now waiting for approval
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Berhasil mengajukan peminjaman buku! Menunggu persetujuan petugas.');
    }
}
