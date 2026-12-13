<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LaundryKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <main class="login-page">
        <div class="login-decoration decoration-one"></div>
        <div class="login-decoration decoration-two"></div>

        <div class="login-card">
            <a href="{{ route('home') }}" class="brand-mark" aria-label="Kembali ke halaman layanan">
                <span class="brand-icon">L</span>
                <span class="brand-name">Laundry<span>Ku</span></span>
            </a>

            <div class="login-heading">
                <p class="eyebrow">SELAMAT DATANG KEMBALI</p>
                <h1>Masuk ke akun</h1>
                <p class="subtitle">Silakan masuk untuk mengakses fitur LaundryKu sesuai hak akses akun Anda.</p>
            </div>

            @if (session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.proses') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-control @error('username') is-invalid @enderror"
                        value="{{ old('username') }}"
                        placeholder="Masukkan username"
                        autocomplete="username"
                        required
                        autofocus
                    >
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check remember-row">
                    <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>

                <button type="submit" class="btn-login">Masuk ke LaundryKu <span aria-hidden="true">→</span></button>
            </form>

            <div class="login-footer">
                <a href="{{ route('home') }}">← Kembali ke halaman layanan</a>
                <p>© {{ date('Y') }} LaundryKu. All rights reserved.</p>
            </div>
        </div>

        <p class="page-caption">Layanan laundry lebih mudah, teratur, dan terpercaya.</p>
    </main>
</body>
</html>
