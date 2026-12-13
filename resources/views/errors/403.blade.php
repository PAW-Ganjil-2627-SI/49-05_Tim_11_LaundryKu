<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>403 - Akses Ditolak | LaundryKu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        :root {
            --navy: #14213d;
            --cyan: #55c2ff;
            --background: #f3f7fb;
            --text-muted: #718096;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--background);
            font-family: Arial, sans-serif;
            color: var(--navy);
        }

        .error-wrapper {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px;
        }

        .error-card {
            width: 100%;
            max-width: 560px;
            background: white;
            padding: 48px 38px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 12px 35px rgba(20, 33, 61, 0.08);
        }

        .error-code {
            font-size: 100px;
            font-weight: 800;
            line-height: 1;
            color: var(--navy);
            margin-bottom: 18px;
        }

        .error-icon {
            width: 68px;
            height: 68px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            background: #fff0f0;
            color: #dc3545;
            font-size: 32px;
            font-weight: bold;
        }

        .error-title {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .error-description {
            color: var(--text-muted);
            font-size: 15px;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .btn-primary-custom {
            display: inline-block;
            background: var(--navy);
            color: white;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 9px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-primary-custom:hover {
            background: #20365f;
            color: white;
            transform: translateY(-2px);
        }

        .btn-secondary-custom {
            display: inline-block;
            border: 1px solid #d6deea;
            color: var(--navy);
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 9px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-secondary-custom:hover {
            background: #edf3f9;
            color: var(--navy);
        }

        .brand {
            margin-top: 30px;
            color: var(--text-muted);
            font-size: 13px;
        }

        .brand strong {
            color: var(--navy);
        }

        @media (max-width: 576px) {
            .error-card {
                padding: 36px 22px;
            }

            .error-code {
                font-size: 78px;
            }

            .error-title {
                font-size: 22px;
            }

            .error-actions {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>

<body>

    <main class="error-wrapper">
        <section class="error-card">

            <div class="error-icon">!</div>

            <div class="error-code">403</div>

            <h1 class="error-title">
                Akses Ditolak
            </h1>

            <p class="error-description">
                Maaf, akun Anda tidak memiliki izin untuk mengakses
                halaman atau fitur ini. Silakan kembali ke halaman
                yang sesuai dengan hak akses akun Anda.
            </p>

            <div class="error-actions d-flex justify-content-center gap-2 flex-wrap">

                @auth

                    @if (Auth::user()->hasRole('admin'))
                        <a href="{{ route('dashboard') }}"
                           class="btn-primary-custom">
                            Kembali ke Dashboard
                        </a>

                    @elseif (Auth::user()->hasRole('petugas'))
                        <a href="{{ route('inventaris.index') }}"
                           class="btn-primary-custom">
                            Kembali ke Inventaris
                        </a>

                    @else
                        <a href="{{ route('home') }}"
                           class="btn-primary-custom">
                            Kembali ke Layanan
                        </a>
                    @endif

                @else

                    <a href="{{ route('home') }}"
                       class="btn-primary-custom">
                        Kembali ke Beranda
                    </a>

                    <a href="{{ route('login') }}"
                       class="btn-secondary-custom">
                        Login
                    </a>

                @endauth

            </div>

            <div class="brand">
                <strong>LaundryKu</strong>
                <br>
                Sistem Informasi Manajemen Laundry
            </div>

        </section>
    </main>

</body>
</html>
