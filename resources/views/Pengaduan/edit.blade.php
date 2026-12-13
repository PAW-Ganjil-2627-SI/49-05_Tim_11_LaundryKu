<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Edit Pengaduan - LaundryKu</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="{{ asset('css/layanan.css') }}" rel="stylesheet">
    </head>
        <body>
            <nav class="navbar navbar-expand-lg navbar-dark laundry-navbar">
                <div class="container laundry-page"><a class="navbar-brand" href="{{ route('dashboard') }}">LaundryKu</a>
                <div class="ms-auto d-flex gap-2">
                    <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="nav-link" href="{{ route('pengaduan.daftar') }}">Daftar Aduan</a>
                </div>
            </div>
        </nav>
        <main class="container laundry-page py-4 py-lg-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="laundry-card overflow-hidden">
                        <div class="laundry-card-header">
                            <h1 class="h4 laundry-heading mb-1">Edit Pengaduan</h1>
                            <p class="laundry-subtitle mb-0">Perbarui informasi laporan yang diperlukan.</p></div>
                            <div class="laundry-card-body">
                                @if($errors->any())
                                <div class="alert alert-danger rounded-3">{{ $errors->first() }}</div>
                                @endif
                                <form action="{{ route('pengaduan.update',$pengaduan) }}" method="POST">
                                    @csrf 
                                    @method('PUT')
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label" for="nama">Nama Lengkap</label>
                                            <input class="form-control" id="nama" name="nama" value="{{ old('nama',$pengaduan->nama) }}" maxlength="100" required>
                                        </div>
                                            
                                            <div class="col-md-6">
                                                <label class="form-label" for="email">Alamat Email</label>
                                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email',$pengaduan->email) }}" maxlength="50" required>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label" for="kategori">Kategori Pengaduan</label>
                                                <select class="form-select" id="kategori" name="kategori" required>
                                                    @foreach(['Pakaian Hilang','Pakaian Rusak','Keterlambatan','Pelayanan'] as $kategori)
                                                    <option value="{{ $kategori }}" @selected(old('kategori',$pengaduan->kategori)===$kategori)>{{ $kategori }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @if(Auth::user()->hasRole('admin'))
                                            <div class="col-12">
                                                <label class="form-label" for="status">Status Pengaduan</label>
                                                <select class="form-select" id="status" name="status" required>@foreach(['Pending','Diproses','Selesai'] as $status)
                                                    <option value="{{ $status }}" @selected(old('status',$pengaduan->status)===$status)>{{ $status }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @endif
                                                <div class="col-12">
                                                    <label class="form-label" for="deskripsi">Deskripsi Pengaduan</label>
                                                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5" maxlength="200" required>
                                                        {{ old('deskripsi',$pengaduan->deskripsi) }}
                                                    </textarea>
                                                    </div>
                                                    <div class="col-12 d-flex justify-content-between pt-2">
                                                        <a href="{{ route('pengaduan.daftar') }}" class="btn btn-outline-secondary laundry-btn-soft">Kembali</a>
                                                        <button type="submit" class="btn laundry-btn-primary px-4">Simpan Perubahan</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </main>
                    </body>
                    </html>
