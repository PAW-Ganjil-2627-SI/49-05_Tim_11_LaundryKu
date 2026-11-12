<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>403</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>
<body>
    <main class="table" style="padding: 30px; text-align: center;">
        <h1>403</h1>
        <p>{{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses.' }}</p>
        <br>
        <a href="{{ route('biodata.daftar') }}" class="btn-tambah">Kembali</a>
    </main>
</body>
</html>