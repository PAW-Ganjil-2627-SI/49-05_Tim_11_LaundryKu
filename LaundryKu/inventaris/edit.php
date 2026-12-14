<?php
require_once '../koneksi.php';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: ../index.php#inventaris');
    exit;
}

// Ambil data inventaris
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM inventaris WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$barang = mysqli_fetch_assoc($result);

if (!$barang) {
    die('Data inventaris tidak ditemukan.');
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
        $sql = "UPDATE inventaris
                SET nama_barang = ?,
                    merek = ?,
                    kapasitas = ?,
                    status_operasional = ?
                WHERE id = ?";

        $stmt = mysqli_prepare($koneksi, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssssi",
            $nama_barang,
            $merek,
            $kapasitas,
            $status_operasional,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            header('Location: ../index.php#inventaris');
            exit;
        } else {
            $error = 'Gagal memperbarui inventaris.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Inventaris - LaundryKu</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 700px;">
        <div class="card-body p-4">

            <h3 class="mb-4">Edit Inventaris</h3>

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
                           value="<?= e($barang['nama_barang']); ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Merek</label>
                    <input type="text"
                           name="merek"
                           class="form-control"
                           value="<?= e($barang['merek']); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kapasitas</label>
                    <input type="text"
                           name="kapasitas"
                           class="form-control"
                           value="<?= e($barang['kapasitas']); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Status Operasional</label>
                    <select name="status_operasional"
                            class="form-select"
                            required>
                        <option value="Beroperasi"
                            <?= $barang['status_operasional'] === 'Beroperasi' ? 'selected' : ''; ?>>
                            Beroperasi
                        </option>

                        <option value="Perlu Perawatan"
                            <?= $barang['status_operasional'] === 'Perlu Perawatan' ? 'selected' : ''; ?>>
                            Perlu Perawatan
                        </option>

                        <option value="Rusak"
                            <?= $barang['status_operasional'] === 'Rusak' ? 'selected' : ''; ?>>
                            Rusak
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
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
