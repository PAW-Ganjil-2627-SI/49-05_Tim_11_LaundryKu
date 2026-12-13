<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Pengaduan - LaundryKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/layanan.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark laundry-navbar">
    <div class="container laundry-page">
        <a class="navbar-brand" href="{{ auth()->check() && auth()->user()->hasRole('admin') ? route('dashboard') : (auth()->check() && auth()->user()->hasRole('petugas_pelanggan') ? route('biodata.daftar') : route('home')) }}">LaundryKu</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#laundryNav" aria-controls="laundryNav" aria-expanded="false" aria-label="Buka navigasi"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="laundryNav"><ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
            @if(auth()->check() && auth()->user()->hasRole('admin'))
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
            </li>
            @endif

            @if(auth()->check() && auth()->user()->hasRole('admin', 'petugas'))
            <li class="nav-item">
                <a class="nav-link" href="{{ route('inventaris.index') }}">Inventaris</a>
            </li>
            @endif

            @if(auth()->check() && auth()->user()->hasRole('admin', 'petugas_pelanggan'))
            <li class="nav-item">
                <a class="nav-link" href="{{ route('biodata.daftar') }}">Data Pelanggan</a>
            </li>
            @endif

            <li class="nav-item">
                <a class="nav-link active" href="{{ route('home') }}">Layanan</a>
            </li>

            @can('akses-pengaduan')
            <li class="nav-item">
                <a class="nav-link" href="{{ route('pengaduan.daftar') }}">Daftar Aduan</a>
            </li>
            @endcan

            @auth
            <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-link">Keluar ({{ Auth::user()->username }})</button>
                </form>
            </li>
            @else
            <li class="nav-item">
                <a class="nav-link" href="{{ route('login') }}">Login</a>
            </li>
            @endauth
        </ul></div>
    </div>
</nav>
<main class="container laundry-page py-4 py-lg-5">
    <section class="laundry-hero p-4 p-lg-5 mb-4">
        <div class="row align-items-center g-4"><div class="col-lg-8">
            <span class="hero-chip mb-3">MODUL LAYANAN</span>
            <h1 class="display-5 mb-3">Ada kendala dengan layanan laundry?</h1>
            <p class="mb-4">Sampaikan keluhan, kritik, atau saran melalui formulir pengaduan. Tim LaundryKu akan meninjau laporan dan menindaklanjutinya.</p>
            <a href="#form-pengaduan" class="btn laundry-btn-cyan px-4 py-2">Buat Pengaduan</a>
            @can('akses-pengaduan')<a href="{{ route('pengaduan.daftar') }}" class="btn btn-outline-light px-4 py-2 ms-2 rounded-3">Lihat Daftar Aduan</a>@endcan
        </div><div class="col-lg-4 text-center">
            <img src="{{ asset('assets/laundry.jpg') }}" alt="Ilustrasi layanan LaundryKu" class="img-fluid rounded-4" style="max-height:210px;object-fit:contain"></div></div>
    </section>
    @include('pengaduan.form')
    <div class="text-center laundry-footer mt-4">LaundryKu · Sistem Informasi Layanan</div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body></html>