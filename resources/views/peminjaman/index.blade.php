<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Buku</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <h2>Peminjaman Buku</h2>

    <h3>Daftar Buku</h3>

    <table>
        <tr>
            <th>Judul Buku</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        @foreach($bukus as $buku)
            <tr>
                <td>{{ $buku->judul }}</td>
                <td>{{ $buku->stok }}</td>
                <td>
                    <form method="POST" action="/pinjam">
                        @csrf
                        <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                        <button type="submit">Pinjam</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>

    <hr class="divider">

    <h3>Buku Yang Dipinjam</h3>

    <table>
        <tr>
            <th>Judul Buku</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        @foreach($peminjamen as $p)
            <tr>
                <td>{{ $p->buku->judul }}</td>
                <td><span
                        class="badge {{ $p->status == 'dipinjam' ? 'status-dipinjam' : 'status-kembali' }}">{{ ucfirst($p->status) }}</span>
                </td>
                <td>
                    @if($p->status == 'dipinjam')
                        <form method="POST" action="/kembali/{{ $p->id }}">
                            @csrf
                            <button type="submit" class="btn-kembali">Kembalikan</button>
                        </form>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
</body>

</html>
