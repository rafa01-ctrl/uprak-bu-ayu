<?php
// File: admin/proses_login.php

// Mulai session
session_start();

// Jika form tidak diisi dengan metode POST, kembalikan ke login
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header('Location: login.php');
    exit;
}

// Memanggil file koneksi yang ada di folder yang SAMA
require_once 'koneksi.php';

// Ambil data dari form
 $username = $_POST['username'];
 $password = $_POST['password'];

// Cari user di database berdasarkan username
 $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?"); // YANG SUDAH DIPERBAIKI
 $stmt->bind_param("s", $username);
 $stmt->execute();
 $result = $stmt->get_result();

if ($result->num_rows === 1) {
    // Jika username ditemukan, ambil datanya
    $user = $result->fetch_assoc();
    
    // Verifikasi password yang dimasukkan dengan password yang sudah di-hash di database
    if (password_verify($password, $user['password'])) {
        // Jika password benar, buat session
        $_SESSION['loggedin'] = true;
        $_SESSION['id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        
        // Alihkan ke halaman dashboard admin
        header('Location: index.php');
        exit;
    }
}

// Jika username atau password salah
 $_SESSION['error'] = 'Username atau Password salah!';
header('Location: login.php');
exit;

 $stmt->close();
 $conn->close();
?>