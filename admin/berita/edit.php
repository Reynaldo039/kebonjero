<?php 
$page_title = "Edit Berita";

// === PERBAIKAN PATH UTAMA DI SINI ===
// Dari 'admin/berita/', kita naik satu level ('../') untuk menemukan file template dan db
include '../template/header.php'; 

$error_message = '';

// Memeriksa apakah 'id' berita ada di URL
if (!isset($_GET['id'])) {
    header("Location: index.php"); // Arahkan ke daftar berita jika tidak ada ID
    exit();
}
$id = $_GET['id'];

// Proses Update Data saat form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $foto_lama = $_POST['foto_lama'];
    $nama_foto_db = $foto_lama;

    // Cek jika ada foto baru diupload
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0 && !empty($_FILES['gambar']['name'])) {
        $nama_foto_baru = $_FILES['gambar']['name'];
        $target_dir = $_SERVER['DOCUMENT_ROOT'] . '/WebDesa/uploads/';
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_dir . $nama_foto_baru)) {
            $nama_foto_db = $nama_foto_baru;
            // Hapus foto lama jika bukan file default
            if ($foto_lama != 'default.png' && file_exists($target_dir . $foto_lama)) {
                unlink($target_dir . $foto_lama);
            }
        } else {
            $error_message = "Gagal mengupload foto baru.";
        }
    }
    
    // Lanjutkan hanya jika tidak ada error upload
    if (empty($error_message)) {
        // Update data di database
        $stmt = mysqli_prepare($conn, "UPDATE berita SET judul = ?, isi = ?, gambar = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "sssi", $judul, $isi, $nama_foto_db, $id);
        
        if(mysqli_stmt_execute($stmt)) {
            header("Location: index.php?status=diedit"); // Arahkan kembali ke daftar berita
            exit;
        } else {
            $error_message = "Gagal menyimpan perubahan ke database.";
        }
    }
}

// Mengambil data berita yang akan diedit untuk ditampilkan di form
$stmt_select = mysqli_prepare($conn, "SELECT * FROM berita WHERE id = ?");
mysqli_stmt_bind_param($stmt_select, "i", $id);
mysqli_stmt_execute($stmt_select);
$result = mysqli_stmt_get_result($stmt_select);
$berita = mysqli_fetch_assoc($result);

// Jika berita dengan ID tersebut tidak ditemukan, arahkan kembali
if (!$berita) {
    header("Location: index.php");
    exit();
}

// Sertakan sidebar setelah semua logika selesai
include '../template/sidebar.php'; 
?>

<!-- Kontainer Utama Konten -->
<div class="flex-1 flex flex-col">
    <!-- Header Konten -->
    <header class="bg-gray-100 p-6 flex justify-between items-center">
        <button id="sidebar-toggle" class="text-gray-600 hover:text-primary lg:hidden"><i class="fas fa-bars fa-lg"></i></button>
        <h1 class="text-2xl font-bold text-gray-800"><?php echo $page_title; ?></h1>
        <a href="index.php" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-lg transition-colors text-sm">&larr; Batal</a>
    </header>

    <!-- Area Konten Utama Halaman -->
    <main class="flex-1 p-6">
        
        <!-- Pesan Notifikasi Error (jika ada) -->
        <?php if (!empty($error_message)): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6" role="alert">
                <p class="font-bold">Gagal!</p>
                <p><?php echo $error_message; ?></p>
            </div>
        <?php endif; ?>
        
        <div class="bg-white shadow-lg rounded-xl p-6">
            <form action="edit.php?id=<?php echo $id; ?>" method="post" enctype="multipart/form-data" class="space-y-6">
                <div>
                    <label for="judul" class="block font-semibold text-gray-600 mb-1">Judul Berita</label>
                    <input type="text" id="judul" name="judul" value="<?php echo htmlspecialchars($berita['judul']); ?>" class="w-full bg-gray-50 p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" required>
                </div>
                <div>
                    <label for="isi" class="block font-semibold text-gray-600 mb-1">Isi Berita</label>
                    <textarea id="isi" name="isi" rows="10" class="w-full bg-gray-50 p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" required><?php echo htmlspecialchars($berita['isi']); ?></textarea>
                </div>
                <div>
                    <label class="block font-semibold text-gray-600 mb-1">Gambar Saat Ini</label>
                    <!-- Path gambar diperbaiki dengan ../../ -->
                    <img src="../../uploads/<?php echo htmlspecialchars($berita['gambar']); ?>" alt="Gambar saat ini" class="w-48 h-auto rounded-md border my-2">
                    <input type="hidden" name="foto_lama" value="<?php echo htmlspecialchars($berita['gambar']); ?>">
                </div>
                <div>
                    <label for="gambar" class="block font-semibold text-gray-600 mb-1">Ganti Gambar (Opsional)</label>
                    <input id="gambar" type="file" name="gambar" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gray-200 file:text-gray-700 hover:file:bg-gray-300 cursor-pointer">
                    <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti gambar.</p>
                </div>
                <div class="mt-8 text-right">
                    <button type="submit" class="bg-primary hover:bg-secondary text-white font-bold py-3 px-6 rounded-lg transition-colors">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </main>
</div>

<?php 
// Path yang benar untuk footer
include '../template/footer.php'; 
?>