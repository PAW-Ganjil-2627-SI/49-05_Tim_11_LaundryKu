<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Informasi Cuaca | LaundryKu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/cuaca.css') }}">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar-cuaca">
        <div class="container d-flex justify-content-between align-items-center">

            <a href="{{ route('home') }}" class="brand">
                Laundry<span>Ku</span>
            </a>

            <div class="d-flex align-items-center gap-3">

                <a href="{{ route('home') }}" class="nav-link">
                    Layanan
                </a>

                @auth
                    @if (Auth::user()->hasRole('admin'))
                        <a href="{{ route('dashboard') }}" class="nav-link">
                            Dashboard
                        </a>
                    @elseif (Auth::user()->hasRole('petugas'))
                        <a href="{{ route('inventaris.index') }}" class="nav-link">
                            Inventaris
                        </a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-link">
                        Login
                    </a>
                @endauth

            </div>
        </div>
    </nav>


    <!-- KONTEN UTAMA -->
    <main class="weather-container">

        <div class="mb-4">

            <div class="page-label">
                INFORMASI EKSTERNAL
            </div>

            <h1 class="page-title">
                Informasi Cuaca Laundry
            </h1>

            <p class="page-description">
                Pantau kondisi cuaca untuk membantu aktivitas
                pengeringan dan operasional LaundryKu.
            </p>

        </div>


        @if ($error)

            <!-- PESAN ERROR -->
            <div class="weather-alert">
                <h5 class="fw-bold mb-2">
                    Data Cuaca Tidak Tersedia
                </h5>

                <p class="mb-3">
                    {{ $error }}
                </p>

                <a href="{{ route('cuaca.index') }}" class="btn-cuaca">
                    Coba Lagi
                </a>
            </div>

        @else

            <!-- INFORMASI LOKASI -->
            <section class="location-card">

                <div class="location-label">
                    LOKASI PRAKIRAAN CUACA
                </div>

                <h2 class="location-name">
                    {{ $lokasi['desa'] ?? '-' }},
                    {{ $lokasi['kecamatan'] ?? '-' }}
                </h2>

                <p class="location-detail mb-0">
                    {{ $lokasi['kotkab'] ?? '-' }},
                    {{ $lokasi['provinsi'] ?? '-' }}
                    <br>

                    Kode wilayah:
                    {{ $lokasi['adm4'] ?? '32.04.12.2005' }}
                </p>

            </section>


            <!-- TABEL PRAKIRAAN -->
            <section class="weather-info">

                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">

                    <div>
                        <h3 class="section-title">
                            Prakiraan Cuaca
                        </h3>

                        <p class="section-description">
                            Informasi kondisi cuaca berdasarkan data BMKG.
                        </p>
                    </div>

                    <a href="{{ route('cuaca.index') }}"
                       class="btn-cuaca-outline">
                        Muat Ulang
                    </a>

                </div>


                <div class="table-responsive">

                    <table class="weather-table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Waktu</th>
                                <th>Kondisi Cuaca</th>
                                <th>Suhu</th>
                                <th>Kelembapan</th>
                                <th>Kecepatan Angin</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($prakiraan as $cuaca)

                                <tr>

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        {{ $cuaca['local_datetime'] ?? '-' }}
                                    </td>

                                    <td>
                                        <span class="weather-badge">
                                            {{ $cuaca['weather_desc'] ?? $cuaca['weather'] ?? '-' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="temperature">
                                            {{ $cuaca['t'] ?? '-' }} °C
                                        </span>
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
                                    <td colspan="6" class="text-center py-4">
                                        Data prakiraan cuaca belum tersedia.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </section>

        @endif


        <!-- INFORMASI MANFAAT -->
        <section class="weather-info">

            <h3 class="section-title">
                Mengapa Informasi Cuaca Penting?
            </h3>

            <p class="section-description mb-0">
                Informasi cuaca dapat membantu LaundryKu dalam
                memperkirakan kondisi pengeringan pakaian,
                merencanakan proses operasional, serta mengantisipasi
                hujan yang dapat menghambat penjemuran.
            </p>

        </section>


        <!-- SUMBER DATA -->
        <footer class="weather-footer">
            Sumber data: BMKG (Badan Meteorologi, Klimatologi, dan Geofisika).
            <br>
            LaundryKu - Sistem Informasi Manajemen Laundry
        </footer>

    </main>

</body>
</html>
