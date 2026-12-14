<?php
require_once '../koneksi.php';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$error = '';

$daftarPaket = [
    'Cuci Setrika Reguler',
    'Cuci Setrika Express',
    'Cuci Setrika Instant'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $no_telp = trim($_POST['no_telp'] ?? '');
    $paket_cuci = trim($_POST['paket_cuci'] ?? '');

    if ($nama === '' || $no_telp === '' || !in_array($paket_cuci, $daftarPaket, true)) {
        $error = 'Nama, nomor telepon, dan paket cuci wajib diisi dengan benar.';
    } else {
        $sql = "INSERT INTO layanan_tarif
                (nama, no_telp, paket_cuci)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($koneksi, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $nama,
            $no_telp,
            $paket_cuci
        );

        if (mysqli_stmt_execute($stmt)) {
            header('Location: ../index.php#layanan');
            exit;
        } else {
            $error = 'Gagal menambahkan pesanan layanan.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pesanan - LaundryKu</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 700px;">
        <div class="card-body p-4">

            <h3 class="mb-4">Tambah Pesanan Layanan</h3>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger">
                    <?= e($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Nama Pelanggan</label>
                    <input type="text"
                           name="nama"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text"
                           name="no_telp"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Paket Cuci</label>

                    <select name="paket_cuci"
                            class="form-select"
                            required>
                        <option value="">-- Pilih Paket Cuci --</option>

                        <?php foreach ($daftarPaket as $paket): ?>
                            <option value="<?= e($paket); ?>">
                                <?= e($paket); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Pesanan
                </button>

                <a href="../index.php#layanan"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>
</div>

</body>
</html>
