@extends('layouts.app')

@section('title', $buku->Judul)
@section('subtitle', 'Detail Buku')

@section('header-actions')
<a href="{{ route('buku.index') }}" class="btn btn-secondary">
    <i class="fas fa-arrow-left"></i>
    Kembali
</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Cover & Actions -->
    <div class="lg:col-span-1">
        <div class="card p-6 sticky top-24">
            <div class="md:w-1/3 lg:w-1/4">
            <!-- Book Cover -->
            <div class="aspect-[3/4] bg-gradient-to-br from-teal-500 via-emerald-500 to-cyan-500 rounded-xl overflow-hidden mb-6 shadow-lg">
                @if($buku->Cover)
                    <img src="{{ Storage::url($buku->Cover) }}" alt="{{ $buku->Judul }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-book text-8xl text-white/30"></i>
                    </div>
                @endif
            </div>
            </div>

            <!-- Availability Badge -->
            <div class="text-center mb-6">
                @if($buku->isAvailable())
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-100 text-emerald-600 rounded-full font-semibold">
                        <i class="fas fa-check-circle"></i>
                        Tersedia ({{ $buku->getAvailableStock() }} dari {{ $buku->Stok }})
                    </span>
                @else
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-red-100 text-red-600 rounded-full font-semibold">
                        <i class="fas fa-times-circle"></i>
                        Tidak Tersedia
                    </span>
                @endif
            </div>

            <!-- Actions -->
            <div class="space-y-3">
                @if(auth()->user()->isPeminjam())
                    @if($buku->isAvailable())
                    <form action="{{ route('peminjaman.store.user') }}" method="POST">
                        @csrf
                        <input type="hidden" name="BukuID" value="{{ $buku->BukuID }}">
                        <button type="submit" class="btn btn-primary w-full py-4">
                            <i class="fas fa-hand-holding"></i>
                            Pinjam Buku Ini
                        </button>
                    </form>
                    @endif

                    <form action="{{ route('koleksi.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="BukuID" value="{{ $buku->BukuID }}">
                        <button type="submit" class="btn btn-secondary w-full">
                            <i class="fas fa-heart"></i>
                            Tambah ke Koleksi
                        </button>
                    </form>
                @endif

                @if(auth()->user()->canManageBooks())
                    <a href="{{ route('buku.edit', $buku) }}" class="btn btn-warning w-full">
                        <i class="fas fa-edit"></i>
                        Edit Buku
                    </a>
                    <form action="{{ route('buku.destroy', $buku) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-full">
                            <i class="fas fa-trash"></i>
                            Hapus Buku
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <!-- Book Details -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Main Info -->
        <div class="card">
            <div class="card-body">
                <div class="flex flex-wrap gap-2 mb-4">
                    @foreach($buku->kategori as $kat)
                        <span class="badge badge-primary">{{ $kat->NamaKategori }}</span>
                    @endforeach
                </div>
                
                <h1 class="text-3xl font-bold text-slate-800 mb-2">{{ $buku->Judul }}</h1>
                <p class="text-lg text-slate-600 mb-6">oleh <span class="font-semibold">{{ $buku->Penulis }}</span></p>

                <!-- Rating -->
                <div class="flex items-center gap-4 mb-6 pb-6 border-b border-slate-200">
                    <div class="flex items-center gap-1">
                        @php $rating = $buku->getAverageRating(); @endphp
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star text-xl {{ $i <= $rating ? 'text-amber-500' : 'text-slate-300' }}"></i>
                        @endfor
                    </div>
                    <span class="text-slate-600">
                        {{ number_format($rating, 1) }} dari 5
                        <span class="text-slate-400">({{ $buku->ulasan->count() }} ulasan)</span>
                    </span>
                </div>

                <!-- Details Grid -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div>
                        <p class="text-slate-500 text-sm">Penerbit</p>
                        <p class="font-semibold text-slate-800">{{ $buku->Penerbit }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500 text-sm">Tahun Terbit</p>
                        <p class="font-semibold text-slate-800">{{ $buku->TahunTerbit }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500 text-sm">Total Stok</p>
                        <p class="font-semibold text-slate-800">{{ $buku->Stok }} eksemplar</p>
                    </div>
                    <div>
                        <p class="text-slate-500 text-sm">Dipinjam</p>
                        <p class="font-semibold text-slate-800">{{ $buku->Stok - $buku->getAvailableStock() }} kali</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Description -->
        @if($buku->Deskripsi)
        <div class="card">
            <div class="card-header">
                <h3 class="text-lg font-semibold text-slate-800 mb-4 flex items-center">
                    <i class="fas fa-align-left text-teal-500 mr-2"></i>
                    Sinopsiskripsi
                </h3>
            </div>
            <div class="card-body">
                <p class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $buku->Deskripsi }}</p>
            </div>
        </div>
        @endif

        <!-- Reviews -->
        <div class="card">
            <div class="card-header">
                <h3 class="text-lg font-semibold text-slate-800 flex items-center">
                    <i class="fas fa-comments text-teal-500 mr-2"></i>
                    Ulasan Pembaca ({{ $buku->ulasan()->count() }})
                </h3>
            </div>
            <div class="card-body">
                <!-- Add Review Form -->
                @if(auth()->user()->hasReturnedBook($buku->BukuID))
                <form action="{{ route('ulasan.store', $buku) }}" method="POST" class="mb-8 pb-8 border-b border-slate-200">
                    @csrf
                    <div class="flex items-start gap-4 p-4 bg-slate-50 rounded-xl">
                        <div class="w-12 h-12 bg-gradient-to-br from-teal-500 to-emerald-500 rounded-full flex items-center justify-center text-white font-semibold flex-shrink-0">
                            {{ strtoupper(substr(auth()->user()->NamaLengkap, 0, 1)) }}
                        </div>
                        <div class="flex-1 space-y-4">
                            <div>
                                <label class="form-label">Rating</label>
                                <div class="flex gap-2" id="rating-container">
                                    @for($i = 1; $i <= 5; $i++)
                                    <button type="button" onclick="setRating({{ $i }})" class="text-2xl text-slate-300 hover:text-amber-500 transition-colors rating-star" data-rating="{{ $i }}">
                                        <i class="fas fa-star"></i>
                                    </button>
                                    @endfor
                                </div>
                                <input type="hidden" name="Rating" id="rating-input" value="5">
                            </div>
                            <div>
                                <textarea name="Ulasan" rows="3" class="form-input" placeholder="Tulis ulasan Anda..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i>
                                Kirim Ulasan
                            </button>
                        </div>
                    </div>
                </form>
                @else
                <div class="mb-8 p-6 bg-slate-50 rounded-2xl border border-dashed border-slate-300 text-center">
                    <div class="w-12 h-12 bg-slate-200 rounded-full flex items-center justify-center mx-auto mb-3 text-slate-400">
                        <i class="fas fa-lock"></i>
                    </div>
                    <p class="text-slate-600 font-medium">Ulasan Dikunci</p>
                    <p class="text-slate-500 text-sm mt-1">Anda harus meminjam dan mengembalikan buku ini untuk memberikan ulasan.</p>
                </div>
                @endif

                <!-- Reviews List -->
                @if($buku->ulasan->count() > 0)
                <div class="space-y-6">
                    @foreach($buku->ulasan as $ulasan)
                    <div class="flex gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-slate-400 to-slate-500 rounded-full flex items-center justify-center text-white font-semibold flex-shrink-0">
                            {{ strtoupper(substr($ulasan->user->NamaLengkap, 0, 1)) }}
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-2">
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $ulasan->user->NamaLengkap }}</p>
                                    <div class="flex items-center gap-1 mt-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star text-sm {{ $i <= $ulasan->Rating ? 'text-amber-500' : 'text-slate-300' }}"></i>
                                        @endfor
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-slate-400 text-sm">{{ $ulasan->created_at->diffForHumans() }}</span>
                                    @if($ulasan->UserID === auth()->id() || auth()->user()->isAdmin())
                                    <form action="{{ route('ulasan.destroy', $ulasan) }}" method="POST" onsubmit="return confirm('Hapus ulasan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-600">
                                            <i class="fas fa-trash text-sm"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                            <p class="text-slate-600">{{ $ulasan->Ulasan }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-8">
                    <i class="fas fa-comments text-4xl text-slate-300 mb-3"></i>
                    <p class="text-slate-500">Belum ada ulasan. Jadilah yang pertama!</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function setRating(rating) {
    document.getElementById('rating-input').value = rating;
    const stars = document.querySelectorAll('.rating-star');
    stars.forEach((star, index) => {
        if (index < rating) {
            star.classList.remove('text-slate-300');
            star.classList.add('text-amber-500');
        } else {
            star.classList.remove('text-amber-500');
            star.classList.add('text-slate-300');
        }
    });
}

// Set default rating to 5
setRating(5);
</script>
@endsection