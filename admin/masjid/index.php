<?php 
$page_title = "Data Jamaah Masjid";
include '../template/header.php'; // Path diubah
include '../template/sidebar.php'; // Path diubah

// --- LOGIKA FORM (TAMBAH & HAPUS WILAYAH) ---
$error_message = '';
$success_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Proses Tambah Wilayah Baru
    if (isset($_POST['tambah_wilayah']) && !empty($_POST['nama_wilayah'])) {
        $nama_wilayah = $_POST['nama_wilayah'];
        $stmt = mysqli_prepare($conn, "INSERT INTO mdi_wilayah (nama_wilayah) VALUES (?)");
        mysqli_stmt_bind_param($stmt, "s", $nama_wilayah);
        if (mysqli_stmt_execute($stmt)) {
            $success_message = "Wilayah baru berhasil ditambahkan.";
        } else {
            $error_message = "Gagal menambahkan wilayah.";
        }
    }
    // Proses Hapus Wilayah
    if (isset($_POST['hapus_wilayah'])) {
        $id_wilayah = $_POST['id_wilayah'];
        $stmt = mysqli_prepare($conn, "DELETE FROM mdi_wilayah WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_wilayah);
        if (mysqli_stmt_execute($stmt)) {
            $success_message = "Wilayah berhasil dihapus.";
        } else {
            $error_message = "Gagal menghapus wilayah.";
        }
    }
}
?>

<div class="flex-1 flex flex-col">
    <header class="bg-gray-100 p-6 flex justify-between items-center">
        <button id="sidebar-toggle" class="text-gray-600 hover:text-primary lg:hidden"><i class="fas fa-bars fa-lg"></i></button>
        <h1 class="text-2xl font-bold text-gray-800"><?php echo $page_title; ?></h1>
        <div></div>
    </header>

    <main class="flex-1 p-6">
        <?php if (!empty($success_message)): ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6"><p><?php echo $success_message; ?></p></div>
        <?php endif; ?>
        <?php if (!empty($error_message)): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6"><p><?php echo $error_message; ?></p></div>
        <?php endif; ?>

        <div class="bg-white shadow-lg rounded-xl p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-700 mb-4">Tambah Wilayah Baru</h2>
            <form action="index.php" method="post" class="flex items-center space-x-2">
                <input type="text" name="nama_wilayah" placeholder="Contoh: Celeban Barat" class="w-full bg-gray-50 p-2 border border-gray-300 rounded-lg" required>
                <button type="submit" name="tambah_wilayah" class="bg-primary hover:bg-secondary text-white font-bold py-2 px-4 rounded-lg">Tambah</button>
            </form>
        </div>

        <div class="bg-white shadow-lg rounded-xl overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr class="text-left text-gray-500 uppercase text-xs">
                        <th class="px-6 py-4 font-semibold">Nama Wilayah</th>
                        <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-gray-700">
                    <?php
                    $sql = "SELECT * FROM mdi_wilayah ORDER BY nama_wilayah ASC";
                    $result = mysqli_query($conn, $sql);
                    if (mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)):
                    ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium"><?php echo htmlspecialchars($row['nama_wilayah']); ?></td>
                        <td class="px-6 py-4 text-center space-x-2">
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-1 px-3 rounded-md text-xs">Kelola Data</a>
                            <form action="index.php" method="post" class="inline-block" onsubmit="return confirm('Menghapus wilayah akan menghapus semua datanya. Yakin?')">
                                <input type="hidden" name="id_wilayah" value="<?php echo $row['id']; ?>">
                                <button type="submit" name="hapus_wilayah" class="bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-3 rounded-md text-xs">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    } else {
                        echo '<tr><td colspan="2" class="text-center py-10 text-gray-500">Belum ada wilayah yang ditambahkan.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
<?php include '../template/footer.php'; // Path diubah ?>