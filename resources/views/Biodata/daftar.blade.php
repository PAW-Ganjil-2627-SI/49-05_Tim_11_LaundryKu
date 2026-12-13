<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan - LaundryKu</title>
    <link rel="stylesheet" href="{{ asset('css/pelanggan.css') }}">
</head>
<body>
<nav class="navbar">
        <div class="nav-wrap">
            <a class="brand" href="{{ auth()->check() && auth()->user()->hasRole('admin') ? route('dashboard') : route('biodata.daftar') }}">LaundryKu</a>
            <div class="nav-links">
                @if(auth()->check() && auth()->user()->hasRole('admin'))
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                @endif

                @if(auth()->check() && auth()->user()->hasRole('admin', 'petugas') && Route::has('inventaris.index'))
                    <a href="{{ route('inventaris.index') }}">Inventaris</a>
                @endif

                @if(Route::has('home'))
                    <a href="{{ route('home') }}">Layanan</a>
                @endif

                <a class="active" href="{{ route('biodata.daftar') }}">Data Pelanggan</a>

                @auth
                    <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit">Logout ({{ Auth::user()->username }})</button></form>
                @else
                    <a href="{{ route('login') }}">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="page">
        <div class="page-head">
            <div>
                <div class="eyebrow">Manajemen pelanggan</div>
                <h1>Data Pelanggan</h1>
                <p class="sub">Kelola informasi pelanggan LaundryKu dalam satu tempat.</p>
            </div>
            @if(auth()->check() && auth()->user()->hasRole('admin', 'petugas_pelanggan'))
                <a class="btn btn-primary" href="{{ route('biodata.index') }}">+ Tambah Pelanggan</a>
            @endif
        </div>

        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

        <section class="panel">
            <div class="toolbar">
                <div>
                    <strong>Daftar pelanggan</strong>
                    <div class="muted" style="font-size:13px;margin-top:4px">Data pelanggan yang terdaftar di sistem</div>
                </div>
                <div>
                    <input class="search" id="searchTable" type="search" placeholder="Cari nama, alamat, nomor telepon...">
                </div>
            </div>

            <div class="table-wrap">
                <table id="customerTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Nomor Telepon</th>
                            <th>Catatan Khusus</th>
                            @if(auth()->check() && auth()->user()->hasRole('admin', 'petugas_pelanggan'))
                                <th style="text-align:center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($biodata as $item)
                            <tr>
                                <td class="num">{{ $loop->iteration }}</td>
                                <td><strong>{{ $item->nama }}</strong></td>
                                <td>{{ $item->alamat }}</td>
                                <td>{{ $item->no_telepon }}</td>
                                <td>{{ $item->catatan_khusus ?: '-' }}</td>
                                @if(auth()->check() && auth()->user()->hasRole('admin', 'petugas_pelanggan'))
                                    <td>
                                        <div class="actions">
                                            <a class="btn btn-edit" href="{{ route('biodata.edit', $item->no) }}">Edit</a>
                                            <form action="{{ route('biodata.destroy', $item->no) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data pelanggan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger" type="submit">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td class="empty" colspan="6">Belum ada data pelanggan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
</main>
<script>
document.getElementById('searchTable')?.addEventListener('input', function(){const q=this.value.toLowerCase();document.querySelectorAll('#customerTable tbody tr').forEach(row=>{row.style.display=row.innerText.toLowerCase().includes(q)?'':'none';});});
</script>
</body></html>
