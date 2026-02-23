<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: ../login.php");
    exit;
}
require_once '../db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // PENTING: Mencegah pengguna menghapus akunnya sendiri
    if ($id == $_SESSION['user_id']) {
        header("Location: index.php?status=hapusgagal");
        exit;
    }
    
    $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}
header("Location: index.php?status=dihapus");
exit;
?>```
