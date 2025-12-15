<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('location: index.php');
    exit;
}

require_once 'koneksi.php';

// Cek apakah form telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_menu = $_POST['nama_menu'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    
    // Proses upload gambar
    $gambar = $_FILES['gambar']['name'];
    $target_dir = "../assets/images/";
    $target_file = $target_dir . basename($gambar);
    
    // Pindahkan file dari temporary location ke target folder
    if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
        // Gunakan prepared statement untuk mencegah SQL Injection
        $stmt = $conn->prepare("INSERT INTO menu (nama_menu, kategori, harga, deskripsi, gambar) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdss", $nama_menu, $kategori, $harga, $deskripsi, $gambar);
        
        if ($stmt->execute()) {
            header('location: dashboard.php?status=sukses');
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Maaf, terjadi kesalahan saat mengupload gambar.";
    }
}
 $conn->close();
?>