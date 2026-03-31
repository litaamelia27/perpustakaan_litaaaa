<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Peminjam</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: Arial;
            margin: 0;
            background: #f4f6f9;
        }
        .navbar {
            background: #28a745;
            color: white;
            padding: 15px;
        }
        .container {
            padding: 30px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        a.logout {
            float: right;
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="navbar">
    Dashboard Peminjam
    <a href="{{ route('logout') }}" class="logout">Logout</a>
</div>

<div class="container">
    <div class="card">
        <h2>Selamat Datang 👋</h2>
        <p>Silakan memilih buku yang ingin dipinjam.</p>

        <ul>
            <li>Lihat Daftar Buku</li>
            <li>Riwayat Peminjaman</li>
        </ul>
    </div>
</div>

</body>
</html>
