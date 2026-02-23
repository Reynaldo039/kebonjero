<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // Arahkan ke halaman login di folder admin (naik satu level)
    header("Location: ../login.php");
    exit;
}

// Path ke db.php (naik satu level)
require_once '../db.php';

// Cek apakah form disubmit dan ada file yang dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
    $gambar = $_FILES['gambar']['name'];
    
    // Path upload yang benar untuk server lokal XAMPP
    $target_dir = $_SERVER['DOCUMENT_ROOT'] . '/WebDesa/uploads/';
    $target_file = $target_dir . basename($gambar);
    
    // Coba pindahkan file
    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
        // Jika berhasil, simpan nama file ke database
        $stmt = mysqli_prepare($conn, "INSERT INTO galeri (nama_file) VALUES (?)");
        mysqli_stmt_bind_param($stmt, "s", $gambar);
        
        if (mysqli_stmt_execute($stmt)) {
            // Jika berhasil simpan ke DB, redirect dengan status sukses
            header("Location: index.php?status=diupload");
            exit;
        }
    }
}

// Redirect default jika ada kesalahan atau akses langsung
header("Location: index.php?status=gagal_upload");
exit;
?>