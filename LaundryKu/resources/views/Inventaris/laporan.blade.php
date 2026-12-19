<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Inventaris - LaundryKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/inventaris.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark lk-navbar"><div class="container">
    <a class="navbar-brand" href="{{ route('inventaris.index') }}">Laundry<span>Ku</span></a>
    <a href="{{ route('inventaris.index') }}" class="btn btn-outline-light btn-sm">Kembali ke Inventaris</a>
</div></nav>
<main class="lk-page">
    <header class="mb-4"><h1 class="lk-page-title">Laporan Inventaris</h1><p class="lk-page-subtitle">Rekap data mesin dan peralatan LaundryKu.</p></header>
    <section class="lk-card">
        <div class="row mb-4"><div class="col-md-5"><div class="lk-stat-card">
            <div class="lk-stat-label">Total Barang Terdata</div><p class="lk-stat-number">{{ $total }}</p>
        </div></div></div>
        <h2 class="lk-card-heading mb-3">Jumlah Barang Berdasarkan Status</h2>
        <div class="table-responsive"><table class="table table-bordered table-hover align-middle lk-table">
            <thead><tr><th>Status Operasional</th><th class="text-end" style="width:150px">Jumlah</th></tr></thead>
            <tbody>
                @forelse($perStatus as $row)
                    <tr><td>{{ $row->status_operasional }}</td><td class="text-end fw-semibold">{{ $row->jumlah }}</td></tr>
                @empty
                    <tr><td colspan="2" class="lk-empty">Data inventaris belum tersedia.</td></tr>
                @endforelse
            </tbody>
        </table></div>
        <div class="mt-4"><a href="{{ route('inventaris.index') }}" class="btn btn-outline-secondary">← Kembali ke Inventaris</a></div>
    </section>
</main>
</body></html>
