@extends('layouts.app')

@section('title', 'Pinjam Buku')
@section('subtitle', 'Pilih buku yang ingin dipinjam')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card">
        <div class="card-header">
            <h2 class="text-lg font-semibold text-slate-800">
                <i class="fas fa-clipboard-list text-teal-500 mr-2"></i>
                Form Peminjaman Buku
            </h2>
            <a href="{{ route('buku.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i>
                Katalog
            </a>
        </div>
        
        <form action="{{ route('peminjaman.store.user') }}" method="POST">
            @csrf
            <div class="card-body space-y-6">
                <div>
                    <label for="BukuID" class="form-label">Pilih Buku <span class="text-red-500">*</span></label>
                    <select name="BukuID" id="BukuID" class="form-input @error('BukuID') border-red-500 @enderror" required>
                        <option value="">Pilih Buku</option>
                        @foreach($buku as $item)
                            <option value="{{ $item->BukuID }}" {{ old('BukuID') == $item->BukuID ? 'selected' : '' }}>
                                {{ $item->Judul }} - {{ $item->Penulis }}
                            </option>
                        @endforeach
                    </select>
                    @error('BukuID')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-info-circle text-amber-500 mt-1"></i>
                        <div>
                            <p class="font-semibold text-amber-800">Ketentuan Peminjaman</p>
                            <ul class="text-sm text-amber-700 mt-1 space-y-1">
                                <li>• Maksimal masa pinjam adalah <strong>14 hari</strong></li>
                                <li>• Keterlambatan pengembalian akan dicatat</li>
                                <li>• Pastikan buku dalam kondisi baik saat dikembalikan</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i>
                    Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check"></i>
                    Konfirmasi Pinjam
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
