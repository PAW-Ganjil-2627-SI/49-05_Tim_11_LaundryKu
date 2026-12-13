<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $no_telepon = $_POST['no_telepon'];
    $alamat = $_POST['alamat'];
    $catatan_khusus = $_POST['catatan_khusus'];

    $query = "INSERT INTO biodata (nama, no_telepon, alamat, catatan_khusus) 
              VALUES ('$nama', '$no_telepon', '$alamat', '$catatan_khusus')";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menambahkan data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pelanggan</title>
    <link rel="stylesheet" href="tambah.css">
</head>
<body>
    <form method="POST" id="form">
        <h2>BIODATA PELANGGAN</h2>
        
        <p type="Nama:">
            <input type="text" name="nama" placeholder="Tulis nama Anda di sini.." required>
        </p>
        
        <p type="Nomor Telepon:">
            <input type="text" name="no_telepon" placeholder="Ketik nomor telepon Anda di sini.." required>
        </p>
        
        <p type="Alamat:">
            <input type="text" name="alamat" placeholder="Ketik Alamat Anda di sini.." required>
        </p>
        
        <p type="Catatan Penanganan Khusus:">
            <input type="text" name="catatan_khusus" placeholder="Ketik Catatan Tambahan Anda di sini...">
        </p>
        
        <button type="submit" name="submit">Kirim</button>
        
        <div>
            <span class="fa fa-phone"></span>081-234-567-890
            <span class="fa fa-envelope-o"></span> Case9@laundry.com
        </div>
    </form>
</body>
</html>