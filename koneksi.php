<?php
$conn = mysqli_connect("localhost", "root", "", "wad_fathiin");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>