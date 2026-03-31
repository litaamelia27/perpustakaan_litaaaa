@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="card">
        <div class="card-header">
            <h2 class="text-lg font-semibold text-slate-800">
                <i class="fas fa-edit text-teal-500 mr-2"></i>
                Edit Kategori
            </h2>
            <a href="{{ route('kategori.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>
        
        <form action="{{ route('kategori.update', $kategori) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div>
                    <label for="NamaKategori" class="form-label">Nama Kategori <span class="text-red-500">*</span></label>
                    <input type="text" name="NamaKategori" id="NamaKategori" value="{{ old('NamaKategori', $kategori->NamaKategori) }}" class="form-input @error('NamaKategori') border-red-500 @enderror" required>
                    @error('NamaKategori')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
