
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Layanan & Tarif</title>

    <link rel="stylesheet" href="{{ asset('css/layanan-tarif-form.css') }}">
</head>
<body>

@auth

    @can('ubah-layanan-tarif')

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

                <h1>Edit Layanan & Tarif</h1>
                <p>Perbarui informasi pelanggan dan layanan.</p>
            </div>

            <div class="form-card">

                <div class="card-header">
                    <h2>Informasi Layanan</h2>
                    <p>Ubah informasi sesuai data terbaru.</p>
                </div>

                <form
                    action="{{ route('layanan_tarif.update', $layananTarif->id) }}"
                    method="POST"
                >
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="nama">Nama Pelanggan</label>
                        <input
                            type="text"
                            name="nama"
                            id="nama"
                            value="{{ old('nama', $layananTarif->nama) }}"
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
                            value="{{ old('no_telp', $layananTarif->no_telp) }}"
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
                                    {{ old('paket_cuci', $layananTarif->paket_cuci) == $paket ? 'selected' : '' }}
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
                            value="{{ old('tarif', $layananTarif->tarif) }}"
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
                            Simpan Perubahan
                        </button>

                    </div>

                </form>
            </div>
        </div>

    @else

        <div class="page-container">
            <div class="form-card">
                <h2>Akses Ditolak</h2>
                <p>Kamu tidak memiliki izin untuk mengubah layanan.</p>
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
