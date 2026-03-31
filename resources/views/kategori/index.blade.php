@extends('layouts.app')

@section('title', 'Kategori Buku')
@section('subtitle', 'Kelola kategori/genre buku')

@section('header-actions')
<a href="{{ route('kategori.create') }}" class="btn btn-primary">
    <i class="fas fa-plus"></i>
    Tambah Kategori
</a>
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @forelse($kategori as $kat)
    <div class="card hover:-translate-y-1">
        <div class="card-body">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-teal-500 to-emerald-500 rounded-xl flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-tags"></i>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('kategori.edit', $kat) }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('kategori.destroy', $kat) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            <h3 class="text-lg font-semibold text-slate-800">{{ $kat->NamaKategori }}</h3>
            <p class="text-slate-500 text-sm mt-1">{{ $kat->buku_count }} buku</p>
        </div>
    </div>
    @empty
    <div class="col-span-full">
        <div class="card">
            <div class="card-body text-center py-16">
                <i class="fas fa-tags text-6xl text-slate-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-slate-700 mb-2">Belum ada kategori</h3>
                <p class="text-slate-500 mb-6">Tambahkan kategori pertama untuk mengorganisir buku</p>
                <a href="{{ route('kategori.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Tambah Kategori
                </a>
            </div>
        </div>
    </div>
    @endforelse
</div>
@endsection
