<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bukti Peminjaman - {{ $peminjaman->PeminjamanID }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #4f46e5;
            margin-bottom: 30px;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #4f46e5;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0 0;
            color: #666;
            font-size: 14px;
        }
        .info-section {
            margin-bottom: 30px;
        }
        .info-grid {
            width: 100%;
            border-collapse: collapse;
        }
        .info-grid td {
            padding: 8px 0;
            vertical-align: top;
        }
        .info-label {
            width: 150px;
            font-weight: bold;
            color: #666;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-dipinjam { bg-color: #dbeafe; color: #1e40af; }
        .status-dikembalikan { bg-color: #dcfce7; color: #166534; }
        .status-terlambat { bg-color: #fee2e2; color: #991b1b; }
        
        .book-card {
            background-color: #f8fafc;
            border-radius: 12px;
            padding: 20px;
            margin-top: 20px;
            border: 1px solid #e2e8f0;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 20px;
        }
        .qr-placeholder {
            margin-top: 30px;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>BUKTI PEMINJAMAN BUKU</h1>
        <p>Sistem Informasi Perpustakaan Digital</p>
    </div>

    <div class="info-section">
        <table class="info-grid">
            <tr>
                <td class="info-label">ID Peminjaman</td>
                <td>: <strong>#{{ str_pad($peminjaman->PeminjamanID, 5, '0', STR_PAD_LEFT) }}</strong></td>
            </tr>
            <tr>
                <td class="info-label">Nama Peminjam</td>
                <td>: {{ $peminjaman->user->NamaLengkap }}</td>
            </tr>
            <tr>
                <td class="info-label">Email</td>
                <td>: {{ $peminjaman->user->Email }}</td>
            </tr>
            <tr>
                <td class="info-label">Status</td>
                <td>: 
                    <span class="status-badge" style="background-color: {{ $peminjaman->StatusPeminjaman == 'dikembalikan' ? '#dcfce7' : ($peminjaman->isDue() ? '#fee2e2' : '#dbeafe') }}; color: {{ $peminjaman->StatusPeminjaman == 'dikembalikan' ? '#166534' : ($peminjaman->isDue() ? '#991b1b' : '#1e40af') }};">
                        {{ ucfirst($peminjaman->StatusPeminjaman) }}
                    </span>
                </td>
            </tr>
        </table>
    </div>

    <div class="book-card">
        <h3 style="margin-top: 0; color: #4f46e5;">Detail Buku</h3>
        <table class="info-grid">
            <tr>
                <td class="info-label">Judul Buku</td>
                <td>: {{ $peminjaman->buku->Judul }}</td>
            </tr>
            <tr>
                <td class="info-label">Penulis</td>
                <td>: {{ $peminjaman->buku->Penulis }}</td>
            </tr>
            <tr>
                <td class="info-label">Penerbit</td>
                <td>: {{ $peminjaman->buku->Penerbit }}</td>
            </tr>
        </table>
    </div>

    <div class="info-section" style="margin-top: 30px;">
        <table class="info-grid" style="background-color: #f1f5f9; border-radius: 8px; padding: 15px;">
            <tr>
                <td class="info-label">Tanggal Pinjam</td>
                <td>: {{ $peminjaman->TanggalPeminjaman->format('d F Y') }}</td>
            </tr>
            <tr>
                <td class="info-label">Jatuh Tempo</td>
                <td>: {{ $peminjaman->getDueDate()->format('d F Y') }}</td>
            </tr>
            @if($peminjaman->TanggalPengembalian)
            <tr>
                <td class="info-label">Tanggal Kembali</td>
                <td>: {{ $peminjaman->TanggalPengembalian->format('d F Y') }}</td>
            </tr>
            @endif
        </table>
    </div>

    <div class="footer">
        <p>Dokumen ini diterbitkan secara otomatis oleh Sistem Perpustakaan Digital.</p>
        <p>&copy; {{ date('Y') }} Perpustakaan Digital. Semua hak dilindungi undang-undang.</p>
    </div>
</body>
</html>
