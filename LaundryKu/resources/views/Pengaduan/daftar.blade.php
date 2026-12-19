<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Daftar Aduan - LaundryKu</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"><link href="{{ asset('css/layanan.css') }}" rel="stylesheet"></head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark laundry-navbar">
        <div class="container laundry-page">
            <a class="navbar-brand" href="{{ route('dashboard') }}">LaundryKu</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#laundryNav" aria-label="Buka navigasi"><span class="navbar-toggler-icon">

            </span>
        </button>
            <div class="collapse navbar-collapse" id="laundryNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('inventaris.index') }}">Inventaris</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('pengaduan.daftar') }}">Daftar Aduan</a>
                    </li>
                    @auth
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="nav-link">Keluar ({{ Auth::user()->username }})</button>
                        </form>
                    </li>
                    @endauth
                </ul>
            </div>
    </div>
    </nav>
    <main class="container laundry-page py-4 py-lg-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <span class="text-uppercase small fw-bold" style="color:var(--laundry-cyan-dark)">Modul Layanan</span>
                <h1 class="h2 laundry-heading mb-2">Daftar Pengaduan</h1>
                <p class="laundry-subtitle mb-0">Pantau dan tindak lanjuti laporan yang masuk ke LaundryKu.</p>
            </div>
            <a href="{{ route('home') }}#form-pengaduan" class="btn laundry-btn-primary px-3 py-2">+ Buat Pengaduan</a>
        </div>
        @if(session('success'))
        <div class="alert alert-success rounded-3">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger rounded-3">{{ session('error') }}</div>
        @endif
        <div class="laundry-card overflow-hidden">
            <div class="laundry-card-header d-flex justify-content-between align-items-center">
                <h2 class="h5 laundry-heading mb-0">Rekap Pengaduan</h2>
                <span class="badge rounded-pill text-bg-light">{{ $pengaduan->count() }} laporan</span>
            </div>
            <div class="table-responsive"><table class="table laundry-table">
                <thead>
                    <tr>
                        <th class="text-center">No.</th>
                        <th>Tanggal</th><th>Pelapor</th><th>Kategori</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                    <tbody>
                        @forelse($pengaduan as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $item->created_at?->format('d/m/Y') ?? '-' }}</td>
                            <td class="fw-semibold">{{ $item->nama }}</td>
                            <td>{{ $item->kategori }}</td>
                            <td style="min-width:220px">{{ $item->deskripsi }}</td>
                            <td>@if($item->status==='Diproses')
                                <span class="laundry-status status-diproses">Diproses</span>
                                @elseif($item->status==='Selesai')
                                <span class="laundry-status status-selesai">Selesai</span>
                                @else
                                <span class="laundry-status status-pending">Pending</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center align-items-center gap-2">
                                    @can('update',$item)
                                    <a href="{{ route('pengaduan.edit',$item->id) }}" class="btn btn-sm btn-warning laundry-btn-soft">Edit</a>
                                    @endcan 
                                    @can('delete',$item)
                                    <form action="{{ route('pengaduan.destroy',$item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengaduan ini?')">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger laundry-btn-soft">Hapus</button>
                                    </form>@endcan</div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7">
                                    <div class="laundry-empty">
                                        <div class="fw-bold mb-1">Belum ada pengaduan</div>
                                        <div>Pengaduan yang masuk akan tampil di halaman ini.</div>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
</tbody>
</table>
</div>
</div>
<div class="laundry-footer text-center mt-4">LaundryKu · Daftar Pengaduan</div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">

</script>
</body>
</html>
