<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'UserID';

    protected $fillable = [
        'Username',
        'Password',
        'Email',
        'NamaLengkap',
        'Alamat',
        'Role',
    ];

    protected $hidden = [
        'Password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'Password' => 'hashed',
        ];
    }

    public function getAuthPassword()
    {
        return $this->Password;
    }

    // Relationships
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'UserID', 'UserID');
    }

    public function koleksiPribadi()
    {
        return $this->hasMany(KoleksiPribadi::class, 'UserID', 'UserID');
    }

    public function ulasan()
    {
        return $this->hasMany(UlasanBuku::class, 'UserID', 'UserID');
    }

    // Role checks
    public function isAdmin(): bool
    {
        return $this->Role === 'administrator';
    }

    public function isPetugas(): bool
    {
        return $this->Role === 'petugas';
    }

    public function isPeminjam(): bool
    {
        return $this->Role === 'peminjam';
    }

    public function canManageBooks(): bool
    {
        return in_array($this->Role, ['administrator', 'petugas']);
    }

    public function canGenerateReports(): bool
    {
        return in_array($this->Role, ['administrator', 'petugas']);
    }

    public function canManageUsers(): bool
    {
        return $this->Role === 'administrator';
    }

    public function hasReturnedBook($bukuId): bool
    {
        return $this->peminjaman()
            ->where('BukuID', $bukuId)
            ->where('StatusPeminjaman', 'dikembalikan')
            ->exists();
    }
}
