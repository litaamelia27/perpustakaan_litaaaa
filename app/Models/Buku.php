<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';
    protected $primaryKey = 'BukuID';

    protected $fillable = [
        'Judul',
        'Penulis',
        'Penerbit',
        'TahunTerbit',
        'Cover',
        'Deskripsi',
        'Stok',
    ];

    // Relationships
    public function kategori()
    {
        return $this->belongsToMany(KategoriBuku::class, 'kategoribuku_relasi', 'BukuID', 'KategoriID');
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'BukuID', 'BukuID');
    }

    public function koleksiPribadi()
    {
        return $this->hasMany(KoleksiPribadi::class, 'BukuID', 'BukuID');
    }

    public function ulasan()
    {
        return $this->hasMany(UlasanBuku::class, 'BukuID', 'BukuID');
    }

    // Helpers
    public function getAverageRating(): float
    {
        return $this->ulasan()->avg('Rating') ?? 0;
    }

    public function isAvailable(): bool
    {
        $dipinjam = $this->peminjaman()
            ->whereIn('StatusPeminjaman', ['dipinjam', 'menunggu_persetujuan', 'menunggu_pengembalian'])
            ->count();
        return ($this->Stok - $dipinjam) > 0;
    }

    public function getAvailableStock(): int
    {
        $dipinjam = $this->peminjaman()
            ->whereIn('StatusPeminjaman', ['dipinjam', 'menunggu_persetujuan', 'menunggu_pengembalian'])
            ->count();
        return max(0, $this->Stok - $dipinjam);
    }
}
