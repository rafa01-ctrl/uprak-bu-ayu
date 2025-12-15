<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'koneksi.php';

// Mendapatkan ID pesanan dari URL
 $id = $_GET['id'];

// Update status pesanan menjadi 'Selesai'
 $sql = "UPDATE pesanan SET status = 'Selesai' WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    $_SESSION['success_message'] = "Pesanan telah ditandai sebagai selesai.";
} else {
    $_SESSION['error_message'] = "Error: " . $sql . "<br>" . $conn->error;
}

 $conn->close();

// Kembali ke halaman kelola pesanan
header('Location: edit_pesanan.php');
exit;
?>