<?php
// Mulai session
session_start();

// Hancurkan semua data session
 $_SESSION = array();
session_destroy();

// Alihkan ke halaman login
header('Location: login.php');
exit;
?>