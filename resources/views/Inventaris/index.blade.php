<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris - LaundryKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/inventaris.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg lk-navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ Route::has('dashboard') ? route('dashboard') : route('inventaris.index') }}">Laundry<span>Ku</span></a>
        <div class="d-flex align-items-center gap-2">
            @auth
                <span class="user-name d-none d-sm-inline">{{ auth()->user()->username }}</span>
                <span class="badge bg-info text-dark">{{ auth()->user()->role }}</span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-light btn-sm">Login</a>
            @endauth
        </div>
    </div>
</nav>

<main class="lk-page">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <header class="lk-page-header">
        <div>
            <h1 class="lk-page-title">Inventaris Mesin dan Peralatan</h1>
            <p class="lk-page-subtitle">Kelola data mesin dan peralatan LaundryKu.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @can('lihat-laporan')
                <a href="{{ route('inventaris.laporan') }}" class="btn btn-outline-info">Laporan</a>
            @endcan
            @can('create', App\Models\Inventaris::class)
                <a href="{{ route('inventaris.create') }}" class="btn lk-btn-primary">+ Tambah Barang</a>
            @endcan
        </div>
    </header>

    <section class="lk-card">
        <h2 class="lk-card-heading">Daftar Inventaris</h2>
        <p class="lk-card-description">Data mesin, merek, kapasitas, dan kondisi operasional.</p>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle lk-table">
                <thead>
                    <tr><th>No</th><th>Nama Barang</th><th>Merek</th><th>Kapasitas</th><th>Status Operasional</th><th class="text-center" style="width:170px">Aksi</th></tr>
                </thead>
                <tbody>
                @forelse($data as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $row->nama_barang }}</td>
                        <td>{{ $row->merek }}</td>
                        <td>{{ $row->kapasitas }}</td>
                        <td>
                            @php $status = strtolower($row->status_operasional); @endphp
                            @if(str_contains($status, 'baik') || str_contains($status, 'aktif'))
                                <span class="badge bg-success">{{ $row->status_operasional }}</span>
                            @elseif(str_contains($status, 'rusak') || str_contains($status, 'nonaktif'))
                                <span class="badge bg-danger">{{ $row->status_operasional }}</span>
                            @else
                                <span class="badge bg-warning text-dark">{{ $row->status_operasional }}</span>
                            @endif
                        </td>
                        <td class="text-center text-nowrap">
                            @can('update', $row)
                                <a href="{{ route('inventaris.edit', $row->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            @endcan
                            @can('delete', $row)
                                <form action="{{ route('inventaris.destroy', $row->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            @endcan
                            @cannot('update', $row)
                                @cannot('delete', $row)<span class="text-muted small">-</span>@endcannot
                            @endcannot
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="lk-empty">Data inventaris belum tersedia.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @if(Route::has('dashboard'))
        <div class="mt-4"><a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">← Kembali ke Dashboard</a></div>
    @endif
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

