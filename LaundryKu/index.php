<?php
require_once 'koneksi.php';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Statistik
$totalPelanggan = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM biodata")
)['total'];

$totalInventaris = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM inventaris")
)['total'];

$totalLayanan = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM layanan_tarif")
)['total'];

// Data tabel
$dataPelanggan = mysqli_query(
    $koneksi,
    "SELECT * FROM biodata ORDER BY no DESC"
);

$dataInventaris = mysqli_query(
    $koneksi,
    "SELECT * FROM inventaris ORDER BY id DESC"
);

$dataLayanan = mysqli_query(
    $koneksi,
    "SELECT * FROM layanan_tarif ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard LaundryKu</title>

    <link rel="stylesheet" href="CSS/style.css">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body>

//Sidebar
<aside class="sidebar">
    <div class="brand">
        Laundry<span>Ku</span>
    </div>

    <div class="menu-title">Menu Utama</div>

    <a href="index.php" class="menu-link active">
        🏠 Dashboard
    </a>

    <a href="#pelanggan" class="menu-link">
        👥 Data Pelanggan
    </a>

    <a href="#inventaris" class="menu-link">
        🧺 Inventaris
    </a>

    <a href="#layanan" class="menu-link">
        🧾 Layanan & Tarif
    </a>
</aside>


<main class="main-content">

    <div class="topbar">
        <div>
            <h1>Dashboard LaundryKu</h1>
            <p class="subtitle">
                Ringkasan pengelolaan data laundry
            </p>
        </div>

        <div class="welcome">
            Admin LaundryKu
        </div>
    </div>


    <div class="row g-4">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Pelanggan</div>
                        <div class="stat-number">
                            <?= e($totalPelanggan); ?>
                        </div>
                    </div>

                    <div class="stat-icon icon-blue">👥</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Inventaris</div>
                        <div class="stat-number">
                            <?= e($totalInventaris); ?>
                        </div>
                    </div>

                    <div class="stat-icon icon-green">🧺</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Pesanan</div>
                        <div class="stat-number">
                            <?= e($totalLayanan); ?>
                        </div>
                    </div>

                    <div class="stat-icon icon-orange">🧾</div>
                </div>
            </div>
        </div>

    </div>


    <section class="section-card" id="pelanggan">

        <div class="section-heading">
            <h3>Data Pelanggan</h3>

            <a href="pelanggan/tambah.php" class="btn-add">
                + Tambah Pelanggan
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $urut = 1;

                if (mysqli_num_rows($dataPelanggan) > 0):
                    while ($row = mysqli_fetch_assoc($dataPelanggan)):
                ?>

                    <tr>
                        <td><?= $urut++; ?></td>
                        <td><strong><?= e($row['nama']); ?></strong></td>
                        <td><?= e($row['alamat']); ?></td>
                        <td><?= e($row['no_telepon']); ?></td>
                        <td><?= e($row['catatan_khusus'] ?: '-'); ?></td>

                        <td class="action-buttons">
                            <a
                                href="pelanggan/edit.php?no=<?= e($row['no']); ?>"
                                class="btn btn-warning btn-sm"
                            >Edit</a>

                            <a
                                href="pelanggan/hapus.php?no=<?= e($row['no']); ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus pelanggan ini?')"
                            >Hapus</a>
                        </td>
                    </tr>

                <?php
                    endwhile;
                else:
                ?>

                    <tr>
                        <td colspan="6" class="empty-message">
                            Belum ada data pelanggan.
                        </td>
                    </tr>

                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>


    <section class="section-card" id="inventaris">

        <div class="section-heading">
            <h3>Inventaris Mesin dan Peralatan</h3>

            <a href="inventaris/tambah.php" class="btn-add">
                + Tambah Barang
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Merek</th>
                        <th>Kapasitas</th>
                        <th>Status Operasional</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $urut = 1;

                if (mysqli_num_rows($dataInventaris) > 0):
                    while ($row = mysqli_fetch_assoc($dataInventaris)):
                ?>

                    <tr>
                        <td><?= $urut++; ?></td>
                        <td><strong><?= e($row['nama_barang']); ?></strong></td>
                        <td><?= e($row['merek']); ?></td>
                        <td><?= e($row['kapasitas']); ?></td>

                        <td>
                            <span class="status-badge">
                                <?= e($row['status_operasional']); ?>
                            </span>
                        </td>

                        <td class="action-buttons">
                            <a
                                href="nventaris/edit.php?id=<?= e($row['id']); ?>"
                                class="btn btn-warning btn-sm"
                            >Edit</a>

                            <a
                                href="inventaris/hapus.php?id=<?= e($row['id']); ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus barang ini?')"
                            >Hapus</a>
                        </td>
                    </tr>

                <?php
                    endwhile;
                else:
                ?>

                    <tr>
                        <td colspan="6" class="empty-message">
                            Belum ada data inventaris.
                        </td>
                    </tr>

                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>


    <!-- DATA LAYANAN -->
    <section class="section-card" id="layanan">

        <div class="section-heading">
            <h3>Pesanan Layanan Laundry</h3>

            <a href="layanan/tambah.php" class="btn-add">
                + Tambah Pesanan
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Pelanggan</th>
                        <th>Nomor Telepon</th>
                        <th>Paket Cuci</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                if (mysqli_num_rows($dataLayanan) > 0):
                    while ($row = mysqli_fetch_assoc($dataLayanan)):
                ?>

                    <tr>
                        <td><?= e($row['id']); ?></td>
                        <td><strong><?= e($row['nama']); ?></strong></td>
                        <td><?= e($row['no_telp']); ?></td>

                        <td>
                            <span class="status-badge">
                                <?= e($row['paket_cuci']); ?>
                            </span>
                        </td>

                        <td class="action-buttons">
                            <a
                                href="layanan/edit.php?id=<?= e($row['id']); ?>"
                                class="btn btn-warning btn-sm"
                            >Edit</a>

                            <a
                                href="layanan/hapus.php?id=<?= e($row['id']); ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus pesanan ini?')"
                            >Hapus</a>
                        </td>
                    </tr>

                <?php
                    endwhile;
                else:
                ?>

                    <tr>
                        <td colspan="5" class="empty-message">
                            Belum ada pesanan layanan.
                        </td>
                    </tr>

                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

</body>
</html>
