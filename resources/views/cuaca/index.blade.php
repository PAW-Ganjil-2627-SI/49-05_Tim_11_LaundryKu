<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Info Cuaca Laundry</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <h2 class="fw-bold mb-3">
                Informasi Cuaca Laundry
            </h2>

            <p class="text-muted">
                Prakiraan cuaca untuk membantu aktivitas laundry.
            </p>

            @if ($error)
                <div class="alert alert-danger">
                    {{ $error }}
                </div>
            @else

                <div class="alert alert-info">
                    <strong>Lokasi:</strong>
                    {{ $lokasi['desa'] ?? '-' }},
                    {{ $lokasi['kecamatan'] ?? '-' }},
                    {{ $lokasi['kotkab'] ?? '-' }},
                    {{ $lokasi['provinsi'] ?? '-' }}
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">

                        <thead class="table-dark">
                            <tr>
                                <th>Waktu</th>
                                <th>Cuaca</th>
                                <th>Suhu</th>
                                <th>Kelembapan</th>
                                <th>Kecepatan Angin</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($prakiraan as $cuaca)
                                <tr>
                                    <td>
                                        {{ $cuaca['local_datetime'] ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $cuaca['weather_desc'] ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $cuaca['t'] ?? '-' }} °C
                                    </td>

                                    <td>
                                        {{ $cuaca['hu'] ?? '-' }} %
                                    </td>

                                    <td>
                                        {{ $cuaca['ws'] ?? '-' }} km/jam
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        Data cuaca belum tersedia.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            @endif

            <p class="text-muted small mt-3">
                Sumber data: BMKG
                (Badan Meteorologi, Klimatologi, dan Geofisika)
            </p>

            <a href="{{ url('/') }}" class="btn btn-secondary">
                Kembali ke Beranda
            </a>

        </div>
    </div>

</div>

</body>
</html>
