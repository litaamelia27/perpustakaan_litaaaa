@extends('layouts.app')

@section('title', 'Data Peminjaman')
@section('subtitle', 'Kelola peminjaman buku perpustakaan')

@section('header-actions')
@if(auth()->user()->canManageBooks())
<a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
    <i class="fas fa-plus"></i>
    Tambah Peminjaman
</a>
@endif
@endsection

@section('content')
<div class="space-y-6">
    <!-- Filter -->
    <div class="card">
        <div class="card-body">
            <form action="{{ route('peminjaman.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1 relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                        <i class="fas fa-search"></i>
                    </span>
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}"
                        class="form-input pl-12" 
                        placeholder="Cari judul buku atau nama peminjam..."
                    >
                </div>
                <select name="status" class="form-input md:w-48">
                    <option value="">Semua Status</option>
                    <option value="menunggu_persetujuan" {{ request('status') == 'menunggu_persetujuan' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                    <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="menunggu_pengembalian" {{ request('status') == 'menunggu_pengembalian' ? 'selected' : '' }}>Menunggu Pengembalian</option>
                    <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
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
                        <th>Buku</th>
                        @if(auth()->user()->canManageBooks())
                        <th>Peminjam</th>
                        @endif
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $index => $item)
                    <tr>
                        <td class="text-slate-500">{{ $peminjaman->firstItem() + $index }}</td>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-16 bg-gradient-to-br from-teal-500 to-emerald-500 rounded-lg flex items-center justify-center overflow-hidden flex-shrink-0">
                                    @if($item->buku->Cover)
                                        <img src="{{ Storage::url($item->buku->Cover) }}" alt="" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <i class="fas fa-swatchbook text-white/50"></i>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-800">{{ Str::limit($item->buku->Judul, 30) }}</p>
                                    <p class="text-sm text-slate-500">{{ $item->buku->Penulis }}</p>
                                </div>
                            </div>
                        </td>
                        @if(auth()->user()->canManageBooks())
                        <td>
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-gradient-to-br from-slate-400 to-slate-500 rounded-full flex items-center justify-center text-white text-xs font-semibold">
                                    {{ strtoupper(substr($item->user->NamaLengkap, 0, 1)) }}
                                </div>
                                <span class="text-slate-700">{{ $item->user->NamaLengkap }}</span>
                            </div>
                        </td>
                        @endif
                        <td class="text-slate-600">{{ $item->TanggalPeminjaman->format('d M Y') }}</td>
                        <td class="text-slate-600">{{ $item->getDueDate()->format('d M Y') }}</td>
                        <td class="text-slate-600">
                            {{ $item->TanggalPengembalian ? $item->TanggalPengembalian->format('d M Y') : '-' }}
                        </td>
                        <td>
                            @if($item->StatusPeminjaman == 'dipinjam')
                                @if($item->isDue())
                                    <span class="badge badge-danger">Terlambat</span>
                                @else
                                    <span class="badge badge-primary">Dipinjam</span>
                                @endif
                            @elseif($item->StatusPeminjaman == 'dikembalikan')
                                <span class="badge badge-success">Dikembalikan</span>
                            @elseif($item->StatusPeminjaman == 'menunggu_persetujuan')
                                <span class="badge badge-warning text-yellow-800 bg-yellow-100">Menunggu Persetujuan</span>
                            @elseif($item->StatusPeminjaman == 'menunggu_pengembalian')
                                <span class="badge badge-info text-blue-800 bg-blue-100">Menunggu Pengembalian</span>
                            @elseif($item->StatusPeminjaman == 'ditolak')
                                <span class="badge badge-danger">Ditolak</span>
                            @else
                                <span class="badge badge-danger">{{ ucfirst($item->StatusPeminjaman) }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                @if(auth()->user()->canManageBooks())
                                    @if($item->StatusPeminjaman == 'menunggu_persetujuan' && request('status') == 'menunggu_persetujuan')
                                        <button type="button" class="btn btn-info btn-sm" title="Cek Peminjam" onclick="showBorrowerDetails({{ json_encode([
                                            'NamaLengkap' => $item->user->NamaLengkap,
                                            'Username' => $item->user->Username,
                                            'Email' => $item->user->Email,
                                            'Alamat' => $item->user->Alamat,
                                            'Buku' => $item->buku->Judul,
                                            'TglPengajuan' => $item->TanggalPeminjaman->format('d M Y')
                                        ]) }})">
                                            <i class="fas fa-user-check"></i>
                                        </button>
                                        <form action="{{ route('peminjaman.approveBorrow', $item) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm" title="Setujui" onclick="return confirm('Setujui pengajuan peminjaman ini?')">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('peminjaman.rejectBorrow', $item) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm" title="Tolak" onclick="return confirm('Tolak pengajuan peminjaman ini?')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    @elseif(($item->StatusPeminjaman == 'menunggu_pengembalian' || $item->StatusPeminjaman == 'dipinjam') && request('status') == 'menunggu_pengembalian')
                                        <form action="{{ route('peminjaman.return', $item) }}" method="POST" onsubmit="return confirm('Konfirmasi pengembalian buku?')">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm" title="Konfirmasi Pengembalian">
                                                <i class="fas fa-check-double"></i>
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    @if($item->StatusPeminjaman == 'dipinjam')
                                        <form action="{{ route('peminjaman.requestReturnUser', $item) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="btn btn-warning btn-sm" title="Ajukan Pengembalian" onclick="return confirm('Ajukan pengembalian buku ini?')">
                                                <i class="fas fa-undo"></i>
                                            </button>
                                        </form>
                                    @endif
                                @endif
                                <a href="{{ route('peminjaman.show', $item) }}" class="btn btn-secondary btn-sm" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(!auth()->user()->canManageBooks() && in_array($item->StatusPeminjaman, ['dipinjam', 'menunggu_pengembalian', 'dikembalikan', 'terlambat']))
                                    <a href="{{ route('peminjaman.print', $item) }}" target="_blank" class="btn btn-info btn-sm" title="Cetak Bukti">
                                        <i class="fas fa-print"></i>
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->canManageBooks() ? 8 : 7 }}" class="text-center py-12">
                            <i class="fas fa-hand-holding text-4xl text-slate-300 mb-3"></i>
                            <p class="text-slate-500">Tidak ada data peminjaman</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($peminjaman->hasPages())
        <div class="px-6 py-4 border-t border-slate-200">
            {{ $peminjaman->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function showBorrowerDetails(data) {
        Swal.fire({
            title: 'Detail Pengajuan Peminjaman',
            html: `
                <div class="text-left space-y-3 mt-4">
                    <p><strong>Nama Peminjam:</strong> ${data.NamaLengkap}</p>
                    <p><strong>Username:</strong> ${data.Username}</p>
                    <p><strong>Email:</strong> ${data.Email}</p>
                    <p><strong>Alamat:</strong> ${data.Alamat}</p>
                    <hr class="my-3">
                    <p><strong>Buku yang diajukan:</strong> ${data.Buku}</p>
                    <p><strong>Tanggal Pengajuan:</strong> ${data.TglPengajuan}</p>
                </div>
            `,
            icon: 'info',
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#4f46e5'
        });
    }
</script>
@endpush
@endsection
