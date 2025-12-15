<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'koneksi.php';

// Query untuk mengambil semua data pesanan, diurutkan dari yang terbaru
 $sql = "SELECT * FROM pesanan ORDER BY tanggal_pesan DESC";
 $result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Pesanan</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        a { text-decoration: none; color: #007bff; }
        .btn-hapus { color: red; }
        .btn-selesai { 
            background-color: #28a745; 
            color: white; 
            padding: 5px 10px; 
            border-radius: 4px; 
            display: inline-block;
        }
        .btn-selesai:hover { 
            background-color: #218838; 
        }
        .container { padding: 20px; }
        
        /* --- PERUBAHAN STATUS WARNA --- */
        .status-menunggu { color: #343a40; font-weight: bold; } /* Warna diubah dari kuning jadi abu-abu gelap */
        .status-diproses { color: #343a40; font-weight: bold; } /* Warna diubah dari biru muda jadi abu-abu gelap */
        .status-selesai { color: #28a745; font-weight: bold; } /* Tidak diubah */

        /* --- TAMBAHAN: STYLE UNTUK LINK KEMBALI --- */
        .back-link {
            color: #343a40; /* Warna abu-abu gelap */
            font-weight: bold;
        }
        .back-link:hover {
            color: #000; /* Warna hitam saat hover */
        }
        /* --- AKHIR TAMBAHAN --- */

        .header {
            background-color: #4CAF50;
            color: white;
            padding: 15px 0;
            margin-bottom: 20px;
        }
        .header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header nav a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
        }
        .header nav a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="header">
    <div class="container">
        <h1>Warkop Kita Admin</h1>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="kelola_menu.php">Kelola Menu</a>
            <a href="kelola_pesanan.php" class="active">Kelola Pesanan</a>
            <a href="logout.php">Logout</a>
        </nav>
    </div>
</div>

<div class="container">
    <h1>Daftar Pesanan</h1>
    <!-- PERUBAHAN: TAMBAHKAN CLASS "back-link" DI SINI -->
    <a href="index.php" class="back-link">&larr; Kembali ke Dashboard</a>
    <br><br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Pemesan</th>
                <th>No. Meja</th>
                <th>Pesanan</th>
                <th>Total</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    // Menambahkan class CSS untuk warna status
                    $status_class = "";
                    if ($row["status"] == 'Menunggu') $status_class = "status-menunggu";
                    elseif ($row["status"] == 'Diproses') $status_class = "status-diproses";
                    elseif ($row["status"] == 'Selesai') $status_class = "status-selesai";

                    echo "<tr>";
                    echo "<td>" . $row["id"] . "</td>";
                    echo "<td>" . $row["nama_pemesan"] . "</td>";
                    echo "<td>" . $row["no_meja"] . "</td>";
                    echo "<td>" . nl2br(htmlspecialchars($row["pesanan_detail"])) . "</td>";
                    echo "<td>Rp " . number_format($row["total_harga"], 0, ',', '.') . "</td>";
                    echo "<td class='" . $status_class . "'>" . $row["status"] . "</td>";
                    echo "<td>" . date('d M Y, H:i', strtotime($row["tanggal_pesan"])) . "</td>";
                    
                    if ($row["status"] != 'Selesai') {
                        echo "<td>
                                <a href='selesaikan_pesanan.php?id=" . $row["id"] . "' class='btn-selesai' onclick='return confirm(\"Tandai pesanan ini sebagai selesai?\")'>Pesanan Selesai</a>
                              </td>";
                    } else {
                        echo "<td><span style='color: #6c757d;'>Sudah Selesai</span></td>";
                    }
                    
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='8'>Belum ada pesanan baru.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>

<?php
 $conn->close();
?>