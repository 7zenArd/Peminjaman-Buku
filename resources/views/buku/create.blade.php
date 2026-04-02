<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <h2>Tambah Buku</h2>

    <form method="POST" action="/buku/store">
        @csrf
        <input type="text" name="judul" placeholder="Judul"><br><br>
        <input type="text" name="penulis" placeholder="Penulis"><br><br>
        <input type="number" name="stok" placeholder="Stok"><br><br>
        <button type="submit">Simpan</button>
    </form>
</body>

</html>
