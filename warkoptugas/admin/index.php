<?php
session_start();

// Cek login admin
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

// Koneksi
require_once '../koneksi.php';


// ===========================
// QUERY TOTAL MENU
// ===========================
$query_menu = mysqli_query($conn, "SELECT COUNT(*) AS total FROM menu");
$data_menu = mysqli_fetch_assoc($query_menu);
$total_menu = $data_menu['total'];

// ===========================
// QUERY TOTAL PESANAN
// ===========================
$query_pesanan = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pesanan");
$data_pesanan = mysqli_fetch_assoc($query_pesanan);
$total_pesanan = $data_pesanan['total'];

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Warkop Kita</title>

    <!-- STYLE ADMIN -->
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

<header class="admin-header">
    <h1>Dashboard Admin</h1>
    <nav class="admin-nav">
        <a href="dashboard.php">Dashboard</a>
        <a href="menu.php">Kelola Menu</a>
        <a href="edit_pesanan.php">Kelola Pesanan</a>
        <a href="tambah-menu.php">Tambah Menu</a>
        <a href="logout.php" style="color: red;">Logout</a>
    </nav>
</header>

<div class="container">
    <h2>Selamat datang, Admin!</h2>
    <p>Kelola data menu & pesanan melalui panel di atas.</p>

    <!-- TOTAL MENU -->
    <h3>Total Menu</h3>
    <div class="data-box">
        <div class="data-number"><?= $total_menu ?> item</div>
    </div>

    <!-- TOTAL PESANAN -->
    <h3>Total Pesanan</h3>
    <div class="data-box">
        <div class="data-number"><?= $total_pesanan ?> pesanan</div>
    </div>
</div>

</body>
</html>
