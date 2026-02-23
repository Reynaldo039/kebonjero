<?php 
$page_title = "Edit User";
include '../template/header.php'; 

if (!isset($_GET['id'])) { header("Location: index.php"); exit; }
$id = $_GET['id'];
$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $sql_query = "";
    
    // Logika untuk mengubah password (jika diisi)
    if (!empty($password)) {
        if ($password !== $confirm_password) {
            $error_message = "Password dan konfirmasi password tidak cocok.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "UPDATE users SET nama_lengkap = ?, username = ?, password = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "sssi", $nama_lengkap, $username, $hashed_password, $id);
        }
    } else {
        // Logika jika password tidak diubah
        $stmt = mysqli_prepare($conn, "UPDATE users SET nama_lengkap = ?, username = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssi", $nama_lengkap, $username, $id);
    }

    if (empty($error_message) && mysqli_stmt_execute($stmt)) {
        header("Location: index.php?status=sukses");
        exit;
    } else if (empty($error_message)) {
        $error_message = "Gagal memperbarui data user.";
    }
}

// Ambil data user saat ini
$stmt_select = mysqli_prepare($conn, "SELECT nama_lengkap, username FROM users WHERE id=?");
mysqli_stmt_bind_param($stmt_select, "i", $id);
mysqli_stmt_execute($stmt_select);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_select));
if (!$user) { header("Location: index.php"); exit; }

include '../template/sidebar.php';
?>
<div class="flex-1 flex flex-col">
    <header class="bg-gray-100 p-6 flex justify-between items-center"><!-- ... header ... --></header>
    <main class="flex-1 p-6">
        <?php if (!empty($error_message)): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6"><p><?php echo $error_message; ?></p></div>
        <?php endif; ?>
        <div class="bg-white shadow-lg rounded-xl p-6">
            <form action="edit.php?id=<?php echo $id; ?>" method="post" class="space-y-6">
                <div>
                    <label for="nama_lengkap" class="block font-semibold text-gray-600 mb-1">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" class="w-full bg-gray-50 p-2 border rounded-lg" required>
                </div>
                 <div>
                    <label for="username" class="block font-semibold text-gray-600 mb-1">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" class="w-full bg-gray-50 p-2 border rounded-lg" required>
                </div>
                <div class="border-t border-gray-200 pt-6">
                    <p class="text-sm text-gray-500 mb-2">Kosongkan password jika tidak ingin mengubahnya.</p>
                    <div>
                        <label for="password" class="block font-semibold text-gray-600 mb-1">Password Baru</label>
                        <input type="password" id="password" name="password" class="w-full bg-gray-50 p-2 border rounded-lg">
                    </div>
                     <div class="mt-4">
                        <label for="confirm_password" class="block font-semibold text-gray-600 mb-1">Konfirmasi Password Baru</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="w-full bg-gray-50 p-2 border rounded-lg">
                    </div>
                </div>
                <div class="mt-8 text-right">
                    <button type="submit" class="bg-primary hover:bg-secondary text-white font-bold py-3 px-6 rounded-lg">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </main>
</div>
<?php include '../template/footer.php'; ?>