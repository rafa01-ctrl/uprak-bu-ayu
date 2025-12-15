<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'koneksi.php';

// Ambil ID pesanan dari URL
 $id = $_GET['id'];

// --- TAMPILKAN INFORMASI UNTUK DEBUGGING ---
echo "<h3>Mode Debugging</h3>";
echo "ID yang diterima dari URL: <strong>" . $id . "</strong><br>";
// -------------------------------------------

// Hapus pesanan dari database
 $stmt = $conn->prepare("DELETE FROM pesanan WHERE id = ?");
 $stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // --- TAMPILKAN HASIL EKSEKUSI ---
    echo "Query berhasil dijalankan.<br>";
    echo "Jumlah baris yang terhapus: <strong>" . $stmt->affected_rows . "</strong><br>";
    // ---------------------------------

    if ($stmt->affected_rows > 0) {
        echo "<br>Pesanan berhasil dihapus. Anda akan dialihkan dalam 3 detik...";
        header("refresh: 3; url=pesanan.php"); // Alihkan setelah 3 detik
        exit();
    } else {
        echo "<br><strong>Peringatan:</strong> Tidak ada pesanan dengan ID tersebut yang ditemukan dan dihapus.";
    }
} else {
    // Jika gagal, tampilkan pesan error
    echo "Error: " . $stmt->error;
}

 $stmt->close();
 $conn->close();
?>