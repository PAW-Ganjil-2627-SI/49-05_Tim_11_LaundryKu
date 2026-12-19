<section id="form-pengaduan" class="laundry-card overflow-hidden">
    <div class="laundry-card-header"><h2 class="h4 laundry-heading mb-1">Formulir Pengaduan</h2><p class="laundry-subtitle mb-0">Isi informasi berikut dengan jelas agar laporan mudah ditindaklanjuti.</p></div>
    <div class="laundry-card-body">
        @if(session('success'))<div class="alert alert-success rounded-3">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger rounded-3"><strong>Pengaduan belum berhasil dikirim.</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form action="{{ route('pengaduan.store') }}" method="POST">@csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Nama sesuai identitas" maxlength="100" required></div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" maxlength="50" required></div>
                <div class="col-12">
                    <label for="kategori" class="form-label">Kategori Pengaduan</label>
                    <select class="form-select" id="kategori" name="kategori" required>
                        <option value="" disabled @selected(old('kategori')==='')>Pilih kategori pengaduan</option>
                        @foreach(['Pakaian Hilang','Pakaian Rusak','Keterlambatan','Pelayanan'] as $kategori)
                        <option value="{{ $kategori }}" @selected(old('kategori')===$kategori)>{{ $kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label for="deskripsi" class="form-label">Deskripsi Pengaduan</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5" maxlength="200" placeholder="Ceritakan keluhan atau saran kamu secara singkat dan jelas..." required>
                        {{ old('deskripsi') }}
                    </textarea>
                    <div class="form-text">Maksimal 200 karakter.</div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn laundry-btn-primary px-4 py-2 w-100">Kirim Pengaduan</button>
                </div>
            </div>
        </form>
    </div>
</section>