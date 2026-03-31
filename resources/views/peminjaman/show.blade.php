@extends('layouts.app')

@section('title', 'Detail Peminjaman')
@section('subtitle', 'Informasi peminjaman buku')

@section('header-actions')
<div class="flex gap-2">
    <a href="{{ route('peminjaman.print', $peminjaman) }}" target="_blank" class="btn btn-primary">
        <i class="fas fa-print"></i>
        Cetak Bukti
    </a>
    <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i>
        Kembali
    </a>
</div>
@endsection

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="card">
        <div class="card-body">
            <!-- Status Banner -->
            <div class="mb-6 p-4 rounded-xl {{ $peminjaman->StatusPeminjaman == 'dipinjam' ? ($peminjaman->isDue() ? 'bg-red-50 border border-red-200' : 'bg-teal-50 border border-teal-200') : 'bg-emerald-50 border border-emerald-200' }}">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center {{ $peminjaman->StatusPeminjaman == 'dipinjam' ? ($peminjaman->isDue() ? 'bg-red-100 text-red-500' : 'bg-teal-100 text-teal-500') : 'bg-emerald-100 text-emerald-500' }}">
                            <i class="fas fa-{{ $peminjaman->StatusPeminjaman == 'dipinjam' ? ($peminjaman->isDue() ? 'exclamation-circle' : 'clipboard-list') : 'check-circle' }} text-xl"></i>
                        </div>
                        <div>
                            <p class="font-semibold {{ $peminjaman->StatusPeminjaman == 'dipinjam' ? ($peminjaman->isDue() ? 'text-red-800' : 'text-teal-800') : 'text-emerald-800' }}">
                                @if($peminjaman->StatusPeminjaman == 'dipinjam')
                                    @if($peminjaman->isDue())
                                        Buku Terlambat Dikembalikan
                                    @else
                                        Buku Sedang Dipinjam
                                    @endif
                                @else
                                    Buku Sudah Dikembalikan
                                @endif
                            </p>
                            <p class="text-sm {{ $peminjaman->StatusPeminjaman == 'dipinjam' ? ($peminjaman->isDue() ? 'text-red-600' : 'text-teal-600') : 'text-emerald-600' }}">
                                @if($peminjaman->StatusPeminjaman == 'dipinjam')
                                    @if($peminjaman->isDue())
                                        Terlambat {{ abs($peminjaman->getDaysRemaining()) }} hari
                                    @else
                                        Sisa {{ $peminjaman->getDaysRemaining() }} hari lagi
                                    @endif
                                @else
                                    Dikembalikan pada {{ $peminjaman->TanggalPengembalian->format('d M Y') }}
                                @endif
                            </p>
                        </div>
                    </div>
                    @if(auth()->user()->canManageBooks() && $peminjaman->StatusPeminjaman == 'dipinjam')
                    <form action="{{ route('peminjaman.return', $peminjaman) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check"></i>
                            Kembalikan Buku
                        </button>
                    </form>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Book Info -->
                <div>
                    <h2 class="text-lg font-semibold text-slate-800 mb-4">
                        <i class="fas fa-swatchbook text-teal-500 mr-2"></i>
                        Informasi Buku
                    </h2>
                    <div class="flex gap-4">
                        <div class="w-24 h-32 bg-gradient-to-br from-teal-500 to-emerald-500 rounded-lg overflow-hidden flex-shrink-0">
                            @if($peminjaman->buku->Cover)
                                <img src="{{ Storage::url($peminjaman->buku->Cover) }}" alt="" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <i class="fas fa-swatchbook text-3xl text-white/30"></i>
                                </div>
                            @endif
                        </div>
                        <div>
                            <h4 class="font-semibold text-slate-800">{{ $peminjaman->buku->Judul }}</h4>
                            <p class="text-slate-500 text-sm mt-1">{{ $peminjaman->buku->Penulis }}</p>
                            <p class="text-slate-500 text-sm">{{ $peminjaman->buku->Penerbit }}</p>
                            <a href="{{ route('buku.show', $peminjaman->buku) }}" class="inline-flex items-center gap-1 text-teal-600 text-sm mt-3 hover:text-teal-700">
                                Lihat Detail Buku <i class="fas fa-chevron-right text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Borrower Info -->
                <div>
                    <h2 class="text-lg font-semibold text-slate-800 mb-4">
                        <i class="fas fa-user text-teal-500 mr-2"></i>
                        Informasi Peminjam
                    </h2>
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-slate-400 to-slate-500 rounded-full flex items-center justify-center text-white text-xl font-semibold">
                            {{ strtoupper(substr($peminjaman->user->NamaLengkap, 0, 1)) }}
                        </div>
                        <div>
                            <h4 class="font-semibold text-slate-800">{{ $peminjaman->user->NamaLengkap }}</h4>
                            <p class="text-slate-500 text-sm">{{ '@' . $peminjaman->user->Username }}</p>
                            <p class="text-slate-500 text-sm">{{ $peminjaman->user->Email }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Timeline -->
            <div class="mt-8 pt-8 border-t border-slate-200">
                <h2 class="text-lg font-semibold text-slate-800 mb-6">
                    <i class="fas fa-clock-rotate-left text-teal-500 mr-2"></i>
                    Timeline Peminjaman
                </h2>
                <div class="space-y-6">
                    <!-- Tanggal Pinjam -->
                    <div class="flex gap-4">
                        <div class="w-10 h-10 bg-teal-100 text-teal-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800">Buku Dipinjam</p>
                            <p class="text-slate-500 text-sm">{{ $peminjaman->TanggalPeminjaman->format('d F Y') }}</p>
                        </div>
                    </div>
                    
                    <div class="flex gap-4">
                        <div class="w-10 h-10 bg-amber-100 text-amber-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800">Jatuh Tempo</p>
                            <p class="text-slate-500 text-sm">{{ $peminjaman->getDueDate()->format('d F Y') }}</p>
                        </div>
                    </div>
                    
                    @if($peminjaman->TanggalPengembalian)
                    <div class="flex gap-4">
                        <div class="w-10 h-10 bg-emerald-100 text-emerald-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-check"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800">Buku Dikembalikan</p>
                            <p class="text-slate-500 text-sm">{{ $peminjaman->TanggalPengembalian->format('d F Y') }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
