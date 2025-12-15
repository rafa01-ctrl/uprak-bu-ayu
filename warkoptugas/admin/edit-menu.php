<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('location: index.php');
    exit;
}

require_once 'koneksi.php';

// Ambil ID dari URL
 $id = $_GET['id'];

// Query untuk mengambil data menu berdasarkan ID
 $stmt = $conn->prepare("SELECT * FROM menu WHERE id = ?");
 $stmt->bind_param("i", $id);
 $stmt->execute();
 $result = $stmt->get_result();
 $menu = $result->fetch_assoc();

if (!$menu) {
    echo "Menu tidak ditemukan!";
    exit;
}
 $stmt->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Menu - Warkop Kita</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style> /* Sama seperti dashboard.php */ </style>
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <h1>Edit Menu: <?php echo htmlspecialchars($menu['nama_menu']); ?></h1>
            <nav><a href="dashboard.php">Kembali ke Dashboard</a></nav>
        </div>
    </header>

    <main class="container dashboard-content">
        <form action="proses-edit.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $menu['id']; ?>">
            <input type="hidden" name="gambar_lama" value="<?php echo $menu['gambar']; ?>">
            
            <label for="nama_menu">Nama Menu:</label>
            <input type="text" id="nama_menu" name="nama_menu" value="<?php echo htmlspecialchars($menu['nama_menu']); ?>" required>

            <label for="kategori">Kategori:</label>
            <select id="kategori" name="kategori" required>
                <option value="Kopi" <?php if ($menu['kategori'] == 'Kopi') echo 'selected'; ?>>Kopi</option>
                <option value="Non-Kopi" <?php if ($menu['kategori'] == 'Non-Kopi') echo 'selected'; ?>>Non-Kopi</option>
                <option value="Makanan" <?php if ($menu['kategori'] == 'Makanan') echo 'selected'; ?>>Makanan</option>
                <option value="Cemilan" <?php if ($menu['kategori'] == 'Cemilan') echo 'selected'; ?>>Cemilan</option>
            </select>

            <label for="harga">Harga:</label>
            <input type="number" id="harga" name="harga" value="<?php echo htmlspecialchars($menu['harga']); ?>" required>

            <label for="deskripsi">Deskripsi:</label>
            <textarea id="deskripsi" name="deskripsi"><?php echo htmlspecialchars($menu['deskripsi']); ?></textarea>

            <label for="gambar">Gambar (Kosongkan jika tidak ingin mengubah):</label>
            <input type="file" id="gambar" name="gambar" accept="image/*">
            <p>Gambar saat ini: <img src="../assets/images/<?php echo htmlspecialchars($menu['gambar']); ?>" width="100"></p>

            <button type="submit" class="btn">Update Menu</button>
        </form>
    </main>
</body>
</html>