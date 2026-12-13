<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Inventaris - LaundryKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/inventaris.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark lk-navbar"><div class="container">
    <a class="navbar-brand" href="{{ route('inventaris.index') }}">Laundry<span>Ku</span></a>
    <a href="{{ route('inventaris.index') }}" class="btn btn-outline-light btn-sm">Kembali ke Inventaris</a>
</div></nav>
<main class="lk-page">
    <header class="mb-4"><h1 class="lk-page-title">Edit Inventaris</h1><p class="lk-page-subtitle">Perbarui informasi mesin atau peralatan.</p></header>
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <section class="lk-card" style="max-width:760px">
        <h2 class="lk-card-heading">Form Edit Barang</h2><p class="lk-card-description">Periksa kembali data sebelum menyimpan.</p>
        <form method="POST" action="{{ route('inventaris.update', $inventaris->id) }}">
            @csrf @method('PUT')
            @include('inventaris._form')
            <div class="lk-footer-actions">
                <a href="{{ route('inventaris.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-warning">Update Data</button>
            </div>
        </form>
    </section>
</main>
</body></html>