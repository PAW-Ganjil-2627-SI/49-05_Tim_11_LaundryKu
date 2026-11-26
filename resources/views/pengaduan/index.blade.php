<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Laundry Kel 11</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            Laundry Kel 11
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav"
            aria-controls="navbarNav"
            aria-expanded="false"
            aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                {{-- Menu Beranda --}}
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('home') }}">
                        Beranda
                    </a>
                </li>

                {{-- Menu Daftar Aduan --}}
                @can('akses-pengaduan')
                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ route('pengaduan.daftar') }}">
                            Daftar Aduan
                        </a>
                    </li>
                @endcan

                {{-- Jika belum login --}}
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            Login
                        </a>
                    </li>
                @endguest

                {{-- Jika sudah login --}}
                @auth
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit" class="nav-link">
                                Logout ({{ Auth::user()->username }})
                            </button>
                        </form>
                    </li>
                @endauth

            </ul>
        </div>
    </div>
</nav>


    <section class="py-5">
        <div class="container">
            <div class="row align-items-center g-4">

                <div class="col-md-7">
                    <h1 class="fw-bold mb-3">
                        Laundry Kel 11
                    </h1>

                    <p class="text-muted">
                        Sistem Informasi Pengaduan Laundry
                    </p>

                    <p class="mb-4">
                        Laundry Kel 11 menyediakan layanan pengaduan
                        bagi pelanggan untuk menyampaikan keluhan,
                        kritik, dan saran terkait pelayanan laundry.
                        Melalui sistem ini, setiap pengaduan dapat
                        dicatat dan ditindaklanjuti dengan lebih mudah.
                    </p>

                    <a href="#form-pengaduan"
                        class="btn btn-primary px-4 py-2">
                        Buat Pengaduan
                    </a>
                </div>

                <div class="col-md-5 text-center">
                    <img src="{{ asset('assets/laundry.jpg') }}"
                        alt="Laundry Kel 11"
                        class="img-fluid rounded"
                        style="max-height: 300px;">
                </div>

            </div>
        </div>
    </section>
    
    @include('pengaduan.form')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

