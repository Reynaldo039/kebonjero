<?php 
$page_title = "Edit Struktur Desa";
// 1. Panggil header.php yang berisi session_start() dan koneksi DB
include '../template/header.php'; 

// 2. Logika pemrosesan form (Tetap sama seperti aslinya)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_struktur'])) {
    $sukses = true;
    foreach ($_POST['nama'] as $id => $nama) {
        $jabatan = $_POST['jabatan'][$id];
        
        $stmt_old = mysqli_prepare($conn, "SELECT foto FROM struktur_desa WHERE id=?");
        mysqli_stmt_bind_param($stmt_old, "i", $id);
        mysqli_stmt_execute($stmt_old);
        $foto_lama = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_old))['foto'];
        $nama_foto_db = $foto_lama;

        if (isset($_FILES['foto']['name'][$id]) && !empty($_FILES['foto']['name'][$id])) {
            $nama_foto_baru = $_FILES['foto']['name'][$id];
            $target_dir = $_SERVER['DOCUMENT_ROOT'] . '/WebDesa/uploads/';
            if (move_uploaded_file($_FILES['foto']['tmp_name'][$id], $target_dir . $nama_foto_baru)) {
                $nama_foto_db = $nama_foto_baru;
                if ($foto_lama != 'default.png' && $foto_lama != 'default-profil.jpg' && file_exists($target_dir . $foto_lama)) {
                    unlink($target_dir . $foto_lama);
                }
            }
        }
        
        $stmt_update = mysqli_prepare($conn, "UPDATE struktur_desa SET nama=?, jabatan=?, foto=? WHERE id=?");
        mysqli_stmt_bind_param($stmt_update, "sssi", $nama, $jabatan, $nama_foto_db, $id);
        if(!mysqli_stmt_execute($stmt_update)) {
            $sukses = false;
        }
    }
    if($sukses) {
        header("Location: index.php?status=sukses");
        exit;
    } else {
        header("Location: index.php?status=gagal");
        exit;
    }
}

include '../template/sidebar.php'; 
?>

<!-- Kontainer Utama Konten -->
<div class="flex-1 flex flex-col min-w-0">
    <!-- Header Konten -->
    <header class="bg-gray-100 p-4 md:p-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div class="flex items-center space-x-3">
            <button id="sidebar-toggle" class="text-gray-600 hover:text-primary lg:hidden focus:outline-none">
                <i class="fas fa-bars fa-lg"></i>
            </button>
            <h1 class="text-xl md:text-2xl font-bold text-gray-800 tracking-tight"><?php echo $page_title; ?></h1>
        </div>
        <a href="tambah.php" class="w-full sm:w-auto bg-accent hover:bg-yellow-600 text-white font-bold py-2.5 px-5 rounded-xl transition-all shadow-md flex justify-center items-center space-x-2 text-sm uppercase tracking-wider">
            <i class="fas fa-plus-circle"></i>
            <span>Tambah Jabatan</span>
        </a>
    </header>

    <!-- Area Konten Utama Halaman -->
    <main class="flex-1 p-4 md:p-6 bg-white">
        
        <!-- Pesan Notifikasi -->
        <?php if (isset($_GET['status'])): ?>
            <?php
                $is_success = in_array($_GET['status'], ['sukses', 'ditambah', 'dihapus', 'fotodihapus']);
                $alert_class = $is_success ? 'bg-green-50 border-green-500 text-green-700' : 'bg-red-50 border-red-500 text-red-700';
            ?>
            <div class="<?php echo $alert_class; ?> border-l-4 p-4 rounded-xl mb-6 shadow-sm" role="alert">
                <p class="font-bold text-sm md:text-base">Notifikasi:</p>
                <p class="text-xs md:text-sm">
                    <?php 
                        if ($_GET['status'] == 'sukses') echo 'Data struktur berhasil diperbarui.';
                        if ($_GET['status'] == 'ditambah') echo 'Jabatan baru berhasil ditambahkan.';
                        if ($_GET['status'] == 'dihapus') echo 'Jabatan berhasil dihapus.';
                        if ($_GET['status'] == 'fotodihapus') echo 'Foto berhasil dikembalikan ke default.';
                        if ($_GET['status'] == 'gagal') echo 'Terjadi kesalahan saat memperbarui data.';
                    ?>
                </p>
            </div>
        <?php endif; ?>
        
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-2 md:p-6">
            <form action="index.php" method="post" enctype="multipart/form-data">
                <div class="space-y-4 md:space-y-0 divide-y divide-gray-100">
                    <?php
                    $sql = "SELECT * FROM struktur_desa ORDER BY id ASC";
                    $result = mysqli_query($conn, $sql);
                    while($row = mysqli_fetch_assoc($result)):
                    ?>
                    <!-- Member Row / Card -->
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 md:gap-6 py-6 items-center">
                        
                        <!-- Jabatan & Nama -->
                        <div class="md:col-span-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Jabatan</label>
                                <input type="text" name="jabatan[<?php echo $row['id']; ?>]" value="<?php echo htmlspecialchars($row['jabatan']); ?>" 
                                       class="w-full bg-gray-50 p-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:bg-white outline-none text-sm">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Nama Lengkap</label>
                                <input type="text" name="nama[<?php echo $row['id']; ?>]" value="<?php echo htmlspecialchars($row['nama']); ?>" 
                                       class="w-full bg-gray-50 p-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:bg-white outline-none text-sm font-semibold">
                            </div>
                        </div>

                        <!-- Foto Section -->
                        <div class="md:col-span-5 flex items-center space-x-4 bg-gray-50 md:bg-transparent p-3 md:p-0 rounded-2xl">
                            <img src="../../uploads/<?php echo htmlspecialchars($row['foto']); ?>" 
                                 class="w-14 h-14 md:w-16 md:h-16 rounded-full object-cover border-2 border-white shadow-md flex-shrink-0">
                            <div class="flex-grow min-w-0">
                                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Ganti Foto</label>
                                <input type="file" name="foto[<?php echo $row['id']; ?>]" 
                                       class="text-[10px] text-gray-500 w-full file:mr-2 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:bg-gray-200 file:text-gray-700">
                                <?php if ($row['foto'] != 'default.png' && $row['foto'] != 'default-profil.jpg'): ?>
                                    <a href="hapus-foto.php?id=<?php echo $row['id']; ?>" class="text-[10px] text-red-500 font-bold hover:underline mt-1 block" onclick="return confirm('Hapus foto ini?')">
                                        <i class="fas fa-trash-alt mr-1"></i> Hapus Foto
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Aksi Hapus Member -->
                        <div class="md:col-span-2 flex justify-end items-center">
                            <a href="hapus.php?id=<?php echo $row['id']; ?>" 
                               class="w-full md:w-auto text-center bg-red-50 hover:bg-red-500 text-red-500 hover:text-white border border-red-200 font-bold py-2 px-4 rounded-xl text-[10px] uppercase tracking-wider transition-all" 
                               onclick="return confirm('Yakin menghapus jabatan ini?')">
                               <i class="fas fa-user-minus mr-1"></i> Hapus
                            </a>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>

                <!-- Tombol Simpan -->
                <div class="mt-10 border-t border-gray-50 pt-6 flex justify-center md:justify-end">
                    <button type="submit" name="update_struktur" 
                            class="w-full md:w-auto bg-primary hover:bg-secondary text-white font-bold py-3.5 px-10 rounded-2xl transition-all shadow-lg active:scale-95 text-sm uppercase tracking-widest">
                        <i class="fas fa-save mr-2"></i> Simpan Semua Perubahan
                    </button>
                </div>
            </form>
        </div>
    </main>
</div>
<?php include '../template/footer.php'; ?>