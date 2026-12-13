<?php
include 'koneksi.php';

$result = mysqli_query($conn, "SELECT * FROM biodata ORDER BY no DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Customer Laundry</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <main class="table">
        <section class="table_header">
            <h1>List Order Customer</h1>
            <a href="tambah.php" class="btn-tambah">+ Tambah Customer</a>
        </section>
        <section class="table_body">
            <table>    
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Nomor Telepon</th>
                        <th>Catatan Khusus</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $urut = 1; 
                    if (mysqli_num_rows($result) > 0) :
                        while ($row = mysqli_fetch_assoc($result)) : 
                    ?>
                    <tr>
                        <td style="font-weight: bold;"><?= $urut++; ?></td>
                        <td><?= htmlspecialchars($row['nama']); ?></td>
                        <td><?= htmlspecialchars($row['alamat']); ?></td>
                        <td><?= htmlspecialchars($row['no_telepon']); ?></td>
                        <td><?= htmlspecialchars($row['catatan_khusus'] ?: '-'); ?></td>
                        <td style="text-align: center; white-space: nowrap;">
                            <a href="edit.php?no=<?= $row['no']; ?>" class="btn-action btn-edit">Edit</a>
                            <a href="hapus.php?no=<?= $row['no']; ?>" class="btn-action btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php 
                        endwhile; 
                    else : 
                    ?>	
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 25px;">Belum ada data customer.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>