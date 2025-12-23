<?php
session_start();

// Cek jika belum login, redirect ke halaman login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    $current_page = basename($_SERVER['PHP_SELF']);
    $allowed_pages = ['login.php', 'register.php'];
    
    if (!in_array($current_page, $allowed_pages)) {
        header("Location: ../auth/login.php");
        exit();
    }
}
?>