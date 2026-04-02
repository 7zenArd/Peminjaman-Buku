<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <h2>Edit Anggota</h2>

    <form method="POST" action="/anggota/update/{{ $user->id }}">
        @csrf
        <input type="text" name="name" value="{{ $user->name }}"><br><br>
        <input type="email" name="email" value="{{ $user->email }}"><br><br>
        <button type="submit">Update</button>
    </form>
</body>

</html>
