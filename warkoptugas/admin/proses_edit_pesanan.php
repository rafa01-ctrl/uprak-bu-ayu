<?php
// Cek session
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'koneksi.php';

// Ambil data dari form
 $id = $_POST['id'];
 $status = $_POST['status'];

// Update data pesanan di database
 $stmt = $conn->prepare("UPDATE pesanan SET status = ? WHERE id = ?");
 $stmt->bind_param("si", $status, $id);

if ($stmt->execute()) {
    // Jika berhasil, kembali ke halaman daftar pesanan
    header("Location: pesanan.php");
    exit();
} else {
    // Jika gagal, tampilkan pesan error
    echo "Error: " . $stmt->error;
}

 $stmt->close();
 $conn->close();
?>