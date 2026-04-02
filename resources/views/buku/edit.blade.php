<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <h2>Edit Buku</h2>

    <form method="POST" action="/buku/update/{{ $buku->id }}">
        @csrf
        <input type="text" name="judul" value="{{ $buku->judul }}"><br><br>
        <input type="text" name="penulis" value="{{ $buku->penulis }}"><br><br>
        <input type="number" name="stok" value="{{ $buku->stok }}"><br><br>
        <button type="submit">Update</button>
    </form>
</body>

</html>
