
<?php
require "koneksi.php";

$query = mysqli_query($koneksi, 
    "SELECT * FROM pengaduan ORDER BY created_at DESC"
);

$pengaduan = [];

while ($row = mysqli_fetch_assoc($query)) {
    $pengaduan[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Aduan - Laundry Kel 11</title>

   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            Laundry Kel 11
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                @auth
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                    
                    <button type="submit" class="nav-link">
                    Logout ({{ Auth::user()->username }})
                    </button>
                </form>
            </li>
            @else
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">
                        Login
                    </a>
                </li>
                @endauth
                <li class="nav-item">
                    <a class="nav-link" href="index.php">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="daftar-aduan.php">
                        Daftar Aduan
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>


<main class="container py-5">

    <div class="mb-4">
        <h1 class="h3 fw-bold">Daftar Pengaduan Pelanggan</h1>
        <p class="text-muted">
            Berikut daftar pengaduan pelanggan Laundry Kel 11.
        </p>
    </div>

    <div class="table-responsive bg-white p-3 border rounded">

        <table class="table table-bordered table-striped align-middle mb-0">

            <thead class="table-light">
                <tr>
                    <th class="text-center">No</th>
                    <th>Tanggal</th>
                    <th>Pelapor</th>
                    <th>Kategori</th>
                    <th>Ringkasan</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($pengaduan)): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($pengaduan as $item): ?>

                    <tr>
                        <td class="text-center">
                            <?= $no++ ?>
                        </td>

                        <td>
                            <?= !empty($item['created_at'])
                                ? date('d/m/Y', strtotime($item['created_at']))
                                : '-' ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($item['nama']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($item['kategori']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($item['deskripsi']) ?>
                        </td>

                        <td class="text-center">

                            <?php if ($item['status'] == 'Diproses'): ?>

                                <span class="badge bg-info text-dark">
                                    Diproses
                                </span>

                            <?php elseif ($item['status'] == 'Selesai'): ?>

                                <span class="badge bg-success">
                                    Selesai
                                </span>

                            <?php else: ?>

                                <span class="badge bg-warning text-dark">
                                    Pending
                                </span>

                            <?php endif; ?>

                        </td>
                        @auth
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('pengaduan.edit', $item->id) }}"
                                class="btn btn-warning">
                                Edit
                            </a>
                            <form action="{{ route('pengaduan.destroy', $item->id) }}"
                            method="POST"
                            class="m-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                Hapus
                            </button>
                        </form>
                    </div>
                    </td>
                    @endauth
                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6"
                            class="text-center text-muted py-4">
                            Belum ada pengaduan yang masuk.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>
    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
