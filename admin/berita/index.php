<?php 
$page_title = "Manajemen Berita";

// Path include tetap dipertahankan sesuai struktur folder Anda
include '../template/header.php'; 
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
            <span>Tambah Berita</span>
        </a>
    </header>

    <!-- Area Konten Utama Halaman -->
    <main class="flex-1 p-4 md:p-6 bg-white">
        
        <!-- Pesan Notifikasi -->
        <?php if (isset($_GET['status'])): ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-xl mb-6 shadow-sm animate-pulse" role="alert">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    <p class="font-bold text-sm md:text-base">
                        <?php 
                            if ($_GET['status'] == 'ditambah') echo 'Berita baru berhasil ditambahkan.';
                            if ($_GET['status'] == 'diedit') echo 'Berita berhasil diperbarui.';
                            if ($_GET['status'] == 'dihapus') echo 'Berita berhasil dihapus.';
                        ?>
                    </p>
                </div>
            </div>
        <?php endif; ?>

        <!-- Tampilan Tabel (Desktop) & Card (Mobile) -->
        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm">
            
            <!-- VIEW DESKTOP: Hanya muncul di md (medium screen) ke atas -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100 text-gray-400 uppercase text-[10px] tracking-widest font-bold">
                            <th class="px-6 py-4">Judul Berita</th>
                            <th class="px-6 py-4">Tanggal Publikasi</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php
                        $sql = "SELECT id, judul, tanggal_dibuat FROM berita ORDER BY tanggal_dibuat DESC";
                        $result = mysqli_query($conn, $sql);
                        if ($result && mysqli_num_rows($result) > 0):
                            while($row = mysqli_fetch_assoc($result)):
                        ?>
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4 font-semibold text-gray-800"><?php echo htmlspecialchars($row['judul']); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-500"><?php echo date("d F Y", strtotime($row['tanggal_dibuat'])); ?></td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center items-center space-x-2">
                                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="bg-blue-500 hover:bg-blue-600 text-white py-1.5 px-4 rounded-lg text-xs font-bold transition-all shadow-sm">Edit</a>
                                    <a href="hapus.php?id=<?php echo $row['id']; ?>" class="bg-red-500 hover:bg-red-600 text-white py-1.5 px-4 rounded-lg text-xs font-bold transition-all shadow-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus?')">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr><td colspan="3" class="text-center py-20 text-gray-400 font-medium">Belum ada berita yang diterbitkan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- VIEW MOBILE: Muncul hanya di layar kecil -->
            <div class="md:hidden divide-y divide-gray-100">
                <?php
                // Reset pointer hasil query untuk loop mobile (opsional jika query dipanggil lagi)
                mysqli_data_seek($result, 0); 
                if ($result && mysqli_num_rows($result) > 0):
                    while($row = mysqli_fetch_assoc($result)):
                ?>
                <div class="p-5 flex flex-col space-y-3">
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Judul Berita</span>
                        <h4 class="font-bold text-gray-800 leading-snug"><?php echo htmlspecialchars($row['judul']); ?></h4>
                    </div>
                    
                    <div class="flex justify-between items-end">
                        <div>
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Publikasi</span>
                            <p class="text-xs text-gray-500"><?php echo date("d/m/Y", strtotime($row['tanggal_dibuat'])); ?></p>
                        </div>
                        <div class="flex space-x-2">
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="w-10 h-10 bg-blue-500 text-white rounded-full flex items-center justify-center shadow-md active:scale-90 transition-transform"><i class="fas fa-edit"></i></a>
                            <a href="hapus.php?id=<?php echo $row['id']; ?>" class="w-10 h-10 bg-red-500 text-white rounded-full flex items-center justify-center shadow-md active:scale-90 transition-transform" onclick="return confirm('Hapus berita ini?')"><i class="fas fa-trash-alt"></i></a>
                        </div>
                    </div>
                </div>
                <?php endwhile; else: ?>
                <div class="p-10 text-center text-gray-400">Belum ada berita.</div>
                <?php endif; ?>
            </div>

        </div>
    </main>
</div>

<?php 
include '../template/footer.php'; 
?>