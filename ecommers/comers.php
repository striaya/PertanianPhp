<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Pertanian</title>
    <link rel="stylesheet" href="comers.css">
</head>
<body>

    <header>
        <h1>Ksatriyau E-Commerce Pertanian</h1>
        <p>Belanja Produk Pertanian Berkualitas</p>
    </header>

    <nav>
        <a href="#">Beranda</a>
        <a href="#">Produk</a>
        <a href="#">Keranjang</a>
        <a href="#">Kontak</a>
        <a href="http://localhost/DataPertanian/menu/menu.php">Kembali</a>
    </nav>

    <div class="container">
        <?php
        $query = "SELECT * FROM produk";
        $result = $koneksi->query($query);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "
                <div class='card'>
                    <img src=".$row['gambar']." alt='".$row['nama_produk']."'>
                    <h3>".$row['nama_produk']."</h3>
                    <p>".$row['deskripsi']."</p>
                    <div class='price'>Rp ".number_format($row['harga'], 0, ',', '.')."</div>
                    <button class='btn'>Saya Ingin Memesan</button>
                </div>
                ";
            }
        } else {
            echo "<p>Tidak ada produk tersedia.</p>";
        }
        ?>
    </div>

    <footer>
        <p>&copy; 2025 Ksatriyau Pertanian. All Rights Reserved.</p>
    </footer>

</body>
</html>
