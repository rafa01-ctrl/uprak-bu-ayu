<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('location: index.php');
    exit;
}

require_once 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil nama gambar untuk dihapus
    $stmt_select = $conn->prepare("SELECT gambar FROM menu WHERE id = ?");
    $stmt_select->bind_param("i", $id);
    $stmt_select->execute();
    $result = $stmt_select->get_result();
    $menu = $result->fetch_assoc();
    $gambar = $menu['gambar'];
    $stmt_select->close();

    // Hapus file gambar dari folder
    $target_file = "../assets/images/" . $gambar;
    if (file_exists($target_file)) {
        unlink($target_file);
    }

    // Hapus data dari database
    $stmt_delete = $conn->prepare("DELETE FROM menu WHERE id = ?");
    $stmt_delete->bind_param("i", $id);

    if ($stmt_delete->execute()) {
        header('location: dashboard.php?status=terhapus');
    } else {
        echo "Error deleting record: " . $stmt_delete->error;
    }
    $stmt_delete->close();
}
 $conn->close();
?>