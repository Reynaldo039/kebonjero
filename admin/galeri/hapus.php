<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // Arahkan ke halaman login di folder admin (naik satu level)
    header("Location: ../login.php");
    exit;
}

// Path ke db.php (naik satu level)
require_once '../db.php';

// Cek apakah ID dikirim melalui URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil nama file dari database terlebih dahulu
    $stmt_select = mysqli_prepare($conn, "SELECT nama_file FROM galeri WHERE id = ?");
    mysqli_stmt_bind_param($stmt_select, "i", $id);
    mysqli_stmt_execute($stmt_select);
    $result_select = mysqli_stmt_get_result($stmt_select);
    
    if ($row = mysqli_fetch_assoc($result_select)) {
        $nama_file_gambar = $row['nama_file'];
        
        // Path fisik ke file di server (naik dua level dari admin/galeri/)
        $path_file_fisik = '../../uploads/' . $nama_file_gambar;

        // Periksa apakah file benar-benar ada, lalu hapus
        if (file_exists($path_file_fisik)) {
            unlink($path_file_fisik);
        }

        // Hapus record foto dari database
        $stmt_delete = mysqli_prepare($conn, "DELETE FROM galeri WHERE id = ?");
        mysqli_stmt_bind_param($stmt_delete, "i", $id);

        if (mysqli_stmt_execute($stmt_delete)) {
            // Jika berhasil, kembali ke halaman daftar galeri dengan notifikasi
            header("Location: index.php?status=dihapus");
            exit;
        }
    }
}

// Redirect default jika ada kesalahan atau akses langsung
header("Location: index.php");
exit;
?>