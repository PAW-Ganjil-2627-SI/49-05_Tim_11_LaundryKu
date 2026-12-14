<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - LaundryKu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>

<body>

@auth
@can('akses-dashboard')

<div class="dashboard-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            Laundry<span>Ku</span>
        </div>

        <div class="menu-title">
            MENU UTAMA
        </div>

        <a href="{{ route('dashboard') }}" class="active">
            <i class="bi bi-grid"></i>
            Dashboard
        </a>

        <a href="{{ route('biodata.daftar') }}">
            <i class="bi bi-people"></i>
            Data Pelanggan
        </a>

        <a href="{{ route('inventaris.index') }}">
            <i class="bi bi-gear"></i>
            Inventaris
        </a>

        <a href="{{ route('pengaduan.daftar') }}">
            <i class="bi bi-list-ul"></i>
            Daftar Pengaduan
        </a>

        <!-- LAYANAN & TARIF -->
        @can('viewAny', \App\Models\LayananTarif::class)
        <a href="{{ route('layanan_tarif.index') }}">
            <i class="bi bi-cash-stack"></i>
            Layanan & Tarif
        </a>
        @endcan

        <a href="{{ route('cuaca.index') }}">
            <i class="bi bi-cloud-sun"></i>
            Informasi Cuaca
        </a>

        <hr class="sidebar-divider">

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="logout-btn">
                <i class="bi bi-box-arrow-left me-2"></i>
                Logout
            </button>
        </form>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- HEADER -->
        <div class="top-header">

            <div>
                <h1>Dashboard</h1>
                <p>Selamat datang di sistem manajemen LaundryKu.</p>
            </div>

            <div class="user-badge">
                <i class="bi bi-person-circle me-1"></i>

                {{ auth()->user()->username ?? 'User' }}

                |

                {{ ucfirst(auth()->user()->role ?? 'Pengguna') }}
            </div>

        </div>


        <!-- WELCOME CARD -->
        <div class="welcome-card">

            <h3>
                Halo, {{ auth()->user()->username ?? 'Pengguna' }}!
            </h3>

            <p>
                Selamat datang di dashboard LaundryKu.
                Kelola data pelanggan, inventaris, pengaduan,
                layanan dan tarif, serta pantau informasi cuaca
                melalui satu sistem.
            </p>

        </div>


        <!-- STATISTICS -->
        <div class="section-title">
            Statistik Sistem
        </div>

        <div class="row g-4">

            <!-- PELANGGAN -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card">

                    <div class="stat-icon icon-blue">
                        <i class="bi bi-people"></i>
                    </div>

                    <div class="stat-label">
                        Total Pelanggan
                    </div>

                    <div class="stat-number">
                        {{ $totalPelanggan }}
                    </div>

                </div>
            </div>


            <!-- INVENTARIS -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card">

                    <div class="stat-icon icon-green">
                        <i class="bi bi-gear"></i>
                    </div>

                    <div class="stat-label">
                        Total Inventaris
                    </div>

                    <div class="stat-number">
                        {{ $totalInventaris }}
                    </div>

                </div>
            </div>


            <!-- PENGADUAN -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card">

                    <div class="stat-icon icon-orange">
                        <i class="bi bi-list-check"></i>
                    </div>

                    <div class="stat-label">
                        Total Pengaduan
                    </div>

                    <div class="stat-number">
                        {{ $totalPengaduan }}
                    </div>

                </div>
            </div>


            <!-- PENDING -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card">

                    <div class="stat-icon icon-red">
                        <i class="bi bi-exclamation-circle"></i>
                    </div>

                    <div class="stat-label">
                        Pengaduan Pending
                    </div>

                    <div class="stat-number">
                        {{ $pengaduanPending }}
                    </div>

                </div>
            </div>


            <!-- LAYANAN & TARIF -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card">

                    <div class="stat-icon icon-blue">
                        <i class="bi bi-cash-coin"></i>
                    </div>

                    <div class="stat-label">
                        Total Layanan & Tarif
                    </div>

                    <div class="stat-number">
                        {{ $totalLayananTarif }}
                    </div>

                </div>
            </div>

        </div>


        <!-- FOOTER -->
        <div class="footer">
            © {{ date('Y') }} LaundryKu - Sistem Informasi Manajemen Laundry
        </div>

    </main>

</div>

@else

<div class="container text-center mt-5">
    <h3>Akses Ditolak</h3>
    <p>Anda tidak memiliki izin untuk membuka dashboard.</p>
    <a href="{{ route('home') }}" class="btn btn-primary">
        Kembali
    </a>
</div>

@endcan

@else

<div class="container text-center mt-5">
    <h3>Silakan Login</h3>
    <p>Anda harus login terlebih dahulu untuk mengakses dashboard.</p>
    <a href="{{ route('login') }}" class="btn btn-primary">
        Login
    </a>
</div>

@endauth

</body>
</html>

