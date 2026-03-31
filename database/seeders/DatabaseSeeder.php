<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'Username' => 'admin',
            'Password' => Hash::make('admin123'),
            'Email' => 'admin@perpustakaan.com',
            'NamaLengkap' => 'Administrator',
            'Alamat' => 'Jl. Perpustakaan No. 1',
            'Role' => 'administrator',
        ]);

        // Create Petugas User
        User::create([
            'Username' => 'petugas',
            'Password' => Hash::make('petugas123'),
            'Email' => 'petugas@perpustakaan.com',
            'NamaLengkap' => 'Petugas Perpustakaan',
            'Alamat' => 'Jl. Perpustakaan No. 2',
            'Role' => 'petugas',
        ]);

        // Create Peminjam User
        User::create([
            'Username' => 'peminjam',
            'Password' => Hash::make('peminjam123'),
            'Email' => 'peminjam@perpustakaan.com',
            'NamaLengkap' => 'Pengguna Perpustakaan',
            'Alamat' => 'Jl. Pembaca No. 1',
            'Role' => 'peminjam',
        ]);

        // Create Categories
        $kategori = [
            'Fiksi',
            'Non-Fiksi',
            'Sains',
            'Teknologi',
            'Sejarah',
            'Biografi',
            'Novel',
            'Komik',
            'Pendidikan',
            'Agama',
        ];

        foreach ($kategori as $nama) {
            KategoriBuku::create(['NamaKategori' => $nama]);
        }

        // Create Sample Books
        $books = [
            [
                'Judul' => 'Laskar Pelangi',
                'Penulis' => 'Andrea Hirata',
                'Penerbit' => 'Bentang Pustaka',
                'TahunTerbit' => 2005,
                'Deskripsi' => 'Kisah inspiratif tentang 10 anak dari Belitung yang berjuang untuk mendapatkan pendidikan.',
                'Stok' => 5,
                'kategori' => [1, 7] // Fiksi, Novel
            ],
            [
                'Judul' => 'Sapiens: A Brief History of Humankind',
                'Penulis' => 'Yuval Noah Harari',
                'Penerbit' => 'Harper',
                'TahunTerbit' => 2011,
                'Deskripsi' => 'Perjalanan manusia dari zaman prasejarah hingga era modern.',
                'Stok' => 3,
                'kategori' => [2, 5] // Non-Fiksi, Sejarah
            ],
            [
                'Judul' => 'Bumi Manusia',
                'Penulis' => 'Pramoedya Ananta Toer',
                'Penerbit' => 'Hasta Mitra',
                'TahunTerbit' => 1980,
                'Deskripsi' => 'Novel pertama dari Tetralogi Buru yang mengisahkan kehidupan di era kolonial.',
                'Stok' => 4,
                'kategori' => [1, 7, 5] // Fiksi, Novel, Sejarah
            ],
            [
                'Judul' => 'Clean Code',
                'Penulis' => 'Robert C. Martin',
                'Penerbit' => 'Prentice Hall',
                'TahunTerbit' => 2008,
                'Deskripsi' => 'Panduan menulis kode yang bersih, mudah dibaca, dan mudah di-maintain.',
                'Stok' => 2,
                'kategori' => [4, 9] // Teknologi, Pendidikan
            ],
            [
                'Judul' => 'A Brief History of Time',
                'Penulis' => 'Stephen Hawking',
                'Penerbit' => 'Bantam Dell',
                'TahunTerbit' => 1988,
                'Deskripsi' => 'Penjelasan tentang kosmologi untuk pembaca awam.',
                'Stok' => 3,
                'kategori' => [3, 2] // Sains, Non-Fiksi
            ],
            [
                'Judul' => 'Steve Jobs',
                'Penulis' => 'Walter Isaacson',
                'Penerbit' => 'Simon & Schuster',
                'TahunTerbit' => 2011,
                'Deskripsi' => 'Biografi resmi pendiri Apple yang mengubah dunia teknologi.',
                'Stok' => 2,
                'kategori' => [6, 2, 4] // Biografi, Non-Fiksi, Teknologi
            ],
            [
                'Judul' => 'Atomic Habits',
                'Penulis' => 'James Clear',
                'Penerbit' => 'Avery',
                'TahunTerbit' => 2018,
                'Deskripsi' => 'Cara membangun kebiasaan baik dan menghilangkan kebiasaan buruk.',
                'Stok' => 5,
                'kategori' => [2, 9] // Non-Fiksi, Pendidikan
            ],
            [
                'Judul' => 'The Subtle Art of Not Giving a F*ck',
                'Penulis' => 'Mark Manson',
                'Penerbit' => 'HarperOne',
                'TahunTerbit' => 2016,
                'Deskripsi' => 'Pendekatan kontra-intuitif untuk menjalani kehidupan yang baik.',
                'Stok' => 4,
                'kategori' => [2] // Non-Fiksi
            ],
        ];

        foreach ($books as $bookData) {
            $kategoriIds = $bookData['kategori'];
            unset($bookData['kategori']);
            
            $buku = Buku::create($bookData);
            $buku->kategori()->attach($kategoriIds);
        }
    }
}
