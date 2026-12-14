<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Layanan & Tarif - LaundryKu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/layanan-tarif.css') }}">
</head>
<body>

@auth

    @can('lihat-layanan-tarif')

        <div class="sidebar">

            <div class="brand">
                Laundry<span>Ku</span>
            </div>

            <div class="menu-title">MENU UTAMA</div>

            <a href="{{ route('dashboard') }}">▦ Dashboard</a>
            <a href="{{ route('biodata.daftar') }}">♙ Data Pelanggan</a>
            <a href="{{ route('inventaris.index') }}">⚙ Inventaris</a>
            <a href="{{ route('pengaduan.daftar') }}">☷ Daftar Pengaduan</a>
            <a href="{{ route('layanan_tarif.index') }}" class="active">◈ Layanan & Tarif</a>
            <a href="{{ route('cuaca.index') }}">☀ Informasi Cuaca</a>

            <div class="logout-form">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="btn btn-outline-light w-100">
                        Logout
                    </button>
                </form>
            </div>

        </div>

        <main class="main-content">

            {{-- HEADER --}}
            <div class="topbar">

                <div>
                    <h1 class="page-title">Layanan & Tarif</h1>

                    <p class="page-description">
                        Kelola data layanan, paket cuci, dan tarif LaundryKu.
                    </p>
                </div>

                <div class="user-badge">
                    {{ auth()->user()->username ?? 'Pengguna' }}
                    |
                    {{ auth()->user()->role ?? '-' }}
                </div>

            </div>

            {{-- NOTIFIKASI SUKSES --}}
            @if (session('success'))

                <div class="alert alert-success alert-dismissible fade show" role="alert">

                    {{ session('success') }}

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Tutup">
                    </button>

                </div>

            @endif

            {{-- NOTIFIKASI ERROR --}}
            @if ($errors->any())

                <div class="alert alert-danger" role="alert">

                    <strong>Terjadi kesalahan:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            @endif

            {{-- STATISTIK --}}
            <div class="row g-4">

                <div class="col-md-6">

                    <div class="stat-card">

                        <p class="stat-label">Total Data Layanan</p>

                        <div class="stat-number">
                            {{ number_format($totalLayanan, 0, ',', '.') }}
                        </div>

                        <small class="text-muted">
                            Data layanan yang tersimpan
                        </small>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="stat-card">

                        <p class="stat-label">Total Akumulasi Tarif</p>

                        <div class="stat-number">
                            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                        </div>

                        <small class="text-muted">
                            Jumlah tarif dari seluruh data yang tersimpan
                        </small>

                    </div>

                </div>

            </div>

            {{-- DAFTAR LAYANAN --}}
            <section class="content-card">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                    <div>
                        <h3 class="section-title mb-1">
                            Daftar Layanan Laundry
                        </h3>

                        <p class="text-muted mb-0">
                            Informasi pelanggan, paket cuci, dan harga layanan.
                        </p>
                    </div>

                    @can('buat-layanan-tarif')

                        <a href="{{ route('layanan_tarif.create') }}" class="btn-add">
                            + Tambah Layanan
                        </a>

                    @endcan

                </div>

                {{-- PENCARIAN --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                    <form
                        action="{{ route('layanan_tarif.index') }}"
                        method="GET"
                        class="search-box"
                    >

                        <input
                            type="text"
                            name="cari"
                            class="form-control"
                            placeholder="Cari nama, nomor telepon, paket..."
                            value="{{ request('cari') }}"
                        >

                    </form>

                    @if (request('cari'))

                        <a
                            href="{{ route('layanan_tarif.index') }}"
                            class="btn btn-outline-secondary"
                        >
                            Reset Pencarian
                        </a>

                    @endif

                </div>

                {{-- TABEL --}}
                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pelanggan</th>
                                <th>Nomor Telepon</th>
                                <th>Paket Cuci</th>
                                <th>Tarif</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($layanan as $item)

                                <tr>

                                    <td>
                                        {{ $layanan->firstItem() + $loop->index }}
                                    </td>

                                    <td class="fw-bold">
                                        {{ $item->nama }}
                                    </td>

                                    <td>
                                        {{ $item->no_telp }}
                                    </td>

                                    <td>
                                        <span class="package-badge">
                                            {{ $item->paket_cuci }}
                                        </span>
                                    </td>

                                    <td class="price">
                                        Rp {{ number_format((float) $item->tarif, 0, ',', '.') }}
                                    </td>

                                    <td class="text-center">

                                        <div class="d-flex justify-content-center gap-2">

                                            {{-- TOMBOL EDIT --}}
                                            @can('ubah-layanan-tarif')

                                                <a
                                                    href="{{ route('layanan_tarif.edit', $item->id) }}"
                                                    class="btn-edit"
                                                >
                                                    Edit
                                                </a>

                                            @endcan

                                            {{-- TOMBOL HAPUS --}}
                                            @can('hapus-layanan-tarif')

                                                <form
                                                    action="{{ route('layanan_tarif.destroy', $item->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus data ini?')"
                                                >

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn-delete">
                                                        Hapus
                                                    </button>

                                                </form>

                                            @endcan

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6">

                                        <div class="empty-state">

                                            <h5>Belum Ada Data Layanan</h5>

                                            <p class="mb-0">
                                                Silakan tambahkan data layanan LaundryKu.
                                            </p>

                                        </div>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- PAGINATION --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <small class="text-muted">

                        Menampilkan
                        {{ $layanan->firstItem() ?? 0 }}

                        sampai
                        {{ $layanan->lastItem() ?? 0 }}

                        dari
                        {{ $layanan->total() }}
                        data

                    </small>

                    {{ $layanan->links('pagination::bootstrap-5') }}

                </div>

            </section>

            <div class="text-center text-muted mt-4">
                <small>
                    LaundryKu - Sistem Informasi Manajemen Laundry
                </small>
            </div>

        </main>

    @else

        <div class="container py-5">
            <div class="alert alert-danger">
                <h4>Akses Ditolak</h4>
                <p class="mb-0">
                    Kamu tidak memiliki izin untuk melihat daftar layanan.
                </p>
            </div>
        </div>

    @endcan

@else

    <div class="container py-5">
        <div class="alert alert-warning">
            <h4>Silakan Login</h4>
            <p>Kamu harus login untuk mengakses halaman ini.</p>
            <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
        </div>
    </div>

@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
