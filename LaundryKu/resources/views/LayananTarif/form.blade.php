
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Layanan & Tarif</title>

    <link rel="stylesheet" href="{{ asset('css/layanan-tarif-form.css') }}">
</head>
<body>

@auth

    @can('buat-layanan-tarif')

        @php
            $halamanKembali = auth()->user()->role === 'admin'
                ? route('layanan_tarif.index')
                : route('home');
        @endphp

        <div class="page-container">

            <div class="page-header">
                <a href="{{ $halamanKembali }}" class="back-link">
                    &larr; Kembali
                </a>

                <h1>Tambah Layanan & Tarif</h1>
                <p>Tambahkan data pelanggan dan layanan laundry baru.</p>
            </div>

            <div class="form-card">

                <div class="card-header">
                    <h2>Informasi Layanan</h2>
                    <p>Lengkapi seluruh informasi berikut.</p>
                </div>

                <form action="{{ route('layanan_tarif.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="nama">Nama Pelanggan</label>
                        <input
                            type="text"
                            name="nama"
                            id="nama"
                            value="{{ old('nama') }}"
                            placeholder="Masukkan nama pelanggan"
                            required
                        >

                        @error('nama')
                            <small class="error-message">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="no_telp">Nomor Telepon</label>
                        <input
                            type="text"
                            name="no_telp"
                            id="no_telp"
                            value="{{ old('no_telp') }}"
                            placeholder="Masukkan nomor telepon"
                            required
                        >

                        @error('no_telp')
                            <small class="error-message">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="paket_cuci">Paket Layanan</label>

                        <select name="paket_cuci" id="paket_cuci" required>
                            <option value="">-- Pilih Paket Layanan --</option>

                            @foreach ([
                                'Cuci Reguler',
                                'Cuci Express',
                                'Cuci Kering',
                                'Cuci Setrika',
                                'Setrika Saja'
                            ] as $paket)

                                <option
                                    value="{{ $paket }}"
                                    {{ old('paket_cuci') == $paket ? 'selected' : '' }}
                                >
                                    {{ $paket }}
                                </option>

                            @endforeach
                        </select>

                        @error('paket_cuci')
                            <small class="error-message">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="tarif">Tarif (Rp)</label>
                        <input
                            type="number"
                            name="tarif"
                            id="tarif"
                            value="{{ old('tarif') }}"
                            placeholder="Contoh: 15000"
                            min="0"
                            required
                        >

                        @error('tarif')
                            <small class="error-message">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-actions">

                        <a href="{{ $halamanKembali }}" class="btn-cancel">
                            Batal
                        </a>

                        <button type="submit" class="btn-save">
                            Simpan Data
                        </button>

                    </div>

                </form>
            </div>
        </div>

    @else

        <div class="page-container">
            <div class="form-card">
                <h2>Akses Ditolak</h2>
                <p>Kamu tidak memiliki izin untuk menambahkan layanan.</p>
                <a href="{{ route('home') }}" class="btn-cancel">Kembali</a>
            </div>
        </div>

    @endcan

@else

    <div class="page-container">
        <div class="form-card">
            <h2>Silakan Login</h2>
            <p>Kamu harus login terlebih dahulu untuk mengakses halaman ini.</p>
            <a href="{{ route('login') }}" class="btn-save">Login</a>
        </div>
    </div>

@endauth

</body>
</html>
