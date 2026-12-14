<?php
$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "laundryku"
);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");

$conn = $koneksi;
?>