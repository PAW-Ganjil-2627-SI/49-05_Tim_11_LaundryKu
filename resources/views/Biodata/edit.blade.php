<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Edit Pelanggan - LaundryKu</title>
        <link rel="stylesheet" href="{{ asset('css/pelanggan.css') }}">
    </head>
    <body>
        <nav class="navbar">
        <div class="nav-wrap">
            <a class="brand" href="{{ auth()->check() && auth()->user()->hasRole('admin') ? route('dashboard') : route('biodata.daftar') }}">
                LaundryKu
            </a>
            <div class="nav-links">
                @if(auth()->check() && auth()->user()->hasRole('admin'))
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                @endif

                @if(auth()->check() && auth()->user()->hasRole('admin', 'petugas') && Route::has('inventaris.index'))
                    <a href="{{ route('inventaris.index') }}">Inventaris</a>
                @endif

                <a href="{{ route('home') }}">Layanan</a>

                @if(auth()->check() && auth()->user()->hasRole('admin', 'petugas_pelanggan'))
                    <a href="{{ route('biodata.daftar') }}">Data Pelanggan</a>
                @endif

                @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button>Logout ({{ Auth::user()->username }})</button>
                </form>
                @endauth
            </div>
        </div>
    </nav>

        <main class="page">
            <div class="page-head">
                <div>
                    <div class="eyebrow">Manajemen pelanggan</div>
                    <h1>Edit Data Pelanggan</h1>
                    <p class="sub">Perbarui informasi pelanggan yang sudah terdaftar.</p>
                </div>
            </div>

            <section class="panel form-card">

            @if($errors->any())
            <div class="alert alert-danger"><strong>Periksa kembali data yang dimasukkan.</strong>
            <ul style="margin:8px 0 0;padding-left:20px">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach</ul>
            </div>
            @endif

            <form action="{{ route('biodata.update', $biodata->no) }}" method="POST">
                @csrf 
                @method('PUT')

                <div class="form-grid">

                <div class="form-group">
                    <label class="form-label" for="nama">Nama Lengkap</label>
                    <input class="field" id="nama" type="text" name="nama" value="{{ old('nama', $biodata->nama) }}" maxlength="100" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="no_telepon">Nomor Telepon</label>
                    <input class="field" id="no_telepon" type="text" name="no_telepon" value="{{ old('no_telepon', $biodata->no_telepon) }}" maxlength="20" required>
                </div>

                <div class="form-group full">
                    <label class="form-label" for="alamat">Alamat</label>
                    <input class="field" id="alamat" type="text" name="alamat" value="{{ old('alamat', $biodata->alamat) }}" maxlength="255" required>
                </div>

                <div class="form-group full">
                    <label class="form-label" for="catatan_khusus">Catatan Penanganan Khusus 
                        <span class="muted" style="font-weight:400">(opsional)</span>
                    </label>
                    <textarea class="field textarea" id="catatan_khusus" name="catatan_khusus">
                        {{ old('catatan_khusus', $biodata->catatan_khusus) }}
                    </textarea>
                </div>

            </div>

            <div class="form-actions">
                <a class="btn btn-secondary" href="{{ route('biodata.daftar') }}">Batal</a>
                <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
            </div>

        </form>
    </section>
    <p class="footer-note">LaundryKu · Sistem Informasi Manajemen Laundry</p>
</main>
</body>
</html>
