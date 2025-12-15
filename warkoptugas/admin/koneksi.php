<?php
// File: admin/koneksi.php

// Konfigurasi Database
$host = "localhost";
$user = "root";
$password = "";
$database = "db_warkop";

// Membuat koneksi
$conn = new mysqli($host, $user, $password, $database);

// Mengecek koneksi dan memberikan pesan error yang jelas
if ($conn->connect_error) {
    die("Koneksi GAGAL: Database '$database' tidak ditemukan. Pastikan Anda sudah membuat database ini di phpMyAdmin.");
}
?>