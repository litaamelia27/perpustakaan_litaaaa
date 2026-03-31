@extends('layouts.app')

@section('title', $user->NamaLengkap)
@section('subtitle', 'Detail User')

@section('header-actions')
<a href="{{ route('users.index') }}" class="btn btn-secondary">
    <i class="fas fa-arrow-left"></i>
    Kembali
</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Profile Card -->
    <div class="lg:col-span-1">
        <div class="card p-6 text-center">
            <div class="w-24 h-24 bg-gradient-to-br from-teal-500 to-emerald-500 rounded-full flex items-center justify-center text-white text-3xl font-bold mx-auto mb-4 shadow-lg">
                {{ strtoupper(substr($user->NamaLengkap, 0, 1)) }}
            </div>
            <h2 class="text-xl font-bold text-slate-800">{{ $user->NamaLengkap }}</h2>
            <p class="text-slate-500">{{ '@' . $user->Username }}</p>
            
            <div class="mt-4">
                @if($user->Role == 'administrator')
                    <span class="badge badge-danger">Administrator</span>
                @elseif($user->Role == 'petugas')
                    <span class="badge badge-warning">Petugas</span>
                @else
                    <span class="badge badge-primary">Peminjam</span>
                @endif
            </div>

            <div class="mt-6 pt-6 border-t border-slate-200 text-left space-y-3">
                <div class="flex items-center gap-3">
                    <i class="fas fa-envelope text-slate-400 w-5"></i>
                    <span class="text-slate-600">{{ $user->Email }}</span>
                </div>
                @if($user->Alamat)
                <div class="flex items-start gap-3">
                    <i class="fas fa-map-marker-alt text-slate-400 w-5 mt-1"></i>
                    <span class="text-slate-600">{{ $user->Alamat }}</span>
                </div>
                @endif
                <div class="flex items-center gap-3">
                    <i class="fas fa-calendar text-slate-400 w-5"></i>
                    <span class="text-slate-600">Bergabung {{ $user->created_at->format('d M Y') }}</span>
                </div>
            </div>

            <div class="mt-6 flex gap-3">
                <a href="{{ route('users.edit', $user) }}" class="btn btn-warning flex-1">
                    <i class="fas fa-edit"></i>
                    Edit
                </a>
            </div>
        </div>
    </div>

    <!-- Activity -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Stats -->
        <div class="grid grid-cols-3 gap-4">
            <div class="stat-card">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-teal-100 rounded-xl flex items-center justify-center text-teal-500">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-800">{{ $user->peminjaman->count() }}</p>
                        <p class="text-slate-500 text-sm">Total Pinjam</p>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-500">
                        <i class="fas fa-check"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-800">{{ $user->peminjaman->where('StatusPeminjaman', 'dikembalikan')->count() }}</p>
                        <p class="text-slate-500 text-sm">Dikembalikan</p>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-pink-100 rounded-xl flex items-center justify-center text-pink-500">
                        <i class="fas fa-heart"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-800">{{ $user->koleksiPribadi->count() }}</p>
                        <p class="text-slate-500 text-sm">Koleksi</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Loans -->
        <div class="card">
            <div class="card-header">
                <h3 class="font-semibold text-slate-800">
                    <i class="fas fa-clock-rotate-left text-teal-500 mr-2"></i>
                    Riwayat Peminjaman
                </h3>
            </div>
            <div class="card-body">
                @if($user->peminjaman->count() > 0)
                <div class="space-y-4">
                    @foreach($user->peminjaman->take(5) as $pinjam)
                    <div class="flex items-center gap-4 p-3 bg-slate-50 rounded-lg">
                        <div class="w-12 h-16 bg-gradient-to-br from-teal-500 to-emerald-500 rounded-lg flex items-center justify-center overflow-hidden flex-shrink-0">
                            @if($pinjam->buku->Cover)
                                <img src="{{ Storage::url($pinjam->buku->Cover) }}" alt="" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <i class="fas fa-swatchbook text-white/50"></i>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-slate-800">{{ $pinjam->buku->Judul }}</p>
                            <p class="text-sm text-slate-500">{{ $pinjam->TanggalPeminjaman->format('d M Y') }}</p>
                        </div>
                        @if($pinjam->StatusPeminjaman == 'dipinjam')
                            <span class="badge badge-primary">Dipinjam</span>
                        @elseif($pinjam->StatusPeminjaman == 'dikembalikan')
                            <span class="badge badge-success">Dikembalikan</span>
                        @else
                            <span class="badge badge-danger">{{ ucfirst($pinjam->StatusPeminjaman) }}</span>
                        @endif
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-8">
                    <i class="fas fa-swatchbook text-4xl text-slate-300 mb-3"></i>
                    <p class="text-slate-500">Belum ada riwayat peminjaman</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
