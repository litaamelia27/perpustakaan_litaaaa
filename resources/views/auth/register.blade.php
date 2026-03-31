<!DOCTYPE html>
<html>
<head>
    <title>Register Perpustakaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: Arial; background: #f0f2f5; margin:0; }
        .card { background: white; padding: 30px; border-radius: 10px; max-width: 400px; margin: 50px auto; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        input, select { width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #ccc; }
        button { width: 100%; padding: 12px; border:none; border-radius: 5px; background: #28a745; color: white; font-size: 16px; cursor: pointer; }
        button:hover { background: #218838; }
        .text-center { text-align: center; margin-top: 10px; }
        a { color: #007bff; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .error { color: red; margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="card">
    <h2 class="text-center">Daftar Perpustakaan</h2>

    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('register.submit') }}">
        @csrf
        <input type="text" name="NamaLengkap" placeholder="Nama Lengkap" required>
        <input type="text" name="Username" placeholder="Username" required>
        <input type="email" name="Email" placeholder="Email" required>
        <input type="password" name="Password" placeholder="Password" required>
        <input type="password" name="Password_confirmation" placeholder="Konfirmasi Password" required>

        <select name="Role" class="form-control">
    <option value="">-- Pilih Role --</option>
    <option value="admin">Admin</option>
    <option value="petugas">Petugas</option> <!-- Tambahan -->
    <option value="peminjam">Peminjam</option>
</select>

        <button type="submit">Daftar</button>
    </form>

    <p class="text-center">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
</div>

</body>
</html>
