<?php 
// Pindahkan seluruh logika PHP ke atas
$page_title = "Edit Profil Desa";
// Path ke header sekarang harus '../template/header.php'
include '../template/header.php'; 

$error_message = '';

// Proses Update Data saat form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $deskripsi = $_POST['deskripsi'];
    $lokasi = $_POST['lokasi'];
    $telepon = $_POST['telepon'];
    $email = $_POST['email'];
    $sejarah = $_POST['sejarah'];
    $visi = $_POST['visi'];
    $misi = $_POST['misi'];
    $foto_lama = $_POST['foto_lama'];
    $nama_foto_db = $foto_lama;

    // Cek jika ada foto baru diupload
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0 && !empty($_FILES['foto']['name'])) {
        $nama_foto_baru = $_FILES['foto']['name'];
        $target_dir = $_SERVER['DOCUMENT_ROOT'] . '/WebDesa/uploads/'; 
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_dir . $nama_foto_baru)) {
            $nama_foto_db = $nama_foto_baru;
            if ($foto_lama != 'default.png' && $foto_lama != 'default-profil.jpg' && file_exists($target_dir . $foto_lama)) {
                unlink($target_dir . $foto_lama);
            }
        } else {
            $error_message = "Gagal mengupload foto baru.";
        }
    }
    
    if (empty($error_message)) {
        $stmt = mysqli_prepare($conn, "UPDATE profil_desa SET deskripsi=?, foto=?, lokasi=?, telepon=?, email=?, sejarah=?, visi=?, misi=? WHERE id = 1");
        mysqli_stmt_bind_param($stmt, "ssssssss", $deskripsi, $nama_foto_db, $lokasi, $telepon, $email, $sejarah, $visi, $misi);
        
        if(mysqli_stmt_execute($stmt)) {
            header("Location: index.php?status=sukses");
            exit;
        } else {
            $error_message = "Gagal menyimpan data ke database.";
        }
    }
}

// Mengambil data profil saat ini
$profil_result = mysqli_query($conn, "SELECT * FROM profil_desa WHERE id = 1");
$profil = mysqli_fetch_assoc($profil_result);

include '../template/sidebar.php'; 
?>

<!-- Kontainer Utama Konten -->
<div class="flex-1 flex flex-col min-w-0">
    <!-- Header Konten -->
    <header class="bg-gray-100 p-4 md:p-6 flex justify-between items-center">
        <div class="flex items-center space-x-3">
            <button id="sidebar-toggle" class="text-gray-600 hover:text-primary lg:hidden focus:outline-none">
                <i class="fas fa-bars fa-lg"></i>
            </button>
            <h1 class="text-xl md:text-2xl font-bold text-gray-800 tracking-tight"><?php echo $page_title; ?></h1>
        </div>
        <div class="hidden sm:block"></div>
    </header>

    <!-- Area Konten Utama Halaman -->
    <main class="flex-1 p-4 md:p-6 bg-white">
        
        <!-- Pesan Notifikasi -->
        <?php if (isset($_GET['status'])): ?>
            <?php
                $is_success = in_array($_GET['status'], ['sukses', 'fotodihapus']);
                $alert_class = $is_success ? 'bg-green-50 border-green-500 text-green-700' : 'bg-red-50 border-red-500 text-red-700';
            ?>
            <div class="<?php echo $alert_class; ?> border-l-4 p-4 rounded-xl mb-6 shadow-sm" role="alert">
                <p class="font-bold text-sm">Notifikasi:</p>
                <p class="text-xs md:text-sm">
                    <?php 
                        if ($_GET['status'] == 'sukses') echo 'Profil desa berhasil diperbarui.';
                        if ($_GET['status'] == 'fotodihapus') echo 'Foto berhasil dihapus dan dikembalikan ke default.';
                        if ($_GET['status'] == 'gagal') echo 'Terjadi kesalahan saat memperbarui data.';
                    ?>
                </p>
            </div>
        <?php endif; ?>

         <?php if (!empty($error_message)): ?>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-xl mb-6" role="alert">
                <p class="font-bold text-sm">Gagal!</p>
                <p class="text-xs"><?php echo $error_message; ?></p>
            </div>
        <?php endif; ?>
        
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 md:p-8">
            <form action="index.php" method="post" enctype="multipart/form-data" class="space-y-6">
                
                <!-- Section 1: Kontak & Foto -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-8 pb-8 border-b border-gray-100">
                    <div class="space-y-4">
                        <div>
                            <label for="lokasi" class="block text-sm font-bold text-gray-700 mb-2">Lokasi / Alamat</label>
                            <input type="text" id="lokasi" name="lokasi" value="<?php echo htmlspecialchars($profil['lokasi']); ?>" 
                                   class="w-full bg-gray-50 p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:bg-white transition-all outline-none text-sm">
                        </div>
                        <div>
                            <label for="telepon" class="block text-sm font-bold text-gray-700 mb-2">Nomor Telepon</label>
                            <input type="text" id="telepon" name="telepon" value="<?php echo htmlspecialchars($profil['telepon']); ?>" 
                                   class="w-full bg-gray-50 p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:bg-white transition-all outline-none text-sm">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Email Resmi</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($profil['email']); ?>" 
                                   class="w-full bg-gray-50 p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:bg-white transition-all outline-none text-sm">
                        </div>
                    </div>

                    <div class="bg-gray-50 p-5 rounded-2xl border border-dashed border-gray-200">
                        <label class="block text-sm font-bold text-gray-700 mb-4 text-center md:text-left">Foto Profil Utama</label>
                        <div class="flex flex-col sm:flex-row items-center sm:items-start space-y-4 sm:space-y-0 sm:space-x-5">
                            <img src="../../uploads/<?php echo htmlspecialchars($profil['foto']); ?>" 
                                 class="w-24 h-24 md:w-28 md:h-28 rounded-2xl object-cover border-4 border-white shadow-md">
                            
                            <div class="flex-1 w-full text-center sm:text-left">
                                <input type="file" name="foto" class="text-xs text-gray-500 w-full mb-2
                                    file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 
                                    file:text-xs file:font-bold file:bg-primary file:text-white 
                                    hover:file:bg-secondary cursor-pointer">
                                
                                <input type="hidden" name="foto_lama" value="<?php echo htmlspecialchars($profil['foto']); ?>">
                                
                                <?php if ($profil['foto'] != 'default.png' && $profil['foto'] != 'default-profil.jpg'): ?>
                                    <a href="hapus-foto.php" class="text-[11px] text-red-500 font-bold hover:underline flex items-center justify-center sm:justify-start" onclick="return confirm('Yakin hapus foto?')">
                                        <i class="fas fa-trash-alt mr-1"></i> Hapus & Gunakan Default
                                    </a>
                                <?php endif; ?>
                                <p class="text-[10px] text-gray-400 mt-2 italic">Format: JPG, PNG (Maks 2MB)</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Deskripsi & Konten Panjang -->
                <div class="space-y-6 pt-2">
                    <div>
                        <label for="deskripsi" class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Singkat</label>
                        <textarea id="deskripsi" name="deskripsi" rows="3" 
                                  class="w-full bg-gray-50 p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:bg-white outline-none text-sm leading-relaxed"><?php echo htmlspecialchars($profil['deskripsi']); ?></textarea>
                    </div>

                    <div>
                        <label for="sejarah" class="block text-sm font-bold text-gray-700 mb-2">Sejarah Padukuhan</label>
                        <textarea id="sejarah" name="sejarah" rows="6" 
                                  class="w-full bg-gray-50 p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:bg-white outline-none text-sm leading-relaxed"><?php echo htmlspecialchars($profil['sejarah'] ?? ''); ?></textarea>
                    </div>

                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label for="visi" class="block text-sm font-bold text-gray-700 mb-2">Visi</label>
                            <textarea id="visi" name="visi" rows="3" 
                                      class="w-full bg-gray-50 p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:bg-white outline-none text-sm font-medium"><?php echo htmlspecialchars($profil['visi'] ?? ''); ?></textarea>
                        </div>
                        <div>
                            <label for="misi" class="block text-sm font-bold text-gray-700 mb-2">Misi</label>
                            <textarea id="misi" name="misi" rows="6" 
                                      class="w-full bg-gray-50 p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:bg-white outline-none text-sm leading-relaxed"><?php echo htmlspecialchars($profil['misi'] ?? ''); ?></textarea>
                            <div class="flex items-center mt-2 text-primary">
                                <i class="fas fa-info-circle text-[10px] mr-1"></i>
                                <span class="text-[10px] font-medium italic">Gunakan baris baru atau angka untuk poin-poin misi.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="pt-6 border-t border-gray-50 flex flex-col md:flex-row md:justify-end">
                    <button type="submit" class="w-full md:w-auto bg-primary hover:bg-secondary text-white font-bold py-3.5 px-10 rounded-xl transition-all shadow-lg active:scale-95 text-sm uppercase tracking-widest">
                        <i class="fas fa-save mr-2"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </main>
</div>

<?php include '../template/footer.php'; ?>