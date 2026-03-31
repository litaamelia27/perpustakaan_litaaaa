@extends('layouts.app')

@section('title', 'Laporan User')
@section('subtitle', 'Statistik pengguna perpustakaan')

@section('header-actions')
<a href="{{ route('laporan.export.user') }}" class="btn btn-success">
    <i class="fas fa-file-pdf"></i>
    Export PDF
</a>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-teal-100 rounded-xl flex items-center justify-center text-teal-500">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ $stats['totalUser'] }}</p>
                    <p class="text-slate-500 text-sm">Total User</p>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center text-red-500">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ $stats['administrator'] }}</p>
                    <p class="text-slate-500 text-sm">Administrator</p>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center text-amber-500">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ $stats['petugas'] }}</p>
                    <p class="text-slate-500 text-sm">Petugas</p>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-500">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ $stats['peminjam'] }}</p>
                    <p class="text-slate-500 text-sm">Peminjam</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Most Active -->
        <div class="card">
            <div class="card-header">
                <h3 class="font-semibold text-slate-800">
                    <i class="fas fa-star text-amber-500 mr-2"></i>
                    Peminjam Teraktif
                </h3>
            </div>
            <div class="card-body">
                @if($activeBorrowers->count() > 0)
                <div class="space-y-4">
                    @foreach($activeBorrowers as $index => $user)
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-teal-500 to-emerald-500 rounded-full flex items-center justify-center text-white font-semibold flex-shrink-0">
                            {{ strtoupper(substr($user->NamaLengkap, 0, 1)) }}
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-slate-800">{{ $user->NamaLengkap }}</p>
                            <p class="text-sm text-slate-500">{{ '@' . $user->Username }}</p>
                        </div>
                        <span class="badge badge-primary">{{ $user->peminjaman_count }} pinjaman</span>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-8 text-slate-500">
                    <i class="fas fa-users text-4xl text-slate-300 mb-3"></i>
                    <p>Belum ada data peminjaman</p>
                </div>
                @endif
            </div>
        </div>

        <!-- All Users -->
        <div class="card">
            <div class="card-header">
                <h3 class="text-lg font-semibold text-slate-800">
                    <i class="fas fa-list text-teal-500 mr-2"></i>
                    Semua User
                </h3>
            </div>
            <div class="table-container max-h-96 overflow-y-auto">
                <table class="table-modern">
                    <thead class="sticky top-0">
                        <tr>
                            <th>User</th>
                            <th>Role</th>
                            <th>Pinjam</th>
                            <th>Aktif</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>
                                <p class="font-medium text-slate-800">{{ $user->NamaLengkap }}</p>
                                <p class="text-xs text-slate-500">{{ '@' . $user->Username }}</p>
                            </td>
                            <td>
                                @if($user->Role == 'administrator')
                                    <span class="badge badge-danger">Admin</span>
                                @elseif($user->Role == 'petugas')
                                    <span class="badge badge-warning">Petugas</span>
                                @else
                                    <span class="badge badge-primary">Peminjam</span>
                                @endif
                            </td>
                            <td class="text-slate-600">{{ $user->peminjaman_count }}</td>
                            <td>
                                <span class="badge {{ $user->active_loans > 0 ? 'badge-warning' : 'badge-success' }}">
                                    {{ $user->active_loans }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
