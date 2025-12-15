<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('location: index.php');
    exit;
}

require_once 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nama_menu = $_POST['nama_menu'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $gambar_lama = $_POST['gambar_lama'];
    
    // Cek apakah ada gambar baru yang diupload
    if (!empty($_FILES['gambar']['name'])) {
        $gambar = $_FILES['gambar']['name'];
        $target_dir = "../assets/images/";
        $target_file = $target_dir . basename($gambar);

        // Hapus gambar lama
        unlink($target_dir . $gambar_lama);

        // Upload gambar baru
        if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
            // Update dengan gambar baru
            $stmt = $conn->prepare("UPDATE menu SET nama_menu=?, kategori=?, harga=?, deskripsi=?, gambar=? WHERE id=?");
            $stmt->bind_param("ssdssi", $nama_menu, $kategori, $harga, $deskripsi, $gambar, $id);
        } else {
            echo "Error uploading new file.";
            exit;
        }
    } else {
        // Update tanpa mengubah gambar
        $stmt = $conn->prepare("UPDATE menu SET nama_menu=?, kategori=?, harga=?, deskripsi=? WHERE id=?");
        $stmt->bind_param("ssdsi", $nama_menu, $kategori, $harga, $deskripsi, $id);
    }

    if ($stmt->execute()) {
        header('location: dashboard.php?status=terupdate');
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
 $conn->close();
?>