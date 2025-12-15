<?php
session_start();
require_once '../koneksi.php';

// Cek login admin
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Menu - Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<header class="admin-header">
    <h1>Kelola Menu</h1>
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="kelola_menu.php" class="active">Kelola Menu</a>
        <a href="tambah_menu.php">Tambah Menu</a>
        <a href="logout.php" style="color:red;">Logout</a>
    </nav>
</header>

<div class="container">

    <h2>Daftar Menu</h2>

    <div class="menu-admin-list">

    <?php
    $query = "SELECT * FROM menu ORDER BY kategori, nama_menu";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {

        while ($row = $result->fetch_assoc()) {

            echo '<div class="menu-admin-item">';

            // GAMBAR - FIX PATH
            echo '<img src="../assets/images/' . htmlspecialchars($row['gambar']) . '" 
                   alt="' . htmlspecialchars($row['nama_menu']) . '">';

            echo '<div class="menu-admin-info">';
            echo '<h3>' . htmlspecialchars($row['nama_menu']) . '</h3>';
            echo '<p>Kategori: ' . htmlspecialchars($row['kategori']) . '</p>';
            echo '<p>Harga: Rp ' . number_format($row['harga'], 0, ',', '.') . '</p>';
            echo '<p>' . htmlspecialchars($row['deskripsi']) . '</p>';
            echo '</div>';

            echo '</div>';
        }

    } else {
        echo "<p>Tidak ada menu ditemukan.</p>";
    }
    ?>

    </div>

</div>

</body>
</html>