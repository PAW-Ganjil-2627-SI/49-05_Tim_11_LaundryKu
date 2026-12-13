<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Wilayah Layanan - LaundryKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pelanggan.css') }}">
</head>
<body>
<nav class="navbar">
    <div class="nav-wrap">
        <a class="brand" href="{{ route('home') }}">LaundryKu</a>
        <div class="nav-links">
            <a href="{{ route('home') }}">Layanan</a>
            <a href="{{ route('biodata.daftar') }}">Data Pelanggan</a>
            <a class="active" href="{{ route('wilayah.index') }}">Wilayah Layanan</a>
        </div>
    </div>
</nav>
<main class="page">
    <header class="page-head">
        <div>
            <div class="eyebrow">Informasi Area</div>
            <h1>Wilayah Layanan Antar-Jemput</h1>
            <p class="sub">Daftar kota dan kabupaten yang termasuk wilayah Provinsi {{ $provinsi }}.</p>
        </div>
        <a class="btn btn-primary" href="{{ url()->previous() }}">Kembali</a>
    </header>
    <section class="panel">
        @if (!empty($error))
            <div class="alert alert-danger">{{ $error }}</div>
        @endif
        <div class="table-wrap">
            <table>
                <thead><tr><th>No</th><th>Kode Wilayah</th><th>Nama Kota/Kabupaten</th></tr></thead>
                <tbody>
                @forelse ($daftarWilayah as $item)
                    <tr><td>{{ $loop->iteration }}</td><td class="num">{{ $item['id'] }}</td><td>{{ $item['name'] }}</td></tr>
                @empty
                    <tr><td colspan="3" class="empty">Data wilayah belum tersedia.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <p class="footer-note">Sumber data wilayah: API Wilayah Indonesia.</p>
    </section>
</main>
</body>
</html>
