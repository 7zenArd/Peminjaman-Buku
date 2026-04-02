<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <h2>Data Buku</h2>
    <a href="/buku/create">Tambah Buku</a>

    <table border="1">
        <tr>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        @foreach($bukus as $buku)
            <tr>
                <td>{{ $buku->judul }}</td>
                <td>{{ $buku->penulis }}</td>
                <td>{{ $buku->stok }}</td>
                <td>
                    <a href="/buku/edit/{{ $buku->id }}">Edit</a>
                    <a href="/buku/delete/{{ $buku->id }}">Hapus</a>
                </td>
            </tr>
        @endforeach
    </table>
</body>

</html>
