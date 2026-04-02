<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <h2>Data Anggota</h2>
    <a href="/anggota/create">Tambah Anggota</a>

    <table border="1">
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>

        @foreach($users as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>
                    <a href="/anggota/edit/{{ $u->id }}">Edit</a>
                    <a href="/anggota/delete/{{ $u->id }}">Hapus</a>
                </td>
            </tr>
        @endforeach
    </table>
</body>

</html>
