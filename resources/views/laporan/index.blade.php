@extends('layouts.app')

@section('title', 'Laporan')
@section('subtitle', 'Dashboard laporan perpustakaan')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Laporan Peminjaman -->
    <a href="{{ route('laporan.peminjaman') }}" class="card group hover:-translate-y-2">
        <div class="card-body text-center py-12">
            <div class="w-20 h-20 bg-gradient-to-br from-teal-500 to-emerald-500 rounded-2xl flex items-center justify-center text-white text-3xl mx-auto mb-6 shadow-lg group-hover:scale-110 transition-transform">
                <i class="fas fa-swatchbook"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-2">Laporan Peminjaman</h3>
            <p class="text-slate-500">Lihat statistik dan riwayat peminjaman buku</p>
        </div>
    </a>

    <!-- Laporan Buku -->
    <a href="{{ route('laporan.buku') }}" class="card group hover:-translate-y-2">
        <div class="card-body text-center py-12">
            <div class="w-20 h-20 bg-gradient-to-br from-emerald-500 to-teal-500 rounded-2xl flex items-center justify-center text-white text-3xl mx-auto mb-6 shadow-lg group-hover:scale-110 transition-transform">
                <i class="fas fa-book"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-2">Laporan Buku</h3>
            <p class="text-slate-500">Statistik koleksi dan buku terpopuler</p>
        </div>
    </a>

    <!-- Laporan User -->
    <a href="{{ route('laporan.user') }}" class="card group hover:-translate-y-2">
        <div class="card-body text-center py-12">
            <div class="w-20 h-20 bg-gradient-to-br from-amber-500 to-orange-500 rounded-2xl flex items-center justify-center text-white text-3xl mx-auto mb-6 shadow-lg group-hover:scale-110 transition-transform">
                <i class="fas fa-users"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-2">Laporan User</h3>
            <p class="text-slate-500">Statistik pengguna dan peminjam aktif</p>
        </div>
    </a>
</div>
@endsection
