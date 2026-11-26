<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Wilayah Layanan Laundry</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>
<body>
    <main class="table">
        <section class="table_header">
            <div>
                <h1>Wilayah Layanan Antar-Jemput Laundry</h1>
                <p>Provinsi: {{ $provinsi }}</p>
            </div>
            <a href="{{ route('biodata.daftar') }}" class="btn-tambah">Kembali ke Daftar</a>
        </section>

        <section class="table_body">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Kota/Kabupaten</th>
                        <th>Nama Wilayah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($daftarWilayah as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item['id'] }}</td>
                        <td>{{ $item['name'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>