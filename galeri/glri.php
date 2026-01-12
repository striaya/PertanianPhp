<?php 
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Galeri Pertanian</title>
    <link rel="stylesheet" href="glri.css">
</head>
<body>
    <header>
        <h1>Galeri Pertanian</h1>
        <p>Menampilkan keindahan dunia pertanian</p>
        <a href="http://localhost/DataPertanian/menu/menu.php">Kembali Ke Menu</a>
    </header>

    <main>
        <div class="gallery-container">
            <?php
            $sql = "SELECT * FROM galeri ORDER BY tanggal_upload DESC";
            $result = $koneksi->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<div class='gallery-item'>";
                    echo "<img src='uploads/" . $row['gambar'] . "' alt='" . $row['judul'] . "'>";
                    echo "<div class='caption'>";
                    echo "<h3>" . $row['judul'] . "</h3>";
                    echo "<p>" . $row['deskripsi'] . "</p>";
                    echo "</div>";
                    echo "</div>";
                }
            } else {
                echo "<p>Tidak ada gambar dalam galeri.</p>";
            }
            ?>
        </div>
    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> Galeri Pertanian</p>
    </footer>
</body>
</html>
