@extends('layouts.app')

@section('title', 'Laporan Peminjaman')
@section('subtitle', 'Statistik dan data peminjaman buku')

@section('header-actions')
<a href="{{ route('laporan.export.peminjaman', request()->query()) }}" class="btn btn-success">
    <i class="fas fa-file-pdf"></i>
    Export PDF
</a>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Filter -->
    <div class="card">
        <div class="card-body">
            <form action="{{ route('laporan.peminjaman') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                <div>
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Status</label>
                    <select name="status" class="form-input">
                        <option value="">Semua Status</option>
                        <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i>
                        Terapkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-teal-100 rounded-xl flex items-center justify-center text-teal-500">
                    <i class="fas fa-list"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ $stats['total'] }}</p>
                    <p class="text-slate-500 text-sm">Total</p>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-blue-500">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ $stats['dipinjam'] }}</p>
                    <p class="text-slate-500 text-sm">Dipinjam</p>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-500">
                    <i class="fas fa-check"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ $stats['dikembalikan'] }}</p>
                    <p class="text-slate-500 text-sm">Dikembalikan</p>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center text-red-500">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ $stats['terlambat'] }}</p>
                    <p class="text-slate-500 text-sm">Terlambat</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart -->
    <div class="card">
        <div class="card-header">
            <h3 class="text-lg font-semibold text-slate-800">
                <i class="fas fa-chart-line text-teal-500 mr-2"></i>
                Grafik Peminjaman
            </h3>
        </div>
        <div class="card-body">
            <canvas id="peminjamanChart" height="100"></canvas>
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-header">
            <h3 class="text-lg font-semibold text-slate-800">
                <i class="fas fa-table text-teal-500 mr-2"></i>
                Data Peminjaman
            </h3>
        </div>
        <div class="table-container">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Peminjam</th>
                        <th>Buku</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $index => $item)
                    <tr>
                        <td class="text-slate-500">{{ $index + 1 }}</td>
                        <td>{{ $item->TanggalPeminjaman->format('d M Y') }}</td>
                        <td>{{ $item->TanggalPengembalian ? $item->TanggalPengembalian->format('d M Y') : '-' }}</td>
                        <td>{{ $item->user->NamaLengkap }}</td>
                        <td>{{ Str::limit($item->buku->Judul, 40) }}</td>
                        <td>
                            @if($item->StatusPeminjaman == 'dipinjam')
                                <span class="badge badge-primary">Dipinjam</span>
                            @elseif($item->StatusPeminjaman == 'dikembalikan')
                                <span class="badge badge-success">Dikembalikan</span>
                            @else
                                <span class="badge badge-danger">Terlambat</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-8 text-slate-500">Tidak ada data peminjaman</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('peminjamanChart').getContext('2d');
const chartData = @json($chartData);

new Chart(ctx, {
    type: 'line',
    data: {
        labels: Object.keys(chartData),
        datasets: [{
            label: 'Jumlah Peminjaman',
            data: Object.values(chartData),
            borderColor: '#6366f1',
            backgroundColor: 'rgba(99, 102, 241, 0.1)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});
</script>
@endpush
@endsection
