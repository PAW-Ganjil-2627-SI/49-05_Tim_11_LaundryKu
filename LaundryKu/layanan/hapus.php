
<?php
require_once '../koneksi.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: ../index.php#layanan');
    exit;
}

$stmt = mysqli_prepare(
    $koneksi,
    "DELETE FROM layanan_tarif WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header('Location: ../index.php#layanan');
    exit;
}

die('Gagal menghapus pesanan layanan.');
?>
