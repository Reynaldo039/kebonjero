<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: ../login.php");
    exit;
}
require_once '../db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt_select = mysqli_prepare($conn, "SELECT foto FROM struktur_desa WHERE id = ?");
    mysqli_stmt_bind_param($stmt_select, "i", $id);
    mysqli_stmt_execute($stmt_select);
    $result_select = mysqli_stmt_get_result($stmt_select);
    
    if ($row = mysqli_fetch_assoc($result_select)) {
        $nama_file_foto = $row['foto'];
        
        if ($nama_file_foto != 'default.png' && $nama_file_foto != 'default-profil.jpg') {
            $path_file_foto = '../../uploads/' . $nama_file_foto;
            if (file_exists($path_file_foto)) {
                unlink($path_file_foto);
            }
        }

        $stmt_update = mysqli_prepare($conn, "UPDATE struktur_desa SET foto = 'default.png' WHERE id = ?");
        mysqli_stmt_bind_param($stmt_update, "i", $id);

        if (mysqli_stmt_execute($stmt_update)) {
            header("Location: index.php?status=fotodihapus");
            exit;
        } else {
            echo "Error: Gagal mengupdate foto di database.";
        }
    } else {
        echo "Error: Perangkat desa dengan ID tersebut tidak ditemukan.";
    }
} else {
    header("Location: index.php");
    exit;
}
?>