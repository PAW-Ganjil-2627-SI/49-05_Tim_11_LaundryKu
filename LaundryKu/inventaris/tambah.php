<?php
require_once '../koneksi.php';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_barang = trim($_POST['nama_barang'] ?? '');
    $merek = trim($_POST['merek'] ?? '');
    $kapasitas = trim($_POST['kapasitas'] ?? '');
    $status_operasional = trim($_POST['status_operasional'] ?? '');

    if ($nama_barang === '' || $status_operasional === '') {
        $error = 'Nama barang dan status operasional wajib diisi.';
    } else {
        $sql = "INSERT INTO inventaris
                (nama_barang, merek, kapasitas, status_operasional)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($koneksi, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssss",
            $nama_barang,
            $merek,
            $kapasitas,
            $status_operasional
        );

        if (mysqli_stmt_execute($stmt)) {
            header('Location: ../index.php#inventaris');
            exit;
        } else {
            $error = 'Gagal menambahkan barang inventaris.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Inventaris - LaundryKu</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 700px;">
        <div class="card-body p-4">

            <h3 class="mb-4">Tambah Inventaris</h3>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger">
                    <?= e($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text"
                           name="nama_barang"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Merek</label>
                    <input type="text"
                           name="merek"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kapasitas</label>
                    <input type="text"
                           name="kapasitas"
                           class="form-control"
                           placeholder="Contoh: 10 kg">
                </div>

                <div class="mb-3">
                    <label class="form-label">Status Operasional</label>
                    <select name="status_operasional"
                            class="form-select"
                            required>
                        <option value="">-- Pilih Status --</option>
                        <option value="Beroperasi">Beroperasi</option>
                        <option value="Perlu Perawatan">Perlu Perawatan</option>
                        <option value="Rusak">Rusak</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Barang
                </button>

                <a href="../index.php#inventaris"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </form>

        </div>
    </div>
</div>

</body>
</html>
