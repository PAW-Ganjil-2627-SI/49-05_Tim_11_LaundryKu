<?php
require_once '../koneksi.php';

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$no = filter_input(INPUT_GET, 'no', FILTER_VALIDATE_INT);

if (!$no) {
    header('Location: ../index.php#pelanggan');
    exit;
}

// Ambil data pelanggan
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM biodata WHERE no = ?"
);

mysqli_stmt_bind_param($stmt, "i", $no);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$pelanggan = mysqli_fetch_assoc($result);

if (!$pelanggan) {
    die('Data pelanggan tidak ditemukan.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $no_telepon = trim($_POST['no_telepon'] ?? '');
    $catatan_khusus = trim($_POST['catatan_khusus'] ?? '');

    if ($nama === '') {
        $error = 'Nama pelanggan wajib diisi.';
    } else {
        $sql = "UPDATE biodata
                SET nama = ?,
                    alamat = ?,
                    no_telepon = ?,
                    catatan_khusus = ?
                WHERE no = ?";

        $stmt = mysqli_prepare($koneksi, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssssi",
            $nama,
            $alamat,
            $no_telepon,
            $catatan_khusus,
            $no
        );

        if (mysqli_stmt_execute($stmt)) {
            header('Location: ../index.php#pelanggan');
            exit;
        } else {
            $error = 'Gagal memperbarui data pelanggan.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelanggan - LaundryKu</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 700px;">
        <div class="card-body p-4">
            <h3 class="mb-4">Edit Data Pelanggan</h3>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger">
                    <?= e($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Pelanggan</label>
                    <input type="text" name="nama"
                           class="form-control"
                           value="<?= e($pelanggan['nama']); ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat"
                              class="form-control"
                              rows="3"><?= e($pelanggan['alamat']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" name="no_telepon"
                           class="form-control"
                           value="<?= e($pelanggan['no_telepon']); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Catatan Khusus</label>
                    <textarea name="catatan_khusus"
                              class="form-control"
                              rows="3"><?= e($pelanggan['catatan_khusus']); ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="../index.php#pelanggan"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
