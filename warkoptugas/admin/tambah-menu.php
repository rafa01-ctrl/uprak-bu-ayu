<?php
session_start();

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
    <title>Tambah Menu - Warkop Kita</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<header class="admin-header">
    <h1>Tambah Menu Baru</h1>
    <nav>
        <a href="dashboard.php" class="back-dashboard">Kembali ke Dashboard</a>
    </nav>

</header>

<div class="container">
    <form action="proses-tambah.php" method="post" enctype="multipart/form-data" class="form-box">

        <label for="nama_menu">Nama Menu</label>
        <input type="text" id="nama_menu" name="nama_menu" required>

        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori" required>
            <option value="Kopi">Kopi</option>
            <option value="Non-Kopi">Non-Kopi</option>
            <option value="Makanan">Makanan</option>
            <option value="Cemilan">Cemilan</option>
        </select>

        <label for="harga">Harga</label>
        <input type="number" id="harga" name="harga" required>

        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi"></textarea>

        <label for="gambar">Gambar</label>
        <input type="file" id="gambar" name="gambar" accept="image/*" required>

        <button type="submit" class="btn">Simpan Menu</button>
    </form>
</div>

</body>
</html>
