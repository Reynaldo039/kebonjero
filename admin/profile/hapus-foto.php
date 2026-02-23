<?php
// Memulai session dan memeriksa login
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: ../login.php"); // Arahkan ke login di folder admin utama
    exit;
}

require_once '../db.php'; // Path ke db.php sekarang naik satu level

// Karena profil hanya ada satu (id=1)
$id = 1;

// 1. Ambil nama file foto saat ini dari database
$stmt_select = mysqli_prepare($conn, "SELECT foto FROM profil_desa WHERE id = ?");
mysqli_stmt_bind_param($stmt_select, "i", $id);
mysqli_stmt_execute($stmt_select);
$result_select = mysqli_stmt_get_result($stmt_select);

if ($row = mysqli_fetch_assoc($result_select)) {
    $nama_file_foto = $row['foto'];
    
    // 2. Hapus file fisik jika bukan file default
    if ($nama_file_foto != 'default.png' && $nama_file_foto != 'default-profil.jpg') {
        // Path ke folder uploads sekarang naik DUA level
        $path_file_foto = '../../uploads/' . $nama_file_foto;
        if (file_exists($path_file_foto)) {
            unlink($path_file_foto);
        }
    }

    // 3. Update record di database untuk mengatur foto kembali ke default
    $stmt_update = mysqli_prepare($conn, "UPDATE profil_desa SET foto = 'default-profil.jpg' WHERE id = ?");
    mysqli_stmt_bind_param($stmt_update, "i", $id);

    if (mysqli_stmt_execute($stmt_update)) {
        // Kembali ke halaman index.php di dalam folder profile
        header("Location: index.php?status=fotodihapus");
        exit;
    } else {
        echo "Error: Gagal mengupdate foto di database.";
    }
} else {
    echo "Error: Profil desa tidak ditemukan.";
}
?>