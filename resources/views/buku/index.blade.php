@extends('layouts.app')

@section('title', 'Katalog Buku')
@section('subtitle', 'Jelajahi koleksi buku perpustakaan')

@section('header-actions')
@if(auth()->user()->canManageBooks())
<a href="{{ route('buku.create') }}" class="btn btn-primary">
    <i class="fas fa-plus"></i>
    Tambah Buku
</a>
@endif
@endsection

@section('content')
<div class="space-y-6">
    <!-- Search & Filter -->
    <div class="card">
        <div class="card-body">
            <form action="{{ route('buku.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1 relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                        <i class="fas fa-search"></i>
                    </span>
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}"
                        class="form-input pl-12" 
                        placeholder="Cari judul, penulis, atau penerbit..."
                    >
                </div>
                <select name="kategori" class="form-input md:w-48">
                    <option value="">Semua Kategori</option>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->KategoriID }}" {{ request('kategori') == $kat->KategoriID ? 'selected' : '' }}>
                            {{ $kat->NamaKategori }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter"></i>
                    Filter
                </button>
            </form>
        </div>
    </div>

    <!-- Book Grid -->
    @if($buku->count() > 0)
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6">
        @foreach($buku as $item)
        <div class="card group hover:-translate-y-2 transition-all duration-300">
            <a href="{{ route('buku.show', $item) }}" class="block">
                <div class="aspect-[3/4] bg-gradient-to-br from-teal-500 via-emerald-500 to-cyan-500 relative overflow-hidden">
                    @if($item->Cover)
                        <img src="{{ Storage::url($item->Cover) }}" alt="{{ $item->Judul }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fas fa-book text-6xl text-white/30"></i>
                        </div>
                    @endif
                    
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                        <div class="absolute bottom-4 left-4 right-4">
                            <span class="badge badge-success">
                                @if($item->isAvailable())
                                    <i class="fas fa-check mr-1"></i> Tersedia
                                @else
                                    <span class="badge badge-danger">Dipinjam</span>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </a>
            
            <div class="p-4">
                <a href="{{ route('buku.show', $item) }}">
                    <h3 class="font-semibold text-slate-800 line-clamp-2 group-hover:text-teal-600 transition-colors">{{ $item->Judul }}</h3>
                </a>
                <p class="text-slate-500 text-sm mt-1">{{ $item->Penulis }}</p>
                <div class="flex items-center justify-between mt-3">
                    <span class="text-xs text-slate-400">{{ $item->TahunTerbit }}</span>
                    <div class="flex items-center gap-1 text-amber-500">
                        @php $rating = $item->getAverageRating(); @endphp
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star text-xs {{ $i <= $rating ? 'text-amber-500' : 'text-slate-300' }}"></i>
                        @endfor
                    </div>
                </div>
                
                @if(auth()->user()->canManageBooks())
                <div class="flex gap-2 mt-4 pt-4 border-t border-slate-100">
                    <a href="{{ route('buku.edit', $item) }}" class="btn btn-secondary btn-sm flex-1">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('buku.destroy', $item) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm w-full">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="flex justify-center">
        {{ $buku->withQueryString()->links() }}
    </div>
    @else
    <div class="card">
        <div class="card-body text-center py-16">
            <i class="fas fa-book-open text-6xl text-slate-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-slate-700 mb-2">Tidak ada buku ditemukan</h3>
            <p class="text-slate-500 mb-6">Coba ubah kata kunci pencarian atau filter kategori</p>
            @if(auth()->user()->canManageBooks())
            <a href="{{ route('buku.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Tambah Buku Baru
            </a>
            @endif
        </div>
    </div>
    @endif
</div>
@endsection