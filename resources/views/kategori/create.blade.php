@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="card">
        <div class="card-header">
            <h2 class="text-lg font-semibold text-slate-800">
                <i class="fas fa-plus text-teal-500 mr-2"></i>
                Tambah Kategori Baru
            </h2>
            <a href="{{ route('kategori.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>
        
        <form action="{{ route('kategori.store') }}" method="POST">
            @csrf
            <div class="card-body">
                <div>
                    <label for="NamaKategori" class="form-label">Nama Kategori <span class="text-red-500">*</span></label>
                    <input type="text" name="NamaKategori" id="NamaKategori" value="{{ old('NamaKategori') }}" class="form-input @error('NamaKategori') border-red-500 @enderror" placeholder="Contoh: Fiksi, Sejarah, Sains..." required>
                    @error('NamaKategori')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
