@extends('layouts.app')

@section('title', 'Kelola User')
@section('subtitle', 'Manajemen pengguna sistem')

@section('header-actions')
<a href="{{ route('users.create') }}" class="btn btn-primary">
    <i class="fas fa-plus"></i>
    Tambah User
</a>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Filter -->
    <div class="card">
        <div class="card-body">
            <form action="{{ route('users.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1 relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-input pl-12" placeholder="Cari username, nama, atau email...">
                </div>
                <select name="role" class="form-input md:w-48">
                    <option value="">Semua Role</option>
                    <option value="administrator" {{ request('role') == 'administrator' ? 'selected' : '' }}>Administrator</option>
                    <option value="petugas" {{ request('role') == 'petugas' ? 'selected' : '' }}>Petugas</option>
                    <option value="peminjam" {{ request('role') == 'peminjam' ? 'selected' : '' }}>Peminjam</option>
                </select>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter"></i>
                    Filter
                </button>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="table-container">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>User</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Bergabung</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                    <tr>
                        <td class="text-slate-500">{{ $users->firstItem() + $index }}</td>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-teal-500 to-emerald-500 rounded-full flex items-center justify-center text-white font-semibold flex-shrink-0">
                                    {{ strtoupper(substr($user->NamaLengkap, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $user->NamaLengkap }}</p>
                                    <p class="text-sm text-slate-500">{{ '@' . $user->Username }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="text-slate-600">{{ $user->Email }}</td>
                        <td>
                            @if($user->Role == 'administrator')
                                <span class="badge badge-danger">Administrator</span>
                            @elseif($user->Role == 'petugas')
                                <span class="badge badge-warning">Petugas</span>
                            @else
                                <span class="badge badge-primary">Peminjam</span>
                            @endif
                        </td>
                        <td class="text-slate-500 text-sm">{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('users.show', $user) }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($user->UserID !== auth()->id())
                                <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-12">
                            <i class="fas fa-users text-4xl text-slate-300 mb-3"></i>
                            <p class="text-slate-500">Tidak ada data user</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($users->hasPages())
        <div class="px-6 py-4 border-t border-slate-200">
            {{ $users->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
