<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data Buku</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; line-height: 1.4; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #4f46e5; padding-bottom: 10px; }
        .header h1 { margin: 0; color: #4f46e5; font-size: 18px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f1f5f9; color: #475569; font-weight: bold; }
        .footer { margin-top: 30px; text-align: right; font-size: 10px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN DATA BUKU</h1>
        <p>Perpustakaan Digital - Dicetak pada {{ $date }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th style="width: 40px;">Stok</th>
                <th style="width: 60px;">Dipinjam</th>
            </tr>
        </thead>
        <tbody>
            @foreach($buku as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->Judul }}</td>
                <td>{{ $item->Penulis }}</td>
                <td>{{ $item->Penerbit }}</td>
                <td>{{ $item->TahunTerbit }}</td>
                <td>{{ $item->Stok }}</td>
                <td>{{ $item->peminjaman_count }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">
        <p>Sistem Informasi Perpustakaan Digital</p>
    </div>
</body>
</html>
