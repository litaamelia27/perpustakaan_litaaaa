<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';
    protected $primaryKey = 'PeminjamanID';

    protected $fillable = [
        'UserID',
        'BukuID',
        'TanggalPeminjaman',
        'TanggalPengembalian',
        'StatusPeminjaman',
    ];

    protected $casts = [
        'TanggalPeminjaman' => 'date',
        'TanggalPengembalian' => 'date',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'BukuID', 'BukuID');
    }

    // Helpers
    public function isDue(): bool
    {
        if (!in_array($this->StatusPeminjaman, ['dipinjam', 'menunggu_pengembalian'])) {
            return false;
        }
        
        $dueDate = $this->TanggalPeminjaman->addDays(14); // 14 hari masa pinjam
        return now()->greaterThan($dueDate);
    }

    public function getDueDate()
    {
        return $this->TanggalPeminjaman->addDays(14);
    }

    public function getDaysRemaining(): int
    {
        if (!in_array($this->StatusPeminjaman, ['dipinjam', 'menunggu_pengembalian'])) {
            return 0;
        }
        
        $dueDate = $this->getDueDate();
        return max(0, now()->diffInDays($dueDate, false));
    }
}
