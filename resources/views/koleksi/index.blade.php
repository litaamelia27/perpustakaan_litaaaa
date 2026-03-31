@extends('layouts.app')

@section('title', 'Koleksi Saya')
@section('subtitle', 'Buku favorit yang Anda simpan')

@section('content')
<div class="space-y-6">
    @if($koleksi->count() > 0)
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6">
        @foreach($koleksi as $item)
        <div class="card group hover:-translate-y-2 transition-all duration-300">
            <a href="{{ route('buku.show', $item->buku) }}" class="block">
                <div class="aspect-[3/4] bg-gradient-to-br from-teal-500 via-emerald-500 to-cyan-500 relative overflow-hidden">
                    @if($item->buku->Cover)
                        <img src="{{ Storage::url($item->buku->Cover) }}" alt="{{ $item->buku->Judul }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fas fa-swatchbook text-6xl text-white/30"></i>
                        </div>
                    @endif
                    
                    <!-- Heart Icon -->
                    <div class="absolute top-3 right-3">
                        <div class="w-8 h-8 bg-white/90 rounded-full flex items-center justify-center text-pink-500 shadow-lg">
                            <i class="fas fa-heart"></i>
                        </div>
                    </div>
                </div>
            </a>
            
            <div class="p-4">
                <a href="{{ route('buku.show', $item->buku) }}">
                    <h3 class="font-semibold text-slate-800 line-clamp-2 group-hover:text-teal-600 transition-colors">{{ $item->buku->Judul }}</h3>
                </a>
                <p class="text-slate-500 text-sm mt-1">{{ $item->buku->Penulis }}</p>
                
                <div class="flex gap-2 mt-4 pt-4 border-t border-slate-100">
                    @if($item->buku->isAvailable())
                    <form action="{{ route('peminjaman.store.user') }}" method="POST" class="flex-1">
                        @csrf
                        <input type="hidden" name="BukuID" value="{{ $item->buku->BukuID }}">
                        <button type="submit" class="btn btn-primary btn-sm w-full">
                            <i class="fas fa-hand-holding"></i>
                            Pinjam
                        </button>
                    </form>
                    @else
                    <button class="btn btn-secondary btn-sm flex-1" disabled>
                        Tidak Tersedia
                    </button>
                    @endif
                    <form action="{{ route('koleksi.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus dari koleksi?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="card">
        <div class="card-body text-center py-16">
            <i class="fas fa-heart text-6xl text-slate-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-slate-700 mb-2">Koleksi Anda Masih Kosong</h3>
            <p class="text-slate-500 mb-6">Simpan buku favorit Anda untuk akses cepat</p>
            <a href="{{ route('buku.index') }}" class="btn btn-primary">
                <i class="fas fa-search"></i>
                Jelajahi Buku
            </a>
        </div>
    </div>
    @endif
</div>
@endsection
