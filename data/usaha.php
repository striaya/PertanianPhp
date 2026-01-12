<?php
include "koneksi.php";

$query = "SELECT * FROM usahatani";

$result = mysqli_query($koneksi, $query);
if(!$result) {
    die("query gagal: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usaha Pertanian</title>
    <link rel="stylesheet" href="tbl.css">
</head>
<body>
    <h2>Data Usaha Pertanian</h2>
    <a href="tmbhhp.php" class="button">Tambah Data Usaha</a>
    <a href="http://localhost/DataPertanian/menu/menu.php" class="button">Kembali Ke Menu</a>
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Usaha ID</th>
                <th>User ID</th>
                <th>Nama Usaha</th>
                <th>Jenis Usaha</th>
                <th>Alamat Usaha</th>
                <th>Luas Lahan</th>
                <th>Status Lahan</th>
                <th>Tanggal Daftar</th>
                <th>Artikel</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (mysqli_num_rows($result) > 0): 
            ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['usaha_id'] ?></td>
                    <td><?= $row['user_id'] ?></td>
                    <td><?= $row['nama_usaha'] ?></td>
                    <td><?= $row['jenis_usaha'] ?></td>
                    <td><?= $row['alamat_usaha'] ?></td>
                    <td><?= $row['luas_lahan'] ?></td>
                    <td><?= $row['status_lahan'] ?></td>
                    <td><?= $row['tanggal_daftar'] ?></td>
                    <td class="action">
                        <a href="hpedit.php?usaha_id=<?= $row['usaha_id'] ?>" class="edit"> Edit </a>
                        <a href="hpshp.php?usaha_id=<?= $row['usaha_id'] ?>" class="delete" onclick="return confirm('yakin mau menghapus')"> Hapus </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align:center">Belum ada data Penjualan Handphone</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>