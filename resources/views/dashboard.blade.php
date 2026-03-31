@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang di Perpustakaan Digital')

@section('content')
<div class="space-y-8">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Buku -->
        <div class="stat-card animate-fade-in" style="animation-delay: 0.1s;">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-teal-500 to-emerald-500 rounded-2xl flex items-center justify-center text-white text-xl shadow-lg">
                    <i class="fas fa-swatchbook"></i>
                </div>
                <div>
                    <p class="text-3xl font-bold text-slate-800">{{ $totalBuku }}</p>
                    <p class="text-slate-500 text-sm">Total Buku</p>
                </div>
            </div>
        </div>

        <!-- Peminjaman Aktif -->
        <div class="stat-card animate-fade-in" style="animation-delay: 0.2s;">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-emerald-500 to-teal-500 rounded-2xl flex items-center justify-center text-white text-xl shadow-lg">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <div>
                    <p class="text-3xl font-bold text-slate-800">{{ $totalPeminjaman }}</p>
                    <p class="text-slate-500 text-sm">Sedang Dipinjam</p>
                </div>
            </div>
        </div>

        @if(auth()->user()->canManageBooks())
        <!-- Total User -->
        <div class="stat-card animate-fade-in" style="animation-delay: 0.3s;">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-cyan-500 to-blue-500 rounded-2xl flex items-center justify-center text-white text-xl shadow-lg">
                    <i class="fas fa-users-gear"></i>
                </div>
                <div>
                    <p class="text-3xl font-bold text-slate-800">{{ $totalUser ?? 0 }}</p>
                    <p class="text-slate-500 text-sm">Total User</p>
                </div>
            </div>
        </div>

        <!-- Buku Terlambat -->
        <div class="stat-card animate-fade-in" style="animation-delay: 0.4s;">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-red-500 to-rose-500 rounded-xl flex items-center justify-center text-white text-xl shadow-lg">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div>
                    <p class="text-3xl font-bold text-slate-800">{{ $bukuTerlambat ?? 0 }}</p>
                    <p class="text-slate-500 text-sm">Terlambat</p>
                </div>
            </div>
        </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Buku Terbaru -->
        <div class="lg:col-span-2">
            <div class="card">
                <div class="card-header">
                    <h2 class="text-lg font-semibold text-slate-800">
                        <i class="fas fa-star text-amber-500 mr-2"></i>
                        Buku Terbaru
                    </h2>
                    <a href="{{ route('buku.index') }}" class="text-teal-600 text-sm font-medium hover:text-teal-700">
                        Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                <div class="card-body">
                    @if($bukuTerbaru->count() > 0)
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($bukuTerbaru as $buku)
                        <a href="{{ route('buku.show', $buku) }}" class="group">
                            <div class="bg-gradient-to-br from-teal-500 via-emerald-500 to-cyan-500 rounded-xl h-32 flex items-center justify-center mb-3 transition-transform group-hover:scale-105">
                                @if($buku->Cover)
                                    <img src="{{ Storage::url($buku->Cover) }}" alt="{{ $buku->Judul }}" class="w-full h-full object-cover rounded-xl">
                                @else
                                    <i class="fas fa-book text-4xl text-white/50"></i>
                                @endif
                            </div>
                            <h3 class="font-semibold text-slate-800 text-sm line-clamp-2 group-hover:text-teal-600 transition-colors">{{ $buku->Judul }}</h3>
                            <p class="text-slate-500 text-xs mt-1">{{ $buku->Penulis }}</p>
                        </a>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-8">
                        <i class="fas fa-book-open text-4xl text-slate-300 mb-3"></i>
                        <p class="text-slate-500">Belum ada buku yang tersedia</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="space-y-6">
            @if(auth()->user()->isPeminjam())
            <!-- Peminjaman Aktif User -->
            <div class="card">
                <div class="card-header">
                    <h2 class="text-lg font-semibold text-slate-800">
                        <i class="fas fa-clock text-emerald-500 mr-2"></i>
                        Peminjaman Aktif
                    </h2>
                </div>
                <div class="card-body">
                    @if(isset($peminjamanAktif) && $peminjamanAktif->count() > 0)
                    <div class="space-y-4">
                        @foreach($peminjamanAktif as $pinjam)
                        <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg">
                            <div class="w-12 h-12 bg-gradient-to-br from-teal-500 to-emerald-500 rounded-xl flex items-center justify-center text-white">
                                <i class="fas fa-swatchbook"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-slate-800 text-sm truncate">{{ $pinjam->buku->Judul }}</p>
                                <p class="text-xs text-slate-500">
                                    Jatuh tempo: {{ $pinjam->getDueDate()->format('d M Y') }}
                                </p>
                            </div>
                            @if($pinjam->StatusPeminjaman == 'menunggu_persetujuan')
                            <span class="badge badge-warning text-yellow-800 bg-yellow-100">Menunggu Persetujuan</span>
                            @elseif($pinjam->StatusPeminjaman == 'menunggu_pengembalian')
                            <span class="badge badge-info text-blue-800 bg-blue-100">Menunggu Pengembalian</span>
                            @elseif($pinjam->isDue())
                            <span class="badge badge-danger">Terlambat</span>
                            @else
                            <span class="badge badge-success">{{ $pinjam->getDaysRemaining() }} hari</span>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-6">
                        <i class="fas fa-clipboard-list text-3xl text-slate-300 mb-2"></i>
                        <p class="text-slate-500 text-sm">Tidak ada peminjaman aktif</p>
                        <a href="{{ route('buku.index') }}" class="btn btn-primary btn-sm mt-4">
                            Pinjam Buku
                        </a>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h2 class="text-lg font-semibold text-slate-800">
                        <i class="fas fa-bolt text-amber-500 mr-2"></i>
                        Aksi Cepat
                    </h2>
                </div>
                <div class="card-body space-y-3">
                    <a href="{{ route('buku.index') }}" class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg hover:bg-slate-100 transition-colors">
                        <div class="w-10 h-10 bg-teal-100 rounded-xl flex items-center justify-center text-teal-600">
                            <i class="fas fa-search"></i>
                        </div>
                        <span class="font-medium text-slate-700">Cari Buku</span>
                        <i class="fas fa-chevron-right ml-auto text-slate-400"></i>
                    </a>
                    
                    @if(auth()->user()->canManageBooks())
                    <a href="{{ route('buku.create') }}" class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg hover:bg-slate-100 transition-colors">
                        <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center text-emerald-600">
                            <i class="fas fa-plus"></i>
                        </div>
                        <span class="font-medium text-slate-700">Tambah Buku</span>
                        <i class="fas fa-chevron-right ml-auto text-slate-400"></i>
                    </a>
                    <a href="{{ route('laporan.index') }}" class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg hover:bg-slate-100 transition-colors">
                        <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center text-amber-600">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <span class="font-medium text-slate-700">Lihat Laporan</span>
                        <i class="fas fa-chevron-right ml-auto text-slate-400"></i>
                    </a>
                    @else
                    <a href="{{ route('koleksi.index') }}" class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg hover:bg-slate-100 transition-colors">
                        <div class="w-10 h-10 bg-pink-100 rounded-lg flex items-center justify-center text-pink-600">
                            <i class="fas fa-heart"></i>
                        </div>
                        <span class="font-medium text-slate-700">Koleksi Saya</span>
                        <i class="fas fa-chevron-right ml-auto text-slate-400"></i>
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
