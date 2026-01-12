<?php

include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jaringan Pertanian Satria</title>
    <link rel="stylesheet" href="jrngan.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="container">
            <h1>Jaringan Pertanian Satria</h1>
            <p>Menghubungkan Petani, Teknologi, dan Masa Depan</p>
            <a href="http://localhost/DataPertanian/menu/menu.php">Kembali Ke Menu</a>
        </div>
    </header>

    <main class="container">
        <section class="card">
            <h2>Selamat Datang!</h2>
            <p>Platform ini bertujuan untuk memperkuat jaringan antar petani dan memperluas akses informasi seputar pertanian modern dan berkelanjutan.</p>
        </section>

        <section class="card">
            <h2>Data Pertanian</h2>
            <p>Contoh data bisa ditampilkan di sini dengan mengambil dari database MySQL.</p>
            <?php
            $sql = "SELECT * FROM informasi ORDER BY id DESC LIMIT 5";
            $result = $koneksi->query($sql);

            if ($result->num_rows > 0) {
                echo "<ul>";
                while($row = $result->fetch_assoc()) {
                    echo "<li><strong>" . htmlspecialchars($row["judul"]) . "</strong>: " . htmlspecialchars($row["deskripsi"]) . "</li>";
                }
                echo "</ul>";
            } else {
                echo "Belum ada data tersedia.";
            }
            ?>
        </section>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Jaringan Pertanian Satria</p>
    </footer>
</body>
</html>
<?php