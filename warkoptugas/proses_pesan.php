<?php
require_once 'koneksi.php';

// Ambil data dari form
 $nama = $_POST['nama_pemesan'];
 $meja = $_POST['no_meja'];
 $pesanan = $_POST['pesanan_detail'];
 $total = $_POST['total_harga'];

// Gunakan prepared statement untuk keamanan
 $stmt = $conn->prepare("INSERT INTO pesanan (nama_pemesan, no_meja, pesanan_detail, total_harga) VALUES (?, ?, ?, ?)");
 $stmt->bind_param("sssi", $nama, $meja, $pesanan, $total);

// "sssi" = string, string, string, integer

if ($stmt->execute()) {
    // Jika berhasil, alihkan ke halaman sukses
    echo "<script>alert('Pesanan Anda berhasil! Kami akan proses segera.'); window.location.href='index.php';</script>";
} else {
    // Jika gagal
    echo "Error: " . $stmt->error;
}

 $stmt->close();
 $conn->close();
?>