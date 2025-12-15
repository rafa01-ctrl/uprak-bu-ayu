<?php
session_start();
// Cek apakah user sudah login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('location: index.php');
    exit;
}

require_once 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Warkop Kita</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { background-color: #f8f9fa; }
        .admin-header { background: #4CAF50; color: white; padding: 1rem 0; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .admin-header .container { display: flex; justify-content: space-between; align-items: center; }
        .admin-header nav a { color: white; text-decoration: none; margin-left: 15px; padding: 5px 10px; border-radius: 4px; transition: background-color 0.3s; }
        .admin-header nav a:hover { background-color: rgba(255, 255, 255, 0.2); }
        .dashboard-content { padding: 2rem 0; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table th, .table td { padding: 12px; border: 1px solid #ffffffff; text-align: left; }
        .table th { background-color: #4CAF50; color: white; }
        .actions a { margin-right: 10px; text-decoration: none; color: #4CAF50; }
        .actions a.delete { color: #45a049; }
        .btn { padding: 8px 16px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 4px; display: inline-block; margin-bottom: 20px; transition: background-color 0.3s; }
        .btn:hover { background-color: #45a049; }
        
        /* Navigation styling */
        .admin-nav { display: flex; align-items: center; }
        .admin-nav .nav-links { display: flex; list-style: none; margin: 0; padding: 0; margin-right: 20px; }
        .admin-nav .nav-links li { margin-right: 15px; }
        .admin-nav .nav-links a { color: white; text-decoration: none; padding: 5px 10px; border-radius: 4px; transition: background-color 0.3s; }
        .admin-nav .nav-links a:hover, .admin-nav .nav-links a.active { background-color: rgba(255, 255, 255, 0.2); }
        .admin-nav .user-info { color: white; margin-right: 15px; }
    </style>
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <h1>Warkop Kita Admin</h1>
            <nav class="admin-nav">
                <ul class="nav-links">
                    <li><a href="dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="kelola-menu.php">Kelola Menu</a></li>
                    <li><a href="kelola-pesanan.php">Kelola Pesanan</a></li>
                </ul>
                <span class="user-info">Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <main class="container dashboard-content">
        <h2>Dashboard</h2>
        
        <div class="stats-container" style="display: flex; margin-bottom: 30px;">
            <div class="stat-card" style="flex: 1; background: white; padding: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-right: 20px;">
                <h3 style="color: #4CAF50; margin-top: 0;">Total Menu</h3>
                <?php
                $sql = "SELECT COUNT(*) as total FROM menu";
                $result = $conn->query($sql);
                $row = $result->fetch_assoc();
                echo '<p style="font-size: 24px; font-weight: bold;">' . $row['total'] . ' item</p>';
                ?>
            </div>
            
            <div class="stat-card" style="flex: 1; background: white; padding: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                <h3 style="color: #4CAF50; margin-top: 0;">Total Pesanan</h3>
                <?php
                $sql = "SELECT COUNT(*) as total FROM pesanan";
                $result = $conn->query($sql);
                $row = $result->fetch_assoc();
                echo '<p style="font-size: 24px; font-weight: bold;">' . $row['total'] . ' pesanan</p>';
                ?>
            </div>
        </div>
        
        <h2>Kelola Menu</h2>
        <a href="tambah-menu.php" class="btn">+ Tambah Menu Baru</a>

        <table class="table">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM menu ORDER BY id DESC";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td><img src='../assets/images/" . htmlspecialchars($row["gambar"]) . "' alt='" . htmlspecialchars($row["nama_menu"]) . "' width='50'></td>";
                        echo "<td>" . htmlspecialchars($row["nama_menu"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["kategori"]) . "</td>";
                        echo "<td>Rp " . number_format($row["harga"], 0, ',', '.') . "</td>";
                        echo "<td class='actions'>";
                        echo "<a href='edit-menu.php?id=" . $row["id"] . "'>Edit</a>";
                        echo "<a href='hapus-menu.php?id=" . $row["id"] . "' class='delete' onclick='return confirm(\"Apakah Anda yakin ingin menghapus menu ini?\")'>Hapus</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>Tidak ada data menu.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </main>
</body>
</html>