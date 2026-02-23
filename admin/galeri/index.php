<?php 
$page_title = "Manajemen Galeri";
// === PERBAIKAN PATH ===
include '../template/header.php'; 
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
        <div class="hidden sm:block"></div> <!-- Spacer -->
    </header>

    <!-- Area Konten Utama Halaman -->
    <main class="flex-1 p-4 md:p-6 bg-white">

        <!-- Form Upload dan Daftar Galeri -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            
            <!-- Header Kartu & Form Upload -->
            <div class="p-5 md:p-6 border-b border-gray-50">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <h2 class="text-lg font-bold text-gray-700">Upload Foto Baru</h2>
                    
                    <!-- Form Upload Responsif -->
                    <form action="tambah.php" method="post" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <div class="relative flex-1">
                            <input type="file" name="gambar" required 
                                class="w-full text-xs text-gray-500 
                                file:mr-4 file:py-2 file:px-4 
                                file:rounded-full file:border-0 
                                file:text-xs file:font-bold 
                                file:bg-accent file:text-white 
                                hover:file:bg-yellow-600 cursor-pointer">
                        </div>
                        <button type="submit" class="bg-primary hover:bg-secondary text-white font-bold py-2.5 px-6 rounded-xl transition-all shadow-md text-sm uppercase tracking-wider">
                            Upload
                        </button>
                    </form>
                </div>
            </div>

            <!-- Pesan Notifikasi -->
            <?php if (isset($_GET['status'])): ?>
                <div class="mx-5 md:mx-6 mt-6 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-xl" role="alert">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <p class="text-sm font-medium">
                            <?php 
                                if ($_GET['status'] == 'diupload') echo 'Foto baru berhasil diupload.';
                                if ($_GET['status'] == 'dihapus') echo 'Foto berhasil dihapus.';
                            ?>
                        </p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Grid Galeri Foto -->
            <div class="p-5 md:p-6">
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3 md:gap-4">
                    <?php
                    $sql = "SELECT * FROM galeri ORDER BY tanggal_upload DESC";
                    $result = mysqli_query($conn, $sql);
                    if ($result && mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <div class="relative group aspect-square rounded-xl overflow-hidden shadow-sm border border-gray-100">
                        <!-- Path gambar diperbaiki dengan ../../ -->
                        <img src="../../uploads/<?php echo htmlspecialchars($row['nama_file']); ?>" 
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        
                        <!-- Overlay & Tombol Hapus (Selalu terlihat di mobile, Hover di Desktop) -->
                        <div class="absolute inset-0 bg-black/20 md:opacity-0 md:group-hover:opacity-100 transition-opacity flex items-start justify-end p-2">
                            <a href="hapus.php?id=<?php echo $row['id']; ?>" 
                               onclick="return confirm('Yakin ingin menghapus foto ini?')" 
                               class="bg-red-500 hover:bg-red-600 text-white rounded-full h-8 w-8 flex items-center justify-center shadow-lg active:scale-90 transition-transform">
                                <i class="fas fa-trash-alt text-xs"></i>
                            </a>
                        </div>
                    </div>
                    <?php
                        }
                    } else {
                        echo "<div class='col-span-full text-center py-20'>
                                <i class='fas fa-images text-gray-200 text-5xl mb-4 block'></i>
                                <p class='text-gray-400 font-medium text-sm'>Belum ada foto di galeri.</p>
                              </div>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </main>
</div>

<?php 
// === PERBAIKAN PATH ===
include '../template/footer.php'; 
?>