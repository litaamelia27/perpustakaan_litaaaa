@extends('layouts.app')

@section('title', 'Laporan Buku')
@section('subtitle', 'Statistik koleksi perpustakaan')

@section('header-actions')
<a href="{{ route('laporan.export.buku') }}" class="btn btn-success">
    <i class="fas fa-file-pdf"></i>
    Export PDF
</a>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-teal-100 rounded-xl flex items-center justify-center text-teal-500">
                    <i class="fas fa-swatchbook"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ $stats['totalBuku'] }}</p>
                    <p class="text-slate-500 text-sm">Judul Buku</p>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-500">
                    <i class="fas fa-copy"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ $stats['totalStok'] }}</p>
                    <p class="text-slate-500 text-sm">Total Eksemplar</p>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center text-amber-500">
                    <i class="fas fa-hand-holding"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ $stats['sedangDipinjam'] }}</p>
                    <p class="text-slate-500 text-sm">Sedang Dipinjam</p>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center text-purple-500">
                    <i class="fas fa-tags"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ $stats['kategori'] }}</p>
                    <p class="text-slate-500 text-sm">Kategori</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Most Borrowed -->
        <div class="card">
            <div class="card-header">
                <h3 class="font-semibold text-slate-800">
                    <i class="fas fa-trophy text-amber-500 mr-2"></i>
                    Buku Terpopuler
                </h3>
            </div>
            <div class="card-body">
                @if($mostBorrowed->count() > 0)
                <div class="space-y-4">
                    @foreach($mostBorrowed as $index => $item)
                    <div class="flex items-center gap-4">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm
                            {{ $index == 0 ? 'bg-amber-100 text-amber-600' : '' }}
                            {{ $index == 1 ? 'bg-slate-200 text-slate-600' : '' }}
                            {{ $index == 2 ? 'bg-orange-100 text-orange-600' : '' }}
                            {{ $index > 2 ? 'bg-slate-100 text-slate-500' : '' }}
                        ">
                            {{ $index + 1 }}
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-slate-800">{{ Str::limit($item->Judul, 35) }}</p>
                            <p class="text-sm text-slate-500">{{ $item->Penulis }}</p>
                        </div>
                        <span class="text-sm font-semibold text-teal-600">{{ $item->peminjaman_count }}x</span>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-8 text-slate-500">
                    <i class="fas fa-book-open text-4xl text-slate-300 mb-3"></i>
                    <p>Belum ada data peminjaman</p>
                </div>
                @endif
            </div>
        </div>

        <!-- All Books -->
        <div class="card">
            <div class="card-header">
                <h3 class="text-lg font-semibold text-slate-800">
                    <i class="fas fa-list text-teal-500 mr-2"></i>
                    Semua Buku
                </h3>
            </div>
            <div class="table-container max-h-96 overflow-y-auto">
                <table class="table-modern">
                    <thead class="sticky top-0">
                        <tr>
                            <th>Judul</th>
                            <th>Stok</th>
                            <th>Dipinjam</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($buku as $item)
                        <tr>
                            <td>
                                <p class="font-medium text-slate-800">{{ Str::limit($item->Judul, 30) }}</p>
                                <p class="text-xs text-slate-500">{{ $item->Penulis }}</p>
                            </td>
                            <td class="text-slate-600">{{ $item->Stok }}</td>
                            <td>
                                <span class="badge {{ $item->active_loans > 0 ? 'badge-warning' : 'badge-success' }}">
                                    {{ $item->active_loans }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
