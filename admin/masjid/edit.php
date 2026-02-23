<?php 
$page_title = "Kelola Data Jamaah";
include '../template/header.php'; 

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}
$id_wilayah = $_GET['id'];

// Proses Update/Insert Data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $jumlah_rumah = $_POST['jumlah_rumah'];
    $jamaah_pria = $_POST['jamaah_pria'];
    $jamaah_wanita = $_POST['jamaah_wanita'];
    $jamaah_lansia = $_POST['jamaah_lansia'];
    $jamaah_anak = $_POST['jamaah_anak'];
    $jamaah_remaja = $_POST['jamaah_remaja'];
    
    $check_sql = "SELECT id FROM mdi_data WHERE id_wilayah = ?";
    $stmt_check = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($stmt_check, "i", $id_wilayah);
    mysqli_stmt_execute($stmt_check);
    mysqli_stmt_store_result($stmt_check);
    
    if (mysqli_stmt_num_rows($stmt_check) > 0) {
        $sql = "UPDATE mdi_data SET jumlah_rumah=?, jamaah_pria=?, jamaah_wanita=?, jamaah_lansia=?, jamaah_anak=?, jamaah_remaja=? WHERE id_wilayah=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "iiiiiii", $jumlah_rumah, $jamaah_pria, $jamaah_wanita, $jamaah_lansia, $jamaah_anak, $jamaah_remaja, $id_wilayah);
    } else {
        $sql = "INSERT INTO mdi_data (id_wilayah, jumlah_rumah, jamaah_pria, jamaah_wanita, jamaah_lansia, jamaah_anak, jamaah_remaja) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "iiiiiii", $id_wilayah, $jumlah_rumah, $jamaah_pria, $jamaah_wanita, $jamaah_lansia, $jamaah_anak, $jamaah_remaja);
    }
    
    if(mysqli_stmt_execute($stmt)) {
        header("Location: edit.php?id=$id_wilayah&status=sukses");
        exit;
    } else {
        header("Location: edit.php?id=$id_wilayah&status=gagal");
        exit;
    }
}

// Mengambil nama wilayah dan data statistik saat ini
$wilayah_result = mysqli_query($conn, "SELECT nama_wilayah FROM mdi_wilayah WHERE id = $id_wilayah");
$wilayah = mysqli_fetch_assoc($wilayah_result);
if (!$wilayah) { header("Location: index.php"); exit(); }

$data_result = mysqli_query($conn, "SELECT * FROM mdi_data WHERE id_wilayah = $id_wilayah");
$data = mysqli_fetch_assoc($data_result);

include '../template/sidebar.php'; 
?>

<div class="flex-1 flex flex-col">
    <header class="bg-gray-100 p-6 flex justify-between items-center">
        <button id="sidebar-toggle" class="text-gray-600 hover:text-primary lg:hidden"><i class="fas fa-bars fa-lg"></i></button>
        <h1 class="text-2xl font-bold text-gray-800">Kelola Data: <?php echo htmlspecialchars($wilayah['nama_wilayah']); ?></h1>
        <a href="index.php" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-lg">&larr; Kembali</a>
    </header>

    <main class="flex-1 p-6">
        <?php if (isset($_GET['status'])): ?>
            <div class="<?php echo $_GET['status'] == 'sukses' ? 'bg-green-100 border-green-500 text-green-700' : 'bg-red-100 border-red-500 text-red-700'; ?> border-l-4 p-4 rounded-lg mb-6">
                <p class="font-bold"><?php echo $_GET['status'] == 'sukses' ? 'Sukses!' : 'Gagal!'; ?></p>
                <p><?php echo $_GET['status'] == 'sukses' ? 'Data jamaah berhasil diperbarui.' : 'Terjadi kesalahan.'; ?></p>
            </div>
        <?php endif; ?>
        
        <div class="bg-white shadow-lg rounded-xl p-6">
            <form action="edit.php?id=<?php echo $id_wilayah; ?>" method="post" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="jumlah_rumah" class="block font-semibold text-gray-600 mb-1">Jumlah Rumah</label>
                        <input type="number" id="jumlah_rumah" name="jumlah_rumah" value="<?php echo htmlspecialchars($data['jumlah_rumah'] ?? 0); ?>" class="w-full bg-gray-50 p-2 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label for="jamaah_pria" class="block font-semibold text-gray-600 mb-1">Jamaah Pria</label>
                        <input type="number" id="jamaah_pria" name="jamaah_pria" value="<?php echo htmlspecialchars($data['jamaah_pria'] ?? 0); ?>" class="w-full bg-gray-50 p-2 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label for="jamaah_wanita" class="block font-semibold text-gray-600 mb-1">Jamaah Wanita</label>
                        <input type="number" id="jamaah_wanita" name="jamaah_wanita" value="<?php echo htmlspecialchars($data['jamaah_wanita'] ?? 0); ?>" class="w-full bg-gray-50 p-2 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label for="jamaah_lansia" class="block font-semibold text-gray-600 mb-1">Jamaah Lansia</label>
                        <input type="number" id="jamaah_lansia" name="jamaah_lansia" value="<?php echo htmlspecialchars($data['jamaah_lansia'] ?? 0); ?>" class="w-full bg-gray-50 p-2 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label for="jamaah_anak" class="block font-semibold text-gray-600 mb-1">Jamaah Anak (TK-SMP)</label>
                        <input type="number" id="jamaah_anak" name="jamaah_anak" value="<?php echo htmlspecialchars($data['jamaah_anak'] ?? 0); ?>" class="w-full bg-gray-50 p-2 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label for="jamaah_remaja" class="block font-semibold text-gray-600 mb-1">Jamaah Remaja</label>
                        <input type="number" id="jamaah_remaja" name="jamaah_remaja" value="<?php echo htmlspecialchars($data['jamaah_remaja'] ?? 0); ?>" class="w-full bg-gray-50 p-2 border border-gray-300 rounded-lg">
                    </div>
                </div>
                <div class="mt-8 text-right">
                    <button type="submit" class="bg-primary hover:bg-secondary text-white font-bold py-3 px-6 rounded-lg">Simpan Data</button>
                </div>
            </form>
        </div>
    </main>
</div>
<?php include '../template/footer.php'; ?>