<?php
// Konfigurasi database
$host = 'localhost';
$username = 'root';
$password = ''; // Kosongkan jika tidak ada password
$database = 'sistem_pengingat_obat';

// Membuat koneksi
$conn = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8");
?>