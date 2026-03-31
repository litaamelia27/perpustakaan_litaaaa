@extends('layouts.app')

@section('title', 'Tambah Buku')
@section('subtitle', 'Tambahkan buku baru ke perpustakaan')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="card">
        <div class="card-header">
            <h2 class="text-xl font-bold text-slate-800 flex items-center">
                <i class="fas fa-plus text-teal-500 mr-2"></i>
                Tambah Buku Baru
            </h2>
            <a href="{{ route('buku.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>
        
        <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="Judul" class="form-label">Judul Buku <span class="text-red-500">*</span></label>
                        <input type="text" name="Judul" id="Judul" value="{{ old('Judul') }}" class="form-input @error('Judul') border-red-500 @enderror" placeholder="Masukkan judul buku" required>
                        @error('Judul')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="Penulis" class="form-label">Penulis <span class="text-red-500">*</span></label>
                        <input type="text" name="Penulis" id="Penulis" value="{{ old('Penulis') }}" class="form-input @error('Penulis') border-red-500 @enderror" placeholder="Nama penulis" required>
                        @error('Penulis')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="Penerbit" class="form-label">Penerbit <span class="text-red-500">*</span></label>
                        <input type="text" name="Penerbit" id="Penerbit" value="{{ old('Penerbit') }}" class="form-input @error('Penerbit') border-red-500 @enderror" placeholder="Nama penerbit" required>
                        @error('Penerbit')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="TahunTerbit" class="form-label">Tahun Terbit <span class="text-red-500">*</span></label>
                        <input type="number" name="TahunTerbit" id="TahunTerbit" value="{{ old('TahunTerbit') }}" class="form-input @error('TahunTerbit') border-red-500 @enderror" placeholder="2024" min="1800" max="{{ date('Y') }}" required>
                        @error('TahunTerbit')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="Stok" class="form-label">Jumlah Stok <span class="text-red-500">*</span></label>
                        <input type="number" name="Stok" id="Stok" value="{{ old('Stok', 1) }}" class="form-input @error('Stok') border-red-500 @enderror" placeholder="1" min="1" required>
                        @error('Stok')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="Deskripsi" class="form-label">Deskripsi</label>
                        <textarea name="Deskripsi" id="Deskripsi" rows="4" class="form-input @error('Deskripsi') border-red-500 @enderror" placeholder="Sinopsis atau deskripsi buku...">{{ old('Deskripsi') }}</textarea>
                        @error('Deskripsi')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="form-label">Kategori</label>
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 mt-2">
                            @foreach($kategori as $kat)
                            <label class="flex items-center gap-2 p-3 bg-slate-50 rounded-lg hover:bg-slate-100 cursor-pointer transition-colors">
                                <input type="checkbox" name="kategori[]" value="{{ $kat->KategoriID }}" class="w-4 h-4 rounded border-slate-300 text-teal-500 focus:ring-teal-500" {{ in_array($kat->KategoriID, old('kategori', [])) ? 'checked' : '' }}>
                                <span class="text-sm text-slate-700">{{ $kat->NamaKategori }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label for="Cover" class="form-label">Cover Buku</label>
                        <div class="border-2 border-dashed border-slate-300 rounded-xl p-8 text-center hover:border-indigo-500 transition-colors">
                            <input type="file" name="Cover" id="Cover" accept="image/*" class="hidden" onchange="previewImage(this)">
                            <label for="Cover" class="cursor-pointer">
                                <div id="preview-container" class="hidden mb-4">
                                    <img id="preview-image" src="" alt="Preview" class="max-h-48 mx-auto rounded-lg">
                                </div>
                                <div id="upload-placeholder">
                                    <i class="fas fa-cloud-upload-alt text-4xl text-slate-400 mb-3"></i>
                                    <p class="text-slate-600 font-medium">Klik untuk upload cover</p>
                                    <p class="text-slate-400 text-sm mt-1">PNG, JPG, GIF maksimal 2MB</p>
                                </div>
                            </label>
                        </div>
                        @error('Cover')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i>
                    Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Simpan Buku
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(input) {
    const preview = document.getElementById('preview-image');
    const previewContainer = document.getElementById('preview-container');
    const placeholder = document.getElementById('upload-placeholder');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.classList.remove('hidden');
            placeholder.classList.add('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection