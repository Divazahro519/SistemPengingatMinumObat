<?php
require_once '../config/session.php';
require_once '../config/database.php';

$id = $_GET['id'] ?? 0;

// Cek apakah admin yang login mencoba menghapus dirinya sendiri
if ($_SESSION['id_admin'] == $id) {
    $_SESSION['error'] = "Anda tidak dapat menghapus akun Anda sendiri!";
    header("Location: index.php");
    exit();
}

// Hapus data
$query = "DELETE FROM admin WHERE id_admin = $id";

if (mysqli_query($conn, $query)) {
    $_SESSION['success'] = "Admin berhasil dihapus!";
} else {
    $_SESSION['error'] = "Error: " . mysqli_error($conn);
}

header("Location: index.php");
exit();
?>