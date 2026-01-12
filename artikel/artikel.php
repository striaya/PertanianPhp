<?php
 include 'koneksi.php'; 
 ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Artikel - Pertanian Satria</title>
    <link rel="stylesheet" href="artikel.css">
</head>
<body>
    
    <header>
        <h1>Pertanian Satria</h1>
        <p>Kembali ke <a href="index.php">Beranda</a></p>
    </header>

    <main>
        <?php
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $sql = "SELECT judul, konten, tanggal FROM artikel WHERE id=$id";
            $result = $koneksi->query($sql);

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                echo "<article>";
                echo "<h2>" . $row["judul"] . "</h2>";
                echo "<p class='tanggal'>" . date("d M Y", strtotime($row["tanggal"])) . "</p>";
                echo "<div class='konten'>" . nl2br($row["konten"]) . "</div>";
                echo "</article>";
            } else {
                echo "Artikel tidak ditemukan.";
            }
        } else {
            echo "ID artikel tidak tersedia.";
        }
        ?>
    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> Pertanian Satria</p>
    </footer>
</body>
</html>
