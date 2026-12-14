<?php
require_once '../koneksi.php';

$no = filter_input(INPUT_GET, 'no', FILTER_VALIDATE_INT);

if (!$no) {
    header('Location: ../index.php#pelanggan');
    exit;
}

$stmt = mysqli_prepare(
    $koneksi,
    "DELETE FROM biodata WHERE no = ?"
);

mysqli_stmt_bind_param($stmt, "i", $no);

if (mysqli_stmt_execute($stmt)) {
    header('Location: ../index.php#pelanggan');
    exit;
}

die('Gagal menghapus data pelanggan.');
?>
