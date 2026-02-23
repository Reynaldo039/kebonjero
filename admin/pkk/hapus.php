<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: ../login.php");
    exit;
}
require_once '../db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt_select = mysqli_prepare($conn, "SELECT foto FROM struktur_pkk WHERE id = ?");
    mysqli_stmt_bind_param($stmt_select, "i", $id);
    mysqli_stmt_execute($stmt_select);
    $result_select = mysqli_stmt_get_result($stmt_select);
    if ($row = mysqli_fetch_assoc($result_select)) {
        $path_file = '../../uploads/' . $row['foto'];
        if ($row['foto'] != 'default.png' && file_exists($path_file)) { 
            unlink($path_file); 
        }
    }
    
    $stmt_delete = mysqli_prepare($conn, "DELETE FROM struktur_pkk WHERE id = ?");
    mysqli_stmt_bind_param($stmt_delete, "i", $id);
    mysqli_stmt_execute($stmt_delete);
}
header("Location: index.php?status=dihapus");
exit;
?>