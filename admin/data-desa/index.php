<?php 
// Pindahkan seluruh logika PHP ke atas
$page_title = "Edit Data Desa";
// Path ke header sekarang harus '../template/header.php'
include '../template/header.php'; 

// --- SEMUA LOGIKA PHP DIPINDAHKAN KE ATAS ---
// Proses Form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Jika tombol 'Update Info Umum' diklik
    if (isset($_POST['update_info'])) {
        $penduduk = $_POST['penduduk'];
        $wilayah = $_POST['wilayah'];
        $stmt = mysqli_prepare($conn, "UPDATE info_desa SET jumlah_penduduk=?, luas_wilayah=? WHERE id = 1");
        mysqli_stmt_bind_param($stmt, "ss", $penduduk, $wilayah);
        if(mysqli_stmt_execute($stmt)) { header("Location: index.php?status=sukses"); exit; } 
        else { header("Location: index.php?status=gagal"); exit; }
    }

    // Jika tombol 'Update Data RT' diklik
    if (isset($_POST['update_rt'])) {
        $sukses = true;
        foreach ($_POST['nama_rt'] as $id => $nama_rt) {
            $jumlah_kk = $_POST['jumlah_kk'][$id];
            $stmt = mysqli_prepare($conn, "UPDATE info_rt SET nama_rt=?, jumlah_kk=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "ssi", $nama_rt, $jumlah_kk, $id);
            if(!mysqli_stmt_execute($stmt)) { $sukses = false; }
        }
        if($sukses) { header("Location: index.php?status=sukses"); exit; } 
        else { header("Location: index.php?status=gagal"); exit; }
    }

    // Jika tombol 'Tambah RT' diklik
    if (isset($_POST['tambah_rt'])) {
        $nama_rt_baru = $_POST['nama_rt_baru'];
        $jumlah_kk_baru = $_POST['jumlah_kk_baru'];
        $stmt = mysqli_prepare($conn, "INSERT INTO info_rt (nama_rt, jumlah_kk) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $nama_rt_baru, $jumlah_kk_baru);
        if(mysqli_stmt_execute($stmt)) { header("Location: index.php?status=ditambah"); exit; }
        else { header("Location: index.php?status=gagal"); exit; }
    }
}

// Proses Hapus RT (dari link GET)
if(isset($_GET['hapus_rt'])) {
    $id_hapus = $_GET['hapus_rt'];
    $stmt = mysqli_prepare($conn, "DELETE FROM info_rt WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_hapus);
    if(mysqli_stmt_execute($stmt)) { header("Location: index.php?status=dihapus"); exit; }
    else { header("Location: index.php?status=gagal"); exit; }
}

// Mengambil data untuk ditampilkan di form (setelah logika redirect)
$info_result = mysqli_query($conn, "SELECT * FROM info_desa WHERE id = 1");
$info = mysqli_fetch_assoc($info_result);
$rt_result = mysqli_query($conn, "SELECT * FROM info_rt ORDER BY id ASC");

// Setelah semua logika selesai, baru sertakan bagian visual
include '../template/sidebar.php';
?>

<div class="flex-1 flex flex-col">
    <header class="bg-gray-100 p-6 flex justify-between items-center">
        <button id="sidebar-toggle" class="text-gray-600 hover:text-primary lg:hidden"><i class="fas fa-bars fa-lg"></i></button>
        <h1 class="text-2xl font-bold text-gray-800"><?php echo $page_title; ?></h1>
        <div></div> <!-- Spacer -->
    </header>

    <main class="flex-1 p-6">
        
        <!-- Pesan Notifikasi (Lengkap) -->
        <?php if (isset($_GET['status'])): ?>
            <?php
                $is_success = in_array($_GET['status'], ['sukses', 'ditambah', 'dihapus']);
                $alert_class = $is_success ? 'bg-green-100 border-green-500 text-green-700' : 'bg-red-100 border-red-500 text-red-700';
                $alert_title = $is_success ? 'Sukses!' : 'Gagal!';
            ?>
            <div class="<?php echo $alert_class; ?> border-l-4 p-4 rounded-lg mb-6" role="alert">
                <p class="font-bold"><?php echo $alert_title; ?></p>
                <p>
                    <?php 
                        if ($_GET['status'] == 'sukses') echo 'Data berhasil diperbarui.';
                        if ($_GET['status'] == 'ditambah') echo 'RT baru berhasil ditambahkan.';
                        if ($_GET['status'] == 'dihapus') echo 'RT berhasil dihapus.';
                        if ($_GET['status'] == 'gagal') echo 'Terjadi kesalahan.';
                    ?>
                </p>
            </div>
        <?php endif; ?>
        
        <!-- Form Data Umum -->
        <div class="bg-white shadow-lg rounded-xl p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Data Umum</h2>
            <form action="index.php" method="post">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="penduduk" class="block font-semibold text-gray-600 mb-1">Jumlah Penduduk</label>
                        <input type="text" id="penduduk" name="penduduk" value="<?php echo htmlspecialchars($info['jumlah_penduduk']); ?>" class="w-full bg-gray-50 p-2 border rounded-lg">
                    </div>
                    <div>
                        <label for="wilayah" class="block font-semibold text-gray-600 mb-1">Luas Wilayah</label>
                        <input type="text" id="wilayah" name="wilayah" value="<?php echo htmlspecialchars($info['luas_wilayah']); ?>" class="w-full bg-gray-50 p-2 border rounded-lg">
                    </div>
                </div>
                <div class="mt-6 text-right"><button type="submit" name="update_info" class="bg-primary hover:bg-secondary text-white font-bold py-2 px-4 rounded-lg">Simpan Data Umum</button></div>
            </form>
        </div>

        <!-- Form Data RT -->
        <div class="bg-white shadow-lg rounded-xl p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Data Kartu Keluarga per RT</h2>
            <!-- Form Edit RT yang Sudah Ada -->
            <form action="index.php" method="post" class="space-y-4 mb-8">
                <?php while($row = mysqli_fetch_assoc($rt_result)): ?>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <div>
                        <label class="block font-semibold text-gray-600 mb-1">Nama Tampilan</label>
                        <input type="text" name="nama_rt[<?php echo $row['id']; ?>]" value="<?php echo htmlspecialchars($row['nama_rt']); ?>" class="w-full bg-gray-50 p-2 border rounded-lg">
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-600 mb-1">Jumlah KK</label>
                        <input type="text" name="jumlah_kk[<?php echo $row['id']; ?>]" value="<?php echo htmlspecialchars($row['jumlah_kk']); ?>" class="w-full bg-gray-50 p-2 border rounded-lg">
                    </div>
                    <div class="text-right pt-5">
                        <a href="index.php?hapus_rt=<?php echo $row['id']; ?>" class="text-red-500 hover:underline text-sm" onclick="return confirm('Yakin ingin menghapus RT ini?')">Hapus</a>
                    </div>
                </div>
                <?php endwhile; ?>
                <div class="text-right"><button type="submit" name="update_rt" class="bg-primary hover:bg-secondary text-white font-bold py-2 px-4 rounded-lg">Simpan Perubahan RT</button></div>
            </form>

            <!-- Form Tambah RT Baru -->
            <form action="index.php" method="post" class="border-t border-gray-200 pt-6">
                 <h3 class="text-lg font-semibold text-gray-700 mb-4">Tambah RT Baru</h3>
                 <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                    <div>
                        <label for="nama_rt_baru" class="block font-semibold text-gray-600 mb-1">Nama Tampilan Baru</label>
                        <input type="text" id="nama_rt_baru" name="nama_rt_baru" placeholder="Contoh: KK RT 13" class="w-full bg-gray-50 p-2 border rounded-lg" required>
                    </div>
                    <div>
                        <label for="jumlah_kk_baru" class="block font-semibold text-gray-600 mb-1">Jumlah KK Baru</label>
                        <input type="text" id="jumlah_kk_baru" name="jumlah_kk_baru" placeholder="Contoh: 20 KK" class="w-full bg-gray-50 p-2 border rounded-lg" required>
                    </div>
                    <div>
                        <button type="submit" name="tambah_rt" class="w-full bg-accent hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded-lg">Tambah RT</button>
                    </div>
                </div>
            </form>
        </div>
    </main>
</div>
<?php include '../template/footer.php'; ?>