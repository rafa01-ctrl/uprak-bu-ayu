<?php
// Konfigurasi koneksi ke database
 $host = "localhost";       // Nama host, biasanya localhost
 $user = "root";            // Username database Anda
 $password = "";            // Password database Anda (kosongkan jika tidak ada)
 $database_name = "db_warkop"; // Nama database yang dibuat

// Membuat koneksi
 $conn = new mysqli($host, $user, $password, $database_name);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>