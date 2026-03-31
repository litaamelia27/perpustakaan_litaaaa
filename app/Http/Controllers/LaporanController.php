<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.index');
    }

    public function peminjaman(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $query = Peminjaman::with(['user', 'buku'])
            ->whereBetween('TanggalPeminjaman', [$startDate, $endDate]);

        if ($request->filled('status')) {
            $query->where('StatusPeminjaman', $request->status);
        }

        $peminjaman = $query->orderBy('TanggalPeminjaman', 'desc')->get();

        // Statistics
        $stats = [
            'total' => $peminjaman->count(),
            'dipinjam' => $peminjaman->where('StatusPeminjaman', 'dipinjam')->count(),
            'dikembalikan' => $peminjaman->where('StatusPeminjaman', 'dikembalikan')->count(),
            'terlambat' => $peminjaman->where('StatusPeminjaman', 'terlambat')->count(),
        ];

        // Group by date for chart
        $chartData = $peminjaman->groupBy(function($item) {
            return $item->TanggalPeminjaman->format('Y-m-d');
        })->map->count();

        return view('laporan.peminjaman', compact('peminjaman', 'stats', 'chartData', 'startDate', 'endDate'));
    }

    public function buku(Request $request)
    {
        $buku = Buku::withCount([
            'peminjaman',
            'peminjaman as active_loans' => function($query) {
                $query->where('StatusPeminjaman', 'dipinjam');
            }
        ])->with('kategori')->get();

        // Most borrowed books
        $mostBorrowed = Buku::withCount('peminjaman')
            ->orderBy('peminjaman_count', 'desc')
            ->take(10)
            ->get();

        // Stats
        $stats = [
            'totalBuku' => $buku->count(),
            'totalStok' => $buku->sum('Stok'),
            'sedangDipinjam' => Peminjaman::where('StatusPeminjaman', 'dipinjam')->count(),
            'kategori' => \App\Models\KategoriBuku::count(),
        ];

        return view('laporan.buku', compact('buku', 'mostBorrowed', 'stats'));
    }

    public function user(Request $request)
    {
        $users = User::withCount([
            'peminjaman',
            'peminjaman as active_loans' => function($query) {
                $query->where('StatusPeminjaman', 'dipinjam');
            },
            'peminjaman as late_returns' => function($query) {
                $query->where('StatusPeminjaman', 'terlambat');
            }
        ])->get();

        // Most active borrowers
        $activeBorrowers = User::withCount('peminjaman')
            ->where('Role', 'peminjam')
            ->orderBy('peminjaman_count', 'desc')
            ->take(10)
            ->get();

        // Stats by role
        $stats = [
            'totalUser' => $users->count(),
            'administrator' => $users->where('Role', 'administrator')->count(),
            'petugas' => $users->where('Role', 'petugas')->count(),
            'peminjam' => $users->where('Role', 'peminjam')->count(),
        ];

        return view('laporan.user', compact('users', 'activeBorrowers', 'stats'));
    }

    public function exportPeminjaman(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());
        $status = $request->input('status');

        $query = Peminjaman::with(['user', 'buku'])
            ->whereBetween('TanggalPeminjaman', [$startDate, $endDate]);

        if ($status) {
            $query->where('StatusPeminjaman', $status);
        }

        $peminjaman = $query->orderBy('TanggalPeminjaman', 'desc')->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.export-pdf', [
            'peminjaman' => $peminjaman,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'status' => $status
        ]);

        return $pdf->download("laporan_peminjaman_{$startDate}_to_{$endDate}.pdf");
    }

    public function exportBuku()
    {
        $buku = Buku::withCount(['peminjaman'])->with('kategori')->get();
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.export-buku-pdf', [
            'buku' => $buku,
            'date' => now()->format('d/m/Y')
        ]);

        return $pdf->download("laporan_data_buku_" . date('Ymd') . ".pdf");
    }

    public function exportUser()
    {
        $users = User::withCount(['peminjaman'])->get();
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.export-user-pdf', [
            'users' => $users,
            'date' => now()->format('d/m/Y')
        ]);

        return $pdf->download("laporan_data_user_" . date('Ymd') . ".pdf");
    }
}
