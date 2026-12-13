<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - LaundryKu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #14213d;
        }

        .dashboard-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #14213d;
            color: white;
            padding: 30px 18px;
            flex-shrink: 0;
        }

        .brand {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 45px;
            padding-left: 12px;
        }

        .brand span {
            color: #55c2ff;
        }

        .menu-title {
            color: #8fa5c5;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1px;
            padding-left: 13px;
            margin-bottom: 15px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 14px 15px;
            margin-bottom: 8px;
            color: #dbe3f0;
            text-decoration: none;
            border-radius: 10px;
            transition: 0.2s;
            font-size: 15px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #263957;
            color: white;
        }

        .sidebar a.active {
            border-left: 4px solid #55c2ff;
        }

        .sidebar a i {
            font-size: 18px;
        }

        .sidebar-divider {
            border-color: #40516d;
            margin: 25px 0;
        }

        .logout-btn {
            width: 100%;
            border: 1px solid #aabbd2;
            color: white;
            background: transparent;
            padding: 12px;
            border-radius: 9px;
            font-weight: 600;
        }

        .logout-btn:hover {
            background: #263957;
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 35px;
        }

        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .top-header h1 {
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .top-header p {
            color: #7c8ba1;
            margin: 0;
        }

        .user-badge {
            background: #e1f5ff;
            color: #168bbd;
            padding: 11px 18px;
            border-radius: 30px;
            font-weight: bold;
            white-space: nowrap;
        }

        /* WELCOME */
        .welcome-card {
            background: linear-gradient(120deg, #14213d, #24466d);
            color: white;
            padding: 27px;
            border-radius: 16px;
            margin-bottom: 30px;
        }

        .welcome-card h3 {
            font-weight: bold;
            margin-bottom: 10px;
        }

        .welcome-card p {
            color: #d2dfef;
            margin: 0;
        }

        /* STATISTICS */
        .section-title {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border: none;
            border-radius: 15px;
            height: 100%;
            box-shadow: 0 4px 15px rgba(20, 33, 61, 0.05);
            transition: 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 22px;
            margin-bottom: 18px;
        }

        .icon-blue {
            background: #e2f4ff;
            color: #159bd1;
        }

        .icon-green {
            background: #e4f8ed;
            color: #239b60;
        }

        .icon-orange {
            background: #fff1df;
            color: #e99b2e;
        }

        .icon-red {
            background: #ffe6e6;
            color: #dc5555;
        }

        .stat-label {
            color: #7b899d;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .stat-number {
            color: #14213d;
            font-size: 32px;
            font-weight: 800;
        }

        .footer {
            margin-top: 45px;
            color: #94a0b1;
            text-align: center;
            font-size: 13px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .dashboard-wrapper {
                display: block;
            }

            .sidebar {
                width: 100%;
                min-height: auto;
                padding: 20px;
            }

            .brand {
                margin-bottom: 20px;
            }

            .main-content {
                padding: 22px 16px;
            }

            .top-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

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
                dan pantau informasi cuaca melalui satu sistem.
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

        </div>


        <!-- FOOTER -->
        <div class="footer">
            © {{ date('Y') }} LaundryKu - Sistem Informasi Manajemen Laundry
        </div>

    </main>

</div>

</body>
</html>
