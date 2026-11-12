<?php
include 'koneksi.php';

if (isset($_GET['no'])) {
    $no = $_GET['no'];
    $query = "DELETE FROM biodata WHERE no = $no";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }
}
?>