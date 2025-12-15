<?php
// Cek session (ini adalah penjaga halaman admin)
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../koneksi.php';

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
        a { text-decoration: none; color: #0a0a0aff; }
        .btn-hapus { color: red; }
        .container { padding: 20px; }
        .status-menunggu { color: #0d0e0eff; font-weight: bold; }
        .status-diproses { color: #0d0e0eff; font-weight: bold; }
        .status-selesai { color: #000000ff; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <h1>Daftar Pesanan</h1>
    <a href="index.php">&larr; Kembali ke Dashboard</a>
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
                    echo "<td>
                            <a href='edit_pesanan.php?id=" . $row["id"] . "'>Edit Status</a> | 
                            <a href='hapus_pesanan.php?id=" . $row["id"] . "' class='btn-hapus' onclick='return confirm(\"Yakin ingin menghapus pesanan ini?\")'>Hapus</a>
                          </td>";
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