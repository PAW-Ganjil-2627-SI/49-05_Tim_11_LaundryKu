<?php
include 'koneksi.php';

$no = $_GET['no'];
$result = mysqli_query($conn, "SELECT * FROM biodata WHERE no = $no");
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data tidak ditemukan.");
}

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $no_telepon = $_POST['no_telepon'];
    $alamat = $_POST['alamat'];
    $catatan_khusus = $_POST['catatan_khusus'];

    $query = "UPDATE biodata SET 
                nama = '$nama', 
                no_telepon = '$no_telepon', 
                alamat = '$alamat', 
                catatan_khusus = '$catatan_khusus' 
              WHERE no = $no";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelanggan</title>
    <link rel="stylesheet" href="tambah.css">
</head>
<body>
    <form method="POST" id="form">
        <h2>EDIT DATA PELANGGAN</h2>
        
        <p type="Nama:">
            <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" required>
        </p>
        
        <p type="Nomor Telepon:">
            <input type="text" name="no_telepon" value="<?= htmlspecialchars($data['no_telepon']); ?>" required>
        </p>
        
        <p type="Alamat:">
            <input type="text" name="alamat" value="<?= htmlspecialchars($data['alamat']); ?>" required>
        </p>
        
        <p type="Catatan Penanganan Khusus:">
            <input type="text" name="catatan_khusus" value="<?= htmlspecialchars($data['catatan_khusus']); ?>">
        </p>
        
        <button type="submit" name="update">Simpan Perubahan</button>
        
        <div style="margin-top: 10px; text-align: center;">
            <a href="index.php" style="color: #666; text-decoration: none; font-size: 14px;">Batal</a>
        </div>
    </form>
</body>
</html>