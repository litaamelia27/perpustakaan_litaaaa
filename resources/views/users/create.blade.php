@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card">
        <div class="card-header">
            <h2 class="text-lg font-semibold text-slate-800">
                <i class="fas fa-user-plus text-teal-500 mr-2"></i>
                Tambah User Baru
            </h2>
            <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>
        
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <div class="card-body space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="Username" class="form-label">Username <span class="text-red-500">*</span></label>
                        <input type="text" name="Username" id="Username" value="{{ old('Username') }}" class="form-input @error('Username') border-red-500 @enderror" required>
                        @error('Username')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="Email" class="form-label">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="Email" id="Email" value="{{ old('Email') }}" class="form-input @error('Email') border-red-500 @enderror" required>
                        @error('Email')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="NamaLengkap" class="form-label">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="NamaLengkap" id="NamaLengkap" value="{{ old('NamaLengkap') }}" class="form-input @error('NamaLengkap') border-red-500 @enderror" required>
                        @error('NamaLengkap')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="Alamat" class="form-label">Alamat</label>
                        <textarea name="Alamat" id="Alamat" rows="2" class="form-input">{{ old('Alamat') }}</textarea>
                    </div>

                    <div>
                        <label for="Password" class="form-label">Password <span class="text-red-500">*</span></label>
                        <input type="password" name="Password" id="Password" class="form-input @error('Password') border-red-500 @enderror" required>
                        @error('Password')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="Role" class="form-label">Role <span class="text-red-500">*</span></label>
                        <select name="Role" id="Role" class="form-input @error('Role') border-red-500 @enderror" required>
                            <option value="peminjam" {{ old('Role') == 'peminjam' ? 'selected' : '' }}>Peminjam</option>
                            <option value="petugas" {{ old('Role') == 'petugas' ? 'selected' : '' }}>Petugas</option>
                            <option value="administrator" {{ old('Role') == 'administrator' ? 'selected' : '' }}>Administrator</option>
                        </select>
                        @error('Role')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Simpan User
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
