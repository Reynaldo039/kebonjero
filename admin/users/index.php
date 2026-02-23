<?php 
$page_title = "Manajemen User";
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
            <span>Tambah User</span>
        </a>
    </header>

    <!-- Area Konten Utama Halaman -->
    <main class="flex-1 p-4 md:p-6 bg-white">
        
        <!-- Pesan Notifikasi -->
        <?php if (isset($_GET['status'])): ?>
            <?php 
                $status = $_GET['status'];
                $is_success = in_array($status, ['sukses', 'ditambah', 'dihapus']);
                $alert_class = $is_success ? 'bg-green-50 border-green-500 text-green-700' : 'bg-red-50 border-red-500 text-red-700';
            ?>
            <div class="<?php echo $alert_class; ?> border-l-4 p-4 rounded-xl mb-6 shadow-sm" role="alert">
                <div class="flex items-center">
                    <i class="fas <?php echo $is_success ? 'fa-check-circle' : 'fa-exclamation-circle'; ?> mr-2"></i>
                    <p class="font-bold text-sm md:text-base">
                        <?php 
                            if ($status == 'sukses') echo 'Data user berhasil diperbarui.';
                            if ($status == 'ditambah') echo 'User baru berhasil ditambahkan.';
                            if ($status == 'dihapus') echo 'User berhasil dihapus.';
                            if ($status == 'hapusgagal') echo 'Anda tidak bisa menghapus akun Anda sendiri.';
                            if ($status == 'gagal') echo 'Terjadi kesalahan.';
                        ?>
                    </p>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Container Data -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            
            <!-- VIEW DESKTOP: Tampil berupa Tabel -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr class="text-gray-400 uppercase text-[10px] tracking-widest font-bold">
                            <th class="px-6 py-4">Nama Lengkap</th>
                            <th class="px-6 py-4">Username</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        <?php
                        $sql = "SELECT id, username, nama_lengkap FROM users ORDER BY nama_lengkap ASC";
                        $result = mysqli_query($conn, $sql);
                        if ($result && mysqli_num_rows($result) > 0) :
                            while($row = mysqli_fetch_assoc($result)):
                        ?>
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4 font-semibold text-gray-800"><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-500"><?php echo htmlspecialchars($row['username']); ?></td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center items-center space-x-2">
                                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-1.5 px-4 rounded-lg text-xs transition-colors shadow-sm">Edit</a>
                                    <?php if ($row['id'] != $_SESSION['user_id']): ?>
                                        <a href="hapus.php?id=<?php echo $row['id']; ?>" class="bg-red-500 hover:bg-red-600 text-white font-bold py-1.5 px-4 rounded-lg text-xs transition-colors shadow-sm" onclick="return confirm('Yakin ingin menghapus user ini?')">Hapus</a>
                                    <?php else: ?>
                                        <span class="bg-gray-300 text-gray-500 font-bold py-1.5 px-4 rounded-lg text-xs cursor-not-allowed">Hapus</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- VIEW MOBILE: Tampil berupa Card List -->
            <div class="md:hidden divide-y divide-gray-100">
                <?php
                // Reset pointer untuk loop mobile
                mysqli_data_seek($result, 0);
                if ($result && mysqli_num_rows($result) > 0) :
                    while($row = mysqli_fetch_assoc($result)):
                ?>
                <div class="p-5 flex flex-col space-y-4">
                    <div class="flex justify-between items-start">
                        <div class="min-w-0">
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Nama Lengkap</span>
                            <h4 class="font-bold text-gray-800 truncate"><?php echo htmlspecialchars($row['nama_lengkap']); ?></h4>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Username</span>
                            <p class="text-xs font-medium text-gray-500"><?php echo htmlspecialchars($row['username']); ?></p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-2 pt-2">
                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="flex-1 bg-blue-500 text-white text-center py-2.5 rounded-xl text-xs font-bold shadow-md active:scale-95 transition-transform">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                        <?php if ($row['id'] != $_SESSION['user_id']): ?>
                            <a href="hapus.php?id=<?php echo $row['id']; ?>" class="flex-1 bg-red-500 text-white text-center py-2.5 rounded-xl text-xs font-bold shadow-md active:scale-95 transition-transform" onclick="return confirm('Hapus user ini?')">
                                <i class="fas fa-trash-alt mr-1"></i> Hapus
                            </a>
                        <?php else: ?>
                            <span class="flex-1 bg-gray-100 text-gray-400 text-center py-2.5 rounded-xl text-xs font-bold cursor-not-allowed">
                                <i class="fas fa-lock mr-1"></i> Akun Saya
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endwhile; else: ?>
                    <div class="p-10 text-center text-gray-400">Belum ada user.</div>
                <?php endif; ?>
            </div>

        </div>
    </main>
</div>

<?php include '../template/footer.php'; ?>