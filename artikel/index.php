<?php
 include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda - Pertanian Satria</title>
    <link rel="stylesheet" href="artikel.css">
</head>
<body>
    <header>
        <h1>Pertanian Satria</h1>
        <p>Website Artikel Seputar Dunia Pertanian</p>
        <a href="http://localhost/DataPertanian/menu/menu.php">Kembali Ke Menu</a>
    </header>

    <main>
        <h2>Artikel Terbaru</h2>
        <div class="artikel-container">
            <?php
            $sql = "SELECT id, judul, konten, tanggal FROM artikel ORDER BY tanggal DESC LIMIT 5";
            $result = $koneksi->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<div class='artikel'>";
                    echo "<h3><a href='artikel.php?id=" . $row["id"] . "'>" . $row["judul"] . "</a></h3>";
                    echo "<p class='tanggal'>" . date("d M Y", strtotime($row["tanggal"])) . "</p>";
                    echo "<p>" . substr(strip_tags($row["konten"]), 0, 100) . "...</p>";
                    echo "</div>";
                }
            } else {
                echo "Belum ada artikel.";
            }
            ?>
        </div>
    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> Pertanian Satria</p>
    </footer>
</body>
</html>
